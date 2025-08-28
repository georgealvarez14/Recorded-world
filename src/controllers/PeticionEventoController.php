<?php
/**
 * Controlador para manejar peticiones de eventos
 * Gestiona la aprobación, rechazo y creación automática de eventos
 */

// Incluir autoload de Composer para las librerías QR
if (file_exists(__DIR__ . '/../../vendor/autoload.php')) {
    require_once __DIR__ . '/../../vendor/autoload.php';
}

class PeticionEventoController {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Aprueba una petición de evento y crea el evento correspondiente
     */
    public function aprobarPeticion($peticion_id) {
        try {
            // Iniciar transacción
            $this->pdo->beginTransaction();
            
            // Obtener datos de la petición
            $stmt = $this->pdo->prepare("
                SELECT pe.*, p.nom_user as docente_nombre 
                FROM peticiones_evento pe 
                JOIN persona p ON pe.docente_id = p.id_user 
                WHERE pe.id = ? AND pe.estado = 'PENDIENTE'
            ");
            $stmt->execute([$peticion_id]);
            $peticion = $stmt->fetch();
            
            if (!$peticion) {
                throw new Exception("Petición no encontrada o ya procesada");
            }
            
            // Generar código único para el evento
            $cod_evento = $this->generarCodigoEvento();
            
            // Determinar tipo de jornada basado en la hora
            $tipo_jornada = $this->determinarTipoJornada($peticion['hora_propuesta']);
            
            // Crear el evento en la tabla evento
            $stmt = $this->pdo->prepare("
                INSERT INTO evento (
                    cod_evento, nom_evento, descripcion, fecha_inicio, 
                    fecha_final, hora, ubicacion, materia, tipo_jornada
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $cod_evento,
                $peticion['nombre_evento'],
                $peticion['descripcion'],
                $peticion['fecha_propuesta'],
                $peticion['fecha_propuesta'], // Mismo día para eventos de un día
                $peticion['hora_propuesta'],
                $peticion['ubicacion'],
                $peticion['materia'],
                $tipo_jornada
            ]);
            
            // Actualizar estado de la petición
            $stmt = $this->pdo->prepare("
                UPDATE peticiones_evento 
                SET estado = 'APROBADA' 
                WHERE id = ?
            ");
            $stmt->execute([$peticion_id]);
            
            // Generar QR para el evento
            $qr_path = $this->generarQREvento($cod_evento, $peticion['nombre_evento']);
            
            // Actualizar el evento con la ruta del QR
            $stmt = $this->pdo->prepare("
                UPDATE evento 
                SET qr = ? 
                WHERE cod_evento = ?
            ");
            $stmt->execute([$qr_path, $cod_evento]);
            
            // Confirmar transacción
            $this->pdo->commit();
            
            return [
                'success' => true,
                'cod_evento' => $cod_evento,
                'mensaje' => 'Evento aprobado y creado exitosamente'
            ];
            
        } catch (Exception $e) {
            // Revertir transacción en caso de error
            $this->pdo->rollBack();
            error_log("Error aprobando petición: " . $e->getMessage());
            
            return [
                'success' => false,
                'mensaje' => 'Error al aprobar la petición: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Rechaza una petición de evento
     */
    public function rechazarPeticion($peticion_id) {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE peticiones_evento 
                SET estado = 'RECHAZADA' 
                WHERE id = ?
            ");
            $stmt->execute([$peticion_id]);
            
            return [
                'success' => true,
                'mensaje' => 'Petición rechazada exitosamente'
            ];
            
        } catch (Exception $e) {
            error_log("Error rechazando petición: " . $e->getMessage());
            
            return [
                'success' => false,
                'mensaje' => 'Error al rechazar la petición: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Genera un código único para el evento
     */
    private function generarCodigoEvento() {
        $prefix = 'EVT';
        $year = date('y'); // Año actual en formato corto
        
        // Obtener el último código de evento para este año
        $stmt = $this->pdo->prepare("
            SELECT cod_evento 
            FROM evento 
            WHERE cod_evento LIKE ? 
            ORDER BY cod_evento DESC 
            LIMIT 1
        ");
        $stmt->execute([$prefix . $year . '%']);
        $ultimo = $stmt->fetch();
        
        if ($ultimo) {
            // Extraer el número y incrementarlo
            $numero = intval(substr($ultimo['cod_evento'], 5)) + 1;
        } else {
            $numero = 1;
        }
        
        // Formato: EVT + año + número de 3 dígitos (001, 002, etc.)
        return $prefix . $year . str_pad($numero, 3, '0', STR_PAD_LEFT);
    }
    
    /**
     * Determina el tipo de jornada basado en la hora
     */
    private function determinarTipoJornada($hora) {
        $hora_int = intval(substr($hora, 0, 2));
        
        if ($hora_int >= 6 && $hora_int < 12) {
            return 'MAÑANA';
        } elseif ($hora_int >= 12 && $hora_int < 18) {
            return 'TARDE';
        } else {
            return 'NOCHE';
        }
    }
    
    /**
     * Genera un QR para el evento
     */
    private function generarQREvento($cod_evento, $nombre_evento) {
        try {
            // Verificar si la librería Endroid QR está disponible
            if (class_exists('Endroid\QrCode\QrCode')) {
                // Crear directorio si no existe
                $qr_dir = '../uploads/qr/eventos/';
                if (!is_dir($qr_dir)) {
                    mkdir($qr_dir, 0777, true);
                }
                
                // Generar nombre del archivo QR
                $qr_filename = 'evento_' . $cod_evento . '_' . str_replace(' ', '_', $nombre_evento) . '.png';
                $qr_path = $qr_dir . $qr_filename;
                
                // Generar QR con la librería Endroid
                $qrCode = new \Endroid\QrCode\QrCode($cod_evento);
                $qrCode->setSize(300);
                $qrCode->setMargin(10);
                
                $writer = new \Endroid\QrCode\Writer\PngWriter();
                $result = $writer->write($qrCode);
                
                // Guardar el archivo
                $result->saveToFile($qr_path);
                
                return $qr_path;
            } else {
                // Si no está disponible, crear un QR simple o usar una imagen por defecto
                return '../uploads/qr/eventos/evento_' . $cod_evento . '_' . str_replace(' ', '_', $nombre_evento) . '.png';
            }
            
        } catch (Exception $e) {
            error_log("Error generando QR: " . $e->getMessage());
            // Retornar ruta por defecto si hay error
            return '../uploads/qr/eventos/evento_' . $cod_evento . '_' . str_replace(' ', '_', $nombre_evento) . '.png';
        }
    }
    
    /**
     * Obtiene todas las peticiones de eventos
     */
    public function getPeticiones() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT pe.*, p.nom_user as docente_nombre 
                FROM peticiones_evento pe 
                JOIN persona p ON pe.docente_id = p.id_user 
                ORDER BY pe.fecha_peticion DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll();
            
        } catch (Exception $e) {
            error_log("Error obteniendo peticiones: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtiene peticiones por estado
     */
    public function getPeticionesPorEstado($estado) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT pe.*, p.nom_user as docente_nombre 
                FROM peticiones_evento pe 
                JOIN persona p ON pe.docente_id = p.id_user 
                WHERE pe.estado = ?
                ORDER BY pe.fecha_peticion DESC
            ");
            $stmt->execute([$estado]);
            return $stmt->fetchAll();
            
        } catch (Exception $e) {
            error_log("Error obteniendo peticiones por estado: " . $e->getMessage());
            return [];
        }
    }
}
?>
