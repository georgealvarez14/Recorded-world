<?php
// Verificar que el usuario es administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    header('Location: index.php?accion=login');
    exit;
}

// Obtener grados y ciudades para los select
try {
    $stmt_grados = $pdo->query("SELECT * FROM grado ORDER BY descripcion");
    $grados = $stmt_grados->fetchAll();
    
    $stmt_ciudades = $pdo->query("SELECT * FROM ciudad ORDER BY descripcion");
    $ciudades = $stmt_ciudades->fetchAll();
} catch (Exception $e) {
    $_SESSION['mensaje_error'] = 'Error al cargar datos: ' . $e->getMessage();
    header('Location: index.php?accion=crud_personas');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Persona - Administrador</title>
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

        .form-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .form-label {
            font-weight: 600;
            color: var(--primary-color);
        }

        .btn-custom {
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 600;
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
                        <i class="fas fa-user-edit me-3"></i>Editar Persona
                    </h1>
                    <p class="text-muted mb-0">Modificar información de la persona</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="index.php?accion=ver_persona_admin&id=<?php echo $persona['id_user']; ?>" class="btn btn-info btn-lg">
                        <i class="fas fa-eye me-2"></i>Ver Detalles
                    </a>
                </div>
            </div>
        </div>

        <!-- Formulario -->
        <div class="form-card">
            <form method="POST" action="index.php?accion=actualizar_persona_admin">
                <input type="hidden" name="id" value="<?php echo $persona['id_user']; ?>">
                
                <div class="row">
                    <!-- Información Básica -->
                    <div class="col-md-6">
                        <h5 class="mb-3">
                            <i class="fas fa-user me-2"></i>Información Básica
                        </h5>
                        
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre Completo *</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" 
                                   value="<?php echo htmlspecialchars($persona['nom_user']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($persona['correo_user']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="tel" class="form-control" id="telefono" name="telefono" 
                                   value="<?php echo $persona['telef_user']; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="ciudad" class="form-label">Ciudad</label>
                            <select class="form-select" id="ciudad" name="ciudad">
                                <option value="">Seleccionar ciudad</option>
                                <?php foreach ($ciudades as $ciudad): ?>
                                    <option value="<?php echo $ciudad['cod_ciudad']; ?>" 
                                            <?php echo $persona['ciudad'] === $ciudad['cod_ciudad'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($ciudad['descripcion']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Información Académica -->
                    <div class="col-md-6">
                        <h5 class="mb-3">
                            <i class="fas fa-graduation-cap me-2"></i>Información Académica
                        </h5>
                        
                        <div class="mb-3">
                            <label for="tipo" class="form-label">Tipo de Persona *</label>
                            <select class="form-select" id="tipo" name="tipo" required>
                                <option value="">Seleccionar tipo</option>
                                <option value="ADM" <?php echo $persona['tipo_persona'] === 'ADM' ? 'selected' : ''; ?>>Administrador</option>
                                <option value="DOC" <?php echo $persona['tipo_persona'] === 'DOC' ? 'selected' : ''; ?>>Docente</option>
                                <option value="EST" <?php echo $persona['tipo_persona'] === 'EST' ? 'selected' : ''; ?>>Estudiante</option>
                                <option value="ACU" <?php echo $persona['tipo_persona'] === 'ACU' ? 'selected' : ''; ?>>Acudiente</option>
                            </select>
                        </div>
                        
                        <div class="mb-3" id="grado-group" style="<?php echo $persona['tipo_persona'] === 'EST' ? '' : 'display: none;'; ?>">
                            <label for="grado" class="form-label">Grado</label>
                            <select class="form-select" id="grado" name="grado">
                                <option value="">Seleccionar grado</option>
                                <?php foreach ($grados as $grado): ?>
                                    <option value="<?php echo $grado['cod_grado']; ?>" 
                                            <?php echo $persona['cod_grado'] == $grado['cod_grado'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($grado['descripcion']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3" id="grupo-group" style="<?php echo $persona['tipo_persona'] === 'EST' ? '' : 'display: none;'; ?>">
                            <label for="grupo" class="form-label">Grupo</label>
                            <select class="form-select" id="grupo" name="grupo">
                                <option value="">Seleccionar grupo</option>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <option value="<?php echo $i; ?>" 
                                            <?php echo $persona['grupo'] == $i ? 'selected' : ''; ?>>
                                        Grupo <?php echo $i; ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- Botones -->
                <div class="row mt-4">
                    <div class="col-12">
                        <hr>
                        <div class="d-flex justify-content-between">
                            <a href="index.php?accion=crud_personas" class="btn btn-secondary btn-custom">
                                <i class="fas fa-arrow-left me-2"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary btn-custom">
                                <i class="fas fa-save me-2"></i>Guardar Cambios
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mostrar/ocultar campos según el tipo de persona
        document.getElementById('tipo').addEventListener('change', function() {
            const tipo = this.value;
            const gradoGroup = document.getElementById('grado-group');
            const grupoGroup = document.getElementById('grupo-group');
            const gradoSelect = document.getElementById('grado');
            const grupoSelect = document.getElementById('grupo');
            
            if (tipo === 'EST') {
                gradoGroup.style.display = 'block';
                grupoGroup.style.display = 'block';
                gradoSelect.required = true;
                grupoSelect.required = true;
            } else {
                gradoGroup.style.display = 'none';
                grupoGroup.style.display = 'none';
                gradoSelect.required = false;
                grupoSelect.required = false;
                gradoSelect.value = '';
                grupoSelect.value = '';
            }
        });
    </script>
</body>
</html>
