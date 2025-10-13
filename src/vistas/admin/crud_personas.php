<?php
// Verificar que el usuario es administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    header('Location: index.php?accion=login');
    exit;
}

// Obtener parámetros de búsqueda y ordenamiento
$buscar = $_GET['buscar'] ?? '';
$tipo = $_GET['tipo'] ?? '';
$grado = $_GET['grado'] ?? '';
$ordenar = $_GET['ordenar'] ?? 'recientes'; // Por defecto: más recientes primero

// Construir consulta con filtros
$where_conditions = ["1=1"];
$params = [];

if (!empty($buscar)) {
    $where_conditions[] = "(p.nom_user LIKE ? OR p.correo_user LIKE ?)";
    $params[] = "%$buscar%";
    $params[] = "%$buscar%";
}

if (!empty($tipo)) {
    $where_conditions[] = "p.tipo_persona = ?";
    $params[] = $tipo;
}

if (!empty($grado)) {
    $where_conditions[] = "p.cod_grado = ?";
    $params[] = $grado;
}

// Determinar ordenamiento
$order_by = "p.nom_user"; // Por defecto alfabético
switch ($ordenar) {
    case 'recientes':
        $order_by = "p.fecha_creacion DESC, p.id_user DESC";
        break;
    case 'antiguos':
        $order_by = "p.fecha_creacion ASC, p.id_user ASC";
        break;
    case 'alfabetico':
        $order_by = "p.nom_user ASC";
        break;
    case 'alfabetico_desc':
        $order_by = "p.nom_user DESC";
        break;
    case 'tipo':
        $order_by = "p.tipo_persona ASC, p.nom_user ASC";
        break;
    case 'grado':
        $order_by = "p.cod_grado ASC, p.nom_user ASC";
        break;
}

// Consulta principal
$sql = "
    SELECT p.*, g.descripcion as nombre_grado, c.descripcion as nombre_ciudad
    FROM persona p 
    LEFT JOIN grado g ON p.cod_grado = g.cod_grado
    LEFT JOIN ciudad c ON p.ciudad = c.cod_ciudad
    WHERE " . implode(" AND ", $where_conditions) . "
    ORDER BY $order_by
    LIMIT 100
";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $personas = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Error en crud_personas.php: " . $e->getMessage());
    $_SESSION['mensaje_error'] = 'Error al cargar la lista de personas: ' . $e->getMessage();
    header('Location: index.php?accion=inicio');
    exit;
}

