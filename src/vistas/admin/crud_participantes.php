<?php
// Verificar que el usuario es administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    header('Location: index.php?accion=login');
    exit;
}

// Obtener parámetros de búsqueda y filtros
$buscar = $_GET['buscar'] ?? '';
$evento = $_GET['evento'] ?? '';
$tipo_persona = $_GET['tipo_persona'] ?? '';

// Construir consulta con filtros
$where_conditions = ["1=1"];
$params = [];

if (!empty($buscar)) {
    $where_conditions[] = "(p.nom_user LIKE ? OR p.correo_user LIKE ?)";
    $params[] = "%$buscar%";
    $params[] = "%$buscar%";
}

if (!empty($evento)) {
    $where_conditions[] = "par.cod_evento = ?";
    $params[] = $evento;
}

if (!empty($tipo_persona)) {
    $where_conditions[] = "p.tipo_persona = ?";
    $params[] = $tipo_persona;
}

// Consulta principal
$sql = "
    SELECT par.*, p.nom_user, p.correo_user, p.tipo_persona, p.telef_user,
           e.nom_evento, e.fecha_inicio, e.hora, e.ubicacion,
           g.descripcion as nombre_grado
    FROM participante par
    LEFT JOIN persona p ON CONVERT(par.id_user USING utf8) = CONVERT(p.id_user USING utf8)
    LEFT JOIN evento e ON CONVERT(par.cod_evento USING utf8) = CONVERT(e.cod_evento USING utf8)
    LEFT JOIN grado g ON CONVERT(p.cod_grado USING utf8) = CONVERT(g.cod_grado USING utf8)
    WHERE " . implode(" AND ", $where_conditions) . "
    ORDER BY e.fecha_inicio DESC, p.nom_user
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$participantes = $stmt->fetchAll();

// Obtener eventos para el filtro
$stmt_eventos = $pdo->query("SELECT * FROM evento ORDER BY fecha_inicio DESC");
$eventos = $stmt_eventos->fetchAll();

