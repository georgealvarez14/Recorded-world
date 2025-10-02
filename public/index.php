<?php

// Configurar timeout para generación masiva
set_time_limit(300); // 5 minutos
ini_set('memory_limit', '256M');

// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Conectar a la base de datos
try {
    $pdo = new PDO("mysql:host=localhost;dbname=registro;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Función para manejar la subida de fotos
function handlePhotoUpload($file, $persona_id) {
    // Validar archivo
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Error al subir el archivo');
    }
    
    // Validar tipo de archivo
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($file['type'], $allowed_types)) {
        throw new Exception('Solo se permiten archivos JPG, PNG y GIF');
    }
    
    // Validar tamaño (5MB máximo)
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('El archivo excede el tamaño máximo de 5MB');
    }
    
    // Crear directorio de uploads si no existe
    $upload_dir = 'uploads/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    // Generar nombre único para el archivo
    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $file_name = 'persona_' . $persona_id . '_' . uniqid() . '.' . $file_extension;
    $target_file = $upload_dir . $file_name;
    
    // Mover archivo
    if (!move_uploaded_file($file['tmp_name'], $target_file)) {
        throw new Exception('Error al guardar el archivo');
    }
    
    return $target_file;
}

// Obtener la acción desde la URL o POST
$accion = $_GET['accion'] ?? $_POST['accion'] ?? 'inicio';

