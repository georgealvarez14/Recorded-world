<?php
/**
 * Controlador Principal del Sistema QR
 * Organiza todas las funcionalidades de códigos QR
 * Versión: 3.0 - Completamente Organizado
 */

require_once __DIR__ . '/QRController.php';

class QRSystemController {
    private $pdo;
    private $qrController;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->qrController = new QRController($pdo);
    }
    
    /**
     * Dashboard principal del sistema QR
     */
    public function dashboard() {
        $stats = $this->qrController->obtenerEstadisticas();
        $recentQR = $this->obtenerQRRecientes();
        $grados = $this->obtenerGrados();
        
        return [
            'stats' => $stats,
            'recentQR' => $recentQR,
            'grados' => $grados
        ];
    }
    
    /**
     * Generación masiva organizada con opciones
     */
    public function generarMasivo($tipo, $parametro, $opcion = 'todos') {
        switch ($tipo) {
            case 'grado':
                return $this->qrController->generarQRMasivoPorGrado($parametro, $opcion);
            case 'tipo_persona':
                return $this->qrController->generarQRMasivoPorTipo($parametro, $opcion);
            case 'todos_estudiantes':
                return $this->generarTodosEstudiantes($opcion);
            case 'todos_acudientes':
                return $this->generarTodosAcudientes($opcion);
            case 'todos_eventos':
                return $this->generarTodosEventos($opcion);
            default:
                return ['success' => false, 'message' => 'Tipo de generación no válido'];
        }
    }
    
    /**
     * Obtener estadísticas previas a la generación masiva
     */
    public function obtenerEstadisticasMasivas($tipo, $parametro) {
        switch ($tipo) {
            case 'grado':
                return $this->qrController->obtenerEstadisticasGrado($parametro);
            case 'tipo_persona':
                return $this->qrController->obtenerEstadisticasTipo($parametro);
            default:
                return ['total' => 0, 'con_qr' => 0, 'sin_qr' => 0];
        }
    }
    
    /**
     * Gestión de QR individual
     */
    public function gestionarQR($accion, $tipo, $id) {
        switch ($accion) {
            case 'generar':
                if ($tipo === 'persona') {
                    return $this->qrController->generarQRPersona($id);
                } elseif ($tipo === 'evento') {
                    return $this->qrController->generarQREvento($id);
                }
                break;
            case 'eliminar':
                return $this->eliminarQR($tipo, $id);
            case 'ver':
                return $this->verQR($tipo, $id);
            default:
                return ['success' => false, 'message' => 'Acción no válida'];
        }
    }
    
    /**
     * Obtener QR recientes
     */
    private function obtenerQRRecientes() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 'persona' as tipo, 
                       p.nom_user as nombre_user, 
                       '' as apellido_user,
                       p.codigo_qr, 
                       p.fecha_creacion as fecha_generacion
                FROM persona p
                WHERE p.codigo_qr IS NOT NULL AND p.codigo_qr != ''
                ORDER BY p.fecha_creacion DESC
                LIMIT 5
            ");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Obtener grados disponibles
     */
    public function obtenerGrados() {
        try {
            $stmt = $this->pdo->query("SELECT * FROM grado ORDER BY descripcion");
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Generar QR para todos los estudiantes
     */
    private function generarTodosEstudiantes() {
        try {
            $stmt = $this->pdo->query("SELECT id_user FROM persona WHERE tipo_persona = 'EST'");
            $estudiantes = $stmt->fetchAll();
            
            $resultados = [];
            $exitosos = 0;
            $errores = 0;
            
            foreach ($estudiantes as $estudiante) {
                $resultado = $this->qrController->generarQRPersona($estudiante['id_user']);
                if ($resultado['success']) {
                    $exitosos++;
                } else {
                    $errores++;
                }
                $resultados[] = $resultado;
            }
            
            return [
                'success' => true,
                'message' => "Generación completada: {$exitosos} exitosos, {$errores} errores",
                'total' => count($estudiantes),
                'exitosos' => $exitosos,
                'errores' => $errores
            ];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Generar QR para todos los acudientes
     */
    private function generarTodosAcudientes() {
        try {
            $stmt = $this->pdo->query("SELECT id_user FROM persona WHERE tipo_persona = 'ACU'");
            $acudientes = $stmt->fetchAll();
            
            $resultados = [];
            $exitosos = 0;
            $errores = 0;
            
            foreach ($acudientes as $acudiente) {
                $resultado = $this->qrController->generarQRPersona($acudiente['id_user']);
                if ($resultado['success']) {
                    $exitosos++;
                } else {
                    $errores++;
                }
                $resultados[] = $resultado;
            }
            
            return [
                'success' => true,
                'message' => "Generación masiva de acudientes completada: {$exitosos} exitosos, {$errores} errores",
                'total' => count($acudientes),
                'exitosos' => $exitosos,
                'errores' => $errores
            ];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Generar QR para todos los eventos
     */
    private function generarTodosEventos() {
        try {
            $stmt = $this->pdo->query("SELECT cod_evento FROM evento");
            $eventos = $stmt->fetchAll();
            
            $resultados = [];
            $exitosos = 0;
            $errores = 0;
            
            foreach ($eventos as $evento) {
                $resultado = $this->qrController->generarQREvento($evento['cod_evento']);
                if ($resultado['success']) {
                    $exitosos++;
                } else {
                    $errores++;
                }
                $resultados[] = $resultado;
            }
            
            return [
                'success' => true,
                'message' => "Generación masiva de eventos completada: {$exitosos} exitosos, {$errores} errores",
                'total' => count($eventos),
                'exitosos' => $exitosos,
                'errores' => $errores
            ];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Eliminar QR específico
     */
    private function eliminarQR($tipo, $id) {
        try {
            if ($tipo === 'persona') {
                $stmt = $this->pdo->prepare("SELECT codigo_qr FROM persona WHERE id_user = ?");
                $stmt->execute([$id]);
                $persona = $stmt->fetch();
                
                if ($persona && $persona['codigo_qr']) {
                    // El codigo_qr ya contiene la ruta completa desde uploads/
                    $rutaCompleta = __DIR__ . '/../../' . $persona['codigo_qr'];
                    if (file_exists($rutaCompleta)) {
                        unlink($rutaCompleta);
                    }
                    
                    $stmt = $this->pdo->prepare("UPDATE persona SET codigo_qr = NULL WHERE id_user = ?");
                    $stmt->execute([$id]);
                    
                    return ['success' => true, 'message' => 'QR eliminado exitosamente'];
                }
            } elseif ($tipo === 'evento') {
                $stmt = $this->pdo->prepare("SELECT qr FROM evento WHERE cod_evento = ?");
                $stmt->execute([$id]);
                $evento = $stmt->fetch();
                
                if ($evento && $evento['qr']) {
                    // El qr ya contiene la ruta completa desde uploads/
                    $rutaCompleta = __DIR__ . '/../../' . $evento['qr'];
                    if (file_exists($rutaCompleta)) {
                        unlink($rutaCompleta);
                    }
                    
                    $stmt = $this->pdo->prepare("UPDATE evento SET qr = NULL WHERE cod_evento = ?");
                    $stmt->execute([$id]);
                    
                    return ['success' => true, 'message' => 'QR eliminado exitosamente'];
                }
            }
            
            return ['success' => false, 'message' => 'QR no encontrado'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Ver información de QR
     */
    private function verQR($tipo, $id) {
        try {
            if ($tipo === 'persona') {
                $stmt = $this->pdo->prepare("
                    SELECT p.*, g.descripcion as nombre_grado, c.descripcion as ciudad_nombre
                    FROM persona p
                    LEFT JOIN grado g ON p.cod_grado = g.cod_grado
                    LEFT JOIN ciudad c ON p.ciudad = c.cod_ciudad
                    WHERE p.id_user = ?
                ");
                $stmt->execute([$id]);
                return $stmt->fetch();
            } elseif ($tipo === 'evento') {
                $stmt = $this->pdo->prepare("
                    SELECT e.*, m.descripcion as nombre_materia
                    FROM evento e
                    LEFT JOIN materias m ON e.materia = m.cod_categoria
                    WHERE e.cod_evento = ?
                ");
                $stmt->execute([$id]);
                return $stmt->fetch();
            }
            
            return null;
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * Obtener lista de QR por tipo
     */
    public function obtenerListaQR($tipo, $filtro = null) {
        try {
            if ($tipo === 'personas') {
                $sql = "
                    SELECT 
                        p.id_user,
                        p.nom_user as nombre_user,
                        '' as apellido_user,
                        p.correo_user,
                        p.telef_user as telefono_user,
                        p.tipo_persona,
                        REPLACE(p.codigo_qr, 'uploads/qr/personas/', '') as ruta_qr,
                        p.fecha_creacion as fecha_generacion,
                        g.descripcion as nombre_grado
                    FROM persona p
                    LEFT JOIN grado g ON p.cod_grado = g.cod_grado
                    WHERE p.codigo_qr IS NOT NULL AND p.codigo_qr != ''
                ";
                
                if ($filtro) {
                    $sql .= " AND p.tipo_persona = ?";
                    $stmt = $this->pdo->prepare($sql);
                    $stmt->execute([$filtro]);
                } else {
                    $stmt = $this->pdo->prepare($sql);
                    $stmt->execute();
                }
                
                return $stmt->fetchAll();
            } elseif ($tipo === 'eventos') {
                $stmt = $this->pdo->prepare("
                    SELECT e.*, m.descripcion as nombre_materia
                    FROM evento e
                    LEFT JOIN materias m ON e.materia = m.cod_categoria
                    WHERE e.qr IS NOT NULL AND e.qr != ''
                ");
                $stmt->execute();
                return $stmt->fetchAll();
            }
            
            return [];
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Limpiar QR eliminados
     */
    public function limpiarQREliminados() {
        try {
            // Limpiar registros de QR eliminados (establecer a NULL)
            $stmt = $this->pdo->prepare("UPDATE persona SET codigo_qr = NULL WHERE codigo_qr = ''");
            $stmt->execute();
            
            $stmt = $this->pdo->prepare("UPDATE evento SET qr = NULL WHERE qr = ''");
            $stmt->execute();
            
            return ['success' => true, 'message' => 'QR eliminados limpiados exitosamente'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
}
?>
