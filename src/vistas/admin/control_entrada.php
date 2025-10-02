<?php
// Verificar autenticación
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    header('Location: index.php?accion=login');
    exit;
}

// Obtener estadísticas de entrada
try {
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_registros,
            COUNT(CASE WHEN tipo_entrada = 'normal' THEN 1 END) as entradas_normales,
            COUNT(CASE WHEN tipo_entrada = 'tardanza' THEN 1 END) as tardanzas,
            COUNT(CASE WHEN tipo_entrada = 'ausente' THEN 1 END) as ausentes,
            COUNT(CASE WHEN jornada = 'mañana' THEN 1 END) as jornada_manana,
            COUNT(CASE WHEN jornada = 'tarde' THEN 1 END) as jornada_tarde
        FROM entrada_institucion 
        WHERE DATE(fecha_entrada) = CURDATE()
    ");
    $stmt->execute();
    $estadisticas = $stmt->fetch(PDO::FETCH_ASSOC);

    // Obtener registros de hoy
    $stmt = $pdo->prepare("
        SELECT 
            ei.*,
            p.nom_user,
            p.tipo_persona,
            g.descripcion as grado_descripcion
        FROM entrada_institucion ei
        LEFT JOIN persona p ON CONVERT(ei.id_user USING utf8) = CONVERT(p.id_user USING utf8)
        LEFT JOIN grado g ON CONVERT(p.cod_grado USING utf8) = CONVERT(g.cod_grado USING utf8)
        WHERE DATE(ei.fecha_entrada) = CURDATE()
        ORDER BY ei.fecha_registro DESC
        LIMIT 50
    ");
    $stmt->execute();
    $registros_hoy = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $estadisticas = [
        'total_registros' => 0,
        'entradas_normales' => 0,
        'tardanzas' => 0,
        'ausentes' => 0,
        'jornada_manana' => 0,
        'jornada_tarde' => 0
    ];
    $registros_hoy = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de Entrada - Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background-color: #007bff !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: 600;
            color: white !important;
        }

        .navbar-nav .nav-link {
            color: rgba(255,255,255,0.9) !important;
        }

        .navbar-nav .nav-link:hover {
            color: white !important;
        }

        .card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .card-header {
            background-color: #007bff;
            color: white;
            border-bottom: 1px solid #dee2e6;
            font-weight: 600;
        }

        .btn {
            border-radius: 4px;
            font-weight: 500;
        }

        .table {
            border: 1px solid #dee2e6;
        }

        .table thead th {
            background-color: #6c757d;
            color: white;
            border: none;
            font-weight: 600;
        }

        .badge {
            font-size: 0.8rem;
            padding: 0.4rem 0.6rem;
        }

        .modal-header {
            background-color: #007bff;
            color: white;
        }

        .form-control, .form-select {
            border: 1px solid #ced4da;
        }

        .form-control:focus, .form-select:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .page-header {
            background-color: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }

        .stats-card {
            background-color: white;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .stats-number {
            font-size: 2rem;
            font-weight: bold;
            color: #007bff;
        }

        .stats-label {
            color: #6c757d;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- Navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php?accion=dashboard">
                <i class="fas fa-door-open me-2"></i>Control de Entrada
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?accion=dashboard">
                            <i class="fas fa-home me-1"></i>Inicio
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <h2 class="mb-0">
                    <i class="fas fa-door-open text-primary me-2"></i> 
                    Control de Entrada a la Institución
                </h2>
                <p class="text-muted mb-0">Registrar y gestionar el acceso de personas a la institución</p>
            </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-success" onclick="abrirScanner()">
                        <i class="fas fa-qrcode"></i> Escanear QR
                    </button>
                    <button class="btn btn-info" onclick="cargarRegistros()">
                        <i class="fas fa-sync-alt"></i> Actualizar
                    </button>
                </div>
            </div>

            <!-- Estadísticas del día -->
            <div class="row mb-4">
                <div class="col-md-2">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $estadisticas['total_registros']; ?></h3>
                            <small>Total Registros</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $estadisticas['entradas_normales']; ?></h3>
                            <small>Entradas Normales</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $estadisticas['tardanzas']; ?></h3>
                            <small>Tardanzas</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-danger text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $estadisticas['ausentes']; ?></h3>
                            <small>Ausentes</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $estadisticas['jornada_manana']; ?></h3>
                            <small>Jornada Mañana</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-secondary text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $estadisticas['jornada_tarde']; ?></h3>
                            <small>Jornada Tarde</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Registros del día -->
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-list"></i> Registros de Entrada - <?php echo date('d/m/Y'); ?></h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Hora</th>
                                    <th>Estudiante</th>
                                    <th>Grado</th>
                                    <th>Jornada</th>
                                    <th>Tipo</th>
                                    <th>Observaciones</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tablaRegistros">
                                <?php foreach ($registros_hoy as $registro): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo date('H:i:s', strtotime($registro['hora_entrada'])); ?></strong>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-user-circle text-primary me-2"></i>
                                            <div>
                                                <strong><?php echo htmlspecialchars($registro['nom_user']); ?></strong>
                                                <br>
                                                <small class="text-muted">ID: <?php echo $registro['id_user']; ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($registro['grado_descripcion']): ?>
                                            <span class="badge bg-info"><?php echo htmlspecialchars($registro['grado_descripcion']); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo $registro['jornada'] === 'mañana' ? 'warning' : 'info'; ?>">
                                            <?php echo ucfirst($registro['jornada']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                        $tipoClass = '';
                                        $tipoIcon = '';
                                        switch($registro['tipo_entrada']) {
                                            case 'normal':
                                                $tipoClass = 'success';
                                                $tipoIcon = 'check-circle';
                                                break;
                                            case 'tardanza':
                                                $tipoClass = 'warning';
                                                $tipoIcon = 'clock';
                                                break;
                                            case 'ausente':
                                                $tipoClass = 'danger';
                                                $tipoIcon = 'times-circle';
                                                break;
                                        }
                                        ?>
                                        <span class="badge bg-<?php echo $tipoClass; ?>">
                                            <i class="fas fa-<?php echo $tipoIcon; ?>"></i>
                                            <?php echo ucfirst($registro['tipo_entrada']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($registro['observaciones']): ?>
                                            <small class="text-muted"><?php echo htmlspecialchars($registro['observaciones']); ?></small>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" onclick="verDetalleRegistro(<?php echo $registro['id']; ?>)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Modal para detalles del registro -->
<div class="modal fade" id="modalDetalleRegistro" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-info-circle"></i> Detalles del Registro
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="contenidoDetalleRegistro">
                <!-- Contenido dinámico -->
            </div>
        </div>
    </div>
</div>

<script>
// Función para abrir el scanner
function abrirScanner() {
    const modal = new bootstrap.Modal(document.getElementById('modalScanner'));
    modal.show();
    
    // Inicializar el scanner
    if (typeof Html5QrcodeScanner !== 'undefined') {
        const html5QrcodeScanner = new Html5QrcodeScanner(
            "qr-reader",
            { fps: 10, qrbox: { width: 250, height: 250 } },
            false
        );
        
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    } else {
        document.getElementById('qr-reader').innerHTML = 
            '<div class="alert alert-warning">Scanner QR no disponible. Por favor, instale la librería Html5QrcodeScanner.</div>';
    }
}

// Función cuando se escanea exitosamente
function onScanSuccess(decodedText, decodedResult) {
    console.log('QR escaneado:', decodedText);
    
    // Procesar el QR escaneado
    procesarQR(decodedText);
    
    // Cerrar el modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('modalScanner'));
    modal.hide();
}

// Función cuando falla el escaneo
function onScanFailure(error) {
    // No mostrar errores en consola para evitar spam
}

// Función para procesar el QR escaneado
function procesarQR(qrData) {
    // Mostrar loading
    const loadingHtml = `
        <div class="text-center">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Procesando...</span>
            </div>
            <p class="mt-2">Procesando código QR...</p>
        </div>
    `;
    document.getElementById('qr-reader-results').innerHTML = loadingHtml;
    
    // Extraer ID del usuario del QR
    let userId = null;
    try {
        // El QR contiene información del usuario, extraer el ID
        if (qrData.includes('id_user=')) {
            const match = qrData.match(/id_user=(\d+)/);
            if (match) {
                userId = match[1];
            }
        } else if (qrData.includes('persona_')) {
            // Formato: persona_ID_Nombre_...
            const match = qrData.match(/persona_(\d+)_/);
            if (match) {
                userId = match[1];
            }
        } else {
            // Intentar extraer número del final
            const match = qrData.match(/(\d+)$/);
            if (match) {
                userId = match[1];
            }
        }
        
        if (userId) {
            registrarEntrada(userId);
        } else {
            throw new Error('No se pudo extraer el ID del usuario del QR');
        }
    } catch (error) {
        document.getElementById('qr-reader-results').innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i>
                Error al procesar el QR: ${error.message}
            </div>
        `;
    }
}

// Función para registrar la entrada
function registrarEntrada(userId) {
    fetch('index.php?accion=registrar_entrada', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `id_user=${userId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('qr-reader-results').innerHTML = `
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <strong>Entrada registrada exitosamente</strong><br>
                    <strong>Estudiante:</strong> ${data.nombre}<br>
                    <strong>Hora:</strong> ${data.hora}<br>
                    <strong>Tipo:</strong> ${data.tipo_entrada}
                </div>
            `;
            
            // Actualizar la tabla
            setTimeout(() => {
                cargarRegistros();
            }, 2000);
        } else {
            document.getElementById('qr-reader-results').innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Error:</strong> ${data.message}
                </div>
            `;
        }
    })
    .catch(error => {
        document.getElementById('qr-reader-results').innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i>
                Error de conexión: ${error.message}
            </div>
        `;
    });
}

// Función para cargar registros
function cargarRegistros() {
    location.reload();
}

// Función para ver detalles del registro
function verDetalleRegistro(id) {
    fetch(`index.php?accion=detalle_registro_entrada&id=${id}`)
    .then(response => response.text())
    .then(html => {
        document.getElementById('contenidoDetalleRegistro').innerHTML = html;
        const modal = new bootstrap.Modal(document.getElementById('modalDetalleRegistro'));
        modal.show();
    })
    .catch(error => {
        console.error('Error:', error);
    });
}
</script>

<!-- Modal para escanear QR -->
<div class="modal fade" id="modalScanner" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-qrcode"></i> Escanear Código QR
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="scanner-container" class="text-center">
                    <div id="qr-reader" style="width: 100%;"></div>
                    <div id="qr-reader-results"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Incluir librería de escaneo QR -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
