<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ayuda y Soporte - Estudiante</title>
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
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <h2><i class="fas fa-question-circle"></i> Centro de Ayuda</h2>
                        <p class="mb-0">Encuentra respuestas a tus preguntas y aprende a usar el sistema</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navegación de ayuda -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3 mb-3">
                                <a href="#tutoriales" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-play-circle fa-2x d-block mb-2"></i>
                                    Tutoriales
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="#preguntas" class="btn btn-outline-success w-100">
                                    <i class="fas fa-question fa-2x d-block mb-2"></i>
                                    Preguntas Frecuentes
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="#contacto" class="btn btn-outline-warning w-100">
                                    <i class="fas fa-envelope fa-2x d-block mb-2"></i>
                                    Contacto
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="#soporte" class="btn btn-outline-info w-100">
                                    <i class="fas fa-headset fa-2x d-block mb-2"></i>
                                    Soporte Técnico
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tutoriales -->
        <div class="row mb-4" id="tutoriales">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-play-circle"></i> Tutoriales Paso a Paso</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <h6 class="card-title text-primary">
                                            <i class="fas fa-user-plus"></i> Cómo Inscribirse en un Evento
                                        </h6>
                                        <ol class="small">
                                            <li>Ve a "Eventos Disponibles" desde tu dashboard</li>
                                            <li>Busca el evento que te interese</li>
                                            <li>Haz clic en "Inscribirse"</li>
                                            <li>Confirma tu inscripción</li>
                                        </ol>
                                        <a href="index.php?accion=eventos_disponibles" class="btn btn-sm btn-primary">
                                            <i class="fas fa-external-link-alt"></i> Ir a Eventos
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <div class="card border-success">
                                    <div class="card-body">
                                        <h6 class="card-title text-success">
                                            <i class="fas fa-qrcode"></i> Cómo Usar Mi Código QR
                                        </h6>
                                        <ol class="small">
                                            <li>Ve a "Mi Cuenta" → "Mi Código QR"</li>
                                            <li>Descarga o imprime tu código QR</li>
                                            <li>Lleva tu código QR a los eventos</li>
                                            <li>Los profesores escanearán tu código para registrar asistencia</li>
                                        </ol>
                                        <a href="index.php?accion=mi_qr" class="btn btn-sm btn-success">
                                            <i class="fas fa-external-link-alt"></i> Ver Mi QR
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <div class="card border-info">
                                    <div class="card-body">
                                        <h6 class="card-title text-info">
                                            <i class="fas fa-user-edit"></i> Cómo Actualizar Mi Perfil
                                        </h6>
                                        <ol class="small">
                                            <li>Ve a "Mi Cuenta" → "Editar Perfil"</li>
                                            <li>Modifica la información que necesites</li>
                                            <li>Guarda los cambios</li>
                                            <li>Actualiza también la información del acudiente</li>
                                        </ol>
                                        <a href="index.php?accion=mi_perfil" class="btn btn-sm btn-info">
                                            <i class="fas fa-external-link-alt"></i> Editar Perfil
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <div class="card border-warning">
                                    <div class="card-body">
                                        <h6 class="card-title text-warning">
                                            <i class="fas fa-chart-bar"></i> Cómo Ver Mis Estadísticas
                                        </h6>
                                        <ol class="small">
                                            <li>En tu dashboard verás estadísticas generales</li>
                                            <li>Ve a "Mi Progreso" para ver detalles</li>
                                            <li>Revisa tu historial de asistencia</li>
                                            <li>Descarga certificados si están disponibles</li>
                                        </ol>
                                        <a href="index.php?accion=mi_asistencia" class="btn btn-sm btn-warning">
                                            <i class="fas fa-external-link-alt"></i> Ver Estadísticas
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preguntas Frecuentes -->
        <div class="row mb-4" id="preguntas">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-question"></i> Preguntas Frecuentes</h5>
                    </div>
                    <div class="card-body">
                        <div class="accordion" id="faqAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq1">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
                                        <i class="fas fa-question-circle text-primary me-2"></i>
                                        ¿Cómo puedo inscribirme en un evento?
                                    </button>
                                </h2>
                                <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <p>Para inscribirte en un evento:</p>
                                        <ol>
                                            <li>Ve a la sección "Eventos Disponibles" desde tu dashboard</li>
                                            <li>Busca el evento que te interese usando los filtros</li>
                                            <li>Haz clic en el botón "Inscribirse"</li>
                                            <li>Confirma tu inscripción en el diálogo que aparece</li>
                                        </ol>
                                        <p><strong>Nota:</strong> Solo puedes inscribirte en eventos que tengan cupos disponibles y que no hayan comenzado.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq2">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
                                        <i class="fas fa-qrcode text-success me-2"></i>
                                        ¿Cómo funciona mi código QR personal?
                                    </button>
                                </h2>
                                <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <p>Tu código QR personal funciona así:</p>
                                        <ol>
                                            <li>Ve a "Mi Cuenta" → "Mi Código QR" en tu dashboard</li>
                                            <li>Descarga o imprime tu código QR personal</li>
                                            <li>Lleva tu código QR a los eventos en los que estés inscrito</li>
                                            <li>Los profesores o administradores escanearán tu código para registrar tu asistencia</li>
                                        </ol>
                                        <p><strong>Importante:</strong> Solo los profesores y administradores pueden registrar asistencias. Tu código QR contiene tu ID de estudiante para identificación.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
                                        <i class="fas fa-user text-info me-2"></i>
                                        ¿Puedo cambiar mi información personal?
                                    </button>
                                </h2>
                                <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <p>Sí, puedes actualizar tu información personal:</p>
                                        <ul>
                                            <li><strong>Información básica:</strong> Nombre, email, teléfono, ciudad</li>
                                            <li><strong>Contraseña:</strong> Puedes cambiar tu contraseña cuando quieras</li>
                                            <li><strong>Información del acudiente:</strong> Nombre, teléfonos, email del acudiente</li>
                                        </ul>
                                        <p>Ve a "Mi Cuenta" → "Editar Perfil" para hacer estos cambios.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq4">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
                                        <i class="fas fa-calendar-times text-warning me-2"></i>
                                        ¿Qué pasa si no puedo asistir a un evento?
                                    </button>
                                </h2>
                                <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <p>Si no puedes asistir a un evento:</p>
                                        <ol>
                                            <li>Puedes cancelar tu inscripción desde "Mis Eventos"</li>
                                            <li>Haz clic en "Cancelar" junto al evento</li>
                                            <li>Confirma la cancelación</li>
                                        </ol>
                                        <p><strong>Importante:</strong> Si ya registraste asistencia, no podrás cancelar tu inscripción.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq5">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5">
                                        <i class="fas fa-mobile-alt text-danger me-2"></i>
                                        ¿Puedo usar el sistema desde mi celular?
                                    </button>
                                </h2>
                                <div id="collapse5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <p>¡Sí! El sistema está optimizado para dispositivos móviles:</p>
                                        <ul>
                                            <li>Puedes acceder desde cualquier navegador en tu celular</li>
                                            <li>El registro de asistencia con QR funciona perfectamente en móviles</li>
                                            <li>La interfaz se adapta automáticamente al tamaño de tu pantalla</li>
                                            <li>Puedes inscribirte en eventos y ver tus estadísticas desde cualquier lugar</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contacto y Soporte -->
        <div class="row mb-4" id="contacto">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0"><i class="fas fa-envelope"></i> Contacto</h5>
                    </div>
                    <div class="card-body">
                        <h6><i class="fas fa-info-circle text-primary"></i> Información de Contacto</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-envelope text-primary"></i> <strong>Email:</strong> soporte@institucion.edu</li>
                            <li><i class="fas fa-phone text-success"></i> <strong>Teléfono:</strong> (555) 123-4567</li>
                            <li><i class="fas fa-clock text-info"></i> <strong>Horario:</strong> Lunes a Viernes, 8:00 AM - 5:00 PM</li>
                            <li><i class="fas fa-map-marker-alt text-warning"></i> <strong>Ubicación:</strong> Oficina de Sistemas, Edificio Principal</li>
                        </ul>
                        
                        <hr>
                        
                        <h6><i class="fas fa-comments text-success"></i> Formas de Contacto</h6>
                        <div class="d-grid gap-2">
                            <a href="mailto:soporte@institucion.edu" class="btn btn-outline-primary">
                                <i class="fas fa-envelope"></i> Enviar Email
                            </a>
                            <a href="tel:+5551234567" class="btn btn-outline-success">
                                <i class="fas fa-phone"></i> Llamar por Teléfono
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-headset"></i> Soporte Técnico</h5>
                    </div>
                    <div class="card-body">
                        <h6><i class="fas fa-tools text-info"></i> Problemas Técnicos Comunes</h6>
                        <div class="list-group list-group-flush">
                            <div class="list-group-item px-0">
                                <h6 class="mb-1">No puedo acceder al sistema</h6>
                                <p class="mb-1 small">Verifica tu usuario y contraseña. Si olvidaste tu contraseña, contacta al administrador.</p>
                            </div>
                            <div class="list-group-item px-0">
                                <h6 class="mb-1">No puedo descargar mi código QR</h6>
                                <p class="mb-1 small">Verifica tu conexión a internet y que tu navegador permita descargas. Si persiste el problema, contacta al soporte técnico.</p>
                            </div>
                            <div class="list-group-item px-0">
                                <h6 class="mb-1">No veo mis eventos</h6>
                                <p class="mb-1 small">Verifica que estés inscrito en eventos. Ve a "Eventos Disponibles" para inscribirte.</p>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <h6><i class="fas fa-exclamation-triangle text-warning"></i> Reportar Problema</h6>
                        <p class="small">Si encuentras un problema técnico, por favor incluye:</p>
                        <ul class="small">
                            <li>Descripción detallada del problema</li>
                            <li>Pasos para reproducir el error</li>
                            <li>Captura de pantalla si es posible</li>
                            <li>Información de tu dispositivo y navegador</li>
                        </ul>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
