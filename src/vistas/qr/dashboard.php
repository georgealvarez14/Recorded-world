<?php
/**
 * Dashboard Principal del Sistema QR
 * Diseño sencillo y limpio
 */

// Incluir controlador y navegación
require_once __DIR__ . '/../../controllers/QRSystemController.php';
$qrSystem = new QRSystemController($pdo);
$data = $qrSystem->dashboard();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Sistema QR - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-container {
            background: white;
            border-radius: 8px;
            margin: 20px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header-section {
            text-align: center;
            margin-bottom: 40px;
            padding: 30px;
            background: #007bff;
            border-radius: 8px;
            color: white;
        }

        .header-title {
            font-size: 2.5rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .header-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-left: 4px solid #007bff;
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: #007bff;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .actions-section {
            background: white;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
            color: #007bff;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
        }

        .quick-action {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
        }

        .quick-action:hover {
            border-color: #007bff;
            box-shadow: 0 4px 12px rgba(0,123,255,0.15);
            text-decoration: none;
            color: inherit;
        }

        .quick-action i {
            font-size: 2rem;
            margin-bottom: 10px;
            display: block;
        }

        .quick-action h6 {
            font-weight: 600;
            margin-bottom: 5px;
            color: #2c3e50;
        }

        .quick-action p {
            color: #6c757d;
            font-size: 0.85rem;
            margin: 0;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .content-card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .recent-item {
            display: flex;
            align-items: center;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .recent-item:hover {
            background: #f8f9fa;
            border-left-color: #007bff;
        }

        .recent-item:last-child {
            margin-bottom: 0;
        }

        .recent-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #007bff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            margin-right: 12px;
            font-size: 0.9rem;
        }

        .recent-info h6 {
            margin: 0 0 3px 0;
            color: #2c3e50;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .recent-info small {
            color: #6c757d;
            font-size: 0.8rem;
        }

        .form-section {
            background: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .form-control, .form-select {
            border-radius: 6px;
            border: 1px solid #ced4da;
            padding: 10px 12px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
        }

        .btn-primary {
            background: #007bff;
            border: none;
            border-radius: 6px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: #0056b3;
            transform: translateY(-1px);
        }

        .info-section {
            background: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .info-card h6 {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
        }

        .info-card h6 i {
            margin-right: 8px;
            color: #007bff;
        }

        .info-card ul {
            list-style: none;
            padding: 0;
        }

        .info-card li {
            padding: 6px 0;
            color: #6c757d;
            border-bottom: 1px solid #f1f3f4;
            font-size: 0.9rem;
        }

        .info-card li:last-child {
            border-bottom: none;
        }

        .info-card li::before {
            content: '•';
            color: #007bff;
            font-weight: bold;
            margin-right: 8px;
        }

        @media (max-width: 768px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
            
            .header-title {
                font-size: 2rem;
            }
            
            .main-container {
                margin: 10px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navegación -->
    <?php include __DIR__ . '/../../includes/qr_navigation.php'; ?>
    
    <div class="main-container">
        <!-- Header -->
        <div class="header-section">
            <h1 class="header-title">
                <i class="fas fa-qrcode me-2"></i>
                Sistema de Códigos QR
            </h1>
            <p class="header-subtitle">Gestión completa de códigos QR para personas y eventos</p>
        </div>
        
        <!-- Estadísticas Principales -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-user-graduate stat-icon"></i>
                <div class="stat-number"><?php echo $data['stats']['personas'] ?? 0; ?></div>
                <div class="stat-label">QR Personas</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar stat-icon"></i>
                <div class="stat-number"><?php echo $data['stats']['eventos'] ?? 0; ?></div>
                <div class="stat-label">QR Eventos</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-users stat-icon"></i>
                <div class="stat-number"><?php 
                $stmt = $pdo->query("SELECT COUNT(*) as total FROM persona WHERE tipo_persona = 'EST'");
                echo $stmt->fetch()['total'];
                ?></div>
                <div class="stat-label">Estudiantes</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar-check stat-icon"></i>
                <div class="stat-number"><?php 
                $stmt = $pdo->query("SELECT COUNT(*) as total FROM evento");
                echo $stmt->fetch()['total'];
                ?></div>
                <div class="stat-label">Eventos</div>
            </div>
        </div>
        
        <!-- Acciones Rápidas -->
        <div class="actions-section">
            <h2 class="section-title">
                <i class="fas fa-bolt"></i>
                Acciones Rápidas
            </h2>
            <div class="quick-actions">
                <a href="index.php?accion=qr_generar" class="quick-action">
                    <i class="fas fa-user-plus text-primary"></i>
                    <h6>Generar Individual</h6>
                    <p>Crear QR para una persona</p>
                </a>
                <a href="index.php?accion=qr_generar_masivo" class="quick-action">
                    <i class="fas fa-users text-success"></i>
                    <h6>Generar Masivo</h6>
                    <p>Crear QR para múltiples personas</p>
                </a>
                <a href="index.php?accion=qr_lista&tipo=personas" class="quick-action">
                    <i class="fas fa-list text-info"></i>
                    <h6>Ver QR Personas</h6>
                    <p>Gestionar QR de personas</p>
                </a>
                <a href="index.php?accion=qr_lista&tipo=eventos" class="quick-action">
                    <i class="fas fa-calendar text-warning"></i>
                    <h6>Ver QR Eventos</h6>
                    <p>Gestionar QR de eventos</p>
                </a>
                <a href="index.php?accion=qr_escaner" class="quick-action">
                    <i class="fas fa-camera text-danger"></i>
                    <h6>Escáner QR</h6>
                    <p>Escanear códigos QR</p>
                </a>
                <a href="index.php?accion=qr_estadisticas" class="quick-action">
                    <i class="fas fa-chart-bar text-secondary"></i>
                    <h6>Estadísticas</h6>
                    <p>Ver estadísticas detalladas</p>
                </a>
            </div>
        </div>
        
        <!-- Contenido Principal -->
        <div class="content-grid">
            <!-- QR Recientes -->
            <div class="content-card">
                <h3 class="section-title">
                    <i class="fas fa-clock"></i>
                    QR Recientes
                </h3>
                <?php if (!empty($data['recentQR'])): ?>
                    <?php foreach ($data['recentQR'] as $qr): ?>
                        <div class="recent-item">
                            <div class="recent-avatar">
                                <?php 
                                $nombre = $qr['nombre_user'] ?? 'Usuario';
                                echo strtoupper(substr($nombre, 0, 1)); 
                                ?>
                            </div>
                            <div class="recent-info">
                                <h6><?php 
                                    $nombre = $qr['nombre_user'] ?? 'Usuario';
                                    $apellido = $qr['apellido_user'] ?? '';
                                    echo trim($nombre . ' ' . $apellido);
                                ?></h6>
                                <small>
                                    <i class="fas fa-calendar me-1"></i>
                                    <?php 
                                    $fecha = $qr['fecha_generacion'] ?? null;
                                    if ($fecha && $fecha !== '0000-00-00 00:00:00') {
                                        echo date('d/m/Y H:i', strtotime($fecha));
                                    } else {
                                        echo 'Fecha no disponible';
                                    }
                                    ?>
                                </small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-qrcode fa-2x mb-2"></i>
                        <p>No hay QR recientes</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Generación por Grado -->
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-graduation-cap"></i>
                    Generar por Grado
                </h3>
                <form method="POST" action="index.php">
                    <input type="hidden" name="accion" value="qr_generar_masivo_grado">
                    <div class="mb-3">
                        <label for="grado" class="form-label">Seleccionar Grado:</label>
                        <select class="form-select" name="grado" id="grado" required>
                            <option value="">Selecciona un grado...</option>
                            <?php foreach ($data['grados'] as $grado): ?>
                                <?php
                                $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM persona WHERE tipo_persona = 'EST' AND cod_grado = ?");
                                $stmt->execute([$grado['cod_grado']]);
                                $total_estudiantes = $stmt->fetch()['total'];
                                ?>
                                <option value="<?php echo $grado['cod_grado']; ?>">
                                    <?php echo $grado['descripcion']; ?> (<?php echo $total_estudiantes; ?> estudiantes)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-qrcode me-2"></i>Generar QR para el Grado
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Información del Sistema -->
        <div class="info-section">
            <h3 class="section-title">
                <i class="fas fa-info-circle"></i>
                Información del Sistema
            </h3>
            <div class="info-grid">
                <div class="info-card">
                    <h6><i class="fas fa-user"></i>QR de Personas:</h6>
                    <ul>
                        <li>Contiene información de identificación</li>
                        <li>Se usa para control de asistencia</li>
                        <li>Incluye ID, nombre, tipo y grado</li>
                        <li>Se genera automáticamente</li>
                    </ul>
                </div>
                <div class="info-card">
                    <h6><i class="fas fa-calendar"></i>QR de Eventos:</h6>
                    <ul>
                        <li>Contiene información del evento</li>
                        <li>Se usa para registro de asistencia</li>
                        <li>Incluye código, nombre, fecha y ubicación</li>
                        <li>Se puede escanear en el evento</li>
                    </ul>
                </div>
                <div class="info-card">
                    <h6><i class="fas fa-cogs"></i>Funcionalidades:</h6>
                    <ul>
                        <li>Generación individual y masiva</li>
                        <li>Gestión completa de archivos</li>
                        <li>Estadísticas en tiempo real</li>
                        <li>Escáner integrado</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>