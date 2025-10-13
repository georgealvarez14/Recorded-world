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

// Obtener materias para el select
try {
    $stmt_materias = $pdo->query("SELECT * FROM materias ORDER BY descripcion");
    $materias = $stmt_materias->fetchAll();
} catch (Exception $e) {
    $materias = [];
}

// Obtener tipos de jornada para el select
try {
    $stmt_jornadas = $pdo->query("SELECT * FROM tipos_jornada ORDER BY descripcion");
    $jornadas = $stmt_jornadas->fetchAll();
} catch (Exception $e) {
    $jornadas = [];
}

// Preparar datos para el formulario
$fecha_inicio_formatted = '';
$fecha_fin_formatted = '';
$hora_formatted = '';

if ($evento['fecha_inicio']) {
    $fecha_inicio_formatted = date('Y-m-d', strtotime($evento['fecha_inicio']));
}

if ($evento['fecha_final']) {
    $fecha_fin_formatted = date('Y-m-d', strtotime($evento['fecha_final']));
}

if ($evento['hora']) {
    $hora_formatted = $evento['hora'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Evento - Administrador</title>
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

        .required-field::after {
            content: " *";
            color: var(--danger-color);
        }

        .form-control:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .btn-primary {
            background: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .btn-primary:hover {
            background: #2980b9;
            border-color: #2980b9;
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

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $_SESSION['error']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Header de la página -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="mb-2">
                        <i class="fas fa-edit me-3"></i>Editar Evento
                    </h1>
                    <p class="text-muted mb-0">Modificar información del evento: <strong><?php echo htmlspecialchars($evento['nom_evento']); ?></strong></p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="index.php?accion=ver_evento_admin&id=<?php echo $evento['cod_evento']; ?>" class="btn btn-info btn-lg">
                        <i class="fas fa-eye me-2"></i>Ver Evento
                    </a>
                    <a href="index.php?accion=crud_eventos" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-left me-2"></i>Volver a Eventos
                    </a>
                </div>
            </div>
        </div>

        <!-- Formulario de Edición -->
        <div class="form-card">
            <form id="eventoForm" method="POST" action="index.php?accion=actualizar_evento_admin">
                <input type="hidden" name="cod_evento" value="<?php echo htmlspecialchars($evento['cod_evento']); ?>">
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nombre" class="form-label required-field">Nombre del Evento</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" 
                                   value="<?php echo htmlspecialchars($evento['nom_evento']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="materia" class="form-label">Materia</label>
                            <select class="form-select" id="materia" name="materia">
                                <option value="">Seleccionar materia</option>
                                <?php foreach ($materias as $materia_item): ?>
                                    <option value="<?php echo $materia_item['cod_categoria']; ?>" 
                                            <?php echo ($evento['materia'] === $materia_item['cod_categoria']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($materia_item['descripcion']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3" 
                              placeholder="Descripción detallada del evento..."><?php echo htmlspecialchars($evento['descripcion'] ?? ''); ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="fecha_inicio" class="form-label required-field">Fecha de Inicio</label>
                            <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" 
                                   value="<?php echo $fecha_inicio_formatted; ?>" required>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="fecha_fin" class="form-label">Fecha de Fin</label>
                            <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" 
                                   value="<?php echo $fecha_fin_formatted; ?>">
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="hora" class="form-label">Hora</label>
                            <input type="time" class="form-control" id="hora" name="hora" 
                                   value="<?php echo $hora_formatted; ?>">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="ubicacion" class="form-label">Ubicación</label>
                            <input type="text" class="form-control" id="ubicacion" name="ubicacion" 
                                   value="<?php echo htmlspecialchars($evento['ubicacion'] ?? ''); ?>" 
                                   placeholder="Lugar donde se realizará el evento">
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="duracion" class="form-label">Duración</label>
                            <input type="text" class="form-control" id="duracion" name="duracion" 
                                   value="<?php echo htmlspecialchars($evento['duracion'] ?? ''); ?>" 
                                   placeholder="Ej: 2 horas, 1 día, etc.">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="aforo_max" class="form-label">Aforo Máximo</label>
                            <input type="number" class="form-control" id="aforo_max" name="aforo_max" 
                                   value="<?php echo htmlspecialchars($evento['aforo_max'] ?? ''); ?>" 
                                   min="1" placeholder="Número máximo de participantes">
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tipo_jornada" class="form-label">Tipo de Jornada</label>
                            <select class="form-select" id="tipo_jornada" name="tipo_jornada">
                                <option value="">Seleccionar tipo de jornada</option>
                                <?php foreach ($jornadas as $jornada): ?>
                                    <option value="<?php echo $jornada['cod_tipo']; ?>" 
                                            <?php echo ($evento['tipo_jornada'] === $jornada['cod_tipo']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($jornada['descripcion']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="index.php?accion=ver_evento_admin&id=<?php echo $evento['cod_evento']; ?>" 
                       class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-times me-2"></i>Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save me-2"></i>Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('eventoForm').addEventListener('submit', function(e) {
            const nombre = document.getElementById('nombre').value.trim();
            const fechaInicio = document.getElementById('fecha_inicio').value;
            const fechaFin = document.getElementById('fecha_fin').value;
            
            if (!nombre || !fechaInicio) {
                e.preventDefault();
                alert('Por favor, complete todos los campos obligatorios.');
                return false;
            }
            
            // Validar que la fecha de fin sea posterior a la fecha de inicio
            if (fechaFin && fechaFin < fechaInicio) {
                e.preventDefault();
                alert('La fecha de fin no puede ser anterior a la fecha de inicio.');
                return false;
            }
            
            // Validar que la fecha de inicio no sea anterior a hoy
            const hoy = new Date().toISOString().split('T')[0];
            if (fechaInicio < hoy) {
                e.preventDefault();
                alert('La fecha de inicio no puede ser anterior a hoy.');
                return false;
            }
        });

        // Auto-completar fecha de fin cuando se selecciona fecha de inicio
        document.getElementById('fecha_inicio').addEventListener('change', function() {
            const fechaInicio = this.value;
            const fechaFin = document.getElementById('fecha_fin');
            
            if (fechaInicio && !fechaFin.value) {
                fechaFin.value = fechaInicio;
            }
        });
    </script>
</body>
</html>


