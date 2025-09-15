<?php
// Verificar que el usuario es administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    header('Location: index.php?accion=login');
    exit;
}

// Obtener parámetros de búsqueda
$buscar = $_GET['buscar'] ?? '';

// Construir consulta con filtros
$where_conditions = ["1=1"];
$params = [];

if (!empty($buscar)) {
    $where_conditions[] = "(cod_grado LIKE ? OR descripcion LIKE ?)";
    $params[] = "%$buscar%";
    $params[] = "%$buscar%";
}

// Consulta principal
$sql = "
    SELECT * FROM grado
    WHERE " . implode(" AND ", $where_conditions) . "
    ORDER BY cod_grado
    LIMIT 100
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$grados = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Grados - Administrador</title>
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

        .search-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .table-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .table {
            margin-bottom: 0;
        }

        .table th {
            border-top: none;
            font-weight: 600;
            color: var(--primary-color);
            background: rgba(52, 152, 219, 0.05);
        }

        .table td {
            vertical-align: middle;
        }

        .badge {
            font-size: 0.75rem;
            padding: 0.5rem 0.75rem;
        }

        .btn-action {
            padding: 0.375rem 0.75rem;
            margin: 0 0.125rem;
            border-radius: 6px;
            font-size: 0.875rem;
        }

        .stats-row {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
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

        .grado-badge {
            font-size: 0.8rem;
            padding: 0.4rem 0.8rem;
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
                        <i class="fas fa-graduation-cap me-3"></i>Gestión de Grados
                    </h1>
                    <p class="text-muted mb-0">Administra todos los grados del sistema educativo</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="index.php?accion=crear_grado_admin" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus me-2"></i>Nuevo Grado
                    </a>
                </div>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="stats-row">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number text-primary"><?php echo count($grados); ?></div>
                        <div class="stat-label">Grados Registrados</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number text-success">
                            <?php echo count(array_filter($grados, fn($g) => !empty($g['descripcion']))); ?>
                        </div>
                        <div class="stat-label">Con Descripción</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number text-info">
                            <?php echo count(array_unique(array_column($grados, 'cod_grado'))); ?>
                        </div>
                        <div class="stat-label">Códigos Únicos</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number text-warning">
                            <?php 
                            $grados_secundaria = array_filter($grados, fn($g) => $g['cod_grado'] >= 61 && $g['cod_grado'] <= 115);
                            echo count($grados_secundaria);
                            ?>
                        </div>
                        <div class="stat-label">Secundaria</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Búsqueda y Filtros -->
        <div class="search-card">
            <form method="GET" action="index.php">
                <input type="hidden" name="accion" value="crud_grados">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="buscar" class="form-label">Buscar</label>
                        <input type="text" class="form-control" id="buscar" name="buscar" 
                               value="<?php echo htmlspecialchars($buscar); ?>" 
                               placeholder="Código o descripción de grado...">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>Buscar
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Tabla de Grados -->
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>Lista de Grados
                </h5>
                <span class="badge bg-secondary"><?php echo count($grados); ?> registros</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Descripción</th>
                            <th>Nivel</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($grados)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="fas fa-search fa-2x mb-3 d-block"></i>
                                    No se encontraron grados con los criterios de búsqueda
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($grados as $grado): ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-primary grado-badge"><?php echo htmlspecialchars($grado['cod_grado']); ?></span>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($grado['descripcion']); ?></strong>
                                    </td>
                                    <td>
                                        <?php 
                                        $codigo = $grado['cod_grado'];
                                        if ($codigo >= 61 && $codigo <= 65) {
                                            echo '<span class="badge bg-info">Sexto</span>';
                                        } elseif ($codigo >= 71 && $codigo <= 75) {
                                            echo '<span class="badge bg-success">Séptimo</span>';
                                        } elseif ($codigo >= 81 && $codigo <= 85) {
                                            echo '<span class="badge bg-warning">Octavo</span>';
                                        } elseif ($codigo >= 91 && $codigo <= 95) {
                                            echo '<span class="badge bg-danger">Noveno</span>';
                                        } elseif ($codigo >= 101 && $codigo <= 105) {
                                            echo '<span class="badge bg-primary">Décimo</span>';
                                        } elseif ($codigo >= 111 && $codigo <= 115) {
                                            echo '<span class="badge bg-dark">Undécimo</span>';
                                        } else {
                                            echo '<span class="badge bg-secondary">Otro</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="index.php?accion=editar_grado_admin&id=<?php echo $grado['cod_grado']; ?>" 
                                               class="btn btn-warning btn-action" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-danger btn-action" 
                                                    onclick="confirmarEliminar('<?php echo $grado['cod_grado']; ?>', '<?php echo htmlspecialchars($grado['descripcion']); ?>')"
                                                    title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Botón volver -->
        <div class="text-center mt-4">
            <a href="index.php?accion=inicio" class="btn btn-secondary btn-lg">
                <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmarEliminar(codigo, descripcion) {
            if (confirm(`¿Estás seguro de eliminar el grado "${descripcion}" (${codigo})?\n\nEsta acción no se puede deshacer.`)) {
                window.location.href = `index.php?accion=eliminar_grado_admin&id=${codigo}`;
            }
        }
    </script>
</body>
</html>

