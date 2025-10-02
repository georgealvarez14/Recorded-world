<?php
/**
 * Controlador QR Moderno
 * Sistema de generación de códigos QR usando SimpleSoftwareIO/simple-qrcode
 * Versión: 2.0 - Completamente rediseñado
 */

// Incluir la implementación personalizada de QR
require_once __DIR__ . '/../../vendor/simplesoftwareio/simple-qrcode/QrCode.php';

class QRController {
    private $pdo;
    private $uploadPath;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->uploadPath = __DIR__ . '/../../uploads/qr/';
        $this->crearDirectorios();
    }
    
    /**
     * Crear directorios necesarios para QR
     */
    private function crearDirectorios() {
        $directorios = [
            $this->uploadPath,
            $this->uploadPath . 'personas/',
            $this->uploadPath . 'eventos/',
            $this->uploadPath . 'estudiantes/',
            $this->uploadPath . 'docentes/',
            $this->uploadPath . 'acudientes/',
            $this->uploadPath . 'admin/'
        ];
        
        foreach ($directorios as $dir) {
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
        }
    }
    
    /**
     * Generar QR para una persona específica
     */
    public function generarQRPersona($personaId) {
        try {
            // Obtener datos de la persona
            $stmt = $this->pdo->prepare("
                SELECT p.*, g.descripcion as nombre_grado, c.descripcion as ciudad_nombre
                FROM persona p 
                LEFT JOIN grado g ON p.cod_grado = g.cod_grado
                LEFT JOIN ciudad c ON p.ciudad = c.cod_ciudad
                WHERE p.id_user = ?
            ");
            $stmt->execute([$personaId]);
            $persona = $stmt->fetch();
            
            if (!$persona) {
                return ['success' => false, 'message' => 'Persona no encontrada'];
            }
            
            // Crear contenido JSON para el QR
            $contenido = [
                'tipo' => 'PERSONA',
                'id' => $persona['id_user'],
                'nombre' => $persona['nom_user'],
                'tipo_persona' => $persona['tipo_persona'],
                'email' => $persona['correo_user'],
                'telefono' => $persona['telef_user'],
                'grado' => $persona['nombre_grado'] ?? 'N/A',
                'grupo' => $persona['grupo'] ?? 'N/A',
                'ciudad' => $persona['ciudad_nombre'] ?? 'N/A',
                'fecha_generacion' => date('Y-m-d H:i:s')
            ];
            
            // Generar nombre del archivo
            $nombreArchivo = $this->generarNombreArchivo($persona, 'persona');
            $rutaCompleta = $this->uploadPath . 'personas/' . $nombreArchivo;
            
            // Generar QR usando SimpleSoftwareIO
            // Generar QR usando API online como fallback
            $qrData = json_encode($contenido, JSON_UNESCAPED_UNICODE);
            $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($qrData);
            
            // Obtener el contenido del QR desde la API
            $qrCode = file_get_contents($qrUrl);
            
            if ($qrCode === false) {
                throw new Exception("Error al generar QR desde API");
            }
            
            // Guardar archivo
            file_put_contents($rutaCompleta, $qrCode);
            
            // Actualizar base de datos
            $this->actualizarQRPersona($personaId, $nombreArchivo);
            
            return [
                'success' => true,
                'message' => 'QR generado exitosamente',
                'archivo' => $nombreArchivo,
                'ruta' => $rutaCompleta,
                'tamaño' => filesize($rutaCompleta)
            ];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Generar QR para un evento específico
     */
    public function generarQREvento($eventoId) {
        try {
            // Obtener datos del evento
            $stmt = $this->pdo->prepare("
                SELECT e.*, m.descripcion as nombre_materia
                FROM evento e 
                LEFT JOIN materias m ON e.materia = m.cod_categoria
                WHERE e.cod_evento = ?
            ");
            $stmt->execute([$eventoId]);
            $evento = $stmt->fetch();
            
            if (!$evento) {
                return ['success' => false, 'message' => 'Evento no encontrado'];
            }
            
            // Crear contenido JSON para el QR
            $contenido = [
                'tipo' => 'EVENTO',
                'codigo' => $evento['cod_evento'],
                'nombre' => $evento['nom_evento'],
                'descripcion' => $evento['descripcion'],
                'fecha' => $evento['fecha_inicio'],
                'hora' => $evento['hora'],
                'ubicacion' => $evento['ubicacion'],
                'materia' => $evento['nombre_materia'] ?? 'General',
                'aforo' => $evento['aforo_max'],
                'duracion' => $evento['duracion'],
                'fecha_generacion' => date('Y-m-d H:i:s')
            ];
            
            // Generar nombre del archivo
            $nombreArchivo = $this->generarNombreArchivo($evento, 'evento');
            $rutaCompleta = $this->uploadPath . 'eventos/' . $nombreArchivo;
            
            // Generar QR usando SimpleSoftwareIO
            // Generar QR usando API online como fallback
            $qrData = json_encode($contenido, JSON_UNESCAPED_UNICODE);
            $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($qrData);
            
            // Obtener el contenido del QR desde la API
            $qrCode = file_get_contents($qrUrl);
            
            if ($qrCode === false) {
                throw new Exception("Error al generar QR desde API");
            }
            
            // Guardar archivo
            file_put_contents($rutaCompleta, $qrCode);
            
            // Actualizar base de datos
            $this->actualizarQREvento($eventoId, $nombreArchivo);
            
            return [
                'success' => true,
                'message' => 'QR generado exitosamente',
                'archivo' => $nombreArchivo,
                'ruta' => $rutaCompleta,
                'tamaño' => filesize($rutaCompleta)
            ];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Generación masiva de QR por grado
     */
    public function generarQRMasivoPorGrado($gradoId) {
        try {
            // Obtener estudiantes del grado
            $stmt = $this->pdo->prepare("
                SELECT p.*, g.descripcion as nombre_grado
                FROM persona p 
                JOIN grado g ON p.cod_grado = g.cod_grado
                WHERE p.cod_grado = ? AND p.tipo_persona = 'EST'
                ORDER BY p.nom_user
            ");
            $stmt->execute([$gradoId]);
            $estudiantes = $stmt->fetchAll();
            
            if (empty($estudiantes)) {
                return ['success' => false, 'message' => 'No se encontraron estudiantes en este grado'];
            }
            
            $resultados = [];
            $exitosos = 0;
            $errores = 0;
            
            foreach ($estudiantes as $estudiante) {
                $resultado = $this->generarQRPersona($estudiante['id_user']);
                $resultados[] = [
                    'estudiante' => $estudiante['nom_user'],
                    'resultado' => $resultado
                ];
                
                if ($resultado['success']) {
                    $exitosos++;
                } else {
                    $errores++;
                }
            }
            
            return [
                'success' => true,
                'message' => "Generación masiva completada: {$exitosos} exitosos, {$errores} errores",
                'total' => count($estudiantes),
                'exitosos' => $exitosos,
                'errores' => $errores,
                'detalles' => $resultados
            ];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Generación masiva de QR por tipo de persona
     */
    public function generarQRMasivoPorTipo($tipoPersona) {
        try {
            // Obtener personas del tipo especificado
            $stmt = $this->pdo->prepare("
                SELECT p.*, g.descripcion as nombre_grado
                FROM persona p 
                LEFT JOIN grado g ON p.cod_grado = g.cod_grado
                WHERE p.tipo_persona = ?
                ORDER BY p.nom_user
            ");
            $stmt->execute([$tipoPersona]);
            $personas = $stmt->fetchAll();
            
            if (empty($personas)) {
                return ['success' => false, 'message' => "No se encontraron personas del tipo {$tipoPersona}"];
            }
            
            $resultados = [];
            $exitosos = 0;
            $errores = 0;
            
            foreach ($personas as $persona) {
                $resultado = $this->generarQRPersona($persona['id_user']);
                $resultados[] = [
                    'persona' => $persona['nom_user'],
                    'resultado' => $resultado
                ];
                
                if ($resultado['success']) {
                    $exitosos++;
                } else {
                    $errores++;
                }
            }
            
            return [
                'success' => true,
                'message' => "Generación masiva completada: {$exitosos} exitosos, {$errores} errores",
                'total' => count($personas),
                'exitosos' => $exitosos,
                'errores' => $errores,
                'detalles' => $resultados
            ];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Generar nombre de archivo único
     */
    private function generarNombreArchivo($datos, $tipo) {
        $timestamp = date('Ymd_His');
        
        if ($tipo === 'persona') {
            $nombre = $this->limpiarNombre($datos['nom_user']);
            return "persona_{$datos['id_user']}_{$nombre}_{$timestamp}.png";
        } else {
            $nombre = $this->limpiarNombre($datos['nom_evento']);
            return "evento_{$datos['cod_evento']}_{$nombre}_{$timestamp}.png";
        }
    }
    
    /**
     * Limpiar nombre para archivo
     */
    private function limpiarNombre($nombre) {
        $nombre = str_replace([' ', 'á', 'é', 'í', 'ó', 'ú', 'ñ'], ['_', 'a', 'e', 'i', 'o', 'u', 'n'], $nombre);
        return preg_replace('/[^a-zA-Z0-9_]/', '', $nombre);
    }
    
    /**
     * Actualizar registro de QR en base de datos para persona
     */
    private function actualizarQRPersona($personaId, $nombreArchivo) {
        try {
            // Construir ruta relativa para la web
            $rutaRelativa = 'uploads/qr/personas/' . $nombreArchivo;
            
            // Actualizar directamente en la tabla persona
            $stmt = $this->pdo->prepare("
                UPDATE persona 
                SET codigo_qr = ?
                WHERE id_user = ?
            ");
            $stmt->execute([$rutaRelativa, $personaId]);
        } catch (Exception $e) {
            error_log("Error actualizando QR persona: " . $e->getMessage());
        }
    }
    
    /**
     * Actualizar registro de QR en base de datos para evento
     */
    private function actualizarQREvento($eventoId, $nombreArchivo) {
        try {
            // Construir ruta relativa para la web
            $rutaRelativa = 'uploads/qr/eventos/' . $nombreArchivo;
            
            // Actualizar directamente en la tabla evento
            $stmt = $this->pdo->prepare("
                UPDATE evento 
                SET qr = ?
                WHERE cod_evento = ?
            ");
            $stmt->execute([$rutaRelativa, $eventoId]);
        } catch (Exception $e) {
            error_log("Error actualizando QR evento: " . $e->getMessage());
        }
    }
    
    /**
     * Obtener lista de QR generados
     */
    public function obtenerQRGenerados($tipo = 'personas') {
        try {
            $directorio = $this->uploadPath . $tipo . '/';
            $archivos = [];
            
            if (is_dir($directorio)) {
                $files = scandir($directorio);
                foreach ($files as $file) {
                    if ($file !== '.' && $file !== '..' && pathinfo($file, PATHINFO_EXTENSION) === 'png') {
                        $rutaCompleta = $directorio . $file;
                        $archivos[] = [
                            'nombre' => $file,
                            'ruta' => $rutaCompleta,
                            'tamaño' => filesize($rutaCompleta),
                            'fecha' => date('Y-m-d H:i:s', filemtime($rutaCompleta))
                        ];
                    }
                }
            }
            
            return $archivos;
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Eliminar QR específico
     */
    public function eliminarQR($tipo, $nombreArchivo) {
        try {
            $rutaCompleta = $this->uploadPath . $tipo . '/' . $nombreArchivo;
            
            if (file_exists($rutaCompleta)) {
                if (unlink($rutaCompleta)) {
                    // Actualizar base de datos
                    if ($tipo === 'personas') {
                        $stmt = $this->pdo->prepare("UPDATE persona SET codigo_qr = NULL WHERE codigo_qr = ?");
                    } else {
                        $stmt = $this->pdo->prepare("UPDATE evento SET qr = NULL WHERE qr = ?");
                    }
                    $stmt->execute([$nombreArchivo]);
                    
                    return ['success' => true, 'message' => 'QR eliminado exitosamente'];
                } else {
                    return ['success' => false, 'message' => 'Error al eliminar archivo'];
                }
            } else {
                return ['success' => false, 'message' => 'Archivo no encontrado'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Obtener estadísticas de QR
     */
    public function obtenerEstadisticas() {
        try {
            $stats = [];
            
            // Contar QR de personas
            $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM persona WHERE codigo_qr IS NOT NULL AND codigo_qr != ''");
            $stmt->execute();
            $stats['personas'] = $stmt->fetch()['total'];
            
            // Contar QR de eventos
            $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM evento WHERE qr IS NOT NULL AND qr != ''");
            $stmt->execute();
            $stats['eventos'] = $stmt->fetch()['total'];
            
            // Contar por tipo de persona
            $stmt = $this->pdo->prepare("
                SELECT p.tipo_persona, COUNT(*) as total
                FROM persona p
                WHERE p.codigo_qr IS NOT NULL AND p.codigo_qr != ''
                GROUP BY p.tipo_persona
            ");
            $stmt->execute();
            $stats['por_tipo'] = $stmt->fetchAll();
            
            return $stats;
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
}
?>
