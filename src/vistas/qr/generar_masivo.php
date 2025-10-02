<?php
/**
 * Vista de Generación Masiva de QR
 * Diseño sencillo y limpio
 */

// Incluir controlador
require_once __DIR__ . '/../../controllers/QRSystemController.php';
$qrSystem = new QRSystemController($pdo);

// Obtener datos necesarios
$grados = $qrSystem->obtenerGrados();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generación Masiva QR - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-container {
            background: white;
            border-radius: 8px;
            margin: 20px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header-section {
            text-align: center;
            margin-bottom: 40px;
            padding: 30px;
            background: #28a745;
            border-radius: 8px;
            color: white;
        }

        .header-title {
            font-size: 2.2rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .header-subtitle {
            font-size: 1rem;
            opacity: 0.9;
        }

        .generation-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .generation-card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-left: 4px solid #28a745;
            transition: all 0.3s ease;
        }

        .generation-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .card-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .card-icon {
            font-size: 3rem;
            margin-bottom: 10px;
            display: block;
        }

        .card-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .card-description {
            color: #6c757d;
            font-size: 0.9rem;
            line-height: 1.4;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 500;
            color: #2c3e50;
            margin-bottom: 6px;
        }

        .form-select {
            border-radius: 6px;
            border: 1px solid #ced4da;
            padding: 10px 12px;
            transition: all 0.3s ease;
        }

        .form-select:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40,167,69,0.25);
        }

        .btn-generation {
            border-radius: 6px;
            padding: 12px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            width: 100%;
        }

        .btn-generation:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            background: #007bff;
        }

        .btn-primary:hover {
            background: #0056b3;
        }

        .btn-success {
            background: #28a745;
        }

        .btn-success:hover {
            background: #1e7e34;
        }

        .btn-warning {
            background: #ffc107;
            color: #212529;
        }

        .btn-warning:hover {
            background: #e0a800;
        }

        .btn-info {
            background: #17a2b8;
        }

        .btn-info:hover {
            background: #138496;
        }

        .info-section {
            background: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .section-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
            color: #28a745;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .info-card h6 {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
        }

        .info-card h6 i {
            margin-right: 8px;
            color: #28a745;
        }

        .info-card ul {
            list-style: none;
            padding: 0;
        }

        .info-card li {
            padding: 6px 0;
            color: #6c757d;
            border-bottom: 1px solid #f1f3f4;
            font-size: 0.9rem;
        }

        .info-card li:last-child {
            border-bottom: none;
        }

        .info-card li::before {
            content: '•';
            color: #28a745;
            font-weight: bold;
            margin-right: 8px;
        }

        @media (max-width: 768px) {
            .generation-grid {
                grid-template-columns: 1fr;
            }
            
            .header-title {
                font-size: 1.8rem;
            }
            
            .main-container {
                margin: 10px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navegación -->
    <?php include __DIR__ . '/../../includes/qr_navigation.php'; ?>
    
    <div class="main-container">
        <!-- Header -->
        <div class="header-section">
            <h1 class="header-title">
                <i class="fas fa-users me-2"></i>
                Generación Masiva de QR
            </h1>
            <p class="header-subtitle">Genera códigos QR para múltiples personas o eventos</p>
        </div>
        
        <!-- Mensajes del sistema -->
        <div class="container-fluid mt-3">
            <?php if (isset($_SESSION['mensaje_exito'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-left: 5px solid #28a745;">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle me-3" style="font-size: 1.5rem; color: #28a745;"></i>
                        <div>
                            <h6 class="mb-1"><strong>¡Generación Masiva Completada!</strong></h6>
                            <p class="mb-0"><?php echo $_SESSION['mensaje_exito']; ?></p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['mensaje_exito']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['mensaje_error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-left: 5px solid #dc3545;">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle me-3" style="font-size: 1.5rem; color: #dc3545;"></i>
                        <div>
                            <h6 class="mb-1"><strong>Error en Generación Masiva</strong></h6>
                            <p class="mb-0"><?php echo $_SESSION['mensaje_error']; ?></p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['mensaje_error']); ?>
            <?php endif; ?>
        </div>
        
        <!-- Generación por Grado -->
        <div class="generation-grid">
            <div class="generation-card">
                <div class="card-header">
                    <i class="fas fa-graduation-cap text-primary card-icon"></i>
                    <h4 class="card-title">Por Grado</h4>
                    <p class="card-description">Genera QR para todos los estudiantes de un grado específico</p>
                </div>
                
                <form method="POST" action="index.php">
                    <input type="hidden" name="accion" value="qr_generar_masivo_grado">
                    <div class="form-group">
                        <label for="grado" class="form-label">Seleccionar Grado:</label>
                        <select class="form-select" name="grado_id" id="grado" required>
                            <option value="">Selecciona un grado...</option>
                            <?php foreach ($grados as $grado): ?>
                                <?php
                                $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM persona WHERE tipo_persona = 'EST' AND cod_grado = ?");
                                $stmt->execute([$grado['cod_grado']]);
                                $total_estudiantes = $stmt->fetch()['total'];
                                
                                // Obtener estadísticas de QR
                                $stmt_qr = $pdo->prepare("
                                    SELECT 
                                        COUNT(*) as total,
                                        SUM(CASE WHEN codigo_qr IS NOT NULL AND codigo_qr != '' THEN 1 ELSE 0 END) as con_qr,
                                        SUM(CASE WHEN codigo_qr IS NULL OR codigo_qr = '' THEN 1 ELSE 0 END) as sin_qr
                                    FROM persona 
                                    WHERE cod_grado = ? AND tipo_persona = 'EST'
                                ");
                                $stmt_qr->execute([$grado['cod_grado']]);
                                $stats = $stmt_qr->fetch();
                                ?>
                                <option value="<?php echo $grado['cod_grado']; ?>" data-con-qr="<?php echo $stats['con_qr']; ?>" data-sin-qr="<?php echo $stats['sin_qr']; ?>">
                                    <?php echo $grado['descripcion']; ?> (<?php echo $total_estudiantes; ?> estudiantes - <?php echo $stats['con_qr']; ?> con QR, <?php echo $stats['sin_qr']; ?> sin QR)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="opcion_grado" class="form-label">Opción de Generación:</label>
                        <select class="form-select" name="opcion" id="opcion_grado" required>
                            <option value="todos">Todos los estudiantes (nuevos y existentes)</option>
                            <option value="solo_nuevos">Solo estudiantes sin QR</option>
                            <option value="solo_existentes">Solo estudiantes con QR (sobrescribir)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-generation">
                        <i class="fas fa-qrcode me-2"></i>Generar QR para el Grado
                    </button>
                </form>
            </div>
            
            <!-- Generación por Tipo -->
            <div class="generation-card">
                <div class="card-header">
                    <i class="fas fa-layer-group text-success card-icon"></i>
                    <h4 class="card-title">Por Tipo de Persona</h4>
                    <p class="card-description">Genera QR para todas las personas de un tipo específico</p>
                </div>
                
                <form method="POST" action="index.php">
                    <input type="hidden" name="accion" value="qr_generar_masivo_tipo">
                    <div class="form-group">
                        <label for="tipo_persona" class="form-label">Seleccionar Tipo:</label>
                        <select class="form-select" name="tipo_persona" id="tipo_persona" required>
                            <option value="">Selecciona un tipo...</option>
                            <?php
                            $tipos = [
                                'EST' => 'Estudiantes',
                                'DOC' => 'Docentes', 
                                'ACU' => 'Acudientes',
                                'ADM' => 'Administradores'
                            ];
                            
                            foreach ($tipos as $codigo => $nombre):
                                // Obtener estadísticas para este tipo
                                $stmt = $pdo->prepare("
                                    SELECT 
                                        COUNT(*) as total,
                                        SUM(CASE WHEN codigo_qr IS NOT NULL AND codigo_qr != '' THEN 1 ELSE 0 END) as con_qr,
                                        SUM(CASE WHEN codigo_qr IS NULL OR codigo_qr = '' THEN 1 ELSE 0 END) as sin_qr
                                    FROM persona 
                                    WHERE tipo_persona = ?
                                ");
                                $stmt->execute([$codigo]);
                                $stats = $stmt->fetch();
                            ?>
                            <option value="<?php echo $codigo; ?>" data-con-qr="<?php echo $stats['con_qr']; ?>" data-sin-qr="<?php echo $stats['sin_qr']; ?>">
                                <?php echo $nombre; ?> (<?php echo $stats['total']; ?> personas - <?php echo $stats['con_qr']; ?> con QR, <?php echo $stats['sin_qr']; ?> sin QR)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="opcion_tipo" class="form-label">Opción de Generación:</label>
                        <select class="form-select" name="opcion" id="opcion_tipo" required>
                            <option value="todos">Todas las personas (nuevas y existentes)</option>
                            <option value="solo_nuevos">Solo personas sin QR</option>
                            <option value="solo_existentes">Solo personas con QR (sobrescribir)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success btn-generation">
                        <i class="fas fa-qrcode me-2"></i>Generar QR para el Tipo
                    </button>
                </form>
            </div>
            
            <!-- Generación Completa -->
            <div class="generation-card">
                <div class="card-header">
                    <i class="fas fa-globe text-warning card-icon"></i>
                    <h4 class="card-title">Todos los Estudiantes</h4>
                    <p class="card-description">Genera QR para todos los estudiantes del sistema</p>
                </div>
                
                <form method="POST" action="index.php" onsubmit="return confirm('¿Estás seguro de generar QR para TODOS los estudiantes?')">
                    <input type="hidden" name="accion" value="qr_generar_masivo_todos_estudiantes">
                    <button type="submit" class="btn btn-warning btn-generation">
                        <i class="fas fa-qrcode me-2"></i>Generar QR para Todos los Estudiantes
                    </button>
                </form>
            </div>
            
            <div class="generation-card">
                <div class="card-header">
                    <i class="fas fa-calendar text-info card-icon"></i>
                    <h4 class="card-title">Todos los Eventos</h4>
                    <p class="card-description">Genera QR para todos los eventos del sistema</p>
                </div>
                
                <form method="POST" action="index.php">
                    <input type="hidden" name="accion" value="qr_generar_masivo_todos_eventos">
                    <button type="submit" class="btn btn-info btn-generation">
                        <i class="fas fa-qrcode me-2"></i>Generar QR para Todos los Eventos
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Información Adicional -->
        <div class="info-section">
            <h3 class="section-title">
                <i class="fas fa-info-circle"></i>
                Información sobre Generación Masiva
            </h3>
            <div class="info-grid">
                <div class="info-card">
                    <h6><i class="fas fa-clock"></i>Tiempo de Procesamiento:</h6>
                    <ul>
                        <li><strong>Por Grado:</strong> 1-3 segundos por estudiante</li>
                        <li><strong>Por Tipo:</strong> 1-3 segundos por persona</li>
                        <li><strong>Todos los Estudiantes:</strong> 2-5 minutos</li>
                        <li><strong>Todos los Eventos:</strong> 10-30 segundos</li>
                    </ul>
                </div>
                <div class="info-card">
                    <h6><i class="fas fa-exclamation-triangle"></i>Consideraciones:</h6>
                    <ul>
                        <li>La generación masiva puede tomar tiempo</li>
                        <li>No cierres el navegador durante el proceso</li>
                        <li>Los QR se guardan automáticamente</li>
                        <li>Se actualiza la base de datos en tiempo real</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mostrar información dinámica según la selección
        document.addEventListener('DOMContentLoaded', function() {
            // Para generación por grado
            const gradoSelect = document.getElementById('grado');
            const opcionGradoSelect = document.getElementById('opcion_grado');
            
            if (gradoSelect && opcionGradoSelect) {
                gradoSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    const conQR = selectedOption.getAttribute('data-con-qr') || 0;
                    const sinQR = selectedOption.getAttribute('data-sin-qr') || 0;
                    
                    // Actualizar opciones según las estadísticas
                    updateOpciones(opcionGradoSelect, conQR, sinQR);
                });
            }
            
            // Para generación por tipo
            const tipoSelect = document.getElementById('tipo_persona');
            const opcionTipoSelect = document.getElementById('opcion_tipo');
            
            if (tipoSelect && opcionTipoSelect) {
                tipoSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    const conQR = selectedOption.getAttribute('data-con-qr') || 0;
                    const sinQR = selectedOption.getAttribute('data-sin-qr') || 0;
                    
                    // Actualizar opciones según las estadísticas
                    updateOpciones(opcionTipoSelect, conQR, sinQR);
                });
            }
        });
        
        function updateOpciones(selectElement, conQR, sinQR) {
            // Limpiar opciones existentes
            selectElement.innerHTML = '';
            
            // Agregar opciones según las estadísticas
            if (sinQR > 0) {
                const optionNuevos = document.createElement('option');
                optionNuevos.value = 'solo_nuevos';
                optionNuevos.textContent = `Solo personas sin QR (${sinQR} personas)`;
                selectElement.appendChild(optionNuevos);
            }
            
            if (conQR > 0) {
                const optionExistentes = document.createElement('option');
                optionExistentes.value = 'solo_existentes';
                optionExistentes.textContent = `Solo personas con QR - sobrescribir (${conQR} personas)`;
                selectElement.appendChild(optionExistentes);
            }
            
            if (sinQR > 0 && conQR > 0) {
                const optionTodos = document.createElement('option');
                optionTodos.value = 'todos';
                optionTodos.textContent = `Todas las personas (${sinQR} sin QR + ${conQR} con QR)`;
                selectElement.appendChild(optionTodos);
            }
            
            // Si no hay personas, mostrar mensaje
            if (sinQR === 0 && conQR === 0) {
                const optionVacio = document.createElement('option');
                optionVacio.value = '';
                optionVacio.textContent = 'No hay personas en esta categoría';
                optionVacio.disabled = true;
                selectElement.appendChild(optionVacio);
            }
        }
    </script>
</body>
</html>