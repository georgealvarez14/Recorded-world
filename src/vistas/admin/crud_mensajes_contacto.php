<?php
// Verificar que el usuario es administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    header('Location: index.php?accion=login');
    exit;
}

// Obtener parámetros de búsqueda y filtros
$buscar = $_GET['buscar'] ?? '';
$estado = $_GET['estado'] ?? '';
$fecha_desde = $_GET['fecha_desde'] ?? '';
$fecha_hasta = $_GET['fecha_hasta'] ?? '';

// Construir consulta con filtros
$where_conditions = ["1=1"];
$params = [];

if (!empty($buscar)) {
    $where_conditions[] = "(mc.nombre LIKE ? OR mc.email LIKE ? OR mc.asunto LIKE ? OR mc.mensaje LIKE ?)";
    $params[] = "%$buscar%";
    $params[] = "%$buscar%";
    $params[] = "%$buscar%";
    $params[] = "%$buscar%";
}

if (!empty($estado)) {
    $where_conditions[] = "mc.estado = ?";
    $params[] = $estado;
}

if (!empty($fecha_desde)) {
    $where_conditions[] = "DATE(mc.fecha_envio) >= ?";
    $params[] = $fecha_desde;
}

if (!empty($fecha_hasta)) {
    $where_conditions[] = "DATE(mc.fecha_envio) <= ?";
    $params[] = $fecha_hasta;
}