// ===== SISTEMA DE RUTAS SIMPLIFICADO =====
switch ($accion) {
    
    // === PÁGINA PRINCIPAL ===
    case 'inicio':
        if (isset($_SESSION['usuario_id'])) {
            // Usuario logueado - mostrar dashboard según tipo
            if ($_SESSION['usuario_tipo'] === 'ADM') {
                include '../src/vistas/admin/dashboard.php';
            } elseif ($_SESSION['usuario_tipo'] === 'DOC') {
                include '../src/vistas/docente/dashboard.php';
            } elseif ($_SESSION['usuario_tipo'] === 'ACU') {
                include '../src/vistas/acudiente/dashboard.php';
            } elseif ($_SESSION['usuario_tipo'] === 'EST') {
                include '../src/vistas/estudiante/dashboard.php';
            } else {
                include '../src/vistas/dashboard.php';
            }
        } else {
            // Usuario no logueado - mostrar página principal
            include '../src/vistas/pagina_principal.php';
        }
        break;
    
    // === LOGIN ===
    case 'login':
        include '../src/vistas/login.php';
        break;
    
    case 'procesar_login':
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        $stmt = $pdo->prepare("SELECT * FROM persona WHERE correo_user = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();
        
        if ($usuario && $usuario['contrasena_user'] === $password) {
            $_SESSION['usuario_id'] = $usuario['id_user'];
            $_SESSION['usuario_nombre'] = $usuario['nom_user'];
            $_SESSION['usuario_tipo'] = $usuario['tipo_persona'];
            $_SESSION['usuario_email'] = $usuario['correo_user'];
            
            header('Location: index.php?accion=inicio');
            exit;
        } else {
            $_SESSION['error'] = 'Email o contraseña incorrectos';
            header('Location: index.php?accion=login');
            exit;
        }
        break;
    
    // === LOGOUT ===
    case 'logout':
        session_destroy();
        header('Location: index.php');
        exit;
        break;
    
    // === GESTIÓN DE PERSONAS ===
    case 'personas':
        // Redirigir al sistema administrativo de personas
        header('Location: index.php?accion=crud_personas');
        exit;
        break;
    
    
    // === GESTIÓN DE EVENTOS ===
    case 'eventos':
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/eventos/lista.php';
        break;
    
    case 'crear_evento':
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/eventos/crear.php';
        break;
    
    case 'guardar_evento':
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $nombre = $_POST['nombre'] ?? '';
        $fecha = $_POST['fecha'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        
        $stmt = $pdo->prepare("INSERT INTO eventos (nombre_evento, fecha_evento, descripcion_evento) VALUES (?, ?, ?)");
        $stmt->execute([$nombre, $fecha, $descripcion]);
        
        header('Location: index.php?accion=eventos');
        exit;
        break;
    
    // === SISTEMA QR ORGANIZADO ===
    case 'qr_dashboard':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/qr/dashboard.php';
        break;
    
    case 'qr_generar_masivo':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/qr/generar_masivo.php';
        break;
    
    case 'qr_lista':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/qr/lista.php';
        break;
    
    case 'qr_generar':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/qr/generar_individual.php';
        break;
    
    // Mantener compatibilidad con sistema anterior
    case 'generar_qr':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/generar_qr.php';
        break;
    
    case 'ver_qr':
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/ver_qr.php';
        break;
    
    // Generar QR para persona específica
    case 'generar_qr_persona':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        require_once '../src/controllers/QRController.php';
        $qrController = new QRController($pdo);
        
        $persona_id = $_GET['id'] ?? 0;
        $resultado = $qrController->generarQRPersona($persona_id);
        
        if ($resultado['success']) {
            $_SESSION['mensaje_exito'] = $resultado['mensaje'];
        } else {
            $_SESSION['mensaje_error'] = $resultado['mensaje'];
        }
        
        header('Location: index.php?accion=crud_personas');
        exit;
        break;
    
    // Generar QR para evento específico
    case 'generar_qr_evento':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        require_once '../src/controllers/QRController.php';
        $qrController = new QRController($pdo);
        
        $cod_evento = $_GET['id'] ?? '';
        $resultado = $qrController->generarQREvento($cod_evento);
        
        if ($resultado['success']) {
            $_SESSION['mensaje_exito'] = $resultado['mensaje'];
        } else {
            $_SESSION['mensaje_error'] = $resultado['mensaje'];
        }
        
        header('Location: index.php?accion=crud_eventos');
        exit;
        break;
    
    // Generar QR masivo por grado
    case 'generar_qr_masivo_grado':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        require_once '../src/controllers/QRController.php';
        $qrController = new QRController($pdo);
        
        $gradoId = $_POST['grado_id'] ?? '';
        $resultado = $qrController->generarQRMasivoPorGrado($gradoId);
        
        if ($resultado['success']) {
            $_SESSION['mensaje_exito'] = $resultado['message'];
        } else {
            $_SESSION['mensaje_error'] = $resultado['message'];
        }
        
        header('Location: index.php?accion=generar_qr');
        exit;
        break;
    
    // Generar QR masivo por tipo de persona
    case 'generar_qr_masivo_tipo':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        require_once '../src/controllers/QRController.php';
        $qrController = new QRController($pdo);
        
        $tipo_persona = $_POST['tipo_persona'] ?? '';
        $resultado = $qrController->generarQRMasivoPorTipo($tipo_persona);
        
        if ($resultado['success']) {
            $_SESSION['mensaje_exito'] = $resultado['message'];
        } else {
            $_SESSION['mensaje_error'] = $resultado['message'];
        }
        
        header('Location: index.php?accion=generar_qr');
        exit;
        break;
    
    // Generar QR para todos los eventos
    case 'generar_qr_masivo_eventos':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        require_once '../src/controllers/QRController.php';
        $qrController = new QRController($pdo);
        
        $resultado = $qrController->generarQRTodosEventos();
        
        if ($resultado['success']) {
            $_SESSION['mensaje_exito'] = $resultado['mensaje'];
        } else {
            $_SESSION['mensaje_error'] = $resultado['mensaje'];
        }
        
        header('Location: index.php?accion=generar_qr');
        exit;
        break;
    
    // Eliminar QR de persona
    case 'eliminar_qr_persona':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        require_once '../src/controllers/QRController.php';
        $qrController = new QRController($pdo);
        
        $persona_id = $_GET['id'] ?? 0;
        
        // Obtener información de la persona y su QR
        $stmt = $pdo->prepare("SELECT nom_user, codigo_qr FROM persona WHERE id_user = ?");
        $stmt->execute([$persona_id]);
        $persona = $stmt->fetch();
        
        if ($persona && $persona['codigo_qr']) {
            // Extraer solo el nombre del archivo de la ruta completa
            $nombreArchivo = basename($persona['codigo_qr']);
            $resultado = $qrController->eliminarQR('personas', $nombreArchivo);
            
            if ($resultado['success']) {
                $_SESSION['mensaje_exito'] = "✅ QR eliminado exitosamente para {$persona['nom_user']}";
            } else {
                $_SESSION['mensaje_error'] = "❌ Error al eliminar QR: " . $resultado['message'];
            }
        } else {
            $_SESSION['mensaje_error'] = "❌ No se encontró QR para esta persona";
        }
        
        header('Location: index.php?accion=crud_personas');
        exit;
        break;
    
    // === PANEL DE ADMINISTRACIÓN ===
    
    // Gestión de Personas
    case 'crud_personas':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/crud_personas.php';
        break;
    
    case 'crear_persona_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/crear_persona.php';
        break;
    
    case 'editar_persona_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        // Obtener el ID de la persona desde la URL
        $persona_id = $_GET['id'] ?? 0;
        
        if (!$persona_id) {
            $_SESSION['error'] = 'ID de persona no proporcionado';
            header('Location: index.php?accion=crud_personas');
            exit;
        }
        
        // Buscar la persona en la base de datos
        try {
            $stmt = $pdo->prepare("
                SELECT p.*, g.descripcion as nombre_grado, c.descripcion as nombre_ciudad
                FROM persona p 
                LEFT JOIN grado g ON p.cod_grado = g.cod_grado 
                LEFT JOIN ciudad c ON p.ciudad = c.cod_ciudad
                WHERE p.id_user = ?
            ");
            $stmt->execute([$persona_id]);
            $persona = $stmt->fetch();
            
            if (!$persona) {
                $_SESSION['error'] = 'Persona no encontrada';
                header('Location: index.php?accion=crud_personas');
                exit;
            }
            
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al obtener información de la persona: ' . $e->getMessage();
            header('Location: index.php?accion=crud_personas');
            exit;
        }
        
        include '../src/vistas/admin/editar_persona.php';
        break;
    
    case 'ver_persona_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        // Obtener el ID de la persona desde la URL
        $persona_id = $_GET['id'] ?? 0;
        
        if (!$persona_id) {
            $_SESSION['error'] = 'ID de persona no proporcionado';
            header('Location: index.php?accion=crud_personas');
            exit;
        }
        
        // Buscar la persona en la base de datos
        try {
            $stmt = $pdo->prepare("
                SELECT p.*, g.descripcion as nombre_grado, c.descripcion as nombre_ciudad
                FROM persona p 
                LEFT JOIN grado g ON p.cod_grado = g.cod_grado 
                LEFT JOIN ciudad c ON p.ciudad = c.cod_ciudad
                WHERE p.id_user = ?
            ");
            $stmt->execute([$persona_id]);
            $persona = $stmt->fetch();
            
            if (!$persona) {
                $_SESSION['error'] = 'Persona no encontrada';
                header('Location: index.php?accion=crud_personas');
                exit;
            }
            
            // Si es estudiante, obtener información del acudiente
            if ($persona['tipo_persona'] === 'EST') {
                $stmt_acudiente = $pdo->prepare("
                    SELECT nom_user, cc_user, correo_user, telef_user, telef_user_dos
                    FROM persona 
                    WHERE id_user = (
                        SELECT id_acudiente 
                        FROM estudiante_acudiente 
                        WHERE id_estudiante = ?
                    )
                ");
                $stmt_acudiente->execute([$persona_id]);
                $acudiente = $stmt_acudiente->fetch();
                
                if ($acudiente) {
                    $persona['nom_acudiente'] = $acudiente['nom_user'];
                    $persona['cc_acudiente'] = $acudiente['cc_user'];
                    $persona['correo_acudiente'] = $acudiente['correo_user'];
                    $persona['telef_acudiente'] = $acudiente['telef_user'];
                    $persona['telef_acudiente_dos'] = $acudiente['telef_user_dos'];
                }
            }
            
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al obtener información de la persona: ' . $e->getMessage();
            header('Location: index.php?accion=crud_personas');
            exit;
        }
        
        include '../src/vistas/admin/ver_persona.php';
        break;
    
    // Gestión de Eventos
    case 'crud_eventos':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/crud_eventos.php';
        break;
    
    case 'crear_evento_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/crear_evento.php';
        break;
    
    case 'editar_evento_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        // Obtener el código del evento desde la URL
        $evento_codigo = $_GET['id'] ?? '';
        
        if (!$evento_codigo) {
            $_SESSION['error'] = 'Código de evento no proporcionado';
            header('Location: index.php?accion=crud_eventos');
            exit;
        }
        
        // Buscar el evento en la base de datos
        try {
            $stmt = $pdo->prepare("
                SELECT e.*, m.descripcion as nombre_materia
                FROM evento e 
                LEFT JOIN materias m ON e.materia = m.cod_categoria
                WHERE e.cod_evento = ?
            ");
            $stmt->execute([$evento_codigo]);
            $evento = $stmt->fetch();
            
            if (!$evento) {
                $_SESSION['error'] = 'Evento no encontrado';
                header('Location: index.php?accion=crud_eventos');
                exit;
            }
            
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al obtener información del evento: ' . $e->getMessage();
            header('Location: index.php?accion=crud_eventos');
            exit;
        }
        
        include '../src/vistas/admin/editar_evento.php';
        break;
    
    case 'ver_evento_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        // Obtener el código del evento desde la URL
        $evento_codigo = $_GET['id'] ?? '';
        
        if (!$evento_codigo) {
            $_SESSION['error'] = 'Código de evento no proporcionado';
            header('Location: index.php?accion=crud_eventos');
            exit;
        }
        
        // Buscar el evento en la base de datos
        try {
            $stmt = $pdo->prepare("
                SELECT e.*, m.descripcion as nombre_materia
                FROM evento e 
                LEFT JOIN materias m ON e.materia = m.cod_categoria
                WHERE e.cod_evento = ?
            ");
            $stmt->execute([$evento_codigo]);
            $evento = $stmt->fetch();
            
            if (!$evento) {
                $_SESSION['error'] = 'Evento no encontrado';
                header('Location: index.php?accion=crud_eventos');
                exit;
            }
            
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al obtener información del evento: ' . $e->getMessage();
            header('Location: index.php?accion=crud_eventos');
            exit;
        }
        
        include '../src/vistas/admin/ver_evento.php';
        break;
    
    // Gestión de Materias
    case 'crud_materias':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/crud_materias.php';
        break;
    
    case 'crear_materia_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/crear_materia.php';
        break;
    
    case 'editar_materia_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        // Obtener el código de la materia desde la URL
        $materia_codigo = $_GET['id'] ?? '';
        
        if (!$materia_codigo) {
            $_SESSION['error'] = 'Código de materia no proporcionado';
            header('Location: index.php?accion=crud_materias');
            exit;
        }
        
        // Buscar la materia en la base de datos
        try {
            $stmt = $pdo->prepare("SELECT * FROM materias WHERE cod_categoria = ?");
            $stmt->execute([$materia_codigo]);
            $materia = $stmt->fetch();
            
            if (!$materia) {
                $_SESSION['error'] = 'Materia no encontrada';
                header('Location: index.php?accion=crud_materias');
                exit;
            }
            
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al obtener información de la materia: ' . $e->getMessage();
            header('Location: index.php?accion=crud_materias');
            exit;
        }
        
        include '../src/vistas/admin/editar_materia.php';
        break;
    
    // Gestión de Grados
    case 'crud_grados':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/crud_grados.php';
        break;
    
    case 'crear_grado_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/crear_grado.php';
        break;
    
    case 'editar_grado_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        // Obtener el código del grado desde la URL
        $grado_codigo = $_GET['id'] ?? '';
        
        if (!$grado_codigo) {
            $_SESSION['error'] = 'Código de grado no proporcionado';
            header('Location: index.php?accion=crud_grados');
            exit;
        }
        
        // Buscar el grado en la base de datos
        try {
            $stmt = $pdo->prepare("SELECT * FROM grado WHERE cod_grado = ?");
            $stmt->execute([$grado_codigo]);
            $grado = $stmt->fetch();
            
            if (!$grado) {
                $_SESSION['error'] = 'Grado no encontrado';
                header('Location: index.php?accion=crud_grados');
                exit;
            }
            
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al obtener información del grado: ' . $e->getMessage();
            header('Location: index.php?accion=crud_grados');
            exit;
        }
        
        include '../src/vistas/admin/editar_grado.php';
        break;
    
    // Gestión de Ciudades
    case 'crud_ciudades':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/crud_ciudades.php';
        break;
    
    case 'crear_ciudad_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/crear_ciudad.php';
        break;
    
    case 'editar_ciudad_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        // Obtener el código de la ciudad desde la URL
        $ciudad_codigo = $_GET['id'] ?? '';
        
        if (!$ciudad_codigo) {
            $_SESSION['error'] = 'Código de ciudad no proporcionado';
            header('Location: index.php?accion=crud_ciudades');
            exit;
        }
        
        // Buscar la ciudad en la base de datos
        try {
            $stmt = $pdo->prepare("SELECT * FROM ciudad WHERE cod_ciudad = ?");
            $stmt->execute([$ciudad_codigo]);
            $ciudad = $stmt->fetch();
            
            if (!$ciudad) {
                $_SESSION['error'] = 'Ciudad no encontrada';
                header('Location: index.php?accion=crud_ciudades');
                exit;
            }
            
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al obtener información de la ciudad: ' . $e->getMessage();
            header('Location: index.php?accion=crud_ciudades');
            exit;
        }
        
        include '../src/vistas/admin/editar_ciudad.php';
        break;
    
    // Control de Entrada
    case 'control_entrada':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/control_entrada.php';
        break;
    
    case 'reportes_entrada':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/reportes_entrada.php';
        break;
    
    case 'reportes':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/reportes.php';
        break;
    
    // Control de Entrada a la Institución
    case 'control_entrada':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/control_entrada.php';
        break;
    
    case 'registrar_entrada':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            exit;
        }
        
        $id_user = $_POST['id_user'] ?? null;
        
        if (!$id_user) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'ID de usuario requerido']);
            exit;
        }
        
        try {
            // Verificar que el usuario existe
            $stmt = $pdo->prepare("SELECT nom_user, tipo_persona, cod_grado FROM persona WHERE id_user = ?");
            $stmt->execute([$id_user]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$usuario) {
                throw new Exception('Usuario no encontrado');
            }
            
            // Verificar si ya se registró hoy
            $stmt = $pdo->prepare("
                SELECT id FROM entrada_institucion 
                WHERE id_user = ? AND DATE(fecha_entrada) = CURDATE()
            ");
            $stmt->execute([$id_user]);
            $registro_existente = $stmt->fetch();
            
            if ($registro_existente) {
                throw new Exception('El usuario ya se registró hoy');
            }
            
            // Determinar tipo de entrada basado en la hora
            $hora_actual = date('H:i:s');
            $tipo_entrada = 'normal';
            $observaciones = 'Registrado por QR';
            
            // Lógica para determinar si es tardanza (ejemplo: después de las 7:30 AM)
            if ($hora_actual > '07:30:00') {
                $tipo_entrada = 'tardanza';
                $observaciones = 'Registrado por QR - Tardanza';
            }
            
            // Determinar jornada (mañana o tarde)
            $jornada = ($hora_actual < '12:00:00') ? 'mañana' : 'tarde';
            
            // Insertar registro
            $stmt = $pdo->prepare("
                INSERT INTO entrada_institucion 
                (id_user, fecha_entrada, hora_entrada, jornada, tipo_entrada, observaciones) 
                VALUES (?, CURDATE(), CURTIME(), ?, ?, ?)
            ");
            $stmt->execute([$id_user, $jornada, $tipo_entrada, $observaciones]);
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => 'Entrada registrada exitosamente',
                'nombre' => $usuario['nom_user'],
                'hora' => date('H:i:s'),
                'tipo_entrada' => ucfirst($tipo_entrada)
            ]);
            
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
    
    case 'detalle_registro_entrada':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            echo '<div class="alert alert-danger">No autorizado</div>';
            exit;
        }
        
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            echo '<div class="alert alert-danger">ID de registro requerido</div>';
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("
                SELECT 
                    ei.*,
                    p.nom_user,
                    p.tipo_persona,
                    p.correo_user,
                    g.descripcion as grado_descripcion,
                    c.descripcion as ciudad_descripcion
                FROM entrada_institucion ei
                LEFT JOIN persona p ON ei.id_user = p.id_user
                LEFT JOIN grado g ON p.cod_grado = g.cod_grado
                LEFT JOIN ciudad c ON p.ciudad = c.cod_ciudad
                WHERE ei.id = ?
            ");
            $stmt->execute([$id]);
            $registro = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$registro) {
                echo '<div class="alert alert-danger">Registro no encontrado</div>';
                exit;
            }
            
            $tipoClass = '';
            $tipoIcon = '';
            switch($registro['tipo_entrada']) {
                case 'normal':
                    $tipoClass = 'success';
                    $tipoIcon = 'check-circle';
                    break;
                case 'tardanza':
                    $tipoClass = 'warning';
                    $tipoIcon = 'clock';
                    break;
                case 'ausente':
                    $tipoClass = 'danger';
                    $tipoIcon = 'times-circle';
                    break;
            }
            
            echo '
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-user"></i> Información del Usuario</h6>
                    <table class="table table-sm">
                        <tr><td><strong>Nombre:</strong></td><td>' . htmlspecialchars($registro['nom_user']) . '</td></tr>
                        <tr><td><strong>ID:</strong></td><td>' . $registro['id_user'] . '</td></tr>
                        <tr><td><strong>Tipo:</strong></td><td>' . htmlspecialchars($registro['tipo_persona']) . '</td></tr>
                        <tr><td><strong>Grado:</strong></td><td>' . htmlspecialchars($registro['grado_descripcion'] ?? 'N/A') . '</td></tr>
                        <tr><td><strong>Ciudad:</strong></td><td>' . htmlspecialchars($registro['ciudad_descripcion'] ?? 'N/A') . '</td></tr>
                        <tr><td><strong>Email:</strong></td><td>' . htmlspecialchars($registro['correo_user'] ?? 'N/A') . '</td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-clock"></i> Información del Registro</h6>
                    <table class="table table-sm">
                        <tr><td><strong>Fecha:</strong></td><td>' . date('d/m/Y', strtotime($registro['fecha_entrada'])) . '</td></tr>
                        <tr><td><strong>Hora:</strong></td><td>' . date('H:i:s', strtotime($registro['hora_entrada'])) . '</td></tr>
                        <tr><td><strong>Jornada:</strong></td><td><span class="badge bg-info">' . ucfirst($registro['jornada']) . '</span></td></tr>
                        <tr><td><strong>Tipo:</strong></td><td><span class="badge bg-' . $tipoClass . '"><i class="fas fa-' . $tipoIcon . '"></i> ' . ucfirst($registro['tipo_entrada']) . '</span></td></tr>
                        <tr><td><strong>Observaciones:</strong></td><td>' . htmlspecialchars($registro['observaciones'] ?? 'N/A') . '</td></tr>
                    </table>
                </div>
            </div>
            ';
            
        } catch (Exception $e) {
            echo '<div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
        break;
    
    // Gestión de Responsables de Eventos
    case 'evento_responsables':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/evento_responsables.php';
        break;
    
    case 'asignar_responsable_evento':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            exit;
        }
        
        $cod_evento = $_POST['cod_evento'] ?? null;
        $id_responsable = $_POST['id_responsable'] ?? null;
        $tipo_responsabilidad = $_POST['tipo_responsabilidad'] ?? null;
        $observaciones = $_POST['observaciones'] ?? null;
        
        if (!$cod_evento || !$id_responsable || !$tipo_responsabilidad) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Datos requeridos faltantes']);
            exit;
        }
        
        try {
            // Verificar que el evento existe
            $stmt = $pdo->prepare("SELECT nom_evento FROM evento WHERE cod_evento = ?");
            $stmt->execute([$cod_evento]);
            $evento = $stmt->fetch();
            
            if (!$evento) {
                throw new Exception('Evento no encontrado');
            }
            
            // Verificar que el docente existe
            $stmt = $pdo->prepare("SELECT nom_user FROM persona WHERE id_user = ? AND tipo_persona = 'DOC'");
            $stmt->execute([$id_responsable]);
            $docente = $stmt->fetch();
            
            if (!$docente) {
                throw new Exception('Docente no encontrado');
            }
            
            // Verificar que no esté ya asignado
            $stmt = $pdo->prepare("
                SELECT id FROM evento_responsable 
                WHERE cod_evento = ? AND id_responsable = ? AND activo = 1
            ");
            $stmt->execute([$cod_evento, $id_responsable]);
            $ya_asignado = $stmt->fetch();
            
            if ($ya_asignado) {
                throw new Exception('El docente ya está asignado a este evento');
            }
            
            // Insertar asignación
            $stmt = $pdo->prepare("
                INSERT INTO evento_responsable 
                (cod_evento, id_responsable, tipo_responsabilidad, observaciones) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$cod_evento, $id_responsable, $tipo_responsabilidad, $observaciones]);
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => 'Responsable asignado exitosamente'
            ]);
            
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
    
    case 'obtener_responsable':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            exit;
        }
        
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'ID requerido']);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("
                SELECT * FROM evento_responsable WHERE id = ?
            ");
            $stmt->execute([$id]);
            $responsable = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$responsable) {
                throw new Exception('Responsable no encontrado');
            }
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'responsable' => $responsable
            ]);
            
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
    
    case 'actualizar_responsable_evento':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            exit;
        }
        
        $id = $_POST['id'] ?? null;
        $tipo_responsabilidad = $_POST['tipo_responsabilidad'] ?? null;
        $observaciones = $_POST['observaciones'] ?? null;
        
        if (!$id || !$tipo_responsabilidad) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Datos requeridos faltantes']);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("
                UPDATE evento_responsable 
                SET tipo_responsabilidad = ?, observaciones = ? 
                WHERE id = ?
            ");
            $stmt->execute([$tipo_responsabilidad, $observaciones, $id]);
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => 'Responsable actualizado exitosamente'
            ]);
            
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
    
    case 'eliminar_responsable_evento':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            exit;
        }
        
        $id = $_POST['id'] ?? null;
        
        if (!$id) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'ID requerido']);
            exit;
        }
        
        try {
            // Marcar como inactivo en lugar de eliminar
            $stmt = $pdo->prepare("
                UPDATE evento_responsable 
                SET activo = 0 
                WHERE id = ?
            ");
            $stmt->execute([$id]);
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => 'Responsable eliminado exitosamente'
            ]);
            
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
    
    // Gestión de Mensajes de Contacto
    case 'mensajes_contacto':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/mensajes_contacto.php';
        break;
    
    case 'ver_mensaje_contacto':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            echo '<div class="alert alert-danger">No autorizado</div>';
            exit;
        }
        
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            echo '<div class="alert alert-danger">ID de mensaje requerido</div>';
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("SELECT * FROM mensajes_contacto WHERE id = ?");
            $stmt->execute([$id]);
            $mensaje = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$mensaje) {
                echo '<div class="alert alert-danger">Mensaje no encontrado</div>';
                exit;
            }
            
            // Marcar como leído si es nuevo
            if ($mensaje['estado'] === 'nuevo') {
                $stmt = $pdo->prepare("UPDATE mensajes_contacto SET estado = 'leido' WHERE id = ?");
                $stmt->execute([$id]);
            }
            
            $estadoClass = '';
            $estadoIcon = '';
            switch($mensaje['estado']) {
                case 'nuevo':
                    $estadoClass = 'danger';
                    $estadoIcon = 'exclamation-circle';
                    break;
                case 'leido':
                    $estadoClass = 'info';
                    $estadoIcon = 'eye';
                    break;
                case 'respondido':
                    $estadoClass = 'success';
                    $estadoIcon = 'check-circle';
                    break;
                case 'archivado':
                    $estadoClass = 'secondary';
                    $estadoIcon = 'archive';
                    break;
            }
            
            echo '
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-envelope"></i> ' . htmlspecialchars($mensaje['asunto']) . '</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <strong>Mensaje:</strong>
                                <div class="mt-2 p-3 bg-light rounded">
                                    ' . nl2br(htmlspecialchars($mensaje['mensaje'])) . '
                                </div>
                            </div>
                            
                            ' . ($mensaje['respuesta'] ? '
                            <div class="mb-3">
                                <strong>Respuesta:</strong>
                                <div class="mt-2 p-3 bg-success text-white rounded">
                                    ' . nl2br(htmlspecialchars($mensaje['respuesta'])) . '
                                </div>
                                <small class="text-muted">
                                    Respondido el ' . date('d/m/Y H:i', strtotime($mensaje['fecha_respuesta'])) . ' por ' . htmlspecialchars($mensaje['respondido_por']) . '
                                </small>
                            </div>
                            ' : '') . '
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h6><i class="fas fa-user"></i> Información del Remitente</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm">
                                <tr><td><strong>Nombre:</strong></td><td>' . htmlspecialchars($mensaje['nombre']) . '</td></tr>
                                <tr><td><strong>Email:</strong></td><td>' . htmlspecialchars($mensaje['email']) . '</td></tr>
                                ' . ($mensaje['telefono'] ? '<tr><td><strong>Teléfono:</strong></td><td>' . htmlspecialchars($mensaje['telefono']) . '</td></tr>' : '') . '
                                <tr><td><strong>Estado:</strong></td><td><span class="badge bg-' . $estadoClass . '"><i class="fas fa-' . $estadoIcon . '"></i> ' . ucfirst($mensaje['estado']) . '</span></td></tr>
                                <tr><td><strong>Fecha:</strong></td><td>' . date('d/m/Y H:i', strtotime($mensaje['fecha_envio'])) . '</td></tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            ';
            
        } catch (Exception $e) {
            echo '<div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
        break;
    
    case 'responder_mensaje_contacto':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            exit;
        }
        
        $id = $_POST['id'] ?? null;
        $respuesta = $_POST['respuesta'] ?? null;
        
        if (!$id || !$respuesta) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Datos requeridos faltantes']);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("
                UPDATE mensajes_contacto 
                SET estado = 'respondido', 
                    respuesta = ?, 
                    fecha_respuesta = NOW(), 
                    respondido_por = ? 
                WHERE id = ?
            ");
            $stmt->execute([$respuesta, $_SESSION['usuario_nombre'] ?? 'Administrador', $id]);
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => 'Respuesta enviada exitosamente'
            ]);
            
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
    
    case 'cambiar_estado_mensaje':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            exit;
        }
        
        $id = $_POST['id'] ?? null;
        $estado = $_POST['estado'] ?? null;
        
        if (!$id || !$estado) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Datos requeridos faltantes']);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("UPDATE mensajes_contacto SET estado = ? WHERE id = ?");
            $stmt->execute([$estado, $id]);
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => 'Estado actualizado exitosamente'
            ]);
            
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
    
    case 'marcar_todos_leidos':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("UPDATE mensajes_contacto SET estado = 'leido' WHERE estado = 'nuevo'");
            $stmt->execute();
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => 'Todos los mensajes marcados como leídos'
            ]);
            
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
    
    // Gestión de Peticiones de Eventos de Docentes
    case 'peticiones_eventos_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/peticiones_eventos.php';
        break;
    
    case 'aprobar_peticion_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        // Incluir el controlador de peticiones
        require_once '../src/controllers/PeticionEventoController.php';
        $peticionController = new PeticionEventoController($pdo);
        
        $peticion_id = $_GET['id'] ?? 0;
        $resultado = $peticionController->aprobarPeticion($peticion_id);
        
        if ($resultado['success']) {
            $_SESSION['mensaje_exito'] = "Evento aprobado y creado exitosamente. Código: " . $resultado['cod_evento'];
        } else {
            $_SESSION['mensaje_error'] = $resultado['mensaje'];
        }
        
        header('Location: index.php?accion=peticiones_eventos_admin');
        exit;
        break;
    
    case 'rechazar_peticion_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        // Incluir el controlador de peticiones
        require_once '../src/controllers/PeticionEventoController.php';
        $peticionController = new PeticionEventoController($pdo);
        
        $peticion_id = $_GET['id'] ?? 0;
        $resultado = $peticionController->rechazarPeticion($peticion_id);
        
        if ($resultado['success']) {
            $_SESSION['mensaje_exito'] = "Petición rechazada exitosamente";
        } else {
            $_SESSION['mensaje_error'] = $resultado['mensaje'];
        }
        
        header('Location: index.php?accion=peticiones_eventos_admin');
        exit;
        break;
    
    case 'ver_peticion_evento':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            echo '<div class="alert alert-danger">No autorizado</div>';
            exit;
        }
        
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            echo '<div class="alert alert-danger">ID de petición requerido</div>';
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("
                SELECT 
                    pe.*,
                    p.nom_user as docente_nombre,
                    p.correo_user as docente_email,
                    p.telef_user as docente_telefono
                FROM peticiones_evento pe
                LEFT JOIN persona p ON pe.docente_id = p.id_user
                WHERE pe.id = ?
            ");
            $stmt->execute([$id]);
            $peticion = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$peticion) {
                echo '<div class="alert alert-danger">Petición no encontrada</div>';
                exit;
            }
            
            $estadoClass = '';
            $estadoIcon = '';
            switch($peticion['estado']) {
                case 'PENDIENTE':
                    $estadoClass = 'warning';
                    $estadoIcon = 'clock';
                    break;
                case 'APROBADA':
                    $estadoClass = 'success';
                    $estadoIcon = 'check-circle';
                    break;
                case 'RECHAZADA':
                    $estadoClass = 'danger';
                    $estadoIcon = 'times-circle';
                    break;
            }
            
            echo '
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-calendar-plus"></i> ' . htmlspecialchars($peticion['nombre_evento']) . '</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <strong>Descripción:</strong>
                                <div class="mt-2 p-3 bg-light rounded">
                                    ' . nl2br(htmlspecialchars($peticion['descripcion'])) . '
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-sm">
                                        <tr><td><strong>Fecha Propuesta:</strong></td><td>' . date('d/m/Y', strtotime($peticion['fecha_propuesta'])) . '</td></tr>
                                        <tr><td><strong>Hora Propuesta:</strong></td><td>' . date('H:i', strtotime($peticion['hora_propuesta'])) . '</td></tr>
                                        <tr><td><strong>Ubicación:</strong></td><td>' . htmlspecialchars($peticion['ubicacion']) . '</td></tr>
                                        <tr><td><strong>Materia:</strong></td><td>' . htmlspecialchars($peticion['materia']) . '</td></tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-sm">
                                        <tr><td><strong>Estado:</strong></td><td><span class="badge bg-' . $estadoClass . '"><i class="fas fa-' . $estadoIcon . '"></i> ' . $peticion['estado'] . '</span></td></tr>
                                        <tr><td><strong>Fecha Petición:</strong></td><td>' . date('d/m/Y H:i', strtotime($peticion['fecha_peticion'])) . '</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h6><i class="fas fa-user-tie"></i> Información del Docente</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm">
                                <tr><td><strong>Nombre:</strong></td><td>' . htmlspecialchars($peticion['docente_nombre']) . '</td></tr>
                                <tr><td><strong>Email:</strong></td><td>' . htmlspecialchars($peticion['docente_email']) . '</td></tr>
                                <tr><td><strong>Teléfono:</strong></td><td>' . htmlspecialchars($peticion['docente_telefono']) . '</td></tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            ';
            
        } catch (Exception $e) {
            echo '<div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
        break;
    
    case 'aprobar_todas_peticiones':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            exit;
        }
        
        try {
            // Obtener todas las peticiones pendientes
            $stmt = $pdo->prepare("SELECT * FROM peticiones_evento WHERE estado = 'PENDIENTE'");
            $stmt->execute();
            $peticiones = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $aprobadas = 0;
            $errores = 0;
            
            foreach ($peticiones as $peticion) {
                try {
                    // Generar código único para el evento
                    $cod_evento = 'EVT' . str_pad(rand(100, 999), 3, '0', STR_PAD_LEFT);
                    
                    // Verificar que el código no exista
                    $stmt = $pdo->prepare("SELECT cod_evento FROM evento WHERE cod_evento = ?");
                    $stmt->execute([$cod_evento]);
                    while ($stmt->fetch()) {
                        $cod_evento = 'EVT' . str_pad(rand(100, 999), 3, '0', STR_PAD_LEFT);
                        $stmt->execute([$cod_evento]);
                    }
                    
                    // Crear el evento
                    $stmt = $pdo->prepare("
                        INSERT INTO evento 
                        (cod_evento, nom_evento, descripcion, fecha_inicio, hora, ubicacion, materia) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $cod_evento,
                        $peticion['nombre_evento'],
                        $peticion['descripcion'],
                        $peticion['fecha_propuesta'],
                        $peticion['hora_propuesta'],
                        $peticion['ubicacion'],
                        $peticion['materia']
                    ]);
                    
                    // Marcar petición como aprobada
                    $stmt = $pdo->prepare("UPDATE peticiones_evento SET estado = 'APROBADA' WHERE id = ?");
                    $stmt->execute([$peticion['id']]);
                    
                    $aprobadas++;
                    
                } catch (Exception $e) {
                    $errores++;
                }
            }
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => "Se aprobaron {$aprobadas} peticiones. Errores: {$errores}"
            ]);
            
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
    
    // Gestión de Registro de Participantes en Eventos
    case 'registro_participantes':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/registro_participantes.php';
        break;
    
    case 'registrar_participante_evento':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            exit;
        }
        
        $cod_evento = $_POST['cod_evento'] ?? null;
        $id_user = $_POST['id_user'] ?? null;
        
        if (!$cod_evento || !$id_user) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Datos requeridos faltantes']);
            exit;
        }
        
        try {
            // Verificar que el evento existe
            $stmt = $pdo->prepare("SELECT nom_evento FROM evento WHERE cod_evento = ?");
            $stmt->execute([$cod_evento]);
            $evento = $stmt->fetch();
            
            if (!$evento) {
                throw new Exception('Evento no encontrado');
            }
            
            // Verificar que la persona existe
            $stmt = $pdo->prepare("SELECT nom_user FROM persona WHERE id_user = ?");
            $stmt->execute([$id_user]);
            $persona = $stmt->fetch();
            
            if (!$persona) {
                throw new Exception('Persona no encontrada');
            }
            
            // Verificar que no esté ya registrado
            $stmt = $pdo->prepare("
                SELECT id_user FROM registro_participante 
                WHERE cod_evento = ? AND id_user = ?
            ");
            $stmt->execute([$cod_evento, $id_user]);
            $ya_registrado = $stmt->fetch();
            
            if ($ya_registrado) {
                throw new Exception('La persona ya está registrada en este evento');
            }
            
            // Insertar registro
            $stmt = $pdo->prepare("
                INSERT INTO registro_participante 
                (cod_evento, id_user, fecha_llegada) 
                VALUES (?, ?, NOW())
            ");
            $stmt->execute([$cod_evento, $id_user]);
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => 'Participante registrado exitosamente'
            ]);
            
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
    
    case 'registrar_salida_participante':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            exit;
        }
        
        $id_user = $_POST['id_user'] ?? null;
        $cod_evento = $_POST['cod_evento'] ?? null;
        
        if (!$id_user || !$cod_evento) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Datos requeridos faltantes']);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("
                UPDATE registro_participante 
                SET hora_salida = NOW() 
                WHERE cod_evento = ? AND id_user = ? AND hora_salida IS NULL
            ");
            $stmt->execute([$cod_evento, $id_user]);
            
            if ($stmt->rowCount() > 0) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => 'Salida registrada exitosamente'
                ]);
            } else {
                throw new Exception('No se pudo registrar la salida');
            }
            
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
    
    case 'eliminar_participante_evento':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            exit;
        }
        
        $id_user = $_POST['id_user'] ?? null;
        $cod_evento = $_POST['cod_evento'] ?? null;
        
        if (!$id_user || !$cod_evento) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Datos requeridos faltantes']);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("
                DELETE FROM registro_participante 
                WHERE cod_evento = ? AND id_user = ?
            ");
            $stmt->execute([$cod_evento, $id_user]);
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => 'Participante eliminado exitosamente'
            ]);
            
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
    
    // === PROCESAMIENTO DE FORMULARIOS ADMIN ===
    
    // Personas
    case 'guardar_persona_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            $nombre = trim($_POST['nombre'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $tipo = $_POST['tipo'] ?? '';
            $password = $_POST['password'] ?? '123456';
            $grupo = !empty($_POST['grupo']) ? $_POST['grupo'] : null;
            $grado = !empty($_POST['grado']) ? $_POST['grado'] : null;
            $ciudad = !empty($_POST['ciudad']) ? $_POST['ciudad'] : null;
            $telefono = !empty($_POST['telefono']) ? $_POST['telefono'] : null;
            
            // Validaciones básicas
            if (empty($nombre) || empty($email) || empty($tipo)) {
                $_SESSION['error'] = 'Por favor, complete todos los campos obligatorios.';
                header('Location: index.php?accion=crear_persona_admin');
                exit;
            }
            
            // Validar email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['error'] = 'Por favor, ingrese un email válido.';
                header('Location: index.php?accion=crear_persona_admin');
                exit;
            }
            
            // Verificar si el email ya existe
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM persona WHERE correo_user = ?");
            $stmt->execute([$email]);
            if ($stmt->fetchColumn() > 0) {
                $_SESSION['error'] = 'El email ya está registrado en el sistema.';
                header('Location: index.php?accion=crear_persona_admin');
                exit;
            }
            
            // Validar que el grado existe si se proporciona
            if (!empty($grado)) {
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM grado WHERE cod_grado = ?");
                $stmt->execute([$grado]);
                if ($stmt->fetchColumn() == 0) {
                    $_SESSION['error'] = 'El grado seleccionado no existe.';
                    header('Location: index.php?accion=crear_persona_admin');
                    exit;
                }
            }
            
            // Validar que la ciudad existe si se proporciona
            if (!empty($ciudad)) {
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM ciudad WHERE cod_ciudad = ?");
                $stmt->execute([$ciudad]);
                if ($stmt->fetchColumn() == 0) {
                    $_SESSION['error'] = 'La ciudad seleccionada no existe.';
                    header('Location: index.php?accion=crear_persona_admin');
                    exit;
                }
            }
            
            // Obtener el siguiente ID disponible
            $stmt = $pdo->query("SELECT MAX(id_user) as max_id FROM persona");
            $result = $stmt->fetch();
            $next_id = ($result['max_id'] ?? 0) + 1;
            
            // Manejar la subida de foto
            $foto_persona = null;
            if (isset($_FILES['foto_persona']) && $_FILES['foto_persona']['error'] === UPLOAD_ERR_OK) {
                $foto_persona = handlePhotoUpload($_FILES['foto_persona'], $next_id);
            }
            
            // Insertar la persona con ID específico
            $stmt = $pdo->prepare("INSERT INTO persona (id_user, nom_user, correo_user, contrasena_user, tipo_persona, grupo, cod_grado, ciudad, telef_user, foto_persona, fecha_creacion) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$next_id, $nombre, $email, $password, $tipo, $grupo, $grado, $ciudad, $telefono, $foto_persona]);
            
            $_SESSION['success'] = 'Persona creada exitosamente.';
            header('Location: index.php?accion=crud_personas');
            exit;
            
        } catch (Exception $e) {
            error_log("Error creando persona: " . $e->getMessage());
            error_log("Valores enviados - ID: $next_id, Nombre: $nombre, Email: $email, Tipo: $tipo, Grado: " . ($grado ?? 'NULL') . ", Ciudad: " . ($ciudad ?? 'NULL'));
            $_SESSION['error'] = 'Error al crear la persona: ' . $e->getMessage();
            header('Location: index.php?accion=crear_persona_admin');
            exit;
        }
        break;
    
    case 'actualizar_persona_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            $id = $_POST['id'] ?? 0;
            $nombre = trim($_POST['nombre'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $tipo = $_POST['tipo'] ?? '';
            $grupo = !empty($_POST['grupo']) ? $_POST['grupo'] : null;
            $grado = !empty($_POST['grado']) ? $_POST['grado'] : null;
            $ciudad = !empty($_POST['ciudad']) ? $_POST['ciudad'] : null;
            $telefono = !empty($_POST['telefono']) ? $_POST['telefono'] : null;
            
            // Validaciones básicas
            if (empty($nombre) || empty($email) || empty($tipo) || empty($id)) {
                $_SESSION['error'] = 'Por favor, complete todos los campos obligatorios.';
                header('Location: index.php?accion=crud_personas');
                exit;
            }
            
            // Validar email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['error'] = 'Por favor, ingrese un email válido.';
                header('Location: index.php?accion=crud_personas');
                exit;
            }
            
            // Verificar si el email ya existe (excluyendo el usuario actual)
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM persona WHERE correo_user = ? AND id_user != ?");
            $stmt->execute([$email, $id]);
            if ($stmt->fetchColumn() > 0) {
                $_SESSION['error'] = 'El email ya está registrado por otro usuario.';
                header('Location: index.php?accion=crud_personas');
                exit;
            }
            
            // Validar que el grado existe si se proporciona
            if (!empty($grado)) {
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM grado WHERE cod_grado = ?");
                $stmt->execute([$grado]);
                if ($stmt->fetchColumn() == 0) {
                    $_SESSION['error'] = 'El grado seleccionado no existe.';
                    header('Location: index.php?accion=crud_personas');
                    exit;
                }
            }
            
            // Validar que la ciudad existe si se proporciona
            if (!empty($ciudad)) {
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM ciudad WHERE cod_ciudad = ?");
                $stmt->execute([$ciudad]);
                if ($stmt->fetchColumn() == 0) {
                    $_SESSION['error'] = 'La ciudad seleccionada no existe.';
                    header('Location: index.php?accion=crud_personas');
                    exit;
                }
            }
            
            // Actualizar la persona
            $stmt = $pdo->prepare("UPDATE persona SET nom_user = ?, correo_user = ?, tipo_persona = ?, grupo = ?, cod_grado = ?, ciudad = ?, telef_user = ? WHERE id_user = ?");
            $stmt->execute([$nombre, $email, $tipo, $grupo, $grado, $ciudad, $telefono, $id]);
            
            $_SESSION['success'] = 'Persona actualizada exitosamente.';
            header('Location: index.php?accion=crud_personas');
            exit;
            
        } catch (Exception $e) {
            error_log("Error actualizando persona: " . $e->getMessage());
            error_log("Valores enviados - ID: $id, Nombre: $nombre, Email: $email, Tipo: $tipo, Grado: " . ($grado ?? 'NULL') . ", Ciudad: " . ($ciudad ?? 'NULL'));
            $_SESSION['error'] = 'Error al actualizar la persona: ' . $e->getMessage();
            header('Location: index.php?accion=crud_personas');
            exit;
        }
        break;
    
    // Eliminar persona
    case 'eliminar_persona_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $persona_id = $_GET['id'] ?? 0;
        
        if ($persona_id) {
            try {
                // Obtener información de la persona antes de eliminar
                $stmt = $pdo->prepare("SELECT nom_user, codigo_qr FROM persona WHERE id_user = ?");
                $stmt->execute([$persona_id]);
                $persona = $stmt->fetch();
                
                if ($persona) {
                    $nombre_persona = $persona['nom_user'];
                    
                    // Eliminar QR si existe
                    if ($persona['codigo_qr'] && file_exists($persona['codigo_qr'])) {
                        unlink($persona['codigo_qr']);
                    }
                    
                    // Eliminar participaciones en eventos (si la tabla existe)
                    try {
                        $stmt = $pdo->prepare("DELETE FROM participante WHERE id_user = ?");
                        $stmt->execute([$persona_id]);
                    } catch (Exception $e) {
                        // Tabla no existe, continuar
                    }
                    
                    // Eliminar asistencia a eventos (si la tabla existe)
                    try {
                        $stmt = $pdo->prepare("DELETE FROM asistencia_evento WHERE id_user = ?");
                        $stmt->execute([$persona_id]);
                    } catch (Exception $e) {
                        // Tabla no existe, continuar
                    }
                    
                    // Eliminar mensajes de contacto (si la tabla existe)
                    try {
                        $stmt = $pdo->prepare("DELETE FROM mensaje_contacto WHERE id_user = ?");
                        $stmt->execute([$persona_id]);
                    } catch (Exception $e) {
                        // Tabla no existe, continuar
                    }
                    
                    // Eliminar peticiones de eventos (si la tabla existe)
                    try {
                        $stmt = $pdo->prepare("DELETE FROM peticion_evento WHERE docente_id = ?");
                        $stmt->execute([$persona_id]);
                    } catch (Exception $e) {
                        // Tabla no existe, continuar
                    }
                    
                    // Eliminar la persona
                    $stmt = $pdo->prepare("DELETE FROM persona WHERE id_user = ?");
                    $stmt->execute([$persona_id]);
                    
                    $_SESSION['mensaje_exito'] = "✅ Persona '{$nombre_persona}' eliminada exitosamente";
                } else {
                    $_SESSION['mensaje_error'] = "❌ Persona no encontrada";
                }
            } catch (Exception $e) {
                error_log("Error eliminando persona: " . $e->getMessage());
                $_SESSION['mensaje_error'] = "❌ Error al eliminar persona: " . $e->getMessage();
            }
        } else {
            $_SESSION['mensaje_error'] = "❌ ID de persona no especificado";
        }
        
        header('Location: index.php?accion=crud_personas');
        exit;
        break;
    
    // Eventos
    case 'guardar_evento_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $nombre = $_POST['nombre'] ?? '';
        $fecha_inicio = $_POST['fecha_inicio'] ?? '';
        $fecha_fin = $_POST['fecha_fin'] ?? null;
        $descripcion = $_POST['descripcion'] ?? '';
        $materia = $_POST['materia'] ?? null;
        $ubicacion = $_POST['ubicacion'] ?? '';
        $hora = $_POST['hora'] ?? null;
        $duracion = $_POST['duracion'] ?? null;
        $aforo_max = $_POST['aforo_max'] ?? null;
        $tipo_jornada = $_POST['tipo_jornada'] ?? null;
        
        // Validaciones de fechas
        if (empty($fecha_inicio)) {
            $_SESSION['error'] = 'La fecha de inicio es obligatoria.';
            header('Location: index.php?accion=crear_evento_admin');
            exit;
        }
        
        // Validar que la fecha de inicio no sea anterior a ahora
        $ahora = date('Y-m-d H:i:s');
        if ($fecha_inicio < $ahora) {
            $_SESSION['error'] = 'La fecha y hora de inicio no puede ser anterior a ahora.';
            header('Location: index.php?accion=crear_evento_admin');
            exit;
        }
        
        // Validar que la fecha de fin sea posterior a la fecha de inicio
        if ($fecha_fin) {
            // Si es el mismo día, validar que la hora de inicio sea antes que la hora de fin
            $fechaInicioSolo = date('Y-m-d', strtotime($fecha_inicio));
            $fechaFinSolo = date('Y-m-d', strtotime($fecha_fin));
            
            if ($fechaInicioSolo === $fechaFinSolo) {
                // Mismo día: validar que la hora de inicio sea antes que la hora de fin
                $horaInicio = date('H:i:s', strtotime($fecha_inicio));
                $horaFin = date('H:i:s', strtotime($fecha_fin));
                
                if ($horaInicio >= $horaFin) {
                    $_SESSION['error'] = 'Si el evento es el mismo día, la hora de inicio debe ser antes que la hora de fin.';
                    header('Location: index.php?accion=crear_evento_admin');
                    exit;
                }
            } else if (strtotime($fecha_fin) <= strtotime($fecha_inicio)) {
                // Días diferentes: validar que la fecha de fin sea posterior
                $_SESSION['error'] = 'La fecha de fin no puede ser anterior o igual a la fecha de inicio.';
                header('Location: index.php?accion=crear_evento_admin');
                exit;
            }
        }
        
        // Generar código único para el evento
        $cod_evento = 'EVT' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);
        
        // Verificar que el código no exista
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM evento WHERE cod_evento = ?");
        $stmt_check->execute([$cod_evento]);
        while ($stmt_check->fetchColumn() > 0) {
            $cod_evento = 'EVT' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);
            $stmt_check->execute([$cod_evento]);
        }
        
        // Manejar subida de foto del evento
        $foto_evento = null;
        if (isset($_FILES['foto_evento']) && $_FILES['foto_evento']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/eventos/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['foto_evento']['name'], PATHINFO_EXTENSION);
            $foto_evento = 'evento_' . $cod_evento . '_' . time() . '.' . $file_extension;
            $upload_path = $upload_dir . $foto_evento;
            
            if (move_uploaded_file($_FILES['foto_evento']['tmp_name'], $upload_path)) {
                $foto_evento = 'uploads/eventos/' . $foto_evento;
            } else {
                $foto_evento = null;
            }
        }
        
        $stmt = $pdo->prepare("INSERT INTO evento (cod_evento, nom_evento, fecha_inicio, fecha_final, descripcion, materia, ubicacion, hora, duracion, aforo_max, tipo_jornada, foto_evento) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$cod_evento, $nombre, $fecha_inicio, $fecha_fin, $descripcion, $materia, $ubicacion, $hora, $duracion, $aforo_max, $tipo_jornada, $foto_evento]);
        
        $_SESSION['mensaje_exito'] = "✅ Evento '{$nombre}' creado exitosamente";
        header('Location: index.php?accion=crud_eventos');
        exit;
        break;
    
    case 'actualizar_evento_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $cod_evento = $_POST['cod_evento'] ?? '';
        $nombre = $_POST['nombre'] ?? '';
        $fecha_inicio = $_POST['fecha_inicio'] ?? '';
        $fecha_fin = $_POST['fecha_fin'] ?? null;
        $descripcion = $_POST['descripcion'] ?? '';
        $materia = $_POST['materia'] ?? null;
        $ubicacion = $_POST['ubicacion'] ?? '';
        $duracion = $_POST['duracion'] ?? null;
        $aforo_max = $_POST['aforo_max'] ?? null;
        $hora = $_POST['hora'] ?? null;
        $tipo_jornada = $_POST['tipo_jornada'] ?? null;
        
        // Validaciones
        if (empty($cod_evento) || empty($nombre) || empty($fecha_inicio)) {
            $_SESSION['error'] = 'Los campos obligatorios no pueden estar vacíos.';
            header('Location: index.php?accion=editar_evento_admin&id=' . $cod_evento);
            exit;
        }
        
        // Validar que la fecha de fin sea posterior a la fecha de inicio
        if ($fecha_fin && $fecha_fin < $fecha_inicio) {
            $_SESSION['error'] = 'La fecha de fin no puede ser anterior a la fecha de inicio.';
            header('Location: index.php?accion=editar_evento_admin&id=' . $cod_evento);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("
                UPDATE evento SET 
                    nom_evento = ?, 
                    fecha_inicio = ?, 
                    fecha_final = ?, 
                    descripcion = ?, 
                    materia = ?, 
                    ubicacion = ?, 
                    duracion = ?, 
                    aforo_max = ?, 
                    hora = ?, 
                    tipo_jornada = ? 
                WHERE cod_evento = ?
            ");
            $stmt->execute([
                $nombre, 
                $fecha_inicio, 
                $fecha_fin, 
                $descripcion, 
                $materia, 
                $ubicacion, 
                $duracion, 
                $aforo_max, 
                $hora, 
                $tipo_jornada, 
                $cod_evento
            ]);
            
            $_SESSION['mensaje_exito'] = "✅ Evento '{$nombre}' actualizado exitosamente";
            header('Location: index.php?accion=ver_evento_admin&id=' . $cod_evento);
            exit;
            
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al actualizar el evento: ' . $e->getMessage();
            header('Location: index.php?accion=editar_evento_admin&id=' . $cod_evento);
            exit;
        }
        break;
    
    case 'eliminar_evento_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $cod_evento = $_GET['id'] ?? '';
        
        if (empty($cod_evento)) {
            $_SESSION['error'] = 'ID de evento requerido';
            header('Location: index.php?accion=crud_eventos');
            exit;
        }
        
        try {
            // Obtener información del evento antes de eliminar
            $stmt = $pdo->prepare("SELECT nom_evento FROM evento WHERE cod_evento = ?");
            $stmt->execute([$cod_evento]);
            $evento = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$evento) {
                $_SESSION['error'] = 'Evento no encontrado';
                header('Location: index.php?accion=crud_eventos');
                exit;
            }
            
            // Eliminar registros relacionados primero
            try {
                $stmt = $pdo->prepare("DELETE FROM registro_participante WHERE cod_evento = ?");
                $stmt->execute([$cod_evento]);
            } catch (Exception $e) {
                // Tabla puede no existir, continuar
            }
            
            try {
                $stmt = $pdo->prepare("DELETE FROM evento_responsable WHERE cod_evento = ?");
                $stmt->execute([$cod_evento]);
            } catch (Exception $e) {
                // Tabla puede no existir, continuar
            }
            
            try {
                $stmt = $pdo->prepare("DELETE FROM participante WHERE cod_evento = ?");
                $stmt->execute([$cod_evento]);
            } catch (Exception $e) {
                // Tabla puede no existir, continuar
            }
            
            try {
                $stmt = $pdo->prepare("DELETE FROM asistencia_evento WHERE cod_evento = ?");
                $stmt->execute([$cod_evento]);
            } catch (Exception $e) {
                // Tabla puede no existir, continuar
            }
            
            // Eliminar el evento
            $stmt = $pdo->prepare("DELETE FROM evento WHERE cod_evento = ?");
            $stmt->execute([$cod_evento]);
            
            if ($stmt->rowCount() > 0) {
                $_SESSION['mensaje_exito'] = "✅ Evento '{$evento['nom_evento']}' eliminado exitosamente";
            } else {
                $_SESSION['error'] = 'No se pudo eliminar el evento';
            }
            
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al eliminar el evento: ' . $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_eventos');
        exit;
        break;
    
    // Materias
    case 'guardar_materia_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $codigo = $_POST['codigo'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        
        // Validar que el código no esté vacío
        if (empty($codigo)) {
            $_SESSION['error'] = "El código de la materia es requerido";
            header('Location: index.php?accion=crear_materia_admin');
            exit;
        }
        
        // Convertir a mayúsculas y validar longitud
        $cod_categoria = strtoupper(trim($codigo));
        if (strlen($cod_categoria) > 2) {
            $_SESSION['error'] = "El código no puede tener más de 2 caracteres";
            header('Location: index.php?accion=crear_materia_admin');
            exit;
        }
        
        // Verificar que el código no exista
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM materias WHERE cod_categoria = ?");
        $stmt_check->execute([$cod_categoria]);
        
        if ($stmt_check->fetchColumn() > 0) {
            $_SESSION['error'] = "El código '{$cod_categoria}' ya existe. Por favor, use un código diferente.";
            header('Location: index.php?accion=crear_materia_admin');
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("INSERT INTO materias (cod_categoria, descripcion) VALUES (?, ?)");
            $stmt->execute([$cod_categoria, $descripcion]);
            
            $_SESSION['mensaje_exito'] = "✅ Materia '{$descripcion}' creada exitosamente con código '{$cod_categoria}'";
        } catch (Exception $e) {
            $_SESSION['error'] = "Error al crear la materia: " . $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_materias');
        exit;
        break;
    
    case 'actualizar_materia_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $id = $_POST['id'] ?? 0;
        $descripcion = $_POST['descripcion'] ?? '';
        
        if (empty($descripcion)) {
            $_SESSION['error'] = "La descripción de la materia es requerida";
            header('Location: index.php?accion=editar_materia_admin&id=' . $id);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("UPDATE materias SET descripcion = ? WHERE cod_categoria = ?");
            $stmt->execute([$descripcion, $id]);
            
            if ($stmt->rowCount() > 0) {
                $_SESSION['mensaje_exito'] = "✅ Materia actualizada exitosamente";
            } else {
                $_SESSION['error'] = "No se encontró la materia o no hubo cambios";
            }
        } catch (Exception $e) {
            $_SESSION['error'] = "Error al actualizar la materia: " . $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_materias');
        exit;
        break;
    
    case 'eliminar_materia_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $id = $_GET['id'] ?? 0;
        
        try {
            // Verificar si la materia está siendo usada por eventos
            $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM evento WHERE materia = ?");
            $stmt_check->execute([$id]);
            $eventos_count = $stmt_check->fetchColumn();
            
            if ($eventos_count > 0) {
                $_SESSION['error'] = "No se puede eliminar la materia porque está siendo usada por {$eventos_count} evento(s). Primero elimine o cambie la materia de los eventos relacionados.";
                header('Location: index.php?accion=crud_materias');
                exit;
            }
            
            // Si no hay eventos usando esta materia, proceder con la eliminación
            $stmt = $pdo->prepare("DELETE FROM materias WHERE cod_categoria = ?");
            $stmt->execute([$id]);
            
            if ($stmt->rowCount() > 0) {
                $_SESSION['mensaje_exito'] = "✅ Materia eliminada exitosamente";
            } else {
                $_SESSION['error'] = "No se pudo eliminar la materia";
            }
            
        } catch (Exception $e) {
            $_SESSION['error'] = "Error al eliminar la materia: " . $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_materias');
        exit;
        break;
    
    // Grados
    case 'guardar_grado_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $codigo = $_POST['codigo'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        
        // Validar que el código no esté vacío
        if (empty($codigo)) {
            $_SESSION['error'] = "El código del grado es requerido";
            header('Location: index.php?accion=crear_grado_admin');
            exit;
        }
        
        // Validar rango del código
        $cod_grado = intval($codigo);
        if ($cod_grado < 61 || $cod_grado > 115) {
            $_SESSION['error'] = "El código del grado debe estar entre 61 y 115";
            header('Location: index.php?accion=crear_grado_admin');
            exit;
        }
        
        // Verificar que el código no exista
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM grado WHERE cod_grado = ?");
        $stmt_check->execute([$cod_grado]);
        
        if ($stmt_check->fetchColumn() > 0) {
            $_SESSION['error'] = "El código '{$cod_grado}' ya existe. Por favor, use un código diferente.";
            header('Location: index.php?accion=crear_grado_admin');
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("INSERT INTO grado (cod_grado, descripcion_grado) VALUES (?, ?)");
            $stmt->execute([$cod_grado, $descripcion]);
            
            $_SESSION['mensaje_exito'] = "✅ Grado '{$descripcion}' creado exitosamente con código '{$cod_grado}'";
        } catch (Exception $e) {
            $_SESSION['error'] = "Error al crear el grado: " . $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_grados');
        exit;
        break;
    
    case 'actualizar_grado_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $id = $_POST['id'] ?? 0;
        $nombre = $_POST['nombre'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        
        $stmt = $pdo->prepare("UPDATE grado SET nom_grado = ?, descripcion_grado = ? WHERE cod_grado = ?");
        $stmt->execute([$nombre, $descripcion, $id]);
        
        header('Location: index.php?accion=crud_grados');
        exit;
        break;
    
    case 'eliminar_grado_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $id = $_GET['id'] ?? 0;
        
        try {
            // Verificar si el grado está siendo usada por personas
            $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM persona WHERE cod_grado = ?");
            $stmt_check->execute([$id]);
            $personas_count = $stmt_check->fetchColumn();
            
            if ($personas_count > 0) {
                $_SESSION['error'] = "No se puede eliminar el grado porque está siendo usado por {$personas_count} persona(s). Primero cambie el grado de las personas relacionadas.";
                header('Location: index.php?accion=crud_grados');
                exit;
            }
            
            // Si no hay personas usando este grado, proceder con la eliminación
            $stmt = $pdo->prepare("DELETE FROM grado WHERE cod_grado = ?");
            $stmt->execute([$id]);
            
            if ($stmt->rowCount() > 0) {
                $_SESSION['mensaje_exito'] = "✅ Grado eliminado exitosamente";
            } else {
                $_SESSION['error'] = "No se pudo eliminar el grado";
            }
            
        } catch (Exception $e) {
            $_SESSION['error'] = "Error al eliminar el grado: " . $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_grados');
        exit;
        break;
    
    // Ciudades
    case 'guardar_ciudad_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $codigo = $_POST['codigo'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        
        // Validar que el código no esté vacío
        if (empty($codigo)) {
            $_SESSION['error'] = "El código de la ciudad es requerido";
            header('Location: index.php?accion=crear_ciudad_admin');
            exit;
        }
        
        // Convertir a mayúsculas y validar longitud
        $cod_ciudad = strtoupper(trim($codigo));
        if (strlen($cod_ciudad) > 2) {
            $_SESSION['error'] = "El código no puede tener más de 2 caracteres";
            header('Location: index.php?accion=crear_ciudad_admin');
            exit;
        }
        
        // Verificar que el código no exista
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM ciudad WHERE cod_ciudad = ?");
        $stmt_check->execute([$cod_ciudad]);
        
        if ($stmt_check->fetchColumn() > 0) {
            $_SESSION['error'] = "El código '{$cod_ciudad}' ya existe. Por favor, use un código diferente.";
            header('Location: index.php?accion=crear_ciudad_admin');
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("INSERT INTO ciudad (cod_ciudad, descripcion) VALUES (?, ?)");
            $stmt->execute([$cod_ciudad, $descripcion]);
            
            $_SESSION['mensaje_exito'] = "✅ Ciudad '{$descripcion}' creada exitosamente con código '{$cod_ciudad}'";
        } catch (Exception $e) {
            $_SESSION['error'] = "Error al crear la ciudad: " . $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_ciudades');
        exit;
        break;
    
    case 'actualizar_ciudad_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $id = $_POST['id'] ?? 0;
        $nombre = $_POST['nombre'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        
        $stmt = $pdo->prepare("UPDATE ciudad SET nom_ciudad = ?, descripcion_ciudad = ? WHERE cod_ciudad = ?");
        $stmt->execute([$nombre, $descripcion, $id]);
        
        header('Location: index.php?accion=crud_ciudades');
        exit;
        break;
    
    case 'eliminar_ciudad_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $id = $_GET['id'] ?? 0;
        
        try {
            // Verificar si la ciudad está siendo usada por personas
            $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM persona WHERE ciudad = ?");
            $stmt_check->execute([$id]);
            $personas_count = $stmt_check->fetchColumn();
            
            if ($personas_count > 0) {
                $_SESSION['error'] = "No se puede eliminar la ciudad porque está siendo usada por {$personas_count} persona(s). Primero cambie la ciudad de las personas relacionadas.";
                header('Location: index.php?accion=crud_ciudades');
                exit;
            }
            
            // Si no hay personas usando esta ciudad, proceder con la eliminación
            $stmt = $pdo->prepare("DELETE FROM ciudad WHERE cod_ciudad = ?");
            $stmt->execute([$id]);
            
            if ($stmt->rowCount() > 0) {
                $_SESSION['mensaje_exito'] = "✅ Ciudad eliminada exitosamente";
            } else {
                $_SESSION['error'] = "No se pudo eliminar la ciudad";
            }
            
        } catch (Exception $e) {
            $_SESSION['error'] = "Error al eliminar la ciudad: " . $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_ciudades');
        exit;
        break;
    
    // === SISTEMA DE CONTACTO ===
    case 'contacto':
        include '../src/vistas/contacto.php';
        break;
    
    // === FUNCIONALIDADES DE ACUDIENTE ===
    case 'dashboard_acudiente':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ACU') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/acudiente/dashboard.php';
        break;
    
    case 'ver_estudiante_acudiente':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ACU') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/acudiente/ver_estudiante.php';
        break;
    
    case 'eventos_estudiante_acudiente':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ACU') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/acudiente/eventos_estudiante.php';
        break;
    
    case 'editar_perfil_acudiente':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ACU') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/acudiente/editar_perfil.php';
        break;
    
    case 'actualizar_perfil_acudiente':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ACU') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            $acudiente_id = $_SESSION['usuario_id'];
            $nom_user = $_POST['nom_user'] ?? '';
            $correo_user = $_POST['correo_user'] ?? '';
            $telef_user = $_POST['telef_user'] ?? null;
            $ciudad = $_POST['ciudad'] ?? null;
            
            $stmt = $pdo->prepare("UPDATE persona SET nom_user = ?, correo_user = ?, telef_user = ?, ciudad = ? WHERE id_user = ? AND tipo_persona = 'ACU'");
            $stmt->execute([$nom_user, $correo_user, $telef_user, $ciudad, $acudiente_id]);
            
            $_SESSION['usuario_nombre'] = $nom_user;
            $_SESSION['usuario_email'] = $correo_user;
            $_SESSION['success'] = 'Perfil actualizado exitosamente';
            
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al actualizar perfil: ' . $e->getMessage();
        }
        
        header('Location: index.php?accion=editar_perfil_acudiente');
        exit;
        break;
    
    // === FUNCIONALIDADES DE DOCENTE ===
    case 'dashboard_docente':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'DOC') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/docente/dashboard.php';
        break;
    
    case 'ver_estudiantes_docente':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'DOC') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/docente/ver_estudiantes.php';
        break;
    
    case 'estudiantes_grupo_docente':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'DOC') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/docente/estudiantes_grupo.php';
        break;
    
    case 'registrar_asistencia_docente':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'DOC') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/docente/registrar_asistencia.php';
        break;
        
    case 'registrar_asistencia_qr_docente':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'DOC') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Procesar registro de asistencia por QR
            $evento_id = $_POST['cod_evento'] ?? '';
            $estudiante_id = $_POST['id_user'] ?? '';
            $docente_id = $_POST['docente_id'] ?? '';
            
            if ($evento_id && $estudiante_id && $docente_id) {
                require_once '../src/controllers/DocenteController.php';
                $docenteController = new DocenteController($pdo);
                $resultado = $docenteController->registrarAsistenciaQR($evento_id, $estudiante_id, $docente_id);
                
                // Agregar estadísticas actualizadas al resultado
                if ($resultado['success']) {
                    $stats = $docenteController->getEstadisticasEvento($evento_id);
                    $resultado['estadisticas'] = $stats;
                }
                
                header('Content-Type: application/json');
                echo json_encode($resultado);
                exit;
            } else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
                exit;
            }
        } else {
            include '../src/vistas/docente/registrar_asistencia_qr.php';
        }
        break;
        
    case 'verificar_asistencia_docente':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'DOC') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $evento_id = $_POST['cod_evento'] ?? '';
            $estudiante_id = $_POST['id_user'] ?? '';
            
            if ($evento_id && $estudiante_id) {
                require_once '../src/controllers/DocenteController.php';
                $docenteController = new DocenteController($pdo);
                $asistencia = $docenteController->verificarAsistenciaExistente($evento_id, $estudiante_id);
                
                header('Content-Type: application/json');
                echo json_encode([
                    'existe' => $asistencia ? true : false,
                    'asistencia' => $asistencia
                ]);
                exit;
            } else {
                header('Content-Type: application/json');
                echo json_encode(['existe' => false, 'error' => 'Datos incompletos']);
                exit;
            }
        }
        break;
    
    case 'solicitar_evento_docente':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'DOC') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/docente/solicitar_evento.php';
        break;
    
    case 'mis_peticiones_docente':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'DOC') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/docente/mis_peticiones.php';
        break;
    
    case 'ver_historial_estudiante_docente':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'DOC') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/docente/ver_historial_estudiante.php';
        break;
    
    case 'registrar_asistencia_estudiante_docente':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'DOC') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/docente/registrar_asistencia_estudiante.php';
        break;
    
    // === FUNCIONALIDADES DE ESTUDIANTE ===
    case 'dashboard_estudiante':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'EST') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/estudiante/dashboard.php';
        break;
    
    case 'mis_eventos':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'EST') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/estudiante/mis_eventos.php';
        break;
    
    case 'eventos_disponibles':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'EST') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/estudiante/eventos_disponibles.php';
        break;
    
    
    case 'mi_perfil':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'EST') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/estudiante/mi_perfil.php';
        break;
    
    case 'mi_asistencia':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'EST') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/estudiante/mi_asistencia.php';
        break;
    
    case 'mi_historial':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'EST') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/estudiante/mi_historial.php';
        break;
    
    case 'mis_certificados':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'EST') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/estudiante/mis_certificados.php';
        break;
    
    case 'mi_qr':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'EST') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/estudiante/mi_qr.php';
        break;
    
    case 'ayuda_estudiante':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'EST') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/estudiante/ayuda_estudiante.php';
        break;
    
    case 'inscribirse_evento':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'EST') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $evento_id = $_GET['id'] ?? '';
        if ($evento_id) {
            try {
                // Verificar si ya está inscrito
                $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM participante WHERE id_user = ? AND cod_evento = ?");
                $stmt->execute([$_SESSION['usuario_id'], $evento_id]);
                $ya_inscrito = $stmt->fetch()['total'] > 0;
                
                if (!$ya_inscrito) {
                    // Inscribir al estudiante
                    $stmt = $pdo->prepare("INSERT INTO participante (id_user, cod_evento) VALUES (?, ?)");
                    $stmt->execute([$_SESSION['usuario_id'], $evento_id]);
                    $_SESSION['success'] = 'Te has inscrito exitosamente en el evento';
                } else {
                    $_SESSION['error'] = 'Ya estás inscrito en este evento';
                }
            } catch (Exception $e) {
                $_SESSION['error'] = 'Error al inscribirse: ' . $e->getMessage();
            }
        }
        
        header('Location: index.php?accion=eventos_disponibles');
        exit;
        break;
    
    case 'cancelar_inscripcion':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'EST') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $evento_id = $_GET['id'] ?? '';
        if ($evento_id) {
            try {
                $stmt = $pdo->prepare("DELETE FROM participante WHERE id_user = ? AND cod_evento = ?");
                $stmt->execute([$_SESSION['usuario_id'], $evento_id]);
                $_SESSION['success'] = 'Has cancelado tu inscripción exitosamente';
            } catch (Exception $e) {
                $_SESSION['error'] = 'Error al cancelar inscripción: ' . $e->getMessage();
            }
        }
        
        header('Location: index.php?accion=eventos_disponibles');
        exit;
        break;
    
    
    
    case 'actualizar_perfil_estudiante':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'EST') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            $estudiante_id = $_SESSION['usuario_id'];
            $nom_user = $_POST['nombre'] ?? '';
            $correo_user = $_POST['email'] ?? '';
            $telef_user = $_POST['telefono'] ?? null;
            $ciudad = $_POST['ciudad'] ?? null;
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            
            // Validar contraseña si se proporciona
            if ($password && $password !== $confirm_password) {
                $_SESSION['error'] = 'Las contraseñas no coinciden';
                header('Location: index.php?accion=mi_perfil');
                exit;
            }
            
            // Actualizar datos básicos
            if ($password) {
                $stmt = $pdo->prepare("UPDATE persona SET nom_user = ?, correo_user = ?, telef_user = ?, ciudad = ?, contrasena_user = ? WHERE id_user = ? AND tipo_persona = 'EST'");
                $stmt->execute([$nom_user, $correo_user, $telef_user, $ciudad, $password, $estudiante_id]);
            } else {
                $stmt = $pdo->prepare("UPDATE persona SET nom_user = ?, correo_user = ?, telef_user = ?, ciudad = ? WHERE id_user = ? AND tipo_persona = 'EST'");
                $stmt->execute([$nom_user, $correo_user, $telef_user, $ciudad, $estudiante_id]);
            }
            
            $_SESSION['usuario_nombre'] = $nom_user;
            $_SESSION['usuario_email'] = $correo_user;
            $_SESSION['success'] = 'Perfil actualizado exitosamente';
            
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al actualizar perfil: ' . $e->getMessage();
        }
        
        header('Location: index.php?accion=mi_perfil');
        exit;
        break;
    
    case 'actualizar_acudiente_estudiante':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'EST') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            $estudiante_id = $_SESSION['usuario_id'];
            $nom_acudiente = $_POST['nom_acudiente'] ?? '';
            $cc_acudiente = $_POST['cc_acudiente'] ?? null;
            $telef_acudiente = $_POST['telef_acudiente'] ?? null;
            $telef_acudiente_dos = $_POST['telef_acudiente_dos'] ?? null;
            $correo_acudiente = $_POST['correo_acudiente'] ?? '';
            
            $stmt = $pdo->prepare("UPDATE persona SET nom_acudiente = ?, cc_acudiente = ?, telef_acudiente = ?, telef_acudiente_dos = ?, correo_acudiente = ? WHERE id_user = ? AND tipo_persona = 'EST'");
            $stmt->execute([$nom_acudiente, $cc_acudiente, $telef_acudiente, $telef_acudiente_dos, $correo_acudiente, $estudiante_id]);
            
            $_SESSION['success'] = 'Información del acudiente actualizada exitosamente';
            
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al actualizar información del acudiente: ' . $e->getMessage();
        }
        
        header('Location: index.php?accion=mi_perfil');
        exit;
        break;
    
    // === NUEVAS ACCIONES QR ORGANIZADAS ===
    case 'qr_generar_masivo_grado':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        require_once '../src/controllers/QRSystemController.php';
        $qrSystem = new QRSystemController($pdo);
        
        $gradoId = $_POST['grado_id'] ?? '';
        $opcion = $_POST['opcion'] ?? 'todos';
        $resultado = $qrSystem->generarMasivo('grado', $gradoId, $opcion);
        
        if ($resultado['success']) {
            $_SESSION['mensaje_exito'] = $resultado['message'];
        } else {
            $_SESSION['mensaje_error'] = $resultado['message'];
        }
        
        header('Location: index.php?accion=qr_generar_masivo');
        exit;
        break;
    
    case 'qr_generar_masivo_tipo':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        require_once '../src/controllers/QRSystemController.php';
        $qrSystem = new QRSystemController($pdo);
        
        $tipoPersona = $_POST['tipo_persona'] ?? '';
        $opcion = $_POST['opcion'] ?? 'todos';
        $resultado = $qrSystem->generarMasivo('tipo_persona', $tipoPersona, $opcion);
        
        if ($resultado['success']) {
            $_SESSION['mensaje_exito'] = $resultado['message'];
        } else {
            $_SESSION['mensaje_error'] = $resultado['message'];
        }
        
        header('Location: index.php?accion=qr_generar_masivo');
        exit;
        break;
    
    case 'qr_generar_masivo_todos_estudiantes':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        require_once '../src/controllers/QRSystemController.php';
        $qrSystem = new QRSystemController($pdo);
        
        $resultado = $qrSystem->generarMasivo('todos_estudiantes', null);
        
        if ($resultado['success']) {
            $_SESSION['mensaje_exito'] = $resultado['message'];
        } else {
            $_SESSION['mensaje_error'] = $resultado['message'];
        }
        
        header('Location: index.php?accion=qr_generar_masivo');
        exit;
        break;
    
    case 'qr_generar_masivo_todos_eventos':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        require_once '../src/controllers/QRSystemController.php';
        $qrSystem = new QRSystemController($pdo);
        
        $resultado = $qrSystem->generarMasivo('todos_eventos', null);
        
        if ($resultado['success']) {
            $_SESSION['mensaje_exito'] = $resultado['message'];
        } else {
            $_SESSION['mensaje_error'] = $resultado['message'];
        }
        
        header('Location: index.php?accion=qr_generar_masivo');
        exit;
        break;
    
    case 'qr_eliminar':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        require_once '../src/controllers/QRSystemController.php';
        $qrSystem = new QRSystemController($pdo);
        
        $tipo = $_POST['tipo'] ?? $_GET['tipo'] ?? '';
        $id = $_POST['id'] ?? $_GET['id'] ?? '';
        $resultado = $qrSystem->gestionarQR('eliminar', $tipo, $id);
        
        if ($resultado['success']) {
            $_SESSION['mensaje_exito'] = $resultado['message'];
        } else {
            $_SESSION['mensaje_error'] = $resultado['message'];
        }
        
        // Redireccionar manteniendo el tipo original (plural)
        $tipo_original = ($tipo === 'persona') ? 'personas' : 'eventos';
        header('Location: index.php?accion=qr_lista&tipo=' . $tipo_original);
        exit;
        break;
    
    case 'obtener_personas':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'No autorizado']);
            exit;
        }
        
        $tipo = $_GET['tipo'] ?? '';
        $grado = $_GET['grado'] ?? '';
        
        try {
            if ($tipo === 'EST' && $grado) {
                $stmt = $pdo->prepare("
                    SELECT p.id_user, p.nom_user as nombre_user, '' as apellido_user, p.correo_user, p.telef_user as telefono_user, p.tipo_persona, g.descripcion as nombre_grado
                    FROM persona p 
                    LEFT JOIN grado g ON p.cod_grado = g.cod_grado
                    WHERE p.tipo_persona = 'EST' AND p.cod_grado = ?
                    ORDER BY p.nom_user
                ");
                $stmt->execute([$grado]);
            } else {
                $stmt = $pdo->prepare("
                    SELECT p.id_user, p.nom_user as nombre_user, '' as apellido_user, p.correo_user, p.telef_user as telefono_user, p.tipo_persona, g.descripcion as nombre_grado
                    FROM persona p 
                    LEFT JOIN grado g ON p.cod_grado = g.cod_grado
                    WHERE p.tipo_persona = ?
                    ORDER BY p.nom_user
                ");
                $stmt->execute([$tipo]);
            }
            
            $personas = $stmt->fetchAll();
            header('Content-Type: application/json');
            echo json_encode($personas);
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Error al obtener personas']);
        }
        exit;
        break;
    
    case 'generar_qr_individual':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        require_once '../src/controllers/QRSystemController.php';
        $qrSystem = new QRSystemController($pdo);
        
        $idUser = $_POST['id_user'] ?? $_GET['id_user'] ?? '';
        $tipoPersona = $_POST['tipo_persona'] ?? $_GET['tipo_persona'] ?? '';
        $grado = $_POST['grado'] ?? $_GET['grado'] ?? '';
        
        if ($idUser) {
            // Verificar si ya existe un QR para esta persona
            $stmt = $pdo->prepare("SELECT nom_user, codigo_qr FROM persona WHERE id_user = ?");
            $stmt->execute([$idUser]);
            $persona = $stmt->fetch();
            
            if ($persona) {
                $nombre_persona = $persona['nom_user'];
                $qr_existente = $persona['codigo_qr'];
                
                if ($qr_existente && $qr_existente !== '') {
                    // Ya existe un QR - generar nuevo (sobrescribir)
                    $resultado = $qrSystem->gestionarQR('generar', 'persona', $idUser);
                    
                    if ($resultado['success']) {
                        $_SESSION['mensaje_exito'] = "✅ QR sobrescrito exitosamente para {$nombre_persona}";
                    } else {
                        $_SESSION['mensaje_error'] = "❌ Error al sobrescribir QR: " . $resultado['message'];
                    }
                } else {
                    // No existe QR - generar nuevo
                    $resultado = $qrSystem->gestionarQR('generar', 'persona', $idUser);
                    
                    if ($resultado['success']) {
                        $_SESSION['mensaje_exito'] = "✅ QR generado exitosamente para {$nombre_persona}";
                    } else {
                        $_SESSION['mensaje_error'] = "❌ Error al generar QR: " . $resultado['message'];
                    }
                }
            } else {
                $_SESSION['mensaje_error'] = "❌ Persona no encontrada";
            }
        } else {
            $_SESSION['mensaje_error'] = "❌ Debe seleccionar una persona";
        }
        
        // Redireccionar a la página de origen
        $from = $_GET['from'] ?? '';
        
        if ($from === 'ver_persona') {
            // Si se originó desde ver_persona_admin, mantener esa página
            $redirect_url = 'index.php?accion=ver_persona_admin&id=' . $idUser;
        } elseif ($from === 'crud_personas') {
            // Si se originó desde crud_personas, mantener esa página
            $redirect_url = 'index.php?accion=crud_personas';
        } else {
            // Por defecto, ir a crud_personas
            $redirect_url = 'index.php?accion=crud_personas';
        }
        
        header('Location: ' . $redirect_url);
        exit;
        break;
    
    case 'sobrescribir_qr':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $idUser = $_POST['id_user'] ?? '';
        
        if ($idUser) {
            require_once '../src/controllers/QRSystemController.php';
            $qrSystem = new QRSystemController($pdo);
            
            // Obtener nombre de la persona
            $stmt = $pdo->prepare("SELECT nom_user FROM persona WHERE id_user = ?");
            $stmt->execute([$idUser]);
            $persona = $stmt->fetch();
            
            if ($persona) {
                $nombre_persona = $persona['nom_user'];
                
                // Generar nuevo QR (sobrescribir)
                $resultado = $qrSystem->gestionarQR('generar', 'persona', $idUser);
                
                if ($resultado['success']) {
                    $_SESSION['mensaje_exito'] = "✅ QR sobrescrito exitosamente para {$nombre_persona}";
                } else {
                    $_SESSION['mensaje_error'] = "❌ Error al sobrescribir QR: " . $resultado['message'];
                }
            } else {
                $_SESSION['mensaje_error'] = "❌ Persona no encontrada";
            }
        } else {
            $_SESSION['mensaje_error'] = "❌ ID de persona no válido";
        }
        
        // Mantener en la página de generación QR con parámetros
        $redirect_url = 'index.php?accion=qr_generar';
        if (isset($_POST['tipo_persona'])) {
            $redirect_url .= '&tipo=' . $_POST['tipo_persona'];
        }
        if (isset($_POST['grado']) && $_POST['grado'] !== '') {
            $redirect_url .= '&grado=' . $_POST['grado'];
        }
        header('Location: ' . $redirect_url);
        exit;
        break;
    
    // === PÁGINA POR DEFECTO ===
    // === NUEVAS FUNCIONALIDADES ADMINISTRATIVAS ===
    
    // Gestión de Tipos de Persona
    case 'crud_tipos_persona':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/crud_tipos_persona.php';
        break;
    
    // Gestión de Tipos de Jornada
    case 'crud_tipos_jornada':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/crud_tipos_jornada.php';
        break;
    
    // Gestión de Participantes
    case 'crud_participantes':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/crud_participantes.php';
        break;
    
    // Gestión de Peticiones de Eventos
    case 'crud_peticiones_eventos':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/crud_peticiones_eventos.php';
        break;
    
    // Gestión de Mensajes de Contacto
    case 'crud_mensajes_contacto':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/crud_mensajes_contacto.php';
        break;
    
    // === PROCESAMIENTO DE NUEVAS FUNCIONALIDADES ===
    
    // Ciudades
    case 'crear_ciudad':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            require_once '../src/controllers/CiudadController.php';
            $ciudadController = new CiudadController($pdo);
            
            $datos = [
                'cod_ciudad' => $_POST['cod_ciudad'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? ''
            ];
            
            $ciudadController->crearCiudad($datos);
            $_SESSION['success'] = 'Ciudad creada exitosamente';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_ciudades');
        exit;
        break;
    
    case 'editar_ciudad':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            require_once '../src/controllers/CiudadController.php';
            $ciudadController = new CiudadController($pdo);
            
            $codigo_original = $_POST['cod_ciudad_original'] ?? '';
            $datos = [
                'cod_ciudad' => $_POST['cod_ciudad'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? ''
            ];
            
            $ciudadController->actualizarCiudad($codigo_original, $datos);
            $_SESSION['success'] = 'Ciudad actualizada exitosamente';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_ciudades');
        exit;
        break;
    
    case 'eliminar_ciudad':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            require_once '../src/controllers/CiudadController.php';
            $ciudadController = new CiudadController($pdo);
            
            $codigo = $_POST['cod_ciudad'] ?? '';
            $ciudadController->eliminarCiudad($codigo);
            $_SESSION['success'] = 'Ciudad eliminada exitosamente';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_ciudades');
        exit;
        break;
    
    // Tipos de Persona
    case 'crear_tipo_persona':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            require_once '../src/controllers/TipoPersonaController.php';
            $tipoController = new TipoPersonaController($pdo);
            
            $datos = [
                'cod_tipo' => $_POST['cod_tipo'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? ''
            ];
            
            $tipoController->crearTipoPersona($datos);
            $_SESSION['success'] = 'Tipo de persona creado exitosamente';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_tipos_persona');
        exit;
        break;
    
    case 'editar_tipo_persona':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            require_once '../src/controllers/TipoPersonaController.php';
            $tipoController = new TipoPersonaController($pdo);
            
            $codigo_original = $_POST['cod_tipo_original'] ?? '';
            $datos = [
                'cod_tipo' => $_POST['cod_tipo'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? ''
            ];
            
            $tipoController->actualizarTipoPersona($codigo_original, $datos);
            $_SESSION['success'] = 'Tipo de persona actualizado exitosamente';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_tipos_persona');
        exit;
        break;
    
    case 'eliminar_tipo_persona':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            require_once '../src/controllers/TipoPersonaController.php';
            $tipoController = new TipoPersonaController($pdo);
            
            $codigo = $_POST['cod_tipo'] ?? '';
            $tipoController->eliminarTipoPersona($codigo);
            $_SESSION['success'] = 'Tipo de persona eliminado exitosamente';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_tipos_persona');
        exit;
        break;
    
    // Tipos de Jornada
    case 'crear_tipo_jornada':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            require_once '../src/controllers/TipoJornadaController.php';
            $jornadaController = new TipoJornadaController($pdo);
            
            $datos = [
                'cod_jornada' => $_POST['cod_jornada'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? ''
            ];
            
            $jornadaController->crearTipoJornada($datos);
            $_SESSION['success'] = 'Tipo de jornada creado exitosamente';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_tipos_jornada');
        exit;
        break;
    
    case 'editar_tipo_jornada':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            require_once '../src/controllers/TipoJornadaController.php';
            $jornadaController = new TipoJornadaController($pdo);
            
            $codigo_original = $_POST['cod_jornada_original'] ?? '';
            $datos = [
                'cod_jornada' => $_POST['cod_jornada'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? ''
            ];
            
            $jornadaController->actualizarTipoJornada($codigo_original, $datos);
            $_SESSION['success'] = 'Tipo de jornada actualizado exitosamente';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_tipos_jornada');
        exit;
        break;
    
    case 'eliminar_tipo_jornada':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            require_once '../src/controllers/TipoJornadaController.php';
            $jornadaController = new TipoJornadaController($pdo);
            
            $codigo = $_POST['cod_jornada'] ?? '';
            $jornadaController->eliminarTipoJornada($codigo);
            $_SESSION['success'] = 'Tipo de jornada eliminado exitosamente';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_tipos_jornada');
        exit;
        break;
    
    // Participantes
    case 'agregar_participante':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            require_once '../src/controllers/ParticipanteController.php';
            $participanteController = new ParticipanteController($pdo);
            
            $id_user = $_POST['id_user'] ?? '';
            $cod_evento = $_POST['cod_evento'] ?? '';
            
            $participanteController->agregarParticipante($id_user, $cod_evento);
            $_SESSION['success'] = 'Participante agregado exitosamente';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_participantes');
        exit;
        break;
    
    case 'eliminar_participante':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            require_once '../src/controllers/ParticipanteController.php';
            $participanteController = new ParticipanteController($pdo);
            
            $id_user = $_POST['id_user'] ?? '';
            $cod_evento = $_POST['cod_evento'] ?? '';
            
            $participanteController->eliminarParticipante($id_user, $cod_evento);
            $_SESSION['success'] = 'Participante eliminado exitosamente';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_participantes');
        exit;
        break;
    
    // Peticiones de Eventos
    case 'aprobar_peticion_evento':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            require_once '../src/controllers/PeticionEventoController.php';
            $peticionController = new PeticionEventoController($pdo);
            
            $peticion_id = $_POST['peticion_id'] ?? '';
            $datosEvento = [
                'cod_evento' => $_POST['cod_evento'] ?? '',
                'aforo_max' => $_POST['aforo_max'] ?? 50,
                'duracion' => $_POST['duracion'] ?? '2 horas'
            ];
            
            $peticionController->aprobarPeticion($peticion_id, $datosEvento);
            $_SESSION['success'] = 'Petición aprobada y evento creado exitosamente';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_peticiones_eventos');
        exit;
        break;
    
    case 'rechazar_peticion_evento':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            require_once '../src/controllers/PeticionEventoController.php';
            $peticionController = new PeticionEventoController($pdo);
            
            $peticion_id = $_POST['peticion_id'] ?? '';
            $motivo = $_POST['motivo_rechazo'] ?? '';
            
            $peticionController->rechazarPeticion($peticion_id, $motivo);
            $_SESSION['success'] = 'Petición rechazada exitosamente';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_peticiones_eventos');
        exit;
        break;
    
    // Mensajes de Contacto
    case 'marcar_mensaje_leido':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            require_once '../src/controllers/MensajeContactoController.php';
            $mensajeController = new MensajeContactoController($pdo);
            
            $mensaje_id = $_POST['mensaje_id'] ?? '';
            $mensajeController->marcarLeido($mensaje_id);
            $_SESSION['success'] = 'Mensaje marcado como leído';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_mensajes_contacto');
        exit;
        break;
    
    case 'responder_mensaje_contacto':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            require_once '../src/controllers/MensajeContactoController.php';
            $mensajeController = new MensajeContactoController($pdo);
            
            $mensaje_id = $_POST['mensaje_id'] ?? '';
            $respuesta = $_POST['respuesta'] ?? '';
            $respondido_por = $_SESSION['usuario_nombre'] ?? 'Administrador';
            
            // Obtener información del mensaje original
            $stmt = $pdo->prepare("SELECT nombre, email, asunto FROM mensajes_contacto WHERE id = ?");
            $stmt->execute([$mensaje_id]);
            $mensaje_original = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$mensaje_original) {
                throw new Exception('Mensaje no encontrado');
            }
            
            // Responder mensaje en base de datos
            $mensajeController->responderMensaje($mensaje_id, $respuesta, $respondido_por);
            
            // Enviar correo de respuesta al usuario
            require_once '../src/controllers/EmailController.php';
            $emailController = new EmailController();
            $emailController->enviarRespuestaAdmin(
                $mensaje_original['nombre'],
                $mensaje_original['email'],
                $mensaje_original['asunto'],
                $respuesta,
                $respondido_por
            );
            
            $_SESSION['success'] = 'Respuesta enviada exitosamente. Se ha enviado un correo al usuario.';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_mensajes_contacto');
        exit;
        break;
    
    case 'archivar_mensaje_contacto':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        try {
            require_once '../src/controllers/MensajeContactoController.php';
            $mensajeController = new MensajeContactoController($pdo);
            
            $mensaje_id = $_POST['mensaje_id'] ?? '';
            $mensajeController->archivarMensaje($mensaje_id);
            $_SESSION['success'] = 'Mensaje archivado exitosamente';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: index.php?accion=crud_mensajes_contacto');
        exit;
        break;
    
    case 'contactanos':
        include '../src/vistas/contactanos.php';
        break;
    
    case 'enviar_contacto':
        $nombre = $_POST['nombre'] ?? '';
        $email = $_POST['email'] ?? '';
        $telefono = $_POST['telefono'] ?? '';
        $asunto = $_POST['asunto'] ?? '';
        $mensaje = $_POST['mensaje'] ?? '';
        $acepto = isset($_POST['acepto']) ? 1 : 0;
        
        // Validaciones
        if (empty($nombre) || empty($email) || empty($asunto) || empty($mensaje)) {
            $_SESSION['mensaje_error'] = 'Todos los campos obligatorios deben ser completados';
            header('Location: index.php?accion=contactanos');
            exit;
        }
        
        if (!$acepto) {
            $_SESSION['mensaje_error'] = 'Debe aceptar el uso de sus datos para continuar';
            header('Location: index.php?accion=contactanos');
            exit;
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['mensaje_error'] = 'El correo electrónico no es válido';
            header('Location: index.php?accion=contactanos');
            exit;
        }
        
        try {
            // Insertar mensaje en la base de datos
            $stmt = $pdo->prepare("
                INSERT INTO mensajes_contacto (nombre, email, telefono, asunto, mensaje, fecha_envio, estado) 
                VALUES (?, ?, ?, ?, ?, NOW(), 'pendiente')
            ");
            $stmt->execute([$nombre, $email, $telefono, $asunto, $mensaje]);
            
            // Enviar correos automáticos
            require_once '../src/controllers/EmailController.php';
            $emailController = new EmailController();
            
            // 1. Correo de confirmación al usuario
            $emailController->enviarConfirmacionRecepcion($nombre, $email, $asunto);
            
            // 2. Notificación al administrador
            $emailController->notificarNuevoMensaje($nombre, $email, $asunto, $mensaje);
            
            $_SESSION['mensaje_exito'] = '¡Mensaje enviado exitosamente! Hemos enviado un correo de confirmación a tu email. Te responderemos pronto.';
        } catch (Exception $e) {
            $_SESSION['mensaje_error'] = 'Error al enviar el mensaje: ' . $e->getMessage();
        }
        
        header('Location: index.php?accion=contactanos');
        exit;
        break;
    
    default:
        header('Location: index.php?accion=inicio');
        exit;
        break;
}
?> 