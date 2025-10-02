<?php
// Verificar que el usuario es administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    header('Location: index.php?accion=login');
    exit;
}

// Obtener datos para los selectores
try {
    $stmt_materias = $pdo->query("SELECT * FROM materias ORDER BY descripcion");
    $materias = $stmt_materias->fetchAll();
} catch (Exception $e) {
    // Si la tabla no existe, usar materias predefinidas
    $materias = [
        ['cod_categoria' => 'CI', 'descripcion' => 'Ciencias'],
        ['cod_categoria' => 'ES', 'descripcion' => 'Español'],
        ['cod_categoria' => 'HI', 'descripcion' => 'Historia'],
        ['cod_categoria' => 'IN', 'descripcion' => 'Inglés'],
        ['cod_categoria' => 'MA', 'descripcion' => 'Matemáticas'],
        ['cod_categoria' => 'OT', 'descripcion' => 'Otros']
    ];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Evento - Administrador</title>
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
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .required-field::after {
            content: " *";
            color: var(--danger-color);
        }

        .btn-submit {
            background: linear-gradient(45deg, var(--success-color), #2ecc71);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 2rem;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: white;
        }

        .btn-cancel {
            background: linear-gradient(45deg, #6c757d, #495057);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 2rem;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-cancel:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: white;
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
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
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
                        <i class="fas fa-calendar-plus me-3"></i>Crear Nuevo Evento
                    </h1>
                    <p class="text-muted mb-0">Registra un nuevo evento en el sistema</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="index.php?accion=crud_eventos" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-left me-2"></i>Volver a Lista
                    </a>
                </div>
            </div>
        </div>

        <!-- Formulario -->
        <div class="form-card">
            <form method="POST" action="index.php?accion=guardar_evento_admin" id="eventoForm" enctype="multipart/form-data">
                <div class="row">
                    <!-- Información Básica -->
                    <div class="col-md-6">
                        <h5 class="mb-4">
                            <i class="fas fa-info-circle me-2"></i>Información Básica
                        </h5>
                        
                        <div class="mb-3">
                            <label for="nombre" class="form-label required-field">Nombre del Evento</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="materia" class="form-label">Materia</label>
                            <select class="form-select" id="materia" name="materia">
                                <option value="">Seleccionar materia...</option>
                                <?php foreach ($materias as $materia): ?>
                                    <option value="<?php echo $materia['cod_categoria']; ?>">
                                        <?php echo htmlspecialchars($materia['descripcion']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Información de Fecha y Ubicación -->
                    <div class="col-md-6">
                        <h5 class="mb-4">
                            <i class="fas fa-calendar-alt me-2"></i>Fecha y Ubicación
                        </h5>
                        
                        <div class="mb-3">
                            <label for="fecha_inicio" class="form-label required-field">Fecha de Inicio</label>
                            <input type="datetime-local" class="form-control" id="fecha_inicio" name="fecha_inicio" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="fecha_fin" class="form-label">Fecha y Hora de Fin</label>
                            <input type="datetime-local" class="form-control" id="fecha_fin" name="fecha_fin">
                        </div>
                        
                        <div class="mb-3">
                            <label for="ubicacion" class="form-label">Ubicación</label>
                            <input type="text" class="form-control" id="ubicacion" name="ubicacion">
                        </div>
                        
                        <div class="mb-3">
                            <label for="hora" class="form-label">Hora del Evento</label>
                            <input type="time" class="form-control" id="hora" name="hora">
                        </div>
                        
                        <div class="mb-3">
                            <label for="duracion" class="form-label">Duración</label>
                            <input type="text" class="form-control" id="duracion" name="duracion" placeholder="Ej: 2 horas, 1 día, etc.">
                        </div>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <!-- Información Adicional -->
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="mb-4">
                            <i class="fas fa-cog me-2"></i>Configuración Adicional
                        </h5>
                        
                        <div class="mb-3">
                            <label for="aforo_max" class="form-label">Aforo Máximo</label>
                            <input type="number" class="form-control" id="aforo_max" name="aforo_max" min="1" max="999">
                        </div>
                        
                        <div class="mb-3">
                            <label for="tipo_jornada" class="form-label">Tipo de Jornada</label>
                            <select class="form-select" id="tipo_jornada" name="tipo_jornada">
                                <option value="">Seleccionar jornada...</option>
                                <option value="MAÑANA">Mañana</option>
                                <option value="TARDE">Tarde</option>
                                <option value="NOCHE">Noche</option>
                                <option value="COMPLETA">Jornada Completa</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h5 class="mb-4">
                            <i class="fas fa-image me-2"></i>Imagen del Evento
                        </h5>
                        
                        <div class="mb-3">
                            <label for="foto_evento" class="form-label">Foto del Evento</label>
                            <input type="file" class="form-control" id="foto_evento" name="foto_evento" accept="image/*">
                            <div class="form-text">Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB</div>
                        </div>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <!-- Botones -->
                <div class="row">
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-submit w-100">
                            <i class="fas fa-save me-2"></i>Crear Evento
                        </button>
                    </div>
                    <div class="col-md-6">
                        <a href="index.php?accion=crud_eventos" class="btn btn-cancel w-100">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validación del formulario
        document.getElementById('eventoForm').addEventListener('submit', function(e) {
            const nombre = document.getElementById('nombre').value.trim();
            const fechaInicio = document.getElementById('fecha_inicio').value;
            const fechaFin = document.getElementById('fecha_fin').value;
            
            if (!nombre || !fechaInicio) {
                e.preventDefault();
                alert('Por favor, complete todos los campos obligatorios.');
                return false;
            }
            
            // Validar que la fecha de inicio no sea anterior a ahora
            const ahora = new Date();
            const fechaInicioDate = new Date(fechaInicio);
            
            if (fechaInicioDate < ahora) {
                e.preventDefault();
                alert('La fecha y hora de inicio no puede ser anterior a ahora.');
                return false;
            }
            
            // Validar que la fecha de fin sea posterior a la fecha de inicio
            if (fechaFin) {
                const fechaFinDate = new Date(fechaFin);
                
                // Si es el mismo día, validar que la hora de inicio sea antes que la hora de fin
                const fechaInicioSolo = fechaInicio.split('T')[0];
                const fechaFinSolo = fechaFin.split('T')[0];
                
                if (fechaInicioSolo === fechaFinSolo) {
                    // Mismo día: validar que la hora de inicio sea antes que la hora de fin
                    const horaInicio = fechaInicio.split('T')[1];
                    const horaFin = fechaFin.split('T')[1];
                    
                    if (horaInicio >= horaFin) {
                        e.preventDefault();
                        alert('Si el evento es el mismo día, la hora de inicio debe ser antes que la hora de fin.');
                        return false;
                    }
                } else if (fechaFinDate <= fechaInicioDate) {
                    // Días diferentes: validar que la fecha de fin sea posterior
                    e.preventDefault();
                    alert('La fecha de fin no puede ser anterior o igual a la fecha de inicio.');
                    return false;
                }
            }
        });
    </script>
</body>
</html>
