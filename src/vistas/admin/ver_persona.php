<?php
// Verificar que el usuario es administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    header('Location: index.php?accion=login');
    exit;
}

// Obtener ID de la persona
$id_persona = $_GET['id'] ?? '';

if (empty($id_persona)) {
    $_SESSION['mensaje_error'] = 'ID de persona no especificado';
    header('Location: index.php?accion=crud_personas');
    exit;
}

// Obtener datos de la persona
try {
    // Primero obtener la persona básica
    $stmt_basic = $pdo->prepare("SELECT * FROM persona WHERE id_user = ?");
    $stmt_basic->execute([$id_persona]);
    $persona = $stmt_basic->fetch();
    
    if (!$persona) {
        $_SESSION['mensaje_error'] = 'Persona no encontrada';
        header('Location: index.php?accion=crud_personas');
        exit;
    }
    
    // Luego obtener datos adicionales de grado y ciudad si existen
    $nombre_grado = 'Sin grado';
    $nombre_ciudad = 'Sin ciudad';
    
    if (!empty($persona['cod_grado'])) {
        $stmt_grado = $pdo->prepare("SELECT descripcion FROM grado WHERE cod_grado = ?");
        $stmt_grado->execute([$persona['cod_grado']]);
        $grado = $stmt_grado->fetch();
        if ($grado) {
            $nombre_grado = $grado['descripcion'];
        }
    }
    
    if (!empty($persona['ciudad'])) {
        $stmt_ciudad = $pdo->prepare("SELECT descripcion FROM ciudad WHERE cod_ciudad = ?");
        $stmt_ciudad->execute([$persona['ciudad']]);
        $ciudad = $stmt_ciudad->fetch();
        if ($ciudad) {
            $nombre_ciudad = $ciudad['descripcion'];
        }
    }
    
    // Agregar los datos adicionales al array de persona
    $persona['nombre_grado'] = $nombre_grado;
    $persona['nombre_ciudad'] = $nombre_ciudad;
    
    // Verificar si tiene QR y obtener la ruta correcta
    $tiene_qr = false;
    $ruta_qr_correcta = '';
    $ruta_web_qr = '';
    
    if (isset($persona['codigo_qr']) && !empty($persona['codigo_qr'])) {
        $rutas_posibles = [
            $persona['codigo_qr'],
            '../' . $persona['codigo_qr'],
            __DIR__ . '/../../' . $persona['codigo_qr'],
            'uploads/qr/personas/' . basename($persona['codigo_qr'])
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
                    $ruta_web_qr = '/Recorded-world/' . $persona['codigo_qr'];
                }
                break;
            }
        }
    }
    
} catch (Exception $e) {
    error_log("Error en ver_persona.php: " . $e->getMessage());
    $_SESSION['mensaje_error'] = 'Error al cargar los datos de la persona: ' . $e->getMessage();
    header('Location: index.php?accion=crud_personas');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Persona - Administrador</title>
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

        .avatar-large {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--secondary-color);
        }

        .avatar-placeholder-large {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: var(--secondary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            border: 4px solid var(--secondary-color);
        }

        .info-item {
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .info-value {
            color: #6c757d;
            font-size: 1.1rem;
        }

        .badge {
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
        }

        .qr-section {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }

        .qr-image {
            max-width: 200px;
            max-height: 200px;
            border: 2px solid #ddd;
            border-radius: 10px;
            margin: 1rem 0;
        }

        .action-buttons {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        /* Estilos para visualización de QR */
        .qr-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 200px;
        }
        
        .qr-image {
            transition: transform 0.3s ease;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .qr-image:hover {
            transform: scale(1.05);
        }
        
        .qr-section {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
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
                        <i class="fas fa-user me-3"></i>Detalles de Persona
                    </h1>
                    <p class="text-muted mb-0">Información completa de la persona</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="index.php?accion=crud_personas" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-left me-2"></i>Volver a Lista
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Información Principal -->
            <div class="col-md-8">
                <div class="info-card">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <?php if (isset($persona['foto_persona']) && $persona['foto_persona']): ?>
                                <img src="<?php echo $persona['foto_persona']; ?>" 
                                     alt="Foto" class="avatar-large">
                            <?php else: ?>
                                <div class="avatar-placeholder-large">
                                    <i class="fas fa-user"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="mt-3">
                                <?php
                                $tipo_colors = [
                                    'ADM' => 'danger',
                                    'DOC' => 'info',
                                    'EST' => 'success',
                                    'ACU' => 'warning'
                                ];
                                $tipo_labels = [
                                    'ADM' => 'Administrador',
                                    'DOC' => 'Docente',
                                    'EST' => 'Estudiante',
                                    'ACU' => 'Acudiente'
                                ];
                                $tipo_color = $tipo_colors[$persona['tipo_persona']] ?? 'secondary';
                                $tipo_label = $tipo_labels[$persona['tipo_persona']] ?? $persona['tipo_persona'];
                                ?>
                                <span class="badge bg-<?php echo $tipo_color; ?> fs-6">
                                    <?php echo $tipo_label; ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <h2 class="mb-4"><?php echo htmlspecialchars($persona['nom_user']); ?></h2>
                            
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-id-card me-2"></i>ID de Usuario
                                </div>
                                <div class="info-value"><?php echo $persona['id_user']; ?></div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-envelope me-2"></i>Email
                                </div>
                                <div class="info-value"><?php echo htmlspecialchars($persona['correo_user']); ?></div>
                            </div>
                            
                            <?php if ($persona['telef_user']): ?>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-phone me-2"></i>Teléfono
                                </div>
                                <div class="info-value"><?php echo $persona['telef_user']; ?></div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($persona['nombre_ciudad']): ?>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-map-marker-alt me-2"></i>Ciudad
                                </div>
                                <div class="info-value"><?php echo htmlspecialchars($persona['nombre_ciudad']); ?></div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($persona['nombre_grado']): ?>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-graduation-cap me-2"></i>Grado
                                </div>
                                <div class="info-value"><?php echo htmlspecialchars($persona['nombre_grado']); ?></div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($persona['grupo']): ?>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-users me-2"></i>Grupo
                                </div>
                                <div class="info-value"><?php echo $persona['grupo']; ?></div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($persona['grupo_asignado']): ?>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-user-tag me-2"></i>Grupo Asignado
                                </div>
                                <div class="info-value"><?php echo htmlspecialchars($persona['grupo_asignado']); ?></div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($persona['fecha_creacion']): ?>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-calendar-plus me-2"></i>Fecha de Registro
                                </div>
                                <div class="info-value"><?php echo date('d/m/Y H:i', strtotime($persona['fecha_creacion'])); ?></div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($persona['fecha_edicion']): ?>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-calendar-edit me-2"></i>Última Edición
                                </div>
                                <div class="info-value"><?php echo date('d/m/Y H:i', strtotime($persona['fecha_edicion'])); ?></div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Información del Acudiente (solo para estudiantes) -->
                <?php if ($persona['tipo_persona'] === 'EST'): ?>
                <div class="info-card">
                    <h4 class="mb-3">
                        <i class="fas fa-user-friends me-2"></i>Información del Acudiente
                    </h4>
                    
                    <?php if (isset($persona['nom_acudiente']) && $persona['nom_acudiente']): ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-user me-2"></i>Nombre del Acudiente
                                </div>
                                <div class="info-value"><?php echo htmlspecialchars($persona['nom_acudiente']); ?></div>
                            </div>
                        </div>
                        
                        <?php if ($persona['cc_acudiente']): ?>
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-id-card me-2"></i>Cédula del Acudiente
                                </div>
                                <div class="info-value"><?php echo $persona['cc_acudiente']; ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($persona['correo_acudiente']): ?>
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-envelope me-2"></i>Email del Acudiente
                                </div>
                                <div class="info-value"><?php echo htmlspecialchars($persona['correo_acudiente']); ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($persona['telef_acudiente']): ?>
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-phone me-2"></i>Teléfono del Acudiente
                                </div>
                                <div class="info-value"><?php echo $persona['telef_acudiente']; ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($persona['telef_acudiente_dos']): ?>
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-phone-alt me-2"></i>Teléfono 2 del Acudiente
                                </div>
                                <div class="info-value"><?php echo $persona['telef_acudiente_dos']; ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>No hay información del acudiente registrada.
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Información Adicional -->
                <div class="info-card">
                    <h4 class="mb-3">
                        <i class="fas fa-info-circle me-2"></i>Información Adicional
                    </h4>
                    
                    <div class="row">
                        <?php if ($persona['foto_persona']): ?>
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-image me-2"></i>Foto de Perfil
                                </div>
                                <div class="info-value">
                                    <a href="<?php echo $persona['foto_persona']; ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-external-link-alt me-1"></i>Ver Foto
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-key me-2"></i>Estado de Contraseña
                                </div>
                                <div class="info-value">
                                    <?php if ($persona['contrasena_user']): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1"></i>Configurada
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">
                                            <i class="fas fa-exclamation-triangle me-1"></i>Sin configurar
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <?php if ($persona['codigo_qr']): ?>
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-qrcode me-2"></i>Estado del QR
                                </div>
                                <div class="info-value">
                                    <?php if (file_exists($persona['codigo_qr'])): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1"></i>Generado
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times me-1"></i>Archivo no encontrado
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-database me-2"></i>Registro en BD
                                </div>
                                <div class="info-value">
                                    <span class="badge bg-info">
                                        <i class="fas fa-check me-1"></i>Activo
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <?php if ($persona['contrasena_user']): ?>
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-lock me-2"></i>Contraseña
                                </div>
                                <div class="info-value">
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Configurada
                                    </span>
                                    <small class="text-muted d-block">Longitud: <?php echo strlen($persona['contrasena_user']); ?> caracteres</small>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                    </div>
                </div>
            </div>

            <!-- Panel Lateral -->
            <div class="col-md-4">
                <!-- QR Code -->
                <div class="qr-section">
                    <h5 class="mb-3">
                        <i class="fas fa-qrcode me-2"></i>Código QR
                    </h5>
                    
                    <?php if ($tiene_qr): ?>
                        <div class="text-center">
                            <div class="qr-container mb-3">
                                <img src="<?php echo $ruta_web_qr; ?>" 
                                     alt="QR Code de <?php echo htmlspecialchars($persona['nom_user']); ?>" 
                                     class="qr-image img-fluid"
                                     style="max-width: 200px; max-height: 200px; border: 2px solid #dee2e6; border-radius: 10px; padding: 10px; background: white;"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                <div style="display: none; padding: 20px; border: 2px dashed #dee2e6; border-radius: 10px; background: #f8f9fa;">
                                    <i class="fas fa-exclamation-triangle fa-2x text-warning mb-2"></i>
                                    <p class="text-muted mb-0">Error al cargar el QR</p>
                                    <small class="text-muted">Ruta: <?php echo $ruta_web_qr; ?></small>
                                </div>
                            </div>
                            <p class="text-success mb-3">
                                <i class="fas fa-check-circle me-1"></i>QR Generado
                            </p>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-success btn-sm" 
                                        data-bs-toggle="modal" data-bs-target="#qrModal" 
                                        data-qr-src="<?php echo $ruta_web_qr; ?>"
                                        data-persona-nombre="<?php echo htmlspecialchars($persona['nom_user']); ?>">
                                    <i class="fas fa-eye me-1"></i>Ver QR
                                </button>
                                <a href="<?php echo $ruta_web_qr; ?>" 
                                   class="btn btn-outline-success btn-sm" target="_blank">
                                    <i class="fas fa-external-link-alt me-1"></i>Abrir
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-center text-muted">
                            <i class="fas fa-qrcode fa-3x mb-3"></i>
                            <p>No hay QR generado</p>
                            <button type="button" class="btn btn-primary" 
                                    onclick="generarQRIndividual(<?php echo $persona['id_user']; ?>, '<?php echo $persona['tipo_persona']; ?>', '<?php echo $persona['cod_grado'] ?? ''; ?>')">
                                <i class="fas fa-plus me-1"></i>Generar QR
                            </button>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Acciones -->
                <div class="action-buttons">
                    <h5 class="mb-3">
                        <i class="fas fa-cogs me-2"></i>Acciones
                    </h5>
                    
                    <div class="d-grid gap-2">
                        <a href="index.php?accion=editar_persona_admin&id=<?php echo $persona['id_user']; ?>" 
                           class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Editar Persona
                        </a>
                        
                        <?php if (isset($persona['codigo_qr']) && $persona['codigo_qr']): ?>
                        <a href="index.php?accion=eliminar_qr_persona&id=<?php echo $persona['id_user']; ?>" 
                           class="btn btn-outline-danger"
                           onclick="return confirm('¿Estás seguro de eliminar el QR de esta persona?')">
                            <i class="fas fa-trash me-2"></i>Eliminar QR
                        </a>
                        <?php endif; ?>
                        
                        <button type="button" class="btn btn-danger" 
                                onclick="confirmarEliminar(<?php echo $persona['id_user']; ?>, '<?php echo htmlspecialchars($persona['nom_user']); ?>')">
                            <i class="fas fa-user-times me-2"></i>Eliminar Persona
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para ver QR -->
    <div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="qrModalLabel">
                        <i class="fas fa-qrcode me-2"></i>Código QR
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center" id="qrModalContent">
                    <!-- Contenido del QR se carga aquí -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmarEliminar(id, nombre) {
            if (confirm(`¿Estás seguro de eliminar a "${nombre}"?\n\nEsta acción no se puede deshacer.`)) {
                window.location.href = `index.php?accion=eliminar_persona_admin&id=${id}`;
            }
        }

        // Función para generar QR individual
        function generarQRIndividual(idUser, tipoPersona, grado) {
            if (confirm('¿Desea generar un código QR para esta persona?')) {
                // Mostrar indicador de carga
                const button = event.target.closest('button');
                const originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generando...';
                button.disabled = true;
                
                // Redirigir a la generación de QR
                window.location.href = `index.php?accion=generar_qr_individual&id_user=${idUser}&tipo_persona=${tipoPersona}&grado=${grado}&from=ver_persona`;
            }
        }

        // Modal para ver QR
        document.addEventListener('DOMContentLoaded', function() {
            const qrModal = document.getElementById('qrModal');
            const qrModalContent = document.getElementById('qrModalContent');
            
            qrModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const qrSrc = button.getAttribute('data-qr-src');
                const personaNombre = button.getAttribute('data-persona-nombre');
                
                qrModalContent.innerHTML = `
                    <div class="mb-3">
                        <img src="${qrSrc}" alt="Código QR de ${personaNombre}" class="img-fluid" style="max-width: 300px; border: 2px solid #dee2e6; border-radius: 10px;">
                    </div>
                    <p class="text-muted">
                        <strong>Persona:</strong> ${personaNombre}<br>
                        <strong>Archivo:</strong> ${qrSrc.split('/').pop()}
                    </p>
                `;
            });
        });
    </script>
</body>
</html>
