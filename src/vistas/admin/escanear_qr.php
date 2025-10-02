<?php
// Verificar que el usuario es administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    header('Location: index.php?accion=login');
    exit;
}

// Obtener estadísticas de asistencia del día
$fecha_hoy = date('Y-m-d');
$stmt = $pdo->prepare("
    SELECT COUNT(*) as total_asistencias 
    FROM entrada_institucion 
    WHERE fecha_entrada = ?
");
$stmt->execute([$fecha_hoy]);
$total_asistencias = $stmt->fetch()['total_asistencias'];

// Obtener asistencias recientes
$stmt = $pdo->prepare("
    SELECT ei.*, p.nom_user, p.tipo_persona, g.descripcion as nombre_grado
    FROM entrada_institucion ei
    JOIN persona p ON CONVERT(ei.id_user USING utf8) = CONVERT(p.id_user USING utf8)
    LEFT JOIN grado g ON CONVERT(p.cod_grado USING utf8) = CONVERT(g.cod_grado USING utf8)
    WHERE ei.fecha_entrada = ?
    ORDER BY ei.fecha_registro DESC
    LIMIT 10
");
$stmt->execute([$fecha_hoy]);
$asistencias_recientes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escanear QR - Control de Acceso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/quagga/0.12.1/quagga.min.js"></script>
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --info-color: #17a2b8;
            --dark-bg: #1a1a2e;
            --accent-color: #0f3460;
            --neon-green: #00ff88;
            --neon-blue: #00d4ff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
            min-height: 100vh;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #ffffff;
            overflow-x: hidden;
        }

        /* Efectos de partículas de fondo */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 80%, rgba(0, 255, 136, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(0, 212, 255, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 40% 40%, rgba(255, 255, 255, 0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        .navbar {
            background: rgba(26, 26, 46, 0.95) !important;
            backdrop-filter: blur(20px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            background: linear-gradient(45deg, var(--neon-green), var(--neon-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .main-container {
            margin-top: 2rem;
            padding: 0 1rem;
        }

        .scanner-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 2.5rem;
            margin-bottom: 2rem;
            backdrop-filter: blur(20px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        .scanner-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--neon-green), var(--neon-blue), var(--neon-green));
            background-size: 200% 100%;
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        .stats-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            backdrop-filter: blur(20px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        }

        .recent-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
            backdrop-filter: blur(20px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        #scanner-container {
            position: relative;
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            border: 2px solid rgba(255, 255, 255, 0.1);
        }

        #scanner-container video {
            width: 100%;
            height: auto;
            border-radius: 18px;
            filter: brightness(1.1) contrast(1.1);
        }

        .scanner-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border: 3px solid var(--neon-green);
            border-radius: 18px;
            pointer-events: none;
            box-shadow: 0 0 30px rgba(0, 255, 136, 0.3);
        }

        .scanner-overlay::before {
            content: '';
            position: absolute;
            top: 30px;
            left: 30px;
            right: 30px;
            bottom: 30px;
            border: 2px solid rgba(0, 255, 136, 0.6);
            border-radius: 15px;
            box-shadow: inset 0 0 20px rgba(0, 255, 136, 0.2);
        }

        .scanner-overlay::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 200px;
            height: 200px;
            border: 2px solid rgba(0, 212, 255, 0.4);
            border-radius: 50%;
            animation: pulse-ring 2s ease-out infinite;
        }

        @keyframes pulse-ring {
            0% {
                transform: translate(-50%, -50%) scale(0.8);
                opacity: 1;
            }
            100% {
                transform: translate(-50%, -50%) scale(1.2);
                opacity: 0;
            }
        }

        .scanning-indicator {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(45deg, var(--neon-green), var(--neon-blue));
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(0, 255, 136, 0.3);
            animation: pulse-glow 2s ease-in-out infinite;
        }

        @keyframes pulse-glow {
            0%, 100% { 
                box-shadow: 0 5px 15px rgba(0, 255, 136, 0.3);
                transform: scale(1);
            }
            50% { 
                box-shadow: 0 8px 25px rgba(0, 255, 136, 0.6);
                transform: scale(1.05);
            }
        }

        .result-modal .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(20px);
        }

        .result-success {
            background: linear-gradient(135deg, #00ff88, #00d4ff);
            color: white;
        }

        .result-error {
            background: linear-gradient(135deg, #ff4757, #ff3838);
            color: white;
        }

        .result-warning {
            background: linear-gradient(135deg, #ffa502, #ff6348);
            color: white;
        }

        .person-info {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 15px;
            padding: 1.5rem;
            margin: 1rem 0;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-scan {
            background: linear-gradient(45deg, var(--neon-green), var(--neon-blue));
            border: none;
            color: white;
            padding: 1.2rem 2.5rem;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 255, 136, 0.3);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-scan:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0, 255, 136, 0.5);
            color: white;
        }

        .btn-scan:disabled {
            background: linear-gradient(45deg, #666, #888);
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .btn-stop {
            background: linear-gradient(45deg, #ff4757, #ff3838);
            box-shadow: 0 10px 30px rgba(255, 71, 87, 0.3);
        }

        .btn-stop:hover {
            box-shadow: 0 15px 40px rgba(255, 71, 87, 0.5);
        }

        .stats-item {
            text-align: center;
            padding: 1.5rem;
            position: relative;
        }

        .stats-number {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            background: linear-gradient(45deg, var(--neon-green), var(--neon-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stats-label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1rem;
            font-weight: 500;
        }

        .recent-item {
            border-left: 4px solid var(--neon-green);
            padding: 1.5rem;
            margin-bottom: 1rem;
            background: rgba(0, 255, 136, 0.05);
            border-radius: 0 15px 15px 0;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 255, 136, 0.1);
            transition: all 0.3s ease;
        }

        .recent-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 20px rgba(0, 255, 136, 0.2);
        }

        .recent-item.tardanza {
            border-left-color: var(--warning-color);
            background: rgba(255, 165, 2, 0.05);
            border-color: rgba(255, 165, 2, 0.1);
        }

        .recent-item.ausente {
            border-left-color: var(--danger-color);
            background: rgba(255, 71, 87, 0.05);
            border-color: rgba(255, 71, 87, 0.1);
        }

        .instruction-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
            backdrop-filter: blur(20px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .instruction-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            margin-bottom: 1rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .instruction-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }

        .instruction-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.2rem;
            background: linear-gradient(45deg, var(--neon-green), var(--neon-blue));
            color: white;
            box-shadow: 0 5px 15px rgba(0, 255, 136, 0.3);
        }

        .page-title {
            font-size: 3rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, var(--neon-green), var(--neon-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 30px rgba(0, 255, 136, 0.3);
        }

        .page-subtitle {
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.2rem;
            margin-bottom: 3rem;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--neon-green);
        }

        .badge {
            font-size: 0.8rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
        }

        .badge.bg-success {
            background: linear-gradient(45deg, var(--neon-green), #00d4ff) !important;
        }

        .badge.bg-warning {
            background: linear-gradient(45deg, var(--warning-color), #ffa502) !important;
        }

        .badge.bg-danger {
            background: linear-gradient(45deg, var(--danger-color), #ff3838) !important;
        }

        /* Animaciones adicionales */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .scanner-card, .stats-card, .recent-card, .instruction-card {
            animation: fadeInUp 0.6s ease-out;
        }

        .scanner-card {
            animation-delay: 0.1s;
        }

        .stats-card {
            animation-delay: 0.2s;
        }

        .instruction-card {
            animation-delay: 0.3s;
        }

        .recent-card {
            animation-delay: 0.4s;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }
            
            .scanner-card {
                padding: 1.5rem;
            }
            
            .stats-number {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-qrcode me-2"></i>Control de Acceso QR
            </a>
            
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php?accion=inicio">
                    <i class="fas fa-home me-2"></i>Dashboard
                </a>
                <span class="navbar-text me-3">
                    <i class="fas fa-user-shield me-2"></i>
                    <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>
                </span>
                <a class="nav-link" href="index.php?accion=logout">
                    <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <div class="container main-container">
        <!-- Título principal -->
        <div class="text-center mb-5">
            <h1 class="page-title">
                <i class="fas fa-qrcode me-3"></i>Control de Acceso QR
            </h1>
            <p class="page-subtitle">Sistema inteligente de escaneo para registro de asistencia</p>
        </div>

        <!-- Estadísticas del día -->
        <div class="stats-card">
            <div class="row">
                <div class="col-md-4">
                    <div class="stats-item">
                        <div class="stats-number"><?php echo $total_asistencias; ?></div>
                        <div class="stats-label">
                            <i class="fas fa-users me-2"></i>Asistencias Hoy
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-item">
                        <div class="stats-number"><?php echo date('H:i'); ?></div>
                        <div class="stats-label">
                            <i class="fas fa-clock me-2"></i>Hora Actual
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-item">
                        <div class="stats-number"><?php echo date('d/m/Y'); ?></div>
                        <div class="stats-label">
                            <i class="fas fa-calendar me-2"></i>Fecha
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scanner QR -->
        <div class="scanner-card">
            <div class="text-center mb-4">
                <h2 class="section-title">
                    <i class="fas fa-qrcode me-3"></i>Escanear Código QR
                </h2>
                <p class="text-white-50">Posiciona el código QR dentro del marco para escanear</p>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <div id="scanner-container">
                        <div id="scanner"></div>
                        <div class="scanner-overlay">
                            <div class="scanning-indicator">
                                <i class="fas fa-circle me-1"></i>Escaneando...
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="instruction-card">
                        <h5 class="section-title mb-4">
                            <i class="fas fa-info-circle me-2"></i>Instrucciones de Uso
                        </h5>
                        
                        <div class="instruction-item">
                            <div class="instruction-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Habilitar Cámara</h6>
                                <small class="text-white-50">Asegúrate de permitir el acceso a la cámara</small>
                            </div>
                        </div>
                        
                        <div class="instruction-item">
                            <div class="instruction-icon">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Posicionar QR</h6>
                                <small class="text-white-50">Coloca el código QR dentro del marco verde</small>
                            </div>
                        </div>
                        
                        <div class="instruction-item">
                            <div class="instruction-icon">
                                <i class="fas fa-lightbulb"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Buena Iluminación</h6>
                                <small class="text-white-50">Mantén una iluminación adecuada para mejor detección</small>
                            </div>
                        </div>
                        
                        <div class="instruction-item">
                            <div class="instruction-icon">
                                <i class="fas fa-hand-paper"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Dispositivo Estable</h6>
                                <small class="text-white-50">Mantén el dispositivo firme para evitar movimientos</small>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <button id="startScanner" class="btn btn-scan">
                                <i class="fas fa-play me-2"></i>Iniciar Escáner
                            </button>
                            <button id="stopScanner" class="btn btn-scan btn-stop mt-2" style="display: none;">
                                <i class="fas fa-stop me-2"></i>Detener Escáner
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Asistencias Recientes -->
        <div class="recent-card">
            <h5 class="section-title mb-4">
                <i class="fas fa-clock me-2"></i>Asistencias Recientes
            </h5>
            
            <?php if (empty($asistencias_recientes)): ?>
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-inbox fa-3x text-white-50"></i>
                    </div>
                    <h6 class="text-white-50 mb-2">No hay asistencias registradas hoy</h6>
                    <p class="text-white-50">Las asistencias aparecerán aquí una vez que se escaneen códigos QR</p>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($asistencias_recientes as $asistencia): ?>
                        <div class="col-lg-6 mb-3">
                            <div class="recent-item <?php echo $asistencia['tipo_entrada']; ?>">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1 text-white"><?php echo htmlspecialchars($asistencia['nom_user']); ?></h6>
                                        <small class="text-white-50">
                                            <i class="fas fa-user-tag me-1"></i>
                                            <?php echo $asistencia['tipo_persona']; ?>
                                            <?php if ($asistencia['nombre_grado']): ?>
                                                - <?php echo $asistencia['nombre_grado']; ?>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <div class="badge bg-<?php echo $asistencia['tipo_entrada'] === 'normal' ? 'success' : ($asistencia['tipo_entrada'] === 'tardanza' ? 'warning' : 'danger'); ?> mb-1">
                                            <i class="fas fa-<?php echo $asistencia['tipo_entrada'] === 'normal' ? 'check' : ($asistencia['tipo_entrada'] === 'tardanza' ? 'clock' : 'times'); ?> me-1"></i>
                                            <?php echo ucfirst($asistencia['tipo_entrada']); ?>
                                        </div>
                                        <div class="small text-white-50">
                                            <i class="fas fa-clock me-1"></i>
                                            <?php echo date('H:i', strtotime($asistencia['hora_entrada'])); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal de Resultado -->
    <div class="modal fade" id="resultModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content result-modal">
                <div class="modal-header border-0">
                    <h5 class="modal-title" id="resultTitle">
                        <i class="fas fa-check-circle me-2"></i>Resultado del Escaneo
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="resultBody">
                    <!-- Contenido dinámico -->
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let scannerActive = false;
        let currentScanner = null;

        document.getElementById('startScanner').addEventListener('click', startScanner);
        document.getElementById('stopScanner').addEventListener('click', stopScanner);

        function startScanner() {
            if (scannerActive) return;

            const startBtn = document.getElementById('startScanner');
            const stopBtn = document.getElementById('stopScanner');
            
            startBtn.disabled = true;
            startBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Iniciando...';

            Quagga.init({
                inputStream: {
                    name: "Live",
                    type: "LiveStream",
                    target: document.querySelector('#scanner'),
                    constraints: {
                        width: 640,
                        height: 480,
                        facingMode: "environment"
                    }
                },
                decoder: {
                    readers: [
                        "code_128_reader",
                        "ean_reader",
                        "ean_8_reader",
                        "code_39_reader",
                        "code_39_vin_reader",
                        "codabar_reader",
                        "upc_reader",
                        "upc_e_reader",
                        "i2of5_reader"
                    ]
                },
                locate: true,
                locator: {
                    patchSize: "medium",
                    halfSample: true
                }
            }, function(err) {
                if (err) {
                    console.error('Error inicializando Quagga:', err);
                    showResult('error', 'Error', 'No se pudo acceder a la cámara. Verifica los permisos.');
                    startBtn.disabled = false;
                    startBtn.innerHTML = '<i class="fas fa-play me-2"></i>Iniciar Escáner';
                    return;
                }
                
                Quagga.start();
                scannerActive = true;
                currentScanner = Quagga;
                
                startBtn.style.display = 'none';
                stopBtn.style.display = 'inline-block';
                
                // Detectar códigos
                Quagga.onDetected(function(data) {
                    const code = data.codeResult.code;
                    console.log('Código detectado:', code);
                    processQRCode(code);
                });
            });
        }

        function stopScanner() {
            if (currentScanner) {
                currentScanner.stop();
                currentScanner = null;
            }
            
            scannerActive = false;
            document.getElementById('startScanner').style.display = 'inline-block';
            document.getElementById('startScanner').disabled = false;
            document.getElementById('startScanner').innerHTML = '<i class="fas fa-play me-2"></i>Iniciar Escáner';
            document.getElementById('stopScanner').style.display = 'none';
            
            // Limpiar el contenedor
            document.querySelector('#scanner').innerHTML = '';
        }

        function processQRCode(code) {
            // Detener el escáner temporalmente
            if (currentScanner) {
                currentScanner.stop();
            }
            
            // Enviar código al servidor
            fetch('index.php?accion=procesar_qr_entrada', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ qr_code: code })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showResult('success', 'Asistencia Registrada', data.message, data.persona);
                } else {
                    showResult('error', 'Error', data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showResult('error', 'Error', 'Error de conexión con el servidor');
            })
            .finally(() => {
                // Reiniciar escáner después de 2 segundos
                setTimeout(() => {
                    if (scannerActive) {
                        startScanner();
                    }
                }, 2000);
            });
        }

        function showResult(type, title, message, persona = null) {
            const modal = new bootstrap.Modal(document.getElementById('resultModal'));
            const modalContent = document.querySelector('.result-modal .modal-content');
            const resultTitle = document.getElementById('resultTitle');
            const resultBody = document.getElementById('resultBody');
            
            // Limpiar clases anteriores
            modalContent.className = 'modal-content result-modal';
            modalContent.classList.add(`result-${type}`);
            
            // Configurar título
            const icon = type === 'success' ? 'check-circle' : (type === 'warning' ? 'exclamation-triangle' : 'times-circle');
            resultTitle.innerHTML = `<i class="fas fa-${icon} me-2"></i>${title}`;
            
            // Configurar contenido
            let bodyContent = `<p>${message}</p>`;
            
            if (persona) {
                bodyContent += `
                    <div class="person-info">
                        <h6><i class="fas fa-user me-2"></i>${persona.nombre}</h6>
                        <p class="mb-1"><strong>Tipo:</strong> ${persona.tipo_persona}</p>
                        ${persona.grado ? `<p class="mb-1"><strong>Grado:</strong> ${persona.grado}</p>` : ''}
                        <p class="mb-0"><strong>Hora:</strong> ${new Date().toLocaleTimeString()}</p>
                    </div>
                `;
            }
            
            resultBody.innerHTML = bodyContent;
            modal.show();
        }

        // Limpiar al cerrar la página
        window.addEventListener('beforeunload', function() {
            if (currentScanner) {
                currentScanner.stop();
            }
        });
    </script>
</body>
</html>