// Obtener grados para el filtro
try {
    $stmt_grados = $pdo->query("SELECT * FROM grado ORDER BY descripcion");
    $grados = $stmt_grados->fetchAll();
} catch (Exception $e) {
    error_log("Error obteniendo grados en crud_personas.php: " . $e->getMessage());
    $grados = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Personas - Administrador</title>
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

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .avatar-placeholder {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--secondary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
        }

        .stats-row {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .btn-group .btn {
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .btn-group .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .btn-group .btn.btn-primary {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            border: none;
        }

        .btn-group .btn.btn-outline-primary {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .btn-group .btn.btn-outline-primary:hover {
            background: var(--primary-color);
            color: white;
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
        
        /* Estilos para filas con QR */
        .table-success {
            background-color: rgba(40, 167, 69, 0.1) !important;
        }
        
        .table-warning {
            background-color: rgba(255, 193, 7, 0.1) !important;
        }
        
        .table-success:hover {
            background-color: rgba(40, 167, 69, 0.2) !important;
        }
        
        .table-warning:hover {
            background-color: rgba(255, 193, 7, 0.2) !important;
        }
        
        /* Estilos para badges de estado QR */
        .badge.bg-success {
            background-color: #28a745 !important;
        }
        
        .badge.bg-warning {
            background-color: #ffc107 !important;
            color: #212529 !important;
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
                        <i class="fas fa-users me-3"></i>Gestión de Personas
                    </h1>
                    <p class="text-muted mb-0">Administra todas las personas del sistema educativo</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="index.php?accion=crear_persona_admin" class="btn btn-primary btn-lg">
                        <i class="fas fa-user-plus me-2"></i>Nueva Persona
                    </a>
                </div>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="stats-row">
            <div class="row">
                <div class="col-md-2">
                    <div class="stat-item">
                        <div class="stat-number text-primary"><?php echo count($personas); ?></div>
                        <div class="stat-label">Personas Mostradas</div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="stat-item">
                        <div class="stat-number text-success">
                            <?php echo count(array_filter($personas, fn($p) => isset($p['codigo_qr']) && $p['codigo_qr'] && file_exists($p['codigo_qr']))); ?>
                        </div>
                        <div class="stat-label">Con QR</div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="stat-item">
                        <div class="stat-number text-success">
                            <?php echo count(array_filter($personas, fn($p) => $p['tipo_persona'] === 'EST')); ?>
                        </div>
                        <div class="stat-label">Estudiantes</div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="stat-item">
                        <div class="stat-number text-info">
                            <?php echo count(array_filter($personas, fn($p) => $p['tipo_persona'] === 'DOC')); ?>
                        </div>
                        <div class="stat-label">Docentes</div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="stat-item">
                        <div class="stat-number text-warning">
                            <?php echo count(array_filter($personas, fn($p) => $p['tipo_persona'] === 'ACU')); ?>
                        </div>
                        <div class="stat-label">Acudientes</div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="stat-item">
                        <div class="stat-number text-danger">
                            <?php echo count(array_filter($personas, fn($p) => $p['tipo_persona'] === 'ADM')); ?>
                        </div>
                        <div class="stat-label">Administradores</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Búsqueda y Filtros -->
        <div class="search-card">
            <form method="GET" action="index.php">
                <input type="hidden" name="accion" value="crud_personas">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="buscar" class="form-label">Buscar</label>
                        <input type="text" class="form-control" id="buscar" name="buscar" 
                               value="<?php echo htmlspecialchars($buscar); ?>" 
                               placeholder="Nombre o email...">
                    </div>
                    <div class="col-md-3">
                        <label for="tipo" class="form-label">Tipo</label>
                        <select class="form-select" id="tipo" name="tipo">
                            <option value="">Todos los tipos</option>
                            <option value="ADM" <?php echo $tipo === 'ADM' ? 'selected' : ''; ?>>Administrador</option>
                            <option value="DOC" <?php echo $tipo === 'DOC' ? 'selected' : ''; ?>>Docente</option>
                            <option value="EST" <?php echo $tipo === 'EST' ? 'selected' : ''; ?>>Estudiante</option>
                            <option value="ACU" <?php echo $tipo === 'ACU' ? 'selected' : ''; ?>>Acudiente</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="grado" class="form-label">Grado</label>
                        <select class="form-select" id="grado" name="grado">
                            <option value="">Todos los grados</option>
                            <?php foreach ($grados as $grado_item): ?>
                                <option value="<?php echo $grado_item['cod_grado']; ?>" 
                                        <?php echo $grado === $grado_item['cod_grado'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($grado_item['descripcion']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="ordenar" class="form-label">Ordenar por</label>
                        <select class="form-select" id="ordenar" name="ordenar">
                            <option value="recientes" <?php echo $ordenar === 'recientes' ? 'selected' : ''; ?>>
                                📅 Más recientes primero
                            </option>
                            <option value="antiguos" <?php echo $ordenar === 'antiguos' ? 'selected' : ''; ?>>
                                📅 Más antiguos primero
                            </option>
                            <option value="alfabetico" <?php echo $ordenar === 'alfabetico' ? 'selected' : ''; ?>>
                                🔤 A-Z (Alfabético)
                            </option>
                            <option value="alfabetico_desc" <?php echo $ordenar === 'alfabetico_desc' ? 'selected' : ''; ?>>
                                🔤 Z-A (Alfabético inverso)
                            </option>
                            <option value="tipo" <?php echo $ordenar === 'tipo' ? 'selected' : ''; ?>>
                                👥 Por tipo de persona
                            </option>
                            <option value="grado" <?php echo $ordenar === 'grado' ? 'selected' : ''; ?>>
                                🎓 Por grado
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>Filtrar
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Tabla de Personas -->
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Lista de Personas
                    </h5>
                    <?php
                    $ordenamiento_labels = [
                        'recientes' => '📅 Más recientes primero',
                        'antiguos' => '📅 Más antiguos primero',
                        'alfabetico' => '🔤 A-Z (Alfabético)',
                        'alfabetico_desc' => '🔤 Z-A (Alfabético inverso)',
                        'tipo' => '👥 Por tipo de persona',
                        'grado' => '🎓 Por grado'
                    ];
                    $ordenamiento_actual = $ordenamiento_labels[$ordenar] ?? 'Ordenamiento personalizado';
                    ?>
                    <small class="text-muted">
                        <i class="fas fa-sort me-1"></i>Ordenado por: <?php echo $ordenamiento_actual; ?>
                    </small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="btn-group" role="group">
                        <a href="?accion=crud_personas&buscar=<?php echo urlencode($buscar); ?>&tipo=<?php echo urlencode($tipo); ?>&grado=<?php echo urlencode($grado); ?>&ordenar=recientes" 
                           class="btn btn-sm <?php echo $ordenar === 'recientes' ? 'btn-primary' : 'btn-outline-primary'; ?>"
                           title="Más recientes primero">
                            <i class="fas fa-clock"></i>
                        </a>
                        <a href="?accion=crud_personas&buscar=<?php echo urlencode($buscar); ?>&tipo=<?php echo urlencode($tipo); ?>&grado=<?php echo urlencode($grado); ?>&ordenar=alfabetico" 
                           class="btn btn-sm <?php echo $ordenar === 'alfabetico' ? 'btn-primary' : 'btn-outline-primary'; ?>"
                           title="A-Z Alfabético">
                            <i class="fas fa-sort-alpha-down"></i>
                        </a>
                        <a href="?accion=crud_personas&buscar=<?php echo urlencode($buscar); ?>&tipo=<?php echo urlencode($tipo); ?>&grado=<?php echo urlencode($grado); ?>&ordenar=tipo" 
                           class="btn btn-sm <?php echo $ordenar === 'tipo' ? 'btn-primary' : 'btn-outline-primary'; ?>"
                           title="Por tipo de persona">
                            <i class="fas fa-users"></i>
                        </a>
                    </div>
                    <span class="badge bg-secondary"><?php echo count($personas); ?> registros</span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Foto</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Tipo</th>
                            <th>Grado</th>
                            <th>Teléfono</th>
                            <?php if (in_array($ordenar, ['recientes', 'antiguos'])): ?>
                                <th>Fecha Creación</th>
                            <?php endif; ?>
                            <th>QR</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($personas)): ?>
                            <tr>
                                <td colspan="<?php echo in_array($ordenar, ['recientes', 'antiguos']) ? '10' : '9'; ?>" class="text-center text-muted py-4">
                                    <i class="fas fa-search fa-2x mb-3 d-block"></i>
                                    No se encontraron personas con los criterios de búsqueda
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($personas as $persona): ?>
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
                                <?php
                                // Verificar si tiene QR - verificación más robusta
                                $tiene_qr = false;
                                if (isset($persona['codigo_qr']) && !empty($persona['codigo_qr'])) {
                                    // Verificar si el archivo existe con diferentes rutas
                                    $rutas_posibles = [
                                        $persona['codigo_qr'], // Ruta original
                                        '../' . $persona['codigo_qr'], // Ruta relativa
                                        __DIR__ . '/../../' . $persona['codigo_qr'], // Ruta absoluta
                                        'uploads/qr/personas/' . basename($persona['codigo_qr']) // Solo nombre del archivo
                                    ];
                                    
                                    foreach ($rutas_posibles as $ruta) {
                                        if (file_exists($ruta)) {
                                            $tiene_qr = true;
                                            break;
                                        }
                                    }
                                }
                                $row_class = $tiene_qr ? 'table-success' : 'table-warning';
                                ?>
                                <tr class="<?php echo $row_class; ?>">
                                    <td><strong><?php echo $persona['id_user']; ?></strong></td>
                                    <td>
                                        <?php if (isset($persona['foto_persona']) && $persona['foto_persona']): ?>
                                            <img src="<?php echo $persona['foto_persona']; ?>" 
                                                 alt="Foto" class="avatar">
                                        <?php else: ?>
                                            <div class="avatar-placeholder">
                                                <i class="fas fa-user"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div>
                                            <strong><?php echo htmlspecialchars($persona['nom_user']); ?></strong>
                                            <?php if ($persona['grupo']): ?>
                                                <br><small class="text-muted">Grupo: <?php echo $persona['grupo']; ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($persona['correo_user']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $tipo_color; ?>">
                                            <?php echo $tipo_label; ?>
                                        </span>
                                    </td>
                                    <td><?php echo $persona['nombre_grado'] ?? 'No asignado'; ?></td>
                                    <td><?php echo $persona['telef_user'] ?? 'No registrado'; ?></td>
                                    <?php if (in_array($ordenar, ['recientes', 'antiguos'])): ?>
                                        <td>
                                            <?php if (isset($persona['fecha_creacion']) && $persona['fecha_creacion']): ?>
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar-alt me-1"></i>
                                                    <?php echo date('d/m/Y H:i', strtotime($persona['fecha_creacion'])); ?>
                                                </small>
                                            <?php else: ?>
                                                <small class="text-muted">No disponible</small>
                                            <?php endif; ?>
                                        </td>
                                    <?php endif; ?>
                                    <td>
                                        <?php if ($tiene_qr): ?>
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-success me-2">
                                                    <i class="fas fa-check-circle me-1"></i>QR Listo
                                                </span>
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-success btn-sm" 
                                                            data-bs-toggle="modal" data-bs-target="#qrModal" 
                                                            data-qr-src="<?php echo $persona['codigo_qr']; ?>"
                                                            data-persona-nombre="<?php echo htmlspecialchars($persona['nom_user']); ?>"
                                                            title="Ver QR">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <a href="<?php echo $persona['codigo_qr']; ?>" 
                                                       class="btn btn-outline-success btn-sm" target="_blank" title="Abrir QR">
                                                        <i class="fas fa-external-link-alt"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-warning me-2">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>Sin QR
                                                </span>
                                                <button type="button" class="btn btn-primary btn-sm" 
                                                        onclick="generarQRIndividual(<?php echo $persona['id_user']; ?>, '<?php echo $persona['tipo_persona']; ?>', '<?php echo $persona['cod_grado'] ?? ''; ?>')"
                                                        title="Generar QR">
                                                    <i class="fas fa-qrcode"></i>
                                                    <i class="fas fa-plus ms-1"></i>
                                                </button>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="index.php?accion=ver_persona_admin&id=<?php echo $persona['id_user']; ?>" 
                                               class="btn btn-info btn-action" title="Ver detalles">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="index.php?accion=editar_persona_admin&id=<?php echo $persona['id_user']; ?>" 
                                               class="btn btn-warning btn-action" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if (isset($persona['codigo_qr']) && $persona['codigo_qr'] && file_exists($persona['codigo_qr'])): ?>
                                                <button type="button" class="btn btn-outline-danger btn-action" 
                                                        onclick="confirmarEliminarQR(<?php echo $persona['id_user']; ?>, '<?php echo htmlspecialchars($persona['nom_user']); ?>')"
                                                        title="Eliminar QR">
                                                    <i class="fas fa-qrcode"></i>
                                                    <i class="fas fa-trash ms-1"></i>
                                                </button>
                                            <?php endif; ?>
                                            <button type="button" class="btn btn-danger btn-action" 
                                                    onclick="confirmarEliminar(<?php echo $persona['id_user']; ?>, '<?php echo htmlspecialchars($persona['nom_user']); ?>')"
                                                    title="Eliminar persona">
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

    <!-- Modal para mostrar QR -->
    <div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="qrModalLabel">
                        <i class="fas fa-qrcode me-2"></i>Código QR
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div id="qrModalContent">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                        <p class="mt-2">Cargando código QR...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <a href="#" id="downloadQRBtn" class="btn btn-primary" download>
                        <i class="fas fa-download me-2"></i>Descargar QR
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmarEliminar(id, nombre) {
            if (confirm(`¿Estás seguro de eliminar a "${nombre}"?\n\nEsta acción eliminará:\n• Todos los datos de la persona\n• Su código QR (si existe)\n• Sus participaciones en eventos\n• Sus asistencias registradas\n• Sus mensajes de contacto\n\nEsta acción NO se puede deshacer.`)) {
                // Mostrar indicador de carga
                const button = event.target.closest('button');
                const originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                button.disabled = true;
                
                // Redirigir a la eliminación
                window.location.href = `index.php?accion=eliminar_persona_admin&id=${id}`;
            }
        }

        function confirmarEliminarQR(id, nombre) {
            if (confirm(`¿Estás seguro de eliminar el código QR de "${nombre}"?\n\nEsta acción no se puede deshacer.`)) {
                window.location.href = `index.php?accion=eliminar_qr_persona&id=${id}`;
            }
        }

        // Manejar el modal de QR
        document.addEventListener('DOMContentLoaded', function() {
            const qrModal = document.getElementById('qrModal');
            const qrModalContent = document.getElementById('qrModalContent');
            const qrModalLabel = document.getElementById('qrModalLabel');
            const downloadQRBtn = document.getElementById('downloadQRBtn');

            qrModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const qrSrc = button.getAttribute('data-qr-src');
                const personaNombre = button.getAttribute('data-persona-nombre');

                // Actualizar el título del modal
                qrModalLabel.innerHTML = `<i class="fas fa-qrcode me-2"></i>Código QR - ${personaNombre}`;

                // Mostrar spinner mientras carga
                qrModalContent.innerHTML = `
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <p class="mt-2">Cargando código QR...</p>
                `;

                // Configurar botón de descarga
                downloadQRBtn.href = qrSrc;
                downloadQRBtn.download = `qr_${personaNombre.replace(/\s+/g, '_')}.png`;

                // Cargar la imagen del QR
                const img = new Image();
                img.onload = function() {
                    qrModalContent.innerHTML = `
                        <div class="mb-3">
                            <img src="${qrSrc}" alt="Código QR de ${personaNombre}" class="img-fluid" style="max-width: 300px; border: 2px solid #dee2e6; border-radius: 10px;">
                        </div>
                        <p class="text-muted">
                            <strong>Persona:</strong> ${personaNombre}<br>
                            <strong>Archivo:</strong> ${qrSrc.split('/').pop()}
                        </p>
                    `;
                };
                img.onerror = function() {
                    qrModalContent.innerHTML = `
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Error al cargar el código QR. El archivo no existe o no es accesible.
                        </div>
                    `;
                };
                img.src = qrSrc;
            });
        });

        // Función para generar QR individual
        function generarQRIndividual(idUser, tipoPersona, grado) {
            if (confirm('¿Desea generar un código QR para esta persona?')) {
                // Mostrar indicador de carga
                const button = event.target.closest('button');
                const originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generando...';
                button.disabled = true;
                
                // Redirigir a la generación de QR
                window.location.href = `index.php?accion=generar_qr_individual&id_user=${idUser}&tipo_persona=${tipoPersona}&grado=${grado}&from=crud_personas`;
            }
        }
    </script>
</body>
</html>
