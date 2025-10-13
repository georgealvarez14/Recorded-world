<?php
// Verificar que el usuario es administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    header('Location: index.php?accion=login');
    exit;
}

// Verificar si se obtuvo el evento correctamente
if (!isset($evento) || !$evento) {
    $_SESSION['error'] = 'Evento no encontrado';
    header('Location: index.php?accion=crud_eventos');
    exit;
}

// Verificar si tiene QR y obtener la ruta correcta
$tiene_qr = false;
$ruta_qr_correcta = '';
$ruta_web_qr = '';

if (isset($evento['qr']) && !empty($evento['qr'])) {
    $rutas_posibles = [
        $evento['qr'],
        '../' . $evento['qr'],
        __DIR__ . '/../../' . $evento['qr'],
        'uploads/qr/eventos/' . basename($evento['qr'])
    ];
    
    foreach ($rutas_posibles as $ruta) {
        if (file_exists($ruta)) {
            $tiene_qr = true;
            $ruta_qr_correcta = $ruta;
            
            // Convertir a ruta web accesible
            if (strpos($ruta, 'uploads/') === 0) {
                $ruta_web_qr = '/Recorded-world/' . $ruta;
            } elseif (strpos($ruta, '../uploads/') === 0) {
                $ruta_web_qr = '/Recorded-world/' . substr($ruta, 3);
            } else {
                // Fallback if path doesn't match expected patterns
                $ruta_web_qr = '/Recorded-world/' . $evento['qr'];
            }
            break;
        }
    }
}

// Obtener estadísticas del evento
$total_participantes = 0;
$total_asistentes = 0;

try {
    // Contar participantes
    $stmt_participantes = $pdo->prepare("SELECT COUNT(*) as total FROM participante WHERE cod_evento = ?");
    $stmt_participantes->execute([$evento['cod_evento']]);
    $resultado_participantes = $stmt_participantes->fetch();
    $total_participantes = $resultado_participantes['total'] ?? 0;
    
    // Contar asistentes
    $stmt_asistentes = $pdo->prepare("SELECT COUNT(*) as total FROM registro_participante WHERE cod_evento = ?");
    $stmt_asistentes->execute([$evento['cod_evento']]);
    $resultado_asistentes = $stmt_asistentes->fetch();
    $total_asistentes = $resultado_asistentes['total'] ?? 0;
} catch (Exception $e) {
    // Si las tablas no existen, continuar con valores por defecto
    $total_participantes = 0;
    $total_asistentes = 0;
}

// Determinar estado del evento
$fecha_evento = strtotime($evento['fecha_inicio']);
$hoy = time();

