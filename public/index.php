<?php

// Iniciar sesión
session_start();

// Conectar a la base de datos
try {
    $pdo = new PDO("mysql:host=localhost;dbname=registro;charset=utf8", "root", "");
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

// Obtener la acción desde la URL
$accion = $_GET['accion'] ?? 'inicio';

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
        $resultado = $qrController->eliminarQRPersona($persona_id);
        
        if ($resultado['success']) {
            $_SESSION['mensaje_exito'] = $resultado['mensaje'];
        } else {
            $_SESSION['mensaje_error'] = $resultado['mensaje'];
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
    
    // FUNCIONALIDAD DE ELIMINACIÓN DESHABILITADA POR SEGURIDAD
    case 'eliminar_persona_admin':
        $_SESSION['mensaje_error'] = 'La funcionalidad de eliminación de personas ha sido deshabilitada por seguridad.';
        header('Location: index.php?accion=inicio');
        exit;
        break;
    
    // Eventos
    case 'guardar_evento_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $nombre = $_POST['nombre'] ?? '';
        $fecha = $_POST['fecha'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        $materia = $_POST['materia'] ?? null;
        $ubicacion = $_POST['ubicacion'] ?? '';
        
        $stmt = $pdo->prepare("INSERT INTO evento (nom_evento, fecha_inicio, descripcion_evento, cod_materia, ubicacion) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $fecha, $descripcion, $materia, $ubicacion]);
        
        header('Location: index.php?accion=crud_eventos');
        exit;
        break;
    
    case 'actualizar_evento_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $id = $_POST['id'] ?? 0;
        $nombre = $_POST['nombre'] ?? '';
        $fecha = $_POST['fecha'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        $materia = $_POST['materia'] ?? null;
        $ubicacion = $_POST['ubicacion'] ?? '';
        
        $stmt = $pdo->prepare("UPDATE evento SET nom_evento = ?, fecha_inicio = ?, descripcion_evento = ?, cod_materia = ?, ubicacion = ? WHERE cod_evento = ?");
        $stmt->execute([$nombre, $fecha, $descripcion, $materia, $ubicacion, $id]);
        
        header('Location: index.php?accion=crud_eventos');
        exit;
        break;
    
    case 'eliminar_evento_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $id = $_GET['id'] ?? 0;
        $stmt = $pdo->prepare("DELETE FROM evento WHERE cod_evento = ?");
        $stmt->execute([$id]);
        
        header('Location: index.php?accion=crud_eventos');
        exit;
        break;
    
    // Materias
    case 'guardar_materia_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $nombre = $_POST['nombre'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        
        $stmt = $pdo->prepare("INSERT INTO materia (nom_materia, descripcion_materia) VALUES (?, ?)");
        $stmt->execute([$nombre, $descripcion]);
        
        header('Location: index.php?accion=crud_materias');
        exit;
        break;
    
    case 'actualizar_materia_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $id = $_POST['id'] ?? 0;
        $nombre = $_POST['nombre'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        
        $stmt = $pdo->prepare("UPDATE materia SET nom_materia = ?, descripcion_materia = ? WHERE cod_materia = ?");
        $stmt->execute([$nombre, $descripcion, $id]);
        
        header('Location: index.php?accion=crud_materias');
        exit;
        break;
    
    case 'eliminar_materia_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $id = $_GET['id'] ?? 0;
        $stmt = $pdo->prepare("DELETE FROM materia WHERE cod_materia = ?");
        $stmt->execute([$id]);
        
        header('Location: index.php?accion=crud_materias');
        exit;
        break;
    
    // Grados
    case 'guardar_grado_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $nombre = $_POST['nombre'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        
        $stmt = $pdo->prepare("INSERT INTO grado (nom_grado, descripcion_grado) VALUES (?, ?)");
        $stmt->execute([$nombre, $descripcion]);
        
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
        $stmt = $pdo->prepare("DELETE FROM grado WHERE cod_grado = ?");
        $stmt->execute([$id]);
        
        header('Location: index.php?accion=crud_grados');
        exit;
        break;
    
    // Ciudades
    case 'guardar_ciudad_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $nombre = $_POST['nombre'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        
        $stmt = $pdo->prepare("INSERT INTO ciudad (nom_ciudad, descripcion_ciudad) VALUES (?, ?)");
        $stmt->execute([$nombre, $descripcion]);
        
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
        $stmt = $pdo->prepare("DELETE FROM ciudad WHERE cod_ciudad = ?");
        $stmt->execute([$id]);
        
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
        $resultado = $qrSystem->generarMasivo('grado', $gradoId);
        
        if ($resultado['success']) {
            $_SESSION['mensaje_exito'] = $resultado['message'];
        } else {
            $_SESSION['mensaje_error'] = $resultado['message'];
        }
        
        header('Location: index.php?accion=qr_dashboard');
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
        $resultado = $qrSystem->generarMasivo('tipo_persona', $tipoPersona);
        
        if ($resultado['success']) {
            $_SESSION['mensaje_exito'] = $resultado['message'];
        } else {
            $_SESSION['mensaje_error'] = $resultado['message'];
        }
        
        header('Location: index.php?accion=qr_dashboard');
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
        
        header('Location: index.php?accion=qr_dashboard');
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
        
        header('Location: index.php?accion=qr_dashboard');
        exit;
        break;
    
    case 'qr_eliminar':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        require_once '../src/controllers/QRSystemController.php';
        $qrSystem = new QRSystemController($pdo);
        
        $tipo = $_POST['tipo'] ?? '';
        $id = $_POST['id'] ?? '';
        $resultado = $qrSystem->gestionarQR('eliminar', $tipo, $id);
        
        if ($resultado['success']) {
            $_SESSION['mensaje_exito'] = $resultado['message'];
        } else {
            $_SESSION['mensaje_error'] = $resultado['message'];
        }
        
        header('Location: index.php?accion=qr_lista&tipo=' . $tipo);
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
        
        $idUser = $_POST['id_user'] ?? '';
        $idEvento = $_POST['id_evento'] ?? '';
        
        if ($idUser) {
            $resultado = $qrSystem->gestionarQR('generar', 'persona', $idUser);
        } elseif ($idEvento) {
            $resultado = $qrSystem->gestionarQR('generar', 'evento', $idEvento);
        } else {
            $resultado = ['success' => false, 'message' => 'Debe seleccionar una persona o evento'];
        }
        
        if ($resultado['success']) {
            $_SESSION['mensaje_exito'] = $resultado['message'];
        } else {
            $_SESSION['mensaje_error'] = $resultado['message'];
        }
        
        header('Location: index.php?accion=qr_generar');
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
            
            $mensajeController->responderMensaje($mensaje_id, $respuesta, $respondido_por);
            $_SESSION['success'] = 'Respuesta enviada exitosamente';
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
    
    default:
        header('Location: index.php?accion=inicio');
        exit;
        break;
}
?> 