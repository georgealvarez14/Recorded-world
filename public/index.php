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
        include '../src/vistas/admin/qr_dashboard.php';
        break;
    
    case 'escanear_qr':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/escanear_qr.php';
        break;
    
    case 'procesar_qr_entrada':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            exit;
        }
        
        // Obtener datos JSON del POST
        $input = json_decode(file_get_contents('php://input'), true);
        $qr_code = $input['qr_code'] ?? '';
        
        if (empty($qr_code)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Código QR vacío']);
            exit;
        }
        
        try {
            // Decodificar el JSON del QR
            $qr_data = json_decode($qr_code, true);
            
            if (!$qr_data || !isset($qr_data['tipo']) || !isset($qr_data['id'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Código QR inválido']);
                exit;
            }
            
            // Verificar que sea un QR de persona
            if ($qr_data['tipo'] !== 'PERSONA') {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Este código QR no es válido para asistencia']);
                exit;
            }
            
            $persona_id = $qr_data['id'];
            
            // Verificar si la persona existe
            $stmt = $pdo->prepare("
                SELECT p.*, g.descripcion as nombre_grado
                FROM persona p 
                LEFT JOIN grado g ON p.cod_grado = g.cod_grado
                WHERE p.id_user = ?
            ");
            $stmt->execute([$persona_id]);
            $persona = $stmt->fetch();
            
            if (!$persona) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Persona no encontrada']);
                exit;
            }
            
            // Verificar si ya tiene asistencia hoy
            $fecha_hoy = date('Y-m-d');
            $stmt = $pdo->prepare("
                SELECT * FROM entrada_institucion 
                WHERE id_user = ? AND fecha_entrada = ?
            ");
            $stmt->execute([$persona_id, $fecha_hoy]);
            $asistencia_existente = $stmt->fetch();
            
            if ($asistencia_existente) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false, 
                    'message' => 'Ya se registró la asistencia de esta persona hoy',
                    'persona' => [
                        'nombre' => $persona['nom_user'],
                        'tipo_persona' => $persona['tipo_persona'],
                        'grado' => $persona['nombre_grado']
                    ]
                ]);
                exit;
            }
            
            // Determinar tipo de entrada
            $hora_actual = date('H:i:s');
            $hora_limite = '08:00:00'; // Hora límite para entrada normal
            
            $tipo_entrada = 'normal';
            if ($hora_actual > $hora_limite) {
                $tipo_entrada = 'tardanza';
            }
            
            // Determinar jornada
            $jornada = 'mañana';
            if (date('H') >= 12) {
                $jornada = 'tarde';
            }
            
            // Registrar asistencia
            $stmt = $pdo->prepare("
                INSERT INTO entrada_institucion 
                (id_user, fecha_entrada, hora_entrada, jornada, tipo_entrada, observaciones, fecha_registro) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([
                $persona_id,
                $fecha_hoy,
                $hora_actual,
                $jornada,
                $tipo_entrada,
                'Registrado por QR'
            ]);
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => 'Asistencia registrada exitosamente',
                'persona' => [
                    'nombre' => $persona['nom_user'],
                    'tipo_persona' => $persona['tipo_persona'],
                    'grado' => $persona['nombre_grado']
                ],
                'asistencia' => [
                    'tipo' => $tipo_entrada,
                    'jornada' => $jornada,
                    'hora' => $hora_actual
                ]
            ]);
            
        } catch (Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        exit;
        break;
    
    case 'qr_generar_masivo':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/qr_dashboard.php';
        break;
    
    case 'qr_lista':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/qr_dashboard.php';
        break;
    
    case 'qr_generar':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        include '../src/vistas/admin/qr_dashboard.php';
        break;
    
    // Mantener compatibilidad con sistema anterior
    case 'generar_qr':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        header('Location: index.php?accion=qr_dashboard');
        exit;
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
            $_SESSION['mensaje_exito'] = $resultado['message'];
        } else {
            $_SESSION['mensaje_error'] = $resultado['message'];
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
        
        header('Location: index.php?accion=qr_dashboard');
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
        
        header('Location: index.php?accion=qr_dashboard');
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
        
        header('Location: index.php?accion=qr_dashboard');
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
        
        $nombre = $_POST['nombre'] ?? '';
        $email = $_POST['email'] ?? '';
        $tipo = $_POST['tipo'] ?? '';
        $password = $_POST['password'] ?? '123456';
        $grupo = $_POST['grupo'] ?? null;
        $grado = $_POST['grado'] ?? null;
        $ciudad = $_POST['ciudad'] ?? null;
        $telefono = $_POST['telefono'] ?? null;
        
        $stmt = $pdo->prepare("INSERT INTO persona (nom_user, correo_user, contrasena_user, tipo_persona, grupo, cod_grado, ciudad, telef_user) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $email, $password, $tipo, $grupo, $grado, $ciudad, $telefono]);
        
        header('Location: index.php?accion=crud_personas');
        exit;
        break;
    
    case 'actualizar_persona_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $id = $_POST['id'] ?? 0;
        $nombre = $_POST['nombre'] ?? '';
        $email = $_POST['email'] ?? '';
        $tipo = $_POST['tipo'] ?? '';
        $grupo = $_POST['grupo'] ?? null;
        $grado = $_POST['grado'] ?? null;
        $ciudad = $_POST['ciudad'] ?? null;
        $telefono = $_POST['telefono'] ?? null;
        
        $stmt = $pdo->prepare("UPDATE persona SET nom_user = ?, correo_user = ?, tipo_persona = ?, grupo = ?, cod_grado = ?, ciudad = ?, telef_user = ? WHERE id_user = ?");
        $stmt->execute([$nombre, $email, $tipo, $grupo, $grado, $ciudad, $telefono, $id]);
        
        header('Location: index.php?accion=crud_personas');
        exit;
        break;
    
    case 'eliminar_persona_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $id = $_GET['id'] ?? 0;
        $stmt = $pdo->prepare("DELETE FROM persona WHERE id_user = ?");
        $stmt->execute([$id]);
        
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
        
        $codigo = $_POST['codigo'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        
        $stmt = $pdo->prepare("INSERT INTO materias (cod_categoria, descripcion) VALUES (?, ?)");
        $stmt->execute([$codigo, $descripcion]);
        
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
        
        $stmt = $pdo->prepare("UPDATE materias SET descripcion = ? WHERE cod_categoria = ?");
        $stmt->execute([$descripcion, $id]);
        
        header('Location: index.php?accion=crud_materias');
        exit;
        break;
    
    case 'eliminar_materia_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $id = $_GET['id'] ?? 0;
        $stmt = $pdo->prepare("DELETE FROM materias WHERE cod_categoria = ?");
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
        
        $codigo = $_POST['codigo'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        
        $stmt = $pdo->prepare("INSERT INTO grado (cod_grado, descripcion) VALUES (?, ?)");
        $stmt->execute([$codigo, $descripcion]);
        
        header('Location: index.php?accion=crud_grados');
        exit;
        break;
    
    case 'actualizar_grado_admin':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        $id = $_POST['id'] ?? 0;
        $descripcion = $_POST['descripcion'] ?? '';
        
        $stmt = $pdo->prepare("UPDATE grado SET descripcion = ? WHERE cod_grado = ?");
        $stmt->execute([$descripcion, $id]);
        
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
    
    case 'qr_generar_masivo_todos_acudientes':
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
            header('Location: index.php?accion=login');
            exit;
        }
        
        require_once '../src/controllers/QRSystemController.php';
        $qrSystem = new QRSystemController($pdo);
        
        $resultado = $qrSystem->generarMasivo('todos_acudientes', null);
        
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
                    SELECT p.id_user, p.nombre_user, p.apellido_user, p.correo_user, p.telefono_user, p.tipo_persona, g.nombre_grado
                    FROM persona p 
                    LEFT JOIN grado g ON p.id_grado = g.id_grado
                    WHERE p.tipo_persona = 'EST' AND p.id_grado = ?
                    ORDER BY p.nombre_user, p.apellido_user
                ");
                $stmt->execute([$grado]);
            } else {
                $stmt = $pdo->prepare("
                    SELECT p.id_user, p.nombre_user, p.apellido_user, p.correo_user, p.telefono_user, p.tipo_persona, g.nombre_grado
                    FROM persona p 
                    LEFT JOIN grado g ON p.id_grado = g.id_grado
                    WHERE p.tipo_persona = ?
                    ORDER BY p.nombre_user, p.apellido_user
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
        
        header('Location: index.php?accion=qr_dashboard');
        exit;
        break;
    
    // === PÁGINA POR DEFECTO ===
    default:
        header('Location: index.php?accion=inicio');
        exit;
        break;
}
?> 