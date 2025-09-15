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
    <title>Crear Grado - Administrador</title>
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

        .form-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(44, 62, 80, 0.25);
        }

        .btn-primary {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background: #34495e;
            border-color: #34495e;
        }

        .nivel-info {
            background: rgba(52, 152, 219, 0.1);
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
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

        <!-- Formulario -->
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-card">
                    <div class="text-center mb-4">
                        <h1 class="mb-2">
                            <i class="fas fa-graduation-cap me-3"></i>Crear Nuevo Grado
                        </h1>
                        <p class="text-muted">Registra un nuevo grado en el sistema educativo</p>
                    </div>

                    <!-- Información sobre códigos -->
                    <div class="nivel-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Códigos de Grados</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <small>
                                    <strong>Sexto:</strong> 61-65<br>
                                    <strong>Séptimo:</strong> 71-75<br>
                                    <strong>Octavo:</strong> 81-85
                                </small>
                            </div>
                            <div class="col-md-6">
                                <small>
                                    <strong>Noveno:</strong> 91-95<br>
                                    <strong>Décimo:</strong> 101-105<br>
                                    <strong>Undécimo:</strong> 111-115
                                </small>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="index.php?accion=guardar_grado_admin">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="codigo" class="form-label">Código de Grado *</label>
                                <input type="number" class="form-control" id="codigo" name="codigo" 
                                       placeholder="Ej: 61, 71, 81" min="61" max="115" required>
                                <div class="form-text">Número entre 61 y 115</div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="descripcion" class="form-label">Descripción *</label>
                                <input type="text" class="form-control" id="descripcion" name="descripcion" 
                                       placeholder="Ej: Sexto 1, Séptimo 2, Octavo 3" required>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="index.php?accion=crud_grados" class="btn btn-secondary me-md-2">
                                        <i class="fas fa-arrow-left me-2"></i>Cancelar
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Guardar Grado
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Actualizar descripción automáticamente basada en el código
        document.getElementById('codigo').addEventListener('input', function(e) {
            const codigo = parseInt(e.target.value);
            const descripcionInput = document.getElementById('descripcion');
            
            if (codigo >= 61 && codigo <= 115) {
                let nivel = '';
                let grupo = codigo % 10;
                
                if (codigo >= 61 && codigo <= 65) nivel = 'Sexto';
                else if (codigo >= 71 && codigo <= 75) nivel = 'Séptimo';
                else if (codigo >= 81 && codigo <= 85) nivel = 'Octavo';
                else if (codigo >= 91 && codigo <= 95) nivel = 'Noveno';
                else if (codigo >= 101 && codigo <= 105) nivel = 'Décimo';
                else if (codigo >= 111 && codigo <= 115) nivel = 'Undécimo';
                
                if (nivel) {
                    descripcionInput.value = `${nivel} ${grupo}`;
                }
            }
        });
    </script>
</body>
</html>

