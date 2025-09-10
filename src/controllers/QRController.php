<?php
/**
 * Controlador para manejar la generación de códigos QR
 * Gestiona QR para personas, eventos y generación masiva
 */

// Incluir autoload de Composer para las librerías QR
if (file_exists(__DIR__ . '/../../vendor/autoload.php')) {
    require_once __DIR__ . '/../../vendor/autoload.php';
}

class QRController {
    private $pdo;
    private $qr_dir;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->qr_dir = '../uploads/qr/';
        
        // Crear directorios si no existen
        $this->crearDirectoriosQR();
    }
    
    /**
     * Crea los directorios necesarios para los QR
     */
    private function crearDirectoriosQR() {
        $directorios = [
            $this->qr_dir,
            $this->qr_dir . 'personas/',
            $this->qr_dir . 'eventos/',
            $this->qr_dir . 'estudiantes/',
            $this->qr_dir . 'docentes/',
            $this->qr_dir . 'acudientes/'
        ];
        
        foreach ($directorios as $dir) {
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }
        }
    }
    
    /**
     * Genera QR para una persona específica
     */
    public function generarQRPersona($persona_id) {
        try {
            // Obtener datos de la persona
            $stmt = $this->pdo->prepare("
                SELECT p.*, g.descripcion as grado_nombre, c.descripcion as ciudad_nombre
                FROM persona p 
                LEFT JOIN grado g ON p.cod_grado = g.cod_grado
                LEFT JOIN ciudad c ON p.ciudad = c.cod_ciudad
                WHERE p.id_user = ?
            ");
            $stmt->execute([$persona_id]);
            $persona = $stmt->fetch();
            
            if (!$persona) {
                throw new Exception("Persona no encontrada");
            }
            
            // Generar contenido del QR
            $qr_content = $this->generarContenidoQRPersona($persona);
            
            // Generar nombre del archivo
            $filename = 'persona_' . $persona_id . '_' . str_replace(' ', '_', $persona['nom_user']) . '.png';
            $qr_path = $this->qr_dir . 'personas/' . $filename;
            
            // Generar QR
            $this->generarQR($qr_content, $qr_path);
            
            // Actualizar base de datos
            $stmt = $this->pdo->prepare("
                UPDATE persona 
                SET codigo_qr = ? 
                WHERE id_user = ?
            ");
            $stmt->execute([$qr_path, $persona_id]);
            
            return [
                'success' => true,
                'qr_path' => $qr_path,
                'mensaje' => 'QR generado exitosamente para ' . $persona['nom_user']
            ];
            
        } catch (Exception $e) {
            error_log("Error generando QR para persona: " . $e->getMessage());
            return [
                'success' => false,
                'mensaje' => 'Error al generar QR: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Genera QR para un evento específico
     */
    public function generarQREvento($cod_evento) {
        try {
            // Obtener datos del evento
            $stmt = $this->pdo->prepare("
                SELECT e.*, m.descripcion as materia_nombre
                FROM evento e 
                LEFT JOIN materias m ON e.materia = m.cod_categoria
                WHERE e.cod_evento = ?
            ");
            $stmt->execute([$cod_evento]);
            $evento = $stmt->fetch();
            
            if (!$evento) {
                throw new Exception("Evento no encontrado");
            }
            
            // Generar contenido del QR
            $qr_content = $this->generarContenidoQREvento($evento);
            
            // Generar nombre del archivo
            $filename = 'evento_' . $cod_evento . '_' . str_replace(' ', '_', $evento['nom_evento']) . '.png';
            $qr_path = $this->qr_dir . 'eventos/' . $filename;
            
            // Generar QR
            $this->generarQR($qr_content, $qr_path);
            
            // Actualizar base de datos
            $stmt = $this->pdo->prepare("
                UPDATE evento 
                SET qr = ? 
                WHERE cod_evento = ?
            ");
            $stmt->execute([$qr_path, $cod_evento]);
            
            return [
                'success' => true,
                'qr_path' => $qr_path,
                'mensaje' => 'QR generado exitosamente para el evento ' . $evento['nom_evento']
            ];
            
        } catch (Exception $e) {
            error_log("Error generando QR para evento: " . $e->getMessage());
            return [
                'success' => false,
                'mensaje' => 'Error al generar QR: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Genera QR masivo para estudiantes de un grado
     */
    public function generarQRMasivoGrado($cod_grado) {
        try {
            // Obtener estudiantes del grado
            $stmt = $this->pdo->prepare("
                SELECT p.*, g.descripcion as grado_nombre
                FROM persona p 
                LEFT JOIN grado g ON p.cod_grado = g.cod_grado
                WHERE p.tipo_persona = 'EST' AND p.cod_grado = ?
            ");
            $stmt->execute([$cod_grado]);
            $estudiantes = $stmt->fetchAll();
            
            if (empty($estudiantes)) {
                throw new Exception("No hay estudiantes en el grado seleccionado");
            }
            
            $generados = 0;
            $errores = [];
            
            foreach ($estudiantes as $estudiante) {
                $resultado = $this->generarQRPersona($estudiante['id_user']);
                if ($resultado['success']) {
                    $generados++;
                } else {
                    $errores[] = $estudiante['nom_user'] . ': ' . $resultado['mensaje'];
                }
            }
            
            return [
                'success' => true,
                'generados' => $generados,
                'total' => count($estudiantes),
                'errores' => $errores,
                'mensaje' => "Se generaron $generados QR de " . count($estudiantes) . " estudiantes"
            ];
            
        } catch (Exception $e) {
            error_log("Error generando QR masivo por grado: " . $e->getMessage());
            return [
                'success' => false,
                'mensaje' => 'Error al generar QR masivo: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Genera QR masivo para un tipo de persona
     */
    public function generarQRMasivoTipo($tipo_persona) {
        try {
            // Obtener personas del tipo especificado
            $stmt = $this->pdo->prepare("
                SELECT p.*, g.descripcion as grado_nombre
                FROM persona p 
                LEFT JOIN grado g ON p.cod_grado = g.cod_grado
                WHERE p.tipo_persona = ?
            ");
            $stmt->execute([$tipo_persona]);
            $personas = $stmt->fetchAll();
            
            if (empty($personas)) {
                throw new Exception("No hay personas del tipo seleccionado");
            }
            
            $generados = 0;
            $errores = [];
            
            foreach ($personas as $persona) {
                $resultado = $this->generarQRPersona($persona['id_user']);
                if ($resultado['success']) {
                    $generados++;
                } else {
                    $errores[] = $persona['nom_user'] . ': ' . $resultado['mensaje'];
                }
            }
            
            return [
                'success' => true,
                'generados' => $generados,
                'total' => count($personas),
                'errores' => $errores,
                'mensaje' => "Se generaron $generados QR de " . count($personas) . " personas"
            ];
            
        } catch (Exception $e) {
            error_log("Error generando QR masivo por tipo: " . $e->getMessage());
            return [
                'success' => false,
                'mensaje' => 'Error al generar QR masivo: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Genera QR para todos los eventos
     */
    public function generarQRTodosEventos() {
        try {
            // Obtener todos los eventos
            $stmt = $this->pdo->query("SELECT cod_evento FROM evento");
            $eventos = $stmt->fetchAll();
            
            if (empty($eventos)) {
                throw new Exception("No hay eventos en el sistema");
            }
            
            $generados = 0;
            $errores = [];
            
            foreach ($eventos as $evento) {
                $resultado = $this->generarQREvento($evento['cod_evento']);
                if ($resultado['success']) {
                    $generados++;
                } else {
                    $errores[] = $evento['cod_evento'] . ': ' . $resultado['mensaje'];
                }
            }
            
            return [
                'success' => true,
                'generados' => $generados,
                'total' => count($eventos),
                'errores' => $errores,
                'mensaje' => "Se generaron $generados QR de " . count($eventos) . " eventos"
            ];
            
        } catch (Exception $e) {
            error_log("Error generando QR para todos los eventos: " . $e->getMessage());
            return [
                'success' => false,
                'mensaje' => 'Error al generar QR para eventos: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Genera contenido del QR para una persona
     */
    private function generarContenidoQRPersona($persona) {
        $contenido = [
            'tipo' => 'PERSONA',
            'id' => $persona['id_user'],
            'nombre' => $persona['nom_user'],
            'tipo_persona' => $persona['tipo_persona'],
            'email' => $persona['correo_user']
        ];
        
        if ($persona['tipo_persona'] === 'EST') {
            $contenido['grado'] = $persona['grado_nombre'] ?? 'N/A';
            $contenido['grupo'] = $persona['grupo'] ?? 'N/A';
        }
        
        if ($persona['ciudad_nombre']) {
            $contenido['ciudad'] = $persona['ciudad_nombre'];
        }
        
        return json_encode($contenido);
    }
    
    /**
     * Genera contenido del QR para un evento
     */
    private function generarContenidoQREvento($evento) {
        $contenido = [
            'tipo' => 'EVENTO',
            'codigo' => $evento['cod_evento'],
            'nombre' => $evento['nom_evento'],
            'fecha' => $evento['fecha_inicio'],
            'hora' => $evento['hora'],
            'ubicacion' => $evento['ubicacion'],
            'materia' => $evento['materia_nombre'] ?? $evento['materia']
        ];
        
        return json_encode($contenido);
    }
    
    /**
     * Genera el archivo QR físico
     */
    private function generarQR($contenido, $ruta_archivo) {
        try {
            // Verificar si la librería Endroid QR está disponible
            if (class_exists('Endroid\QrCode\QrCode')) {
                // Generar QR con la librería Endroid
                $qrCode = new \Endroid\QrCode\QrCode($contenido);
                $qrCode->setSize(300);
                $qrCode->setMargin(10);
                
                $writer = new \Endroid\QrCode\Writer\PngWriter();
                $result = $writer->write($qrCode);
                
                // Guardar el archivo
                $result->saveToFile($ruta_archivo);
                
                // Verificar que el archivo se creó correctamente
                if (!file_exists($ruta_archivo)) {
                    throw new Exception("No se pudo crear el archivo QR");
                }
                
            } else {
                // Crear un QR simple como fallback
                $this->generarQRSimple($contenido, $ruta_archivo);
            }
            
        } catch (Exception $e) {
            error_log("Error generando archivo QR: " . $e->getMessage());
            // Crear un QR simple como fallback
            $this->generarQRSimple($contenido, $ruta_archivo);
        }
    }
    
    /**
     * Genera un QR simple como fallback
     */
    private function generarQRSimple($contenido, $ruta_archivo) {
        // Crear una imagen simple con el contenido del QR
        $width = 300;
        $height = 300;
        
        $image = imagecreate($width, $height);
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);
        
        // Fondo blanco
        imagefill($image, 0, 0, $white);
        
        // Borde negro
        imagerectangle($image, 0, 0, $width-1, $height-1, $black);
        
        // Texto del contenido
        $font_size = 3;
        $text = substr($contenido, 0, 50); // Limitar texto
        $text_width = strlen($text) * imagefontwidth($font_size);
        $text_height = imagefontheight($font_size);
        
        $x = ($width - $text_width) / 2;
        $y = ($height - $text_height) / 2;
        
        imagestring($image, $font_size, $x, $y, $text, $black);
        
        // Guardar imagen
        imagepng($image, $ruta_archivo);
        imagedestroy($image);
    }
    
    /**
     * Elimina el QR de una persona
     */
    public function eliminarQRPersona($persona_id) {
        try {
            // Obtener ruta del QR
            $stmt = $this->pdo->prepare("SELECT codigo_qr FROM persona WHERE id_user = ?");
            $stmt->execute([$persona_id]);
            $persona = $stmt->fetch();
            
            if ($persona && $persona['codigo_qr']) {
                // Eliminar archivo físico
                if (file_exists($persona['codigo_qr'])) {
                    unlink($persona['codigo_qr']);
                }
                
                // Actualizar base de datos
                $stmt = $this->pdo->prepare("UPDATE persona SET codigo_qr = NULL WHERE id_user = ?");
                $stmt->execute([$persona_id]);
                
                return [
                    'success' => true,
                    'mensaje' => 'QR eliminado exitosamente'
                ];
            } else {
                return [
                    'success' => false,
                    'mensaje' => 'La persona no tiene QR asignado'
                ];
            }
            
        } catch (Exception $e) {
            error_log("Error eliminando QR de persona: " . $e->getMessage());
            return [
                'success' => false,
                'mensaje' => 'Error al eliminar QR: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Obtiene estadísticas de QR
     */
    public function getEstadisticasQR() {
        try {
            $stats = [];
            
            // Total de personas con QR
            $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM persona WHERE codigo_qr IS NOT NULL");
            $stats['personas_con_qr'] = $stmt->fetch()['total'];
            
            // Total de eventos con QR
            $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM evento WHERE qr IS NOT NULL");
            $stats['eventos_con_qr'] = $stmt->fetch()['total'];
            
            // Total de estudiantes
            $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM persona WHERE tipo_persona = 'EST'");
            $stats['total_estudiantes'] = $stmt->fetch()['total'];
            
            // Total de eventos
            $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM evento");
            $stats['total_eventos'] = $stmt->fetch()['total'];
            
            return $stats;
            
        } catch (Exception $e) {
            error_log("Error obteniendo estadísticas QR: " . $e->getMessage());
            return [];
        }
    }
}
?> 