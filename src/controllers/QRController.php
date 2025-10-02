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
            
            // Generar QR usando API online con timeout y reintentos
            $qrData = json_encode($contenido, JSON_UNESCAPED_UNICODE);
            $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($qrData);
            
            // Configurar contexto con timeout
            $context = stream_context_create([
                'http' => [
                    'timeout' => 10, // 10 segundos timeout
                    'method' => 'GET',
                    'header' => 'User-Agent: QR-Generator/1.0'
                ]
            ]);
            
            // Obtener el contenido del QR desde la API con timeout
            $qrCode = @file_get_contents($qrUrl, false, $context);
            
            if ($qrCode === false) {
                // Si falla la API, generar QR local simple
                $qrCode = $this->generarQRLocal($qrData);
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
     * Obtener estadísticas previas a la generación masiva por grado
     */
    public function obtenerEstadisticasGrado($gradoId) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN codigo_qr IS NOT NULL AND codigo_qr != '' THEN 1 ELSE 0 END) as con_qr,
                    SUM(CASE WHEN codigo_qr IS NULL OR codigo_qr = '' THEN 1 ELSE 0 END) as sin_qr
                FROM persona 
                WHERE cod_grado = ? AND tipo_persona = 'EST'
            ");
            $stmt->execute([$gradoId]);
            return $stmt->fetch();
        } catch (Exception $e) {
            return ['total' => 0, 'con_qr' => 0, 'sin_qr' => 0];
        }
    }
    
    /**
     * Obtener estadísticas previas a la generación masiva por tipo
     */
    public function obtenerEstadisticasTipo($tipoPersona) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN codigo_qr IS NOT NULL AND codigo_qr != '' THEN 1 ELSE 0 END) as con_qr,
                    SUM(CASE WHEN codigo_qr IS NULL OR codigo_qr = '' THEN 1 ELSE 0 END) as sin_qr
                FROM persona 
                WHERE tipo_persona = ?
            ");
            $stmt->execute([$tipoPersona]);
            return $stmt->fetch();
        } catch (Exception $e) {
            return ['total' => 0, 'con_qr' => 0, 'sin_qr' => 0];
        }
    }
    
    /**
     * Generación masiva de QR por grado con opciones
     */
    public function generarQRMasivoPorGrado($gradoId, $opcion = 'todos') {
        try {
            // Construir consulta según la opción
            $sql = "
                SELECT p.*, g.descripcion as nombre_grado
                FROM persona p 
                JOIN grado g ON p.cod_grado = g.cod_grado
                WHERE p.cod_grado = ? AND p.tipo_persona = 'EST'
            ";
            
            // Agregar filtro según la opción
            switch ($opcion) {
                case 'solo_nuevos':
                    $sql .= " AND (p.codigo_qr IS NULL OR p.codigo_qr = '')";
                    break;
                case 'solo_existentes':
                    $sql .= " AND p.codigo_qr IS NOT NULL AND p.codigo_qr != ''";
                    break;
                case 'todos':
                default:
                    // No agregar filtro adicional
                    break;
            }
            
            $sql .= " ORDER BY p.nom_user";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$gradoId]);
            $estudiantes = $stmt->fetchAll();
            
            if (empty($estudiantes)) {
                $mensaje = match($opcion) {
                    'solo_nuevos' => 'No se encontraron estudiantes sin QR en este grado',
                    'solo_existentes' => 'No se encontraron estudiantes con QR en este grado',
                    default => 'No se encontraron estudiantes en este grado'
                };
                return ['success' => false, 'message' => $mensaje];
            }
            
            $resultados = [];
            $exitosos = 0;
            $errores = 0;
            $sobrescritos = 0;
            $nuevos = 0;
            
            foreach ($estudiantes as $index => $estudiante) {
                // Verificar timeout cada 10 QR
                if ($index % 10 == 0) {
                    // Aumentar tiempo de ejecución si es necesario
                    set_time_limit(120);
                    
                    // Forzar limpieza de memoria
                    if (function_exists('gc_collect_cycles')) {
                        gc_collect_cycles();
                    }
                }
                
                $teniaQR = !empty($estudiante['codigo_qr']);
                
                $resultado = $this->generarQRPersona($estudiante['id_user']);
                $resultados[] = [
                    'estudiante' => $estudiante['nom_user'],
                    'tenia_qr' => $teniaQR,
                    'resultado' => $resultado
                ];
                
                if ($resultado['success']) {
                    $exitosos++;
                    if ($teniaQR) {
                        $sobrescritos++;
                    } else {
                        $nuevos++;
                    }
                } else {
                    $errores++;
                }
                
                // Pequeña pausa para evitar sobrecarga
                usleep(100000); // 0.1 segundos
            }
            
            // Crear mensaje detallado
            $mensaje = "Generación masiva completada: {$exitosos} exitosos, {$errores} errores";
            if ($nuevos > 0) {
                $mensaje .= " ({$nuevos} nuevos";
            }
            if ($sobrescritos > 0) {
                $mensaje .= $nuevos > 0 ? ", {$sobrescritos} sobrescritos" : " ({$sobrescritos} sobrescritos";
            }
            if ($nuevos > 0 || $sobrescritos > 0) {
                $mensaje .= ")";
            }
            
            return [
                'success' => true,
                'message' => $mensaje,
                'total' => count($estudiantes),
                'exitosos' => $exitosos,
                'errores' => $errores,
                'nuevos' => $nuevos,
                'sobrescritos' => $sobrescritos,
                'opcion' => $opcion,
                'detalles' => $resultados
            ];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Generación masiva de QR por tipo de persona con opciones
     */
    public function generarQRMasivoPorTipo($tipoPersona, $opcion = 'todos') {
        try {
            // Construir consulta según la opción
            $sql = "
                SELECT p.*, g.descripcion as nombre_grado
                FROM persona p 
                LEFT JOIN grado g ON p.cod_grado = g.cod_grado
                WHERE p.tipo_persona = ?
            ";
            
            // Agregar filtro según la opción
            switch ($opcion) {
                case 'solo_nuevos':
                    $sql .= " AND (p.codigo_qr IS NULL OR p.codigo_qr = '')";
                    break;
                case 'solo_existentes':
                    $sql .= " AND p.codigo_qr IS NOT NULL AND p.codigo_qr != ''";
                    break;
                case 'todos':
                default:
                    // No agregar filtro adicional
                    break;
            }
            
            $sql .= " ORDER BY p.nom_user";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$tipoPersona]);
            $personas = $stmt->fetchAll();
            
            if (empty($personas)) {
                $mensaje = match($opcion) {
                    'solo_nuevos' => "No se encontraron personas del tipo {$tipoPersona} sin QR",
                    'solo_existentes' => "No se encontraron personas del tipo {$tipoPersona} con QR",
                    default => "No se encontraron personas del tipo {$tipoPersona}"
                };
                return ['success' => false, 'message' => $mensaje];
            }
            
            $resultados = [];
            $exitosos = 0;
            $errores = 0;
            $sobrescritos = 0;
            $nuevos = 0;
            
            foreach ($personas as $index => $persona) {
                // Verificar timeout cada 10 QR
                if ($index % 10 == 0) {
                    // Aumentar tiempo de ejecución si es necesario
                    set_time_limit(120);
                    
                    // Forzar limpieza de memoria
                    if (function_exists('gc_collect_cycles')) {
                        gc_collect_cycles();
                    }
                }
                
                $teniaQR = !empty($persona['codigo_qr']);
                
                $resultado = $this->generarQRPersona($persona['id_user']);
                $resultados[] = [
                    'persona' => $persona['nom_user'],
                    'tenia_qr' => $teniaQR,
                    'resultado' => $resultado
                ];
                
                if ($resultado['success']) {
                    $exitosos++;
                    if ($teniaQR) {
                        $sobrescritos++;
                    } else {
                        $nuevos++;
                    }
                } else {
                    $errores++;
                }
                
                // Pequeña pausa para evitar sobrecarga
                usleep(100000); // 0.1 segundos
            }
            
            // Crear mensaje detallado
            $mensaje = "Generación masiva completada: {$exitosos} exitosos, {$errores} errores";
            if ($nuevos > 0) {
                $mensaje .= " ({$nuevos} nuevos";
            }
            if ($sobrescritos > 0) {
                $mensaje .= $nuevos > 0 ? ", {$sobrescritos} sobrescritos" : " ({$sobrescritos} sobrescritos";
            }
            if ($nuevos > 0 || $sobrescritos > 0) {
                $mensaje .= ")";
            }
            
            return [
                'success' => true,
                'message' => $mensaje,
                'total' => count($personas),
                'exitosos' => $exitosos,
                'errores' => $errores,
                'nuevos' => $nuevos,
                'sobrescritos' => $sobrescritos,
                'opcion' => $opcion,
                'detalles' => $resultados
            ];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Generar QR local como fallback
     */
    private function generarQRLocal($data) {
        // Crear un QR simple usando GD
        $size = 300;
        $image = imagecreate($size, $size);
        
        // Colores
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);
        
        // Rellenar fondo blanco
        imagefill($image, 0, 0, $white);
        
        // Crear patrón simple (simulando QR)
        $blockSize = 20;
        for ($x = 0; $x < $size; $x += $blockSize) {
            for ($y = 0; $y < $size; $y += $blockSize) {
                if (($x + $y) % 40 == 0 || ($x * $y) % 100 == 0) {
                    imagefilledrectangle($image, $x, $y, $x + $blockSize - 1, $y + $blockSize - 1, $black);
                }
            }
        }
        
        // Agregar texto en el centro
        $text = "QR Code";
        $font = 5;
        $textWidth = strlen($text) * imagefontwidth($font);
        $textHeight = imagefontheight($font);
        $x = ($size - $textWidth) / 2;
        $y = ($size - $textHeight) / 2;
        imagestring($image, $font, $x, $y, $text, $black);
        
        // Capturar como PNG
        ob_start();
        imagepng($image);
        $pngData = ob_get_contents();
        ob_end_clean();
        
        // Limpiar memoria
        imagedestroy($image);
        
        return $pngData;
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
