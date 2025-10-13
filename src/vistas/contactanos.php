<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contáctanos - Sistema de Gestión de Eventos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .contact-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
        }
        
        .contact-header {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            border-radius: 20px 20px 0 0;
            padding: 2rem;
        }
        
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        
        .btn-send {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-send:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }
        
        .contact-info {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            padding: 2rem;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .info-item i {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            color: white;
        }
        
        .floating-animation {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-calendar-alt me-2"></i>Sistema de Eventos
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-home me-1"></i>Inicio
                </a>
                <a class="nav-link" href="index.php?accion=login">
                    <i class="fas fa-sign-in-alt me-1"></i>Iniciar Sesión
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="contact-container">
                    <!-- Header -->
                    <div class="contact-header text-center">
                        <h1 class="display-4 fw-bold mb-3">
                            <i class="fas fa-envelope me-3"></i>Contáctanos
                        </h1>
                        <p class="lead mb-0">
                            ¿Tienes alguna pregunta sobre el sistema? ¡Estamos aquí para ayudarte!
                        </p>
                    </div>
                    
                    <!-- Contenido -->
                    <div class="p-5">
                        <div class="row">
                            <!-- Formulario -->
                            <div class="col-lg-8">
                                <h3 class="mb-4">
                                    <i class="fas fa-paper-plane me-2"></i>Envíanos un Mensaje
                                </h3>
                                
                                <!-- Mensajes del sistema -->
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
                                
                                <form method="POST" action="index.php?accion=enviar_contacto">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="nombre" class="form-label">
                                                <i class="fas fa-user me-1"></i>Nombre Completo *
                                            </label>
                                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">
                                                <i class="fas fa-envelope me-1"></i>Correo Electrónico *
                                            </label>
                                            <input type="email" class="form-control" id="email" name="email" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="telefono" class="form-label">
                                                <i class="fas fa-phone me-1"></i>Teléfono
                                            </label>
                                            <input type="tel" class="form-control" id="telefono" name="telefono">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="asunto" class="form-label">
                                                <i class="fas fa-tag me-1"></i>Asunto *
                                            </label>
                                            <select class="form-select" id="asunto" name="asunto" required>
                                                <option value="">Seleccionar asunto...</option>
                                                <option value="Consulta General">Consulta General</option>
                                                <option value="Problema Técnico">Problema Técnico</option>
                                                <option value="Solicitud de Información">Solicitud de Información</option>
                                                <option value="Sugerencia">Sugerencia</option>
                                                <option value="Reporte de Error">Reporte de Error</option>
                                                <option value="Otro">Otro</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="mensaje" class="form-label">
                                            <i class="fas fa-comment me-1"></i>Mensaje *
                                        </label>
                                        <textarea class="form-control" id="mensaje" name="mensaje" rows="5" 
                                                  placeholder="Escribe tu mensaje aquí..." required></textarea>
                                    </div>
                                    
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="acepto" name="acepto" required>
                                        <label class="form-check-label" for="acepto">
                                            Acepto que mis datos sean utilizados para responder a mi consulta *
                                        </label>
                                    </div>
                                    
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-send btn-lg">
                                            <i class="fas fa-paper-plane me-2"></i>Enviar Mensaje
                                        </button>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- Información de Contacto -->
                            <div class="col-lg-4">
                                <div class="contact-info">
                                    <h4 class="mb-4">
                                        <i class="fas fa-info-circle me-2"></i>Información de Contacto
                                    </h4>
                                    
                                    <div class="info-item">
                                        <i class="fas fa-envelope" style="background: linear-gradient(45deg, #007bff, #0056b3);"></i>
                                        <div>
                                            <strong>Email</strong><br>
                                            <small class="text-muted">contacto@sistemaeventos.com</small>
                                        </div>
                                    </div>
                                    
                                    <div class="info-item">
                                        <i class="fas fa-phone" style="background: linear-gradient(45deg, #28a745, #20c997);"></i>
                                        <div>
                                            <strong>Teléfono</strong><br>
                                            <small class="text-muted">+57 (1) 234-5678</small>
                                        </div>
                                    </div>
                                    
                                    <div class="info-item">
                                        <i class="fas fa-clock" style="background: linear-gradient(45deg, #ffc107, #fd7e14);"></i>
                                        <div>
                                            <strong>Horario de Atención</strong><br>
                                            <small class="text-muted">Lunes a Viernes: 8:00 AM - 6:00 PM</small>
                                        </div>
                                    </div>
                                    
                                    <div class="info-item">
                                        <i class="fas fa-map-marker-alt" style="background: linear-gradient(45deg, #dc3545, #e83e8c);"></i>
                                        <div>
                                            <strong>Ubicación</strong><br>
                                            <small class="text-muted">Bogotá, Colombia</small>
                                        </div>
                                    </div>
                                    
                                    <hr class="my-4">
                                    
                                    <h5 class="mb-3">
                                        <i class="fas fa-question-circle me-2"></i>¿Por qué contactarnos?
                                    </h5>
                                    <ul class="list-unstyled">
                                        <li><i class="fas fa-check text-success me-2"></i>Dudas sobre el sistema</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Problemas técnicos</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Solicitar información</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Enviar sugerencias</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Reportar errores</li>
                                    </ul>
                                    
                                    <div class="text-center mt-4">
                                        <a href="index.php" class="btn btn-outline-primary">
                                            <i class="fas fa-arrow-left me-2"></i>Volver al Inicio
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-calendar-alt me-2"></i>Sistema de Gestión de Eventos</h5>
                    <p class="mb-0">Proyecto de graduación - Gestión eficiente de eventos escolares</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">
                        <i class="fas fa-code me-2"></i>Desarrollado con PHP, MySQL y Bootstrap
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-calendar me-2"></i>© 2024 - Todos los derechos reservados
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