// Obtener tipos de persona para el filtro
$stmt_tipos = $pdo->query("SELECT * FROM tipo_persona ORDER BY descripcion");
$tipos_persona = $stmt_tipos->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Participantes - Administrador</title>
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

        .tipo-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 15px;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .tipo-EST { background: linear-gradient(45deg, #27ae60, #2ecc71); color: white; }
        .tipo-DOC { background: linear-gradient(45deg, #3498db, #5dade2); color: white; }
        .tipo-ACU { background: linear-gradient(45deg, #f39c12, #f1c40f); color: white; }
        .tipo-ADM { background: linear-gradient(45deg, #e74c3c, #ec7063); color: white; }

        .stats-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stats-label {
            color: #666;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php?accion=dashboard">
                <i class="fas fa-arrow-left me-2"></i>Gestión de Participantes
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
                <h2><i class="fas fa-users me-2"></i>Gestión de Participantes en Eventos</h2>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAgregarParticipante">
                    <i class="fas fa-plus me-2"></i>Agregar Participante
                </button>
            </div>

            <!-- Estadísticas -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-number text-primary"><?php echo count($participantes); ?></div>
                        <div class="stats-label">Total Participantes</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-number text-success"><?php echo count(array_filter($participantes, fn($p) => $p['tipo_persona'] === 'EST')); ?></div>
                        <div class="stats-label">Estudiantes</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-number text-info"><?php echo count(array_filter($participantes, fn($p) => $p['tipo_persona'] === 'DOC')); ?></div>
                        <div class="stats-label">Docentes</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-number text-warning"><?php echo count(array_unique(array_column($participantes, 'cod_evento'))); ?></div>
                        <div class="stats-label">Eventos</div>
                    </div>
                </div>
            </div>

            <!-- Filtros -->
            <div class="search-box">
                <form method="GET" class="row g-3">
                    <input type="hidden" name="accion" value="crud_participantes">
                    <div class="col-md-3">
                        <input type="text" class="form-control" name="buscar" placeholder="Buscar por nombre o email..." value="<?php echo htmlspecialchars($buscar); ?>">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="evento">
                            <option value="">Todos los eventos</option>
                            <?php foreach ($eventos as $evt): ?>
                                <option value="<?php echo $evt['cod_evento']; ?>" <?php echo $evento === $evt['cod_evento'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($evt['nom_evento']); ?> (<?php echo date('d/m/Y', strtotime($evt['fecha_inicio'])); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="tipo_persona">
                            <option value="">Todos los tipos</option>
                            <?php foreach ($tipos_persona as $tipo): ?>
                                <option value="<?php echo $tipo['cod_tipo']; ?>" <?php echo $tipo_persona === $tipo['cod_tipo'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($tipo['descripcion']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-2"></i>Filtrar
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tabla de Participantes -->
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Participante</th>
                            <th>Tipo</th>
                            <th>Evento</th>
                            <th>Fecha Evento</th>
                            <th>Grado</th>
                            <th>Contacto</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($participantes)): ?>
                            <?php foreach ($participantes as $participante): ?>
                                <tr>
                                    <td>
                                        <div>
                                            <strong><?php echo htmlspecialchars($participante['nom_user']); ?></strong>
                                            <br><small class="text-muted">ID: <?php echo $participante['id_user']; ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="tipo-badge tipo-<?php echo $participante['tipo_persona']; ?>">
                                            <?php echo $participante['tipo_persona']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <strong><?php echo htmlspecialchars($participante['nom_evento']); ?></strong>
                                            <br><small class="text-muted"><?php echo htmlspecialchars($participante['ubicacion']); ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <?php echo date('d/m/Y', strtotime($participante['fecha_inicio'])); ?>
                                            <br><small class="text-muted"><?php echo date('H:i', strtotime($participante['hora'])); ?></small>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($participante['nombre_grado'] ?? 'N/A'); ?></td>
                                    <td>
                                        <div>
                                            <?php echo htmlspecialchars($participante['correo_user']); ?>
                                            <?php if ($participante['telef_user']): ?>
                                                <br><small class="text-muted"><?php echo $participante['telef_user']; ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-danger btn-sm" onclick="eliminarParticipante(<?php echo $participante['id_user']; ?>, '<?php echo $participante['cod_evento']; ?>', '<?php echo htmlspecialchars($participante['nom_user']); ?>', '<?php echo htmlspecialchars($participante['nom_evento']); ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    <i class="fas fa-inbox fa-2x mb-2"></i><br>
                                    No se encontraron participantes
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Agregar Participante -->
    <div class="modal fade" id="modalAgregarParticipante" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Agregar Participante</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="index.php" method="POST">
                    <input type="hidden" name="accion" value="agregar_participante">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="evento" class="form-label">Evento *</label>
                            <select class="form-select" id="evento" name="cod_evento" required>
                                <option value="">Seleccionar evento</option>
                                <?php foreach ($eventos as $evt): ?>
                                    <option value="<?php echo $evt['cod_evento']; ?>">
                                        <?php echo htmlspecialchars($evt['nom_evento']); ?> - <?php echo date('d/m/Y', strtotime($evt['fecha_inicio'])); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="persona" class="form-label">Persona *</label>
                            <select class="form-select" id="persona" name="id_user" required>
                                <option value="">Seleccionar persona</option>
                                <?php
                                $stmt_personas = $pdo->query("SELECT * FROM persona ORDER BY nom_user");
                                $personas = $stmt_personas->fetchAll();
                                foreach ($personas as $persona):
                                ?>
                                    <option value="<?php echo $persona['id_user']; ?>">
                                        <?php echo htmlspecialchars($persona['nom_user']); ?> (<?php echo $persona['tipo_persona']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Agregar Participante</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function eliminarParticipante(idUser, codEvento, nombrePersona, nombreEvento) {
            if (confirm(`¿Estás seguro de eliminar a "${nombrePersona}" del evento "${nombreEvento}"?\n\nEsta acción no se puede deshacer.`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'index.php';
                
                const accion = document.createElement('input');
                accion.type = 'hidden';
                accion.name = 'accion';
                accion.value = 'eliminar_participante';
                
                const idUserInput = document.createElement('input');
                idUserInput.type = 'hidden';
                idUserInput.name = 'id_user';
                idUserInput.value = idUser;
                
                const codEventoInput = document.createElement('input');
                codEventoInput.type = 'hidden';
                codEventoInput.name = 'cod_evento';
                codEventoInput.value = codEvento;
                
                form.appendChild(accion);
                form.appendChild(idUserInput);
                form.appendChild(codEventoInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
