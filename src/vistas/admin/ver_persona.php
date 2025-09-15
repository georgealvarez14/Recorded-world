<?php
// Verificar que el usuario es administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    header('Location: index.php?accion=login');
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
                                    <i class="fas fa-phone-alt me-2"></i>Teléfono Alternativo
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
                    
                    <?php if (isset($persona['codigo_qr']) && $persona['codigo_qr'] && file_exists($persona['codigo_qr'])): ?>
                        <img src="<?php echo $persona['codigo_qr']; ?>" 
                             alt="QR Code" class="qr-image">
                        <p class="text-success mt-2">
                            <i class="fas fa-check-circle me-1"></i>QR Generado
                        </p>
                        <a href="<?php echo $persona['codigo_qr']; ?>" 
                           class="btn btn-success btn-sm" target="_blank">
                            <i class="fas fa-external-link-alt me-1"></i>Ver QR
                        </a>
                    <?php else: ?>
                        <div class="text-muted">
                            <i class="fas fa-qrcode fa-3x mb-3"></i>
                            <p>No hay QR generado</p>
                        </div>
                        <a href="index.php?accion=generar_qr_persona&id=<?php echo $persona['id_user']; ?>" 
                           class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Generar QR
                        </a>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmarEliminar(id, nombre) {
            if (confirm(`¿Estás seguro de eliminar a "${nombre}"?\n\nEsta acción no se puede deshacer.`)) {
                window.location.href = `index.php?accion=eliminar_persona_admin&id=${id}`;
            }
        }
    </script>
</body>
</html>