// Consulta principal con collation explícita
$sql = "
    SELECT mc.*, p.nom_user as respondido_por_nombre
    FROM mensajes_contacto mc
    LEFT JOIN persona p ON CONVERT(mc.respondido_por USING utf8) = CONVERT(p.nom_user USING utf8)
    WHERE " . implode(" AND ", $where_conditions) . "
    ORDER BY mc.fecha_envio DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$mensajes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Mensajes de Contacto - Administrador</title>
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
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .estado-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 15px;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .estado-nuevo { background: linear-gradient(45deg, #3498db, #5dade2); color: white; }
        .estado-leido { background: linear-gradient(45deg, #f39c12, #f1c40f); color: white; }
        .estado-respondido { background: linear-gradient(45deg, #27ae60, #2ecc71); color: white; }
        .estado-archivado { background: linear-gradient(45deg, #95a5a6, #bdc3c7); color: white; }

        .mensaje-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            border-left: 4px solid var(--secondary-color);
        }

        .mensaje-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .mensaje-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-weight: 600;
            color: var(--primary-color);
            font-size: 0.9rem;
        }

        .info-value {
            color: #666;
        }

        .mensaje-content {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
        }

        .respuesta-content {
            background: #e8f5e8;
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
            border-left: 4px solid var(--success-color);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php?accion=dashboard">
                <i class="fas fa-arrow-left me-2"></i>Gestión de Mensajes de Contacto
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
                <h2><i class="fas fa-envelope me-2"></i>Gestión de Mensajes de Contacto</h2>
                <div class="d-flex gap-2">
                    <span class="badge bg-primary">Nuevos: <?php echo count(array_filter($mensajes, fn($m) => $m['estado'] === 'nuevo')); ?></span>
                    <span class="badge bg-warning">Leídos: <?php echo count(array_filter($mensajes, fn($m) => $m['estado'] === 'leido')); ?></span>
                    <span class="badge bg-success">Respondidos: <?php echo count(array_filter($mensajes, fn($m) => $m['estado'] === 'respondido')); ?></span>
                    <span class="badge bg-secondary">Archivados: <?php echo count(array_filter($mensajes, fn($m) => $m['estado'] === 'archivado')); ?></span>
                </div>
            </div>

            <!-- Filtros -->
            <div class="search-box">
                <form method="GET" class="row g-3">
                    <input type="hidden" name="accion" value="crud_mensajes_contacto">
                    <div class="col-md-3">
                        <input type="text" class="form-control" name="buscar" placeholder="Buscar en mensajes..." value="<?php echo htmlspecialchars($buscar); ?>">
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" name="estado">
                            <option value="">Todos los estados</option>
                            <option value="nuevo" <?php echo $estado === 'nuevo' ? 'selected' : ''; ?>>Nuevo</option>
                            <option value="leido" <?php echo $estado === 'leido' ? 'selected' : ''; ?>>Leído</option>
                            <option value="respondido" <?php echo $estado === 'respondido' ? 'selected' : ''; ?>>Respondido</option>
                            <option value="archivado" <?php echo $estado === 'archivado' ? 'selected' : ''; ?>>Archivado</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" class="form-control" name="fecha_desde" value="<?php echo htmlspecialchars($fecha_desde); ?>" placeholder="Desde">
                    </div>
                    <div class="col-md-2">
                        <input type="date" class="form-control" name="fecha_hasta" value="<?php echo htmlspecialchars($fecha_hasta); ?>" placeholder="Hasta">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-2"></i>Filtrar
                        </button>
                    </div>
                </form>
            </div>

            <!-- Lista de Mensajes -->
            <?php if (!empty($mensajes)): ?>
                <?php foreach ($mensajes as $mensaje): ?>
                    <div class="mensaje-card">
                        <div class="mensaje-header">
                            <div>
                                <h5 class="mb-1"><?php echo htmlspecialchars($mensaje['asunto']); ?></h5>
                                <small class="text-muted">De: <?php echo htmlspecialchars($mensaje['nombre']); ?> (<?php echo htmlspecialchars($mensaje['email']); ?>)</small>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="estado-badge estado-<?php echo $mensaje['estado']; ?>">
                                    <?php echo ucfirst($mensaje['estado']); ?>
                                </span>
                                <div class="btn-group" role="group">
                                    <?php if ($mensaje['estado'] === 'nuevo'): ?>
                                        <button type="button" class="btn btn-warning btn-sm" onclick="marcarLeido(<?php echo $mensaje['id']; ?>)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    <?php endif; ?>
                                    <button type="button" class="btn btn-primary btn-sm" onclick="responderMensaje(<?php echo $mensaje['id']; ?>)">
                                        <i class="fas fa-reply"></i>
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="archivarMensaje(<?php echo $mensaje['id']; ?>)">
                                        <i class="fas fa-archive"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mensaje-info">
                            <div class="info-item">
                                <span class="info-label">Teléfono</span>
                                <span class="info-value"><?php echo htmlspecialchars($mensaje['telefono'] ?? 'No proporcionado'); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Fecha de Envío</span>
                                <span class="info-value"><?php echo date('d/m/Y H:i', strtotime($mensaje['fecha_envio'])); ?></span>
                            </div>
                            <?php if ($mensaje['fecha_respuesta']): ?>
                                <div class="info-item">
                                    <span class="info-label">Fecha de Respuesta</span>
                                    <span class="info-value"><?php echo date('d/m/Y H:i', strtotime($mensaje['fecha_respuesta'])); ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Respondido por</span>
                                    <span class="info-value"><?php echo htmlspecialchars($mensaje['respondido_por_nombre'] ?? $mensaje['respondido_por'] ?? 'Sistema'); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mensaje-content">
                            <strong>Mensaje:</strong><br>
                            <?php echo nl2br(htmlspecialchars($mensaje['mensaje'])); ?>
                        </div>

                        <?php if ($mensaje['respuesta']): ?>
                            <div class="respuesta-content">
                                <strong>Respuesta:</strong><br>
                                <?php echo nl2br(htmlspecialchars($mensaje['respuesta'])); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center text-muted py-5">
                    <i class="fas fa-inbox fa-3x mb-3"></i>
                    <h5>No se encontraron mensajes</h5>
                    <p>No hay mensajes que coincidan con los filtros seleccionados.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal Responder Mensaje -->
    <div class="modal fade" id="modalResponder" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-reply me-2"></i>Responder Mensaje</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="index.php" method="POST">
                    <input type="hidden" name="accion" value="responder_mensaje_contacto">
                    <input type="hidden" id="responder_mensaje_id" name="mensaje_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="respuesta" class="form-label">Respuesta *</label>
                            <textarea class="form-control" id="respuesta" name="respuesta" rows="6" required placeholder="Escriba su respuesta aquí..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Enviar Respuesta</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function marcarLeido(mensajeId) {
            if (confirm('¿Marcar este mensaje como leído?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'index.php';
                
                const accion = document.createElement('input');
                accion.type = 'hidden';
                accion.name = 'accion';
                accion.value = 'marcar_mensaje_leido';
                
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'mensaje_id';
                idInput.value = mensajeId;
                
                form.appendChild(accion);
                form.appendChild(idInput);
                document.body.appendChild(form);
                form.submit();
            }
        }

        function responderMensaje(mensajeId) {
            document.getElementById('responder_mensaje_id').value = mensajeId;
            new bootstrap.Modal(document.getElementById('modalResponder')).show();
        }

        function archivarMensaje(mensajeId) {
            if (confirm('¿Archivar este mensaje?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'index.php';
                
                const accion = document.createElement('input');
                accion.type = 'hidden';
                accion.name = 'accion';
                accion.value = 'archivar_mensaje_contacto';
                
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'mensaje_id';
                idInput.value = mensajeId;
                
                form.appendChild(accion);
                form.appendChild(idInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
