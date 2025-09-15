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
    $where_conditions[] = "(cod_ciudad LIKE ? OR descripcion LIKE ?)";
    $params[] = "%$buscar%";
    $params[] = "%$buscar%";
}

// Consulta principal
$sql = "
    SELECT * FROM ciudad 
    WHERE " . implode(" AND ", $where_conditions) . "
    ORDER BY descripcion
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$ciudades = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Ciudades - Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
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

        .content-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .btn-primary {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1.5rem;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .btn-success {
            background: linear-gradient(45deg, var(--success-color), #2ecc71);
            border: none;
            border-radius: 8px;
        }

        .btn-warning {
            background: linear-gradient(45deg, var(--warning-color), #f1c40f);
            border: none;
            border-radius: 8px;
        }

        .btn-danger {
            background: linear-gradient(45deg, var(--danger-color), #c0392b);
            border: none;
            border-radius: 8px;
        }

        .table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .table thead th {
            background: var(--primary-color);
            color: white;
            border: none;
            font-weight: 600;
        }

        .table tbody tr:hover {
            background-color: rgba(52, 152, 219, 0.1);
        }

        .search-box {
            background: white;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php?accion=dashboard">
                <i class="fas fa-arrow-left me-2"></i>Gestión de Ciudades
            </a>
            
            <div class="navbar-nav ms-auto">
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

        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-city me-2"></i>Gestión de Ciudades</h2>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrearCiudad">
                    <i class="fas fa-plus me-2"></i>Nueva Ciudad
                </button>
            </div>

            <!-- Búsqueda -->
            <div class="search-box">
                <form method="GET" class="row g-3">
                    <input type="hidden" name="accion" value="crud_ciudades">
                    <div class="col-md-8">
                        <input type="text" class="form-control" name="buscar" placeholder="Buscar por código o descripción..." value="<?php echo htmlspecialchars($buscar); ?>">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-2"></i>Buscar
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tabla de Ciudades -->
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Descripción</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($ciudades)): ?>
                            <?php foreach ($ciudades as $ciudad): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($ciudad['cod_ciudad']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($ciudad['descripcion']); ?></td>
                                    <td>
                                        <button type="button" class="btn btn-warning btn-sm" onclick="editarCiudad('<?php echo $ciudad['cod_ciudad']; ?>', '<?php echo htmlspecialchars($ciudad['descripcion']); ?>')">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger btn-sm" onclick="eliminarCiudad('<?php echo $ciudad['cod_ciudad']; ?>', '<?php echo htmlspecialchars($ciudad['descripcion']); ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    <i class="fas fa-inbox fa-2x mb-2"></i><br>
                                    No se encontraron ciudades
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Crear Ciudad -->
    <div class="modal fade" id="modalCrearCiudad" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Nueva Ciudad</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="index.php" method="POST">
                    <input type="hidden" name="accion" value="crear_ciudad">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="cod_ciudad" class="form-label">Código de Ciudad *</label>
                            <input type="text" class="form-control" id="cod_ciudad" name="cod_ciudad" maxlength="2" required>
                            <div class="form-text">Máximo 2 caracteres (ej: BO, ME, CA)</div>
                        </div>
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción *</label>
                            <input type="text" class="form-control" id="descripcion" name="descripcion" maxlength="20" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Crear Ciudad</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Editar Ciudad -->
    <div class="modal fade" id="modalEditarCiudad" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Editar Ciudad</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="index.php" method="POST">
                    <input type="hidden" name="accion" value="editar_ciudad">
                    <input type="hidden" id="edit_cod_ciudad" name="cod_ciudad_original">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_cod_ciudad_new" class="form-label">Código de Ciudad *</label>
                            <input type="text" class="form-control" id="edit_cod_ciudad_new" name="cod_ciudad" maxlength="2" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_descripcion" class="form-label">Descripción *</label>
                            <input type="text" class="form-control" id="edit_descripcion" name="descripcion" maxlength="20" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-warning">Actualizar Ciudad</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editarCiudad(codigo, descripcion) {
            document.getElementById('edit_cod_ciudad').value = codigo;
            document.getElementById('edit_cod_ciudad_new').value = codigo;
            document.getElementById('edit_descripcion').value = descripcion;
            new bootstrap.Modal(document.getElementById('modalEditarCiudad')).show();
        }

        function eliminarCiudad(codigo, descripcion) {
            if (confirm(`¿Estás seguro de eliminar la ciudad "${descripcion}" (${codigo})?\n\nEsta acción no se puede deshacer.`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'index.php';
                
                const accion = document.createElement('input');
                accion.type = 'hidden';
                accion.name = 'accion';
                accion.value = 'eliminar_ciudad';
                
                const codigoInput = document.createElement('input');
                codigoInput.type = 'hidden';
                codigoInput.name = 'cod_ciudad';
                codigoInput.value = codigo;
                
                form.appendChild(accion);
                form.appendChild(codigoInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
