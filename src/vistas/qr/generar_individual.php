<?php
/**
 * Vista de Generación Individual de QR
 * Diseño con botón QR individual por persona
 */

// Incluir configuración de base de datos
require_once __DIR__ . '/../../../config_simple.php';

// Incluir controlador
require_once __DIR__ . '/../../controllers/QRSystemController.php';
$qrSystem = new QRSystemController($pdo);

// Obtener parámetros de URL
$tipo_seleccionado = $_GET['tipo'] ?? '';
$grado_seleccionado = $_GET['grado'] ?? '';

// Obtener datos necesarios
$grados = $qrSystem->obtenerGrados();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Personas - Admin</title>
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
            background: #6f42c1;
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-left: 3px solid #6f42c1;
        }

        .stat-icon {
            font-size: 2rem;
            margin-bottom: 10px;
            color: #6f42c1;
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #6c757d;
            font-size: 0.85rem;
        }

        .form-section {
            background: white;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 30px;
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
            color: #6f42c1;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 500;
            color: #2c3e50;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
        }

        .form-label i {
            margin-right: 6px;
            color: #6f42c1;
        }

        .form-control, .form-select {
            border-radius: 6px;
            border: 1px solid #ced4da;
            padding: 10px 12px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #6f42c1;
            box-shadow: 0 0 0 0.2rem rgba(111,66,193,0.25);
        }

        .persona-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-left: 4px solid #6f42c1;
            display: none;
        }

        .persona-info {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 20px;
            align-items: center;
        }

        .persona-details h5 {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .persona-details p {
            color: #6c757d;
            margin-bottom: 4px;
            font-size: 0.9rem;
        }

        .persona-details i {
            margin-right: 6px;
            color: #6f42c1;
        }

        .qr-button {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            border-radius: 8px;
            padding: 15px 25px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            min-width: 120px;
        }

        .qr-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .qr-button:hover::before {
            left: 100%;
        }

        .qr-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(40,167,69,0.3);
        }

        .qr-button:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
        }

        .qr-button:disabled:hover {
            transform: none;
            box-shadow: none;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-top: 25px;
        }

        .quick-action {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
        }

        .quick-action:hover {
            border-color: #6f42c1;
            box-shadow: 0 2px 8px rgba(111,66,193,0.15);
            text-decoration: none;
            color: inherit;
        }

        .quick-action i {
            font-size: 1.8rem;
            margin-bottom: 8px;
            display: block;
        }

        .quick-action h6 {
            font-weight: 600;
            margin-bottom: 4px;
            color: #2c3e50;
            font-size: 0.9rem;
        }

        .quick-action p {
            color: #6c757d;
            font-size: 0.8rem;
            margin: 0;
        }

        .info-section {
            background: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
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
            color: #6f42c1;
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
            color: #6f42c1;
            font-weight: bold;
            margin-right: 8px;
        }

        .loading {
            display: none;
            text-align: center;
            padding: 20px;
        }

        .spinner-border {
            color: #6f42c1;
        }

        @media (max-width: 768px) {
            .header-title {
                font-size: 1.8rem;
            }
            
            .main-container {
                margin: 10px;
                padding: 20px;
            }
            
            .persona-info {
                grid-template-columns: 1fr;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Navegación -->
    <?php include __DIR__ . '/../../includes/qr_navigation.php'; ?>
    
    <!-- Mensajes del sistema -->
    <div class="container-fluid mt-3">
        <?php if (isset($_SESSION['mensaje_exito'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-left: 5px solid #28a745;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle me-3" style="font-size: 1.5rem; color: #28a745;"></i>
                    <div>
                        <h6 class="mb-1"><strong>¡QR Generado Exitosamente!</strong></h6>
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
                        <h6 class="mb-1"><strong>Error al Generar QR</strong></h6>
                        <p class="mb-0"><?php echo $_SESSION['mensaje_error']; ?></p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['mensaje_error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['mensaje_info'])): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-info-circle me-2"></i><?php echo $_SESSION['mensaje_info']; ?>
                
                <?php if (isset($_SESSION['qr_existente']) && $_SESSION['qr_existente']): ?>
                    <div class="mt-3">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><i class="fas fa-qrcode me-1"></i>QR Actual:</h6>
                                <img src="../../<?php echo $_SESSION['qr_existente']; ?>" 
                                     class="img-thumbnail" style="max-width: 150px; max-height: 150px;" 
                                     alt="QR Existente">
                            </div>
                            <div class="col-md-6">
                                <h6><i class="fas fa-info me-1"></i>Información:</h6>
                                <p class="mb-1"><strong>Archivo:</strong> <?php echo basename($_SESSION['qr_existente']); ?></p>
                                <p class="mb-1"><strong>Ruta:</strong> <?php echo $_SESSION['qr_existente']; ?></p>
                                <a href="../../<?php echo $_SESSION['qr_existente']; ?>" 
                                   target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i>Ver QR
                                </a>
                                <a href="../../<?php echo $_SESSION['qr_existente']; ?>" 
                                   download class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-download me-1"></i>Descargar
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="mt-3">
                    <?php if (isset($_SESSION['persona_id_sobrescribir'])): ?>
                        <form method="POST" action="index.php" style="display: inline;">
                            <input type="hidden" name="accion" value="sobrescribir_qr">
                            <input type="hidden" name="id_user" value="<?php echo $_SESSION['persona_id_sobrescribir']; ?>">
                            <input type="hidden" name="tipo_persona" value="<?php echo $tipo_seleccionado; ?>">
                            <input type="hidden" name="grado" value="<?php echo $grado_seleccionado; ?>">
                            <button type="submit" class="btn btn-warning btn-sm me-2">
                                <i class="fas fa-sync-alt me-1"></i>Sí, sobrescribir
                            </button>
                        </form>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="this.closest('.alert').remove();">
                            <i class="fas fa-times me-1"></i>Cancelar
                        </button>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php 
            unset($_SESSION['mensaje_info']);
            unset($_SESSION['persona_id_sobrescribir']);
            unset($_SESSION['persona_nombre_sobrescribir']);
            unset($_SESSION['qr_existente']);
            ?>
        <?php endif; ?>
    </div>
    
    <div class="main-container">
        <!-- Header -->
        <div class="header-section">
            <h1 class="header-title">
                <i class="fas fa-user-plus me-2"></i>
                Gestión de Personas
            </h1>
            <p class="header-subtitle">Selecciona una persona y genera su código QR individual</p>
        </div>
        
        <!-- Estadísticas Rápidas -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-user-graduate stat-icon"></i>
                <div class="stat-number"><?php 
                $stmt = $pdo->query("SELECT COUNT(*) as total FROM persona WHERE tipo_persona = 'EST'");
                echo $stmt->fetch()['total'];
                ?></div>
                <div class="stat-label">Estudiantes</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-chalkboard-teacher stat-icon"></i>
                <div class="stat-number"><?php 
                $stmt = $pdo->query("SELECT COUNT(*) as total FROM persona WHERE tipo_persona = 'DOC'");
                echo $stmt->fetch()['total'];
                ?></div>
                <div class="stat-label">Docentes</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-user-friends stat-icon"></i>
                <div class="stat-number"><?php 
                $stmt = $pdo->query("SELECT COUNT(*) as total FROM persona WHERE tipo_persona = 'ACU'");
                echo $stmt->fetch()['total'];
                ?></div>
                <div class="stat-label">Acudientes</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-user-shield stat-icon"></i>
                <div class="stat-number"><?php 
                $stmt = $pdo->query("SELECT COUNT(*) as total FROM persona WHERE tipo_persona = 'ADM'");
                echo $stmt->fetch()['total'];
                ?></div>
                <div class="stat-label">Administradores</div>
            </div>
        </div>
        
        <!-- Formulario de Selección -->
        <div class="form-section">
            <h2 class="section-title">
                <i class="fas fa-search"></i>
                Buscar Persona
            </h2>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="tipo_persona" class="form-label">
                            <i class="fas fa-user-tag"></i>Tipo de Persona:
                        </label>
                        <select class="form-select" name="tipo_persona" id="tipo_persona" required>
                            <option value="">Selecciona un tipo...</option>
                            <option value="EST" <?php echo $tipo_seleccionado === 'EST' ? 'selected' : ''; ?>>Estudiante</option>
                            <option value="DOC" <?php echo $tipo_seleccionado === 'DOC' ? 'selected' : ''; ?>>Docente</option>
                            <option value="ACU" <?php echo $tipo_seleccionado === 'ACU' ? 'selected' : ''; ?>>Acudiente</option>
                            <option value="ADM" <?php echo $tipo_seleccionado === 'ADM' ? 'selected' : ''; ?>>Administrador</option>
                        </select>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="grado_id" class="form-label">
                            <i class="fas fa-graduation-cap"></i>Grado (solo estudiantes):
                        </label>
                        <select class="form-select" name="grado_id" id="grado_id">
                            <option value="">Selecciona un grado...</option>
                            <?php foreach ($grados as $grado): ?>
                                <option value="<?php echo $grado['cod_grado']; ?>" <?php echo $grado_seleccionado == $grado['cod_grado'] ? 'selected' : ''; ?>>
                                    <?php echo $grado['descripcion']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="id_user" class="form-label">
                    <i class="fas fa-user"></i>Seleccionar Persona:
                </label>
                <select class="form-select" name="id_user" id="id_user" required>
                    <option value="">Primero selecciona el tipo de persona</option>
                </select>
            </div>
        </div>
        
        <!-- Información de la Persona Seleccionada -->
        <div class="persona-card" id="personaCard">
            <div class="persona-info">
                <div class="persona-details">
                    <h5 id="personaNombre">Nombre de la Persona</h5>
                    <p><i class="fas fa-envelope"></i><span id="personaEmail">email@ejemplo.com</span></p>
                    <p><i class="fas fa-phone"></i><span id="personaTelefono">Teléfono</span></p>
                    <p><i class="fas fa-graduation-cap"></i><span id="personaGrado">Grado</span></p>
                    <p><i class="fas fa-user-tag"></i><span id="personaTipo">Tipo</span></p>
                </div>
                <div>
                    <button class="qr-button" id="generarQRBtn" onclick="generarQRIndividual()">
                        <i class="fas fa-qrcode me-2"></i>Generar QR
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Loading -->
        <div class="loading" id="loading">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Generando QR...</span>
            </div>
            <p class="mt-2">Generando código QR...</p>
        </div>
        
        <!-- Acciones Rápidas -->
        <div class="quick-actions">
            <a href="index.php?accion=qr_generar_masivo" class="quick-action">
                <i class="fas fa-users text-success"></i>
                <h6>Generación Masiva</h6>
                <p>Crear QR para múltiples personas</p>
            </a>
            <a href="index.php?accion=qr_lista&tipo=personas" class="quick-action">
                <i class="fas fa-list text-info"></i>
                <h6>Ver QR Generados</h6>
                <p>Gestionar QR existentes</p>
            </a>
            <a href="index.php?accion=qr_dashboard" class="quick-action">
                <i class="fas fa-tachometer-alt text-warning"></i>
                <h6>Dashboard QR</h6>
                <p>Vista general del sistema</p>
            </a>
        </div>
        
        <!-- Información del Sistema -->
        <div class="info-section">
            <h3 class="section-title">
                <i class="fas fa-info-circle"></i>
                Información sobre Generación Individual
            </h3>
            <div class="info-grid">
                <div class="info-card">
                    <h6><i class="fas fa-user"></i>QR de Personas:</h6>
                    <ul>
                        <li>Contiene información de identificación</li>
                        <li>Se usa para control de asistencia</li>
                        <li>Incluye ID, nombre, tipo y grado</li>
                        <li>Se genera automáticamente</li>
                    </ul>
                </div>
                <div class="info-card">
                    <h6><i class="fas fa-cogs"></i>Proceso de Generación:</h6>
                    <ul>
                        <li>Selecciona el tipo de persona</li>
                        <li>Elige la persona específica</li>
                        <li>Revisa la información mostrada</li>
                        <li>Haz clic en "Generar QR"</li>
                    </ul>
                </div>
                <div class="info-card">
                    <h6><i class="fas fa-check-circle"></i>Ventajas:</h6>
                    <ul>
                        <li>Generación rápida e individual</li>
                        <li>Información verificada antes de generar</li>
                        <li>Control total sobre cada QR</li>
                        <li>Proceso simple y directo</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let personaSeleccionada = null;
        
        // Cargar personas según el tipo seleccionado
        document.getElementById('tipo_persona').addEventListener('change', function() {
            const tipoPersona = this.value;
            const gradoSelect = document.getElementById('grado_id');
            const personaSelect = document.getElementById('id_user');
            const personaCard = document.getElementById('personaCard');
            
            // Limpiar opciones y ocultar tarjeta
            personaSelect.innerHTML = '<option value="">Cargando...</option>';
            personaCard.style.display = 'none';
            personaSeleccionada = null;
            
            if (tipoPersona) {
                // Mostrar/ocultar campo de grado según el tipo
                if (tipoPersona === 'EST') {
                    gradoSelect.parentElement.style.display = 'block';
                } else {
                    gradoSelect.parentElement.style.display = 'none';
                    gradoSelect.value = '';
                }
                
                // Cargar personas del tipo seleccionado
                fetch('index.php?accion=obtener_personas&tipo=' + tipoPersona)
                    .then(response => response.json())
                    .then(data => {
                        personaSelect.innerHTML = '<option value="">Selecciona una persona...</option>';
                        data.forEach(persona => {
                            const option = document.createElement('option');
                            option.value = persona.id_user;
                            option.textContent = persona.nombre_user + ' ' + persona.apellido_user;
                            option.dataset.persona = JSON.stringify(persona);
                            personaSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        personaSelect.innerHTML = '<option value="">Error al cargar personas</option>';
                    });
            } else {
                personaSelect.innerHTML = '<option value="">Primero selecciona el tipo de persona</option>';
                gradoSelect.parentElement.style.display = 'block';
            }
        });
        
        // Cargar personas por grado cuando se selecciona un grado
        document.getElementById('grado_id').addEventListener('change', function() {
            const gradoId = this.value;
            const tipoPersona = document.getElementById('tipo_persona').value;
            const personaSelect = document.getElementById('id_user');
            const personaCard = document.getElementById('personaCard');
            
            if (gradoId && tipoPersona === 'EST') {
                personaSelect.innerHTML = '<option value="">Cargando...</option>';
                personaCard.style.display = 'none';
                personaSeleccionada = null;
                
                fetch('index.php?accion=obtener_personas&tipo=EST&grado=' + gradoId)
                    .then(response => response.json())
                    .then(data => {
                        personaSelect.innerHTML = '<option value="">Selecciona un estudiante...</option>';
                        data.forEach(persona => {
                            const option = document.createElement('option');
                            option.value = persona.id_user;
                            option.textContent = persona.nombre_user + ' ' + persona.apellido_user;
                            option.dataset.persona = JSON.stringify(persona);
                            personaSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        personaSelect.innerHTML = '<option value="">Error al cargar estudiantes</option>';
                    });
            }
        });
        
        // Mostrar información de la persona seleccionada
        document.getElementById('id_user').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const personaCard = document.getElementById('personaCard');
            
            if (selectedOption.value && selectedOption.dataset.persona) {
                const persona = JSON.parse(selectedOption.dataset.persona);
                personaSeleccionada = persona;
                
                // Actualizar información en la tarjeta
                document.getElementById('personaNombre').textContent = persona.nombre_user + ' ' + persona.apellido_user;
                document.getElementById('personaEmail').textContent = persona.correo_user || 'No disponible';
                document.getElementById('personaTelefono').textContent = persona.telefono_user || 'No disponible';
                document.getElementById('personaGrado').textContent = persona.nombre_grado || 'No aplica';
                document.getElementById('personaTipo').textContent = persona.tipo_persona;
                
                // Mostrar la tarjeta
                personaCard.style.display = 'block';
            } else {
                personaCard.style.display = 'none';
                personaSeleccionada = null;
            }
        });
        
        // Generar QR individual - Versión simplificada
        function generarQRIndividual() {
            if (!personaSeleccionada) {
                alert('Por favor selecciona una persona primero');
                return;
            }
            
            // Obtener valores
            const tipoPersona = document.getElementById('tipo_persona').value;
            const grado = document.getElementById('grado_id').value;
            const idUser = personaSeleccionada.id_user;
            
            // Mostrar loading
            const loading = document.getElementById('loading');
            const qrButton = document.getElementById('generarQRBtn');
            loading.style.display = 'block';
            qrButton.disabled = true;
            qrButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generando QR...';
            
            // Mostrar mensaje de procesamiento
            const mensajeProcesando = document.createElement('div');
            mensajeProcesando.className = 'alert alert-info mt-3';
            mensajeProcesando.innerHTML = '<i class="fas fa-cog fa-spin me-2"></i>Generando QR para ' + personaSeleccionada.nombre_user + '...';
            qrButton.parentNode.appendChild(mensajeProcesando);
            
            // Crear URL con parámetros
            const url = 'index.php?accion=generar_qr_individual&id_user=' + idUser + '&tipo_persona=' + tipoPersona + '&grado=' + grado;
            
            // Redirigir directamente
            window.location.href = url;
        }
    </script>
</body>
</html>