<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Certificados - Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap"></i> Sistema de Eventos - ESTUDIANTE
            </a>
            
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php?accion=dashboard_estudiante">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a class="nav-link" href="index.php?accion=logout">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <div class="container mt-4">
        
        <!-- Título -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h2><i class="fas fa-certificate"></i> Mis Certificados</h2>
                        <p class="mb-0">Certificados de participación en eventos académicos</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información del estudiante -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <?php
                        $stmt = $pdo->prepare("SELECT p.*, g.descripcion as nombre_grado FROM persona p LEFT JOIN grado g ON p.cod_grado = g.cod_grado WHERE p.id_user = ?");
                        $stmt->execute([$_SESSION['usuario_id']]);
                        $estudiante = $stmt->fetch();
                        ?>
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5><i class="fas fa-user-graduate text-primary"></i> <?php echo htmlspecialchars($estudiante['nom_user']); ?></h5>
                                <p class="mb-1"><strong>ID Estudiante:</strong> <?php echo $estudiante['id_user']; ?></p>
                                <p class="mb-1"><strong>Grado:</strong> <?php echo $estudiante['nombre_grado'] ?? 'No asignado'; ?></p>
                                <p class="mb-0"><strong>Email:</strong> <?php echo htmlspecialchars($estudiante['correo_user']); ?></p>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="text-center">
                                    <i class="fas fa-award fa-3x text-warning mb-2"></i>
                                    <h6 class="text-muted">Certificados Disponibles</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas de certificados -->
        <div class="row mb-4">
            <?php
            // Obtener estadísticas de certificados
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as total 
                FROM registro_participante rp 
                INNER JOIN evento e ON rp.cod_evento = e.cod_evento 
                WHERE rp.id_user = ? AND e.fecha_inicio < CURDATE()
            ");
            $stmt->execute([$_SESSION['usuario_id']]);
            $eventos_completados = $stmt->fetch()['total'];
            
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as total 
                FROM registro_participante rp 
                INNER JOIN evento e ON rp.cod_evento = e.cod_evento 
                WHERE rp.id_user = ? AND e.fecha_inicio < CURDATE() AND e.genera_certificado = 1
            ");
            $stmt->execute([$_SESSION['usuario_id']]);
            $certificados_disponibles = $stmt->fetch()['total'];
            
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as total 
                FROM registro_participante rp 
                INNER JOIN evento e ON rp.cod_evento = e.cod_evento 
                WHERE rp.id_user = ? AND e.fecha_inicio < CURDATE() AND e.genera_certificado = 1 AND rp.certificado_generado = 1
            ");
            $stmt->execute([$_SESSION['usuario_id']]);
            $certificados_generados = $stmt->fetch()['total'];
            ?>
            
            <div class="col-md-4 mb-4">
                <div class="card bg-primary text-white shadow-sm">
                    <div class="card-body text-center">
                        <h2><i class="fas fa-calendar-check"></i> <?php echo $eventos_completados; ?></h2>
                        <p class="mb-0"><strong>Eventos Completados</strong></p>
                        <small>Eventos a los que asististe</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card bg-success text-white shadow-sm">
                    <div class="card-body text-center">
                        <h2><i class="fas fa-certificate"></i> <?php echo $certificados_disponibles; ?></h2>
                        <p class="mb-0"><strong>Certificados Disponibles</strong></p>
                        <small>Eventos que generan certificado</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card bg-warning text-white shadow-sm">
                    <div class="card-body text-center">
                        <h2><i class="fas fa-download"></i> <?php echo $certificados_generados; ?></h2>
                        <p class="mb-0"><strong>Certificados Generados</strong></p>
                        <small>Certificados listos para descargar</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de certificados -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-list"></i> Mis Certificados</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $stmt = $pdo->prepare("
                            SELECT e.*, rp.fecha_llegada, rp.certificado_generado
                            FROM evento e 
                            INNER JOIN registro_participante rp ON e.cod_evento = rp.cod_evento 
                            WHERE rp.id_user = ? AND e.fecha_inicio < CURDATE() AND e.genera_certificado = 1
                            ORDER BY e.fecha_inicio DESC
                        ");
                        $stmt->execute([$_SESSION['usuario_id']]);
                        $certificados = $stmt->fetchAll();
                        
                        if (empty($certificados)) {
                            echo '<div class="text-center py-5">';
                            echo '<i class="fas fa-certificate fa-4x text-muted mb-3"></i>';
                            echo '<h5 class="text-muted">No tienes certificados disponibles</h5>';
                            echo '<p class="text-muted">Los certificados se generan automáticamente después de completar eventos que los ofrecen.</p>';
                            echo '<a href="index.php?accion=eventos_disponibles" class="btn btn-primary">';
                            echo '<i class="fas fa-plus"></i> Ver Eventos Disponibles';
                            echo '</a>';
                            echo '</div>';
                        } else {
                            echo '<div class="row">';
                            foreach ($certificados as $certificado) {
                                $fecha = new DateTime($certificado['fecha_inicio']);
                                $fecha_llegada = new DateTime($certificado['fecha_llegada']);
                                
                                echo '<div class="col-md-6 mb-4">';
                                echo '<div class="card border-success h-100">';
                                echo '<div class="card-header bg-light">';
                                echo '<div class="d-flex justify-content-between align-items-center">';
                                echo '<h6 class="mb-0"><i class="fas fa-certificate text-success"></i> ' . htmlspecialchars($certificado['nom_evento']) . '</h6>';
                                if ($certificado['certificado_generado']) {
                                    echo '<span class="badge bg-success"><i class="fas fa-check"></i> Disponible</span>';
                                } else {
                                    echo '<span class="badge bg-warning"><i class="fas fa-clock"></i> Procesando</span>';
                                }
                                echo '</div>';
                                echo '</div>';
                                echo '<div class="card-body">';
                                echo '<p class="card-text"><strong>Fecha del Evento:</strong> ' . $fecha->format('d/m/Y') . '</p>';
                                echo '<p class="card-text"><strong>Fecha de Asistencia:</strong> ' . $fecha_llegada->format('d/m/Y') . '</p>';
                                echo '<p class="card-text"><strong>Hora de Asistencia:</strong> ' . (new DateTime($certificado['fecha_llegada']))->format('H:i') . '</p>';
                                echo '<p class="card-text"><strong>Código del Evento:</strong> ' . $certificado['cod_evento'] . '</p>';
                                echo '<p class="card-text"><strong>Descripción:</strong> ' . htmlspecialchars(substr($certificado['descripcion'], 0, 100)) . (strlen($certificado['descripcion']) > 100 ? '...' : '') . '</p>';
                                echo '</div>';
                                echo '<div class="card-footer bg-light">';
                                if ($certificado['certificado_generado']) {
                                    echo '<div class="d-grid gap-2">';
                                    echo '<a href="index.php?accion=descargar_certificado&id=' . $certificado['cod_evento'] . '" class="btn btn-success">';
                                    echo '<i class="fas fa-download"></i> Descargar Certificado';
                                    echo '</a>';
                                    echo '<button class="btn btn-outline-primary" onclick="verCertificado(' . $certificado['cod_evento'] . ')">';
                                    echo '<i class="fas fa-eye"></i> Ver Certificado';
                                    echo '</button>';
                                    echo '</div>';
                                } else {
                                    echo '<div class="text-center">';
                                    echo '<p class="text-muted mb-0"><i class="fas fa-clock"></i> El certificado se está generando...</p>';
                                    echo '<small class="text-muted">Estará disponible en las próximas 24 horas</small>';
                                    echo '</div>';
                                }
                                echo '</div>';
                                echo '</div>';
                                echo '</div>';
                            }
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información sobre certificados -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle"></i> Información sobre Certificados</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><i class="fas fa-question-circle text-primary"></i> ¿Cómo obtengo certificados?</h6>
                                <ul>
                                    <li>Debes estar inscrito en el evento</li>
                                    <li>Debes asistir al evento (registrar asistencia)</li>
                                    <li>El evento debe estar configurado para generar certificados</li>
                                    <li>El certificado se genera automáticamente después del evento</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="fas fa-download text-success"></i> ¿Cómo descargo mis certificados?</h6>
                                <ul>
                                    <li>Los certificados aparecen aquí después de completar el evento</li>
                                    <li>Haz clic en "Descargar Certificado" para obtener el PDF</li>
                                    <li>Puedes ver el certificado antes de descargarlo</li>
                                    <li>Guarda una copia en tu computadora o dispositivo</li>
                                </ul>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="alert alert-info">
                            <h6><i class="fas fa-lightbulb"></i> Consejos Importantes:</h6>
                            <ul class="mb-0">
                                <li><strong>Verificación:</strong> Los certificados incluyen un código único para verificación</li>
                                <li><strong>Formato:</strong> Los certificados se generan en formato PDF</li>
                                <li><strong>Disponibilidad:</strong> Los certificados están disponibles por tiempo limitado</li>
                                <li><strong>Impresión:</strong> Puedes imprimir los certificados en papel de calidad</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botón volver -->
        <div class="mt-3">
            <a href="index.php?accion=dashboard_estudiante" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Dashboard
            </a>
        </div>
    </div>

    <script>
        function verCertificado(codigoEvento) {
            // Abrir el certificado en una nueva ventana
            window.open(`index.php?accion=ver_certificado&id=${codigoEvento}`, '_blank', 'width=800,height=600');
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
