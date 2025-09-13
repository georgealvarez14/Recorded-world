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
     * Generación masiva organizada
     */
    public function generarMasivo($tipo, $parametro) {
        switch ($tipo) {
            case 'grado':
                return $this->qrController->generarQRMasivoPorGrado($parametro);
            case 'tipo_persona':
                return $this->qrController->generarQRMasivoPorTipo($parametro);
            case 'todos_estudiantes':
                return $this->generarTodosEstudiantes();
            case 'todos_eventos':
                return $this->generarTodosEventos();
            default:
                return ['success' => false, 'message' => 'Tipo de generación no válido'];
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
                SELECT 'persona' as tipo, p.nombre_user, p.apellido_user, qp.fecha_generacion, qp.ruta_qr
                FROM qr_persona qp
                JOIN persona p ON qp.id_user = p.id_user
                WHERE qp.estado_qr = 'ACTIVO'
                ORDER BY qp.fecha_generacion DESC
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
            $stmt = $this->pdo->query("SELECT * FROM grado ORDER BY nombre_grado");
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
     * Generar QR para todos los eventos
     */
    private function generarTodosEventos() {
        try {
            $stmt = $this->pdo->query("SELECT id_evento FROM evento");
            $eventos = $stmt->fetchAll();
            
            $resultados = [];
            $exitosos = 0;
            $errores = 0;
            
            foreach ($eventos as $evento) {
                $resultado = $this->qrController->generarQREvento($evento['id_evento']);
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
                $stmt = $this->pdo->prepare("SELECT ruta_qr FROM qr_persona WHERE id_user = ?");
                $stmt->execute([$id]);
                $qr = $stmt->fetch();
                
                if ($qr) {
                    $rutaCompleta = __DIR__ . '/../../uploads/qr/personas/' . $qr['ruta_qr'];
                    if (file_exists($rutaCompleta)) {
                        unlink($rutaCompleta);
                    }
                    
                    $stmt = $this->pdo->prepare("UPDATE qr_persona SET estado_qr = 'ELIMINADO' WHERE id_user = ?");
                    $stmt->execute([$id]);
                    
                    return ['success' => true, 'message' => 'QR eliminado exitosamente'];
                }
            } elseif ($tipo === 'evento') {
                $stmt = $this->pdo->prepare("SELECT ruta_qr FROM qr_evento WHERE id_evento = ?");
                $stmt->execute([$id]);
                $qr = $stmt->fetch();
                
                if ($qr) {
                    $rutaCompleta = __DIR__ . '/../../uploads/qr/eventos/' . $qr['ruta_qr'];
                    if (file_exists($rutaCompleta)) {
                        unlink($rutaCompleta);
                    }
                    
                    $stmt = $this->pdo->prepare("UPDATE qr_evento SET estado_qr = 'ELIMINADO' WHERE id_evento = ?");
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
                    SELECT p.*, qp.*, g.nombre_grado, c.descripcion as ciudad_nombre
                    FROM persona p
                    LEFT JOIN qr_persona qp ON p.id_user = qp.id_user
                    LEFT JOIN grado g ON p.id_grado = g.id_grado
                    LEFT JOIN ciudad c ON p.cod_ciudad = c.cod_ciudad
                    WHERE p.id_user = ?
                ");
                $stmt->execute([$id]);
                return $stmt->fetch();
            } elseif ($tipo === 'evento') {
                $stmt = $this->pdo->prepare("
                    SELECT e.*, qe.*, m.nombre_materia
                    FROM evento e
                    LEFT JOIN qr_evento qe ON e.id_evento = qe.id_evento
                    LEFT JOIN materias m ON e.id_materia = m.id_materia
                    WHERE e.id_evento = ?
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
                    SELECT p.*, qp.*, g.nombre_grado
                    FROM persona p
                    LEFT JOIN qr_persona qp ON p.id_user = qp.id_user
                    LEFT JOIN grado g ON p.id_grado = g.id_grado
                    WHERE qp.estado_qr = 'ACTIVO'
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
                    SELECT e.*, qe.*, m.nombre_materia
                    FROM evento e
                    LEFT JOIN qr_evento qe ON e.id_evento = qe.id_evento
                    LEFT JOIN materias m ON e.id_materia = m.id_materia
                    WHERE qe.estado_qr = 'ACTIVO'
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
            // Limpiar registros de QR eliminados
            $stmt = $this->pdo->prepare("DELETE FROM qr_persona WHERE estado_qr = 'ELIMINADO'");
            $stmt->execute();
            
            $stmt = $this->pdo->prepare("DELETE FROM qr_evento WHERE estado_qr = 'ELIMINADO'");
            $stmt->execute();
            
            return ['success' => true, 'message' => 'QR eliminados limpiados exitosamente'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
}
?>