if ($fecha_evento < $hoy) {
    $status = 'finalizado';
    $status_text = 'Finalizado';
    $status_class = 'text-muted';
} elseif ($fecha_evento <= $hoy + (7 * 24 * 60 * 60)) {
    $status = 'proximo';
    $status_text = 'Próximo';
    $status_class = 'text-warning';
} else {
    $status = 'activo';
    $status_text = 'Activo';
    $status_class = 'text-success';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Evento - Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --info-color: #17a2b8;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: rgba(44, 62, 80, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }

        .main-container {
            margin-top: 2rem;
        }

        .page-header {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .info-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .qr-section {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .stats-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .qr-image {
            max-width: 200px;
            max-height: 200px;
            border: 2px solid #dee2e6;
            border-radius: 10px;
            padding: 10px;
            background: white;
        }

        .qr-status {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .qr-status.sin-qr {
            background: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
        }

        .qr-status.con-qr {
            background: rgba(39, 174, 96, 0.1);
            color: #27ae60;
        }

        .stat-item {
            text-align: center;
            padding: 1rem;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .info-row {
            padding: 0.75rem 0;
            border-bottom: 1px solid #f8f9fa;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 0.25rem;
        }

        .info-value {
            color: #6c757d;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-crown me-2"></i>Sistema de Eventos - ADMIN
            </a>
            
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php?accion=inicio">
                    <i class="fas fa-home me-2"></i>Dashboard
                </a>
                <a class="nav-link" href="index.php?accion=crud_eventos">
                    <i class="fas fa-calendar-alt me-2"></i>Eventos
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
        <!-- Mensajes -->
        <?php if (isset($_SESSION['mensaje_exito'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['mensaje_exito']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['mensaje_exito']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['mensaje_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $_SESSION['mensaje_error']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['mensaje_error']); ?>
        <?php endif; ?>

        <!-- Header de la página -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="mb-2">
                        <i class="fas fa-calendar-alt me-3"></i><?php echo htmlspecialchars($evento['nom_evento']); ?>
                    </h1>
                    <p class="text-muted mb-0">Detalles completos del evento</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="index.php?accion=crud_eventos" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-left me-2"></i>Volver a Eventos
                    </a>
                </div>
            </div>
        </div>

        <!-- Estadísticas del Evento -->
        <div class="stats-card">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number text-primary"><?php echo $total_participantes; ?></div>
                        <div class="stat-label">Participantes</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number text-success"><?php echo $total_asistentes; ?></div>
                        <div class="stat-label">Asistentes</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number <?php echo $status_class; ?>"><?php echo $status_text; ?></div>
                        <div class="stat-label">Estado</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number <?php echo $tiene_qr ? 'text-success' : 'text-danger'; ?>">
                            <?php echo $tiene_qr ? 'QR ✓' : 'Sin QR'; ?>
                        </div>
                        <div class="stat-label">Código QR</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Información del Evento -->
            <div class="col-md-8">
                <div class="info-card">
                    <h5 class="mb-3">
                        <i class="fas fa-info-circle me-2"></i>Información del Evento
                    </h5>
                    
                    <div class="info-row">
                        <div class="info-label">Código del Evento</div>
                        <div class="info-value"><?php echo htmlspecialchars($evento['cod_evento']); ?></div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-label">Nombre del Evento</div>
                        <div class="info-value"><?php echo htmlspecialchars($evento['nom_evento']); ?></div>
                    </div>
                    
                    <?php if ($evento['descripcion']): ?>
                    <div class="info-row">
                        <div class="info-label">Descripción</div>
                        <div class="info-value"><?php echo htmlspecialchars($evento['descripcion']); ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="info-row">
                        <div class="info-label">Fecha de Inicio</div>
                        <div class="info-value">
                            <i class="fas fa-calendar me-1"></i>
                            <?php echo date('d/m/Y', strtotime($evento['fecha_inicio'])); ?>
                            <?php if ($evento['hora']): ?>
                                - <?php echo $evento['hora']; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if ($evento['fecha_final']): ?>
                    <div class="info-row">
                        <div class="info-label">Fecha de Fin</div>
                        <div class="info-value">
                            <i class="fas fa-calendar me-1"></i>
                            <?php echo date('d/m/Y', strtotime($evento['fecha_final'])); ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($evento['ubicacion']): ?>
                    <div class="info-row">
                        <div class="info-label">Ubicación</div>
                        <div class="info-value">
                            <i class="fas fa-map-marker-alt me-1"></i>
                            <?php echo htmlspecialchars($evento['ubicacion']); ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($evento['nombre_materia']): ?>
                    <div class="info-row">
                        <div class="info-label">Materia</div>
                        <div class="info-value">
                            <i class="fas fa-book me-1"></i>
                            <?php echo htmlspecialchars($evento['nombre_materia']); ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($evento['duracion']): ?>
                    <div class="info-row">
                        <div class="info-label">Duración</div>
                        <div class="info-value"><?php echo htmlspecialchars($evento['duracion']); ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($evento['aforo_max']): ?>
                    <div class="info-row">
                        <div class="info-label">Aforo Máximo</div>
                        <div class="info-value"><?php echo htmlspecialchars($evento['aforo_max']); ?> personas</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sección QR -->
            <div class="col-md-4">
                <div class="qr-section">
                    <h5 class="mb-3">
                        <i class="fas fa-qrcode me-2"></i>Código QR
                    </h5>
                    
                    <?php if ($tiene_qr): ?>
                        <div class="text-center mb-3">
                            <img src="<?php echo $ruta_web_qr; ?>" 
                                 alt="QR Code de <?php echo htmlspecialchars($evento['nom_evento']); ?>" 
                                 class="qr-image img-fluid"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <div style="display: none; padding: 20px; border: 2px dashed #dee2e6; border-radius: 10px; background: #f8f9fa;">
                                <i class="fas fa-exclamation-triangle fa-2x text-warning mb-2"></i>
                                <p class="text-muted mb-0">Error al cargar el QR</p>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-success" 
                                    data-bs-toggle="modal" data-bs-target="#qrModal" 
                                    data-qr-src="<?php echo $ruta_web_qr; ?>"
                                    data-evento-nombre="<?php echo htmlspecialchars($evento['nom_evento']); ?>">
                                <i class="fas fa-eye me-1"></i>Ver QR
                            </button>
                            <a href="<?php echo $ruta_web_qr; ?>" 
                               class="btn btn-outline-success" target="_blank">
                                <i class="fas fa-external-link-alt me-1"></i>Abrir en Nueva Pestaña
                            </a>
                            <a href="<?php echo $ruta_web_qr; ?>" 
                               class="btn btn-outline-primary" download>
                                <i class="fas fa-download me-1"></i>Descargar QR
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="text-center mb-3">
                            <i class="fas fa-qrcode fa-4x text-muted mb-3"></i>
                            <p class="text-muted">Este evento no tiene código QR generado</p>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-danger" 
                                    onclick="generarQREvento('<?php echo $evento['cod_evento']; ?>', '<?php echo htmlspecialchars($evento['nom_evento']); ?>')">
                                <i class="fas fa-qrcode me-1"></i>Generar QR
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="text-center mt-4">
            <div class="btn-group" role="group">
                <a href="index.php?accion=editar_evento_admin&id=<?php echo $evento['cod_evento']; ?>" 
                   class="btn btn-warning btn-lg">
                    <i class="fas fa-edit me-2"></i>Editar Evento
                </a>
                <?php if ($tiene_qr): ?>
                    <a href="<?php echo $ruta_web_qr; ?>" 
                       class="btn btn-success btn-lg" target="_blank">
                        <i class="fas fa-qrcode me-2"></i>Ver QR
                    </a>
                <?php else: ?>
                    <button type="button" class="btn btn-danger btn-lg" 
                            onclick="generarQREvento('<?php echo $evento['cod_evento']; ?>', '<?php echo htmlspecialchars($evento['nom_evento']); ?>')">
                        <i class="fas fa-qrcode me-2"></i>Generar QR
                    </button>
                <?php endif; ?>
                <button type="button" class="btn btn-outline-danger btn-lg" 
                        onclick="confirmarEliminar('<?php echo $evento['cod_evento']; ?>', '<?php echo htmlspecialchars($evento['nom_evento']); ?>')">
                    <i class="fas fa-trash me-2"></i>Eliminar Evento
                </button>
            </div>
        </div>
    </div>

    <!-- Modal para ver QR -->
    <div class="modal fade" id="qrModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Código QR del Evento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="qrModalImage" src="" alt="QR Code" class="img-fluid">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Configurar modal QR
        document.getElementById('qrModal').addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const qrSrc = button.getAttribute('data-qr-src');
            const eventoNombre = button.getAttribute('data-evento-nombre');
            
            const modalImage = document.getElementById('qrModalImage');
            modalImage.src = qrSrc;
            modalImage.alt = 'QR Code de ' + eventoNombre;
        });

        function generarQREvento(codEvento, nombreEvento) {
            if (confirm(`¿Desea generar un código QR para el evento "${nombreEvento}"?`)) {
                // Mostrar indicador de carga
                const button = event.target.closest('button');
                const originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generando...';
                button.disabled = true;
                
                // Redirigir a la generación de QR
                window.location.href = `index.php?accion=generar_qr_evento&id=${codEvento}`;
            }
        }

        function confirmarEliminar(codEvento, nombreEvento) {
            if (confirm(`¿Estás seguro de eliminar el evento "${nombreEvento}"?\n\nEsta acción no se puede deshacer.`)) {
                window.location.href = `index.php?accion=eliminar_evento&id=${codEvento}`;
            }
        }
    </script>
</body>
</html>


