<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Código QR - Estudiante</title>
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
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <h2><i class="fas fa-qrcode"></i> Mi Código QR Personal</h2>
                        <p class="mb-0">Tu código QR único para identificación en eventos</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información del estudiante y QR -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-user"></i> Mi Información</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $stmt = $pdo->prepare("SELECT p.*, g.descripcion as nombre_grado FROM persona p LEFT JOIN grado g ON p.cod_grado = g.cod_grado WHERE p.id_user = ?");
                        $stmt->execute([$_SESSION['usuario_id']]);
                        $estudiante = $stmt->fetch();
                        ?>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <div class="text-center">
                                    <i class="fas fa-user-circle fa-5x text-primary mb-3"></i>
                                    <h4><?php echo htmlspecialchars($estudiante['nom_user']); ?></h4>
                                    <p class="text-muted">Estudiante</p>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="row">
                            <div class="col-6">
                                <p><strong><i class="fas fa-id-card text-primary"></i> ID:</strong><br>
                                <span class="badge bg-primary"><?php echo $estudiante['id_user']; ?></span></p>
                            </div>
                            <div class="col-6">
                                <p><strong><i class="fas fa-graduation-cap text-success"></i> Grado:</strong><br>
                                <span class="badge bg-success"><?php echo $estudiante['nombre_grado'] ?? 'No asignado'; ?></span></p>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <p><strong><i class="fas fa-envelope text-info"></i> Email:</strong><br>
                                <small><?php echo htmlspecialchars($estudiante['correo_user']); ?></small></p>
                            </div>
                            <div class="col-6">
                                <p><strong><i class="fas fa-phone text-warning"></i> Teléfono:</strong><br>
                                <small><?php echo $estudiante['telef_user'] ?? 'No registrado'; ?></small></p>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <p><strong><i class="fas fa-map-marker-alt text-danger"></i> Ciudad:</strong><br>
                                <small><?php echo $estudiante['ciudad'] ?? 'No registrada'; ?></small></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-qrcode"></i> Mi Código QR</h5>
                    </div>
                    <div class="card-body text-center">
                        <?php
                        // Generar o mostrar el código QR del estudiante
                        $qr_filename = $estudiante['id_user'] . "_" . $estudiante['nom_user'] . ".png";
                        $qr_path = __DIR__ . "/../../../../uploads/qr/estudiantes/" . $qr_filename;
                        $qr_web_path = "../../../../uploads/qr/estudiantes/" . $qr_filename;
                        $qr_exists = file_exists($qr_path);
                        
                        if ($qr_exists) {
                            echo '<div class="mb-3">';
                            echo '<img src="' . $qr_web_path . '" alt="Mi Código QR" class="img-fluid" style="max-width: 300px;">';
                            echo '</div>';
                        } else {
                            // Generar QR usando API online (alternativa simple)
                            try {
                                // Crear directorio si no existe
                                $qr_dir = __DIR__ . "/../../../../uploads/qr/estudiantes/";
                                if (!is_dir($qr_dir)) {
                                    mkdir($qr_dir, 0755, true);
                                }
                                
                                // Generar QR usando API online
                                $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($estudiante['id_user']);
                                $qr_content = file_get_contents($qr_url);
                                
                                if ($qr_content !== false) {
                                    file_put_contents($qr_path, $qr_content);
                                    echo '<div class="mb-3">';
                                    echo '<img src="' . $qr_web_path . '" alt="Mi Código QR" class="img-fluid" style="max-width: 300px;">';
                                    echo '</div>';
                                } else {
                                    // Fallback: mostrar QR usando API directamente
                                    echo '<div class="mb-3">';
                                    echo '<img src="' . $qr_url . '" alt="Mi Código QR" class="img-fluid" style="max-width: 300px;">';
                                    echo '</div>';
                                }
                            } catch (Exception $e) {
                                // Fallback: mostrar QR usando API directamente
                                $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($estudiante['id_user']);
                                echo '<div class="mb-3">';
                                echo '<img src="' . $qr_url . '" alt="Mi Código QR" class="img-fluid" style="max-width: 300px;">';
                                echo '</div>';
                            }
                        }
                        ?>
                        
                        <div class="mt-3">
                            <h6><i class="fas fa-info-circle text-info"></i> Información del Código</h6>
                            <p class="small text-muted">
                                Este código QR contiene tu ID de estudiante: <strong><?php echo $estudiante['id_user']; ?></strong>
                            </p>
                            <p class="small text-muted">
                                <strong>Propósito:</strong> Los profesores y administradores escanearán este código para registrar tu asistencia a eventos.
                            </p>
                            <p class="small text-muted">
                                <strong>Importante:</strong> Solo el personal autorizado puede registrar asistencias. Tu código QR es para identificación únicamente.
                            </p>
                        </div>
                        
                        <hr>
                        
                        <div class="d-grid gap-2">
                            <?php if ($qr_exists || isset($qrCode)): ?>
                            <a href="<?php echo $qr_web_path; ?>" download="mi_codigo_qr_<?php echo $estudiante['id_user']; ?>.png" 
                               class="btn btn-success">
                                <i class="fas fa-download"></i> Descargar QR
                            </a>
                            <?php endif; ?>
                            <button class="btn btn-outline-primary" onclick="imprimirQR()">
                                <i class="fas fa-print"></i> Imprimir QR
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Instrucciones de uso -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle"></i> Cómo Usar Mi Código QR</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="text-center">
                                    <i class="fas fa-mobile-alt fa-3x text-primary mb-3"></i>
                                    <h6>En tu Celular</h6>
                                    <p class="small text-muted">
                                        Guarda la imagen en tu celular para mostrarla a los profesores.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="text-center">
                                    <i class="fas fa-print fa-3x text-success mb-3"></i>
                                    <h6>Imprimir</h6>
                                    <p class="small text-muted">
                                        Imprime el código QR y llévalo contigo a los eventos.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="text-center">
                                    <i class="fas fa-user-check fa-3x text-info mb-3"></i>
                                    <h6>Registro de Asistencia</h6>
                                    <p class="small text-muted">
                                        Los profesores escanearán tu código para registrar tu asistencia.
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="alert alert-info">
                            <h6><i class="fas fa-lightbulb"></i> Consejos Importantes:</h6>
                            <ul class="mb-0">
                                <li>Mantén tu código QR en un lugar seguro</li>
                                <li>No compartas tu código QR con otros estudiantes</li>
                                <li>Si pierdes tu código QR, puedes volver a esta página para descargarlo</li>
                                <li>El código QR funciona mejor cuando está impreso en papel blanco</li>
                                <li><strong>Recuerda:</strong> Solo los profesores y administradores pueden registrar asistencias</li>
                                <li>Lleva tu código QR a todos los eventos en los que estés inscrito</li>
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
        function imprimirQR() {
            // Crear una ventana nueva para imprimir
            const ventanaImpresion = window.open('', '_blank');
            const qrImage = document.querySelector('img[alt="Mi Código QR"]');
            
            if (qrImage) {
                // Obtener la ruta absoluta de la imagen
                const imageSrc = qrImage.src;
                
                ventanaImpresion.document.write(`
                    <html>
                        <head>
                            <title>Mi Código QR - <?php echo htmlspecialchars($estudiante['nom_user']); ?></title>
                            <style>
                                body { 
                                    font-family: Arial, sans-serif; 
                                    text-align: center; 
                                    padding: 20px;
                                }
                                .qr-container {
                                    border: 2px solid #333;
                                    padding: 20px;
                                    display: inline-block;
                                    margin: 20px;
                                }
                                .info {
                                    margin-top: 20px;
                                    font-size: 14px;
                                }
                            </style>
                        </head>
                        <body>
                            <h2>Mi Código QR Personal</h2>
                            <div class="qr-container">
                                <img src="${imageSrc}" alt="Mi Código QR" style="max-width: 300px;">
                            </div>
                            <div class="info">
                                <p><strong>Estudiante:</strong> <?php echo htmlspecialchars($estudiante['nom_user']); ?></p>
                                <p><strong>ID:</strong> <?php echo $estudiante['id_user']; ?></p>
                                <p><strong>Grado:</strong> <?php echo $estudiante['nombre_grado'] ?? 'No asignado'; ?></p>
                                <p><em>Impreso el: ${new Date().toLocaleDateString()}</em></p>
                            </div>
                        </body>
                    </html>
                `);
                ventanaImpresion.document.close();
                ventanaImpresion.print();
            } else {
                alert('No se pudo encontrar el código QR para imprimir.');
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
