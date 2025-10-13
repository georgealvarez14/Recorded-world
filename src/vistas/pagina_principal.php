<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Eventos - Inicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-calendar-alt me-2"></i>Sistema de Eventos
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="#caracteristicas">
                    <i class="fas fa-star me-1"></i>Características
                </a>
                <a class="nav-link" href="index.php?accion=sobre_nosotros">
                    <i class="fas fa-info-circle me-1"></i>Sobre Nosotros
                </a>
                <a class="nav-link" href="index.php?accion=contactanos">
                    <i class="fas fa-envelope me-1"></i>Contáctanos
                </a>
                <a class="nav-link" href="index.php?accion=login">
                    <i class="fas fa-sign-in-alt me-1"></i>Iniciar Sesión
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-gradient-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">
                        🎯 Sistema de Gestión de Eventos
                    </h1>
                    <p class="lead mb-4">
                        Gestiona eventos escolares, controla asistencias y administra participantes 
                        de manera eficiente y profesional.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="index.php?accion=login" class="btn btn-light btn-lg">
                            <i class="fas fa-rocket me-2"></i>Comenzar Ahora
                        </a>
                        <a href="#caracteristicas" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-play me-2"></i>Ver Más
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="hero-image">
                        <i class="fas fa-calendar-check" style="font-size: 8rem; opacity: 0.8;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Carrusel Bootstrap -->
    <section class="py-5">
        <div class="container">
            <div id="carruselEventos" class="carousel slide mb-4 rounded shadow overflow-hidden" data-bs-ride="carousel" data-bs-interval="5000" data-bs-pause="hover">
                <div class="carousel-indicators">
                    <button type="button" aria-label="Diapositiva 1" data-bs-target="#carruselEventos" data-bs-slide-to="0" class="active"></button>
                    <button type="button" aria-label="Diapositiva 2" data-bs-target="#carruselEventos" data-bs-slide-to="1"></button>
                    <button type="button" aria-label="Diapositiva 3" data-bs-target="#carruselEventos" data-bs-slide-to="2"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img loading="lazy" src="https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=1600&q=80" class="d-block w-100" alt="Campus escolar con estudiantes">
                        <div class="carousel-caption d-none d-md-block bg-caption rounded">
                            <h5 class="mb-1">Bienvenido al Sistema de Eventos</h5>
                            <p class="mb-0">Gestiona y organiza tus eventos escolares fácilmente.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img loading="lazy" src="https://images.unsplash.com/photo-1584433144859-1fc3ab64a957?auto=format&fit=crop&w=1600&q=80" class="d-block w-100" alt="Escaneo de código QR en evento">
                        <div class="carousel-caption d-none d-md-block bg-caption rounded">
                            <h5 class="mb-1">Control de Asistencia</h5>
                            <p class="mb-0">Registra la asistencia de estudiantes y docentes con QR.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img loading="lazy" src="https://images.unsplash.com/photo-1556157382-97eda2d62296?auto=format&fit=crop&w=1600&q=80" class="d-block w-100" alt="Reportes y estadísticas de participación">
                        <div class="carousel-caption d-none d-md-block bg-caption rounded">
                            <h5 class="mb-1">Reportes y Estadísticas</h5>
                            <p class="mb-0">Obtén reportes detallados y análisis de participación.</p>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carruselEventos" data-bs-slide="prev" aria-label="Anterior">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Anterior</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carruselEventos" data-bs-slide="next" aria-label="Siguiente">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Siguiente</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Estadísticas Rápidas -->
    <section class="py-4 bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3">
                    <div class="stat-item">
                        <i class="fas fa-users text-primary" style="font-size: 2rem;"></i>
                        <h4 class="mt-2">Gestión de Personas</h4>
                        <p class="text-muted">Estudiantes, docentes y acudientes</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <i class="fas fa-calendar-alt text-success" style="font-size: 2rem;"></i>
                        <h4 class="mt-2">Eventos Escolares</h4>
                        <p class="text-muted">Organización y control total</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <i class="fas fa-qrcode text-warning" style="font-size: 2rem;"></i>
                        <h4 class="mt-2">Códigos QR</h4>
                        <p class="text-muted">Identificación rápida y segura</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <i class="fas fa-chart-bar text-info" style="font-size: 2rem;"></i>
                        <h4 class="mt-2">Reportes</h4>
                        <p class="text-muted">Estadísticas y análisis</p>
                    </div>
                </div>
            </div>
            
            <div class="row text-center mt-4">
                <div class="col-md-3">
                    <div class="stat-item">
                        <i class="fas fa-envelope text-secondary" style="font-size: 2rem;"></i>
                        <h4 class="mt-2">Mensajes</h4>
                        <p class="text-muted">Comunicación directa</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <i class="fas fa-headset text-warning" style="font-size: 2rem;"></i>
                        <h4 class="mt-2">Soporte</h4>
                        <p class="text-muted">Ayuda y consultas</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <i class="fas fa-comments text-success" style="font-size: 2rem;"></i>
                        <h4 class="mt-2">Contacto</h4>
                        <p class="text-muted">Respuestas rápidas</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <i class="fas fa-bell text-danger" style="font-size: 2rem;"></i>
                        <h4 class="mt-2">Notificaciones</h4>
                        <p class="text-muted">Alertas del sistema</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Características Principales -->
    <section id="caracteristicas" class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-5 fw-bold">✨ Características Principales</h2>
                    <p class="lead text-muted">Descubre todo lo que nuestro sistema puede hacer por ti</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mb-3">
                                <i class="fas fa-user-graduate text-primary" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title">Gestión de Personas</h5>
                            <p class="card-text">
                                Administra estudiantes, docentes, acudientes y administradores 
                                con información completa y organizada.
                            </p>
                            <ul class="list-unstyled text-start">
                                <li><i class="fas fa-check text-success me-2"></i>Registro completo de datos</li>
                                <li><i class="fas fa-check text-success me-2"></i>Información académica</li>
                                <li><i class="fas fa-check text-success me-2"></i>Datos de contacto</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mb-3">
                                <i class="fas fa-calendar-plus text-success" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title">Organización de Eventos</h5>
                            <p class="card-text">
                                Crea y gestiona eventos escolares con fechas, horarios, 
                                ubicaciones y descripciones detalladas.
                            </p>
                            <ul class="list-unstyled text-start">
                                <li><i class="fas fa-check text-success me-2"></i>Calendario de eventos</li>
                                <li><i class="fas fa-check text-success me-2"></i>Gestión de horarios</li>
                                <li><i class="fas fa-check text-success me-2"></i>Control de ubicaciones</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mb-3">
                                <i class="fas fa-qrcode text-warning" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title">Códigos QR Inteligentes</h5>
                            <p class="card-text">
                                Genera códigos QR únicos para cada persona y evento 
                                para identificación rápida y control de acceso.
                            </p>
                            <ul class="list-unstyled text-start">
                                <li><i class="fas fa-check text-success me-2"></i>QR personalizados</li>
                                <li><i class="fas fa-check text-success me-2"></i>Generación masiva</li>
                                <li><i class="fas fa-check text-success me-2"></i>Descarga fácil</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mb-3">
                                <i class="fas fa-clipboard-check text-info" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title">Control de Asistencia</h5>
                            <p class="card-text">
                                Registra y controla la asistencia a eventos con 
                                precisión y facilidad de gestión.
                            </p>
                            <ul class="list-unstyled text-start">
                                <li><i class="fas fa-check text-success me-2"></i>Registro automático</li>
                                <li><i class="fas fa-check text-success me-2"></i>Reportes de asistencia</li>
                                <li><i class="fas fa-check text-success me-2"></i>Estadísticas en tiempo real</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mb-3">
                                <i class="fas fa-chart-line text-danger" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title">Reportes y Estadísticas</h5>
                            <p class="card-text">
                                Obtén reportes detallados y estadísticas sobre 
                                eventos, asistencias y participación.
                            </p>
                            <ul class="list-unstyled text-start">
                                <li><i class="fas fa-check text-success me-2"></i>Gráficos interactivos</li>
                                <li><i class="fas fa-check text-success me-2"></i>Exportación de datos</li>
                                <li><i class="fas fa-check text-success me-2"></i>Análisis de tendencias</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mb-3">
                                <i class="fas fa-envelope text-secondary" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title">Mensajes de Contacto</h5>
                            <p class="card-text">
                                Sistema de comunicación integrado que permite a los usuarios 
                                enviar mensajes y recibir respuestas de los administradores.
                            </p>
                            <ul class="list-unstyled text-start">
                                <li><i class="fas fa-check text-success me-2"></i>Envío de mensajes</li>
                                <li><i class="fas fa-check text-success me-2"></i>Respuestas automáticas</li>
                                <li><i class="fas fa-check text-success me-2"></i>Historial completo</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mb-3">
                                <i class="fas fa-shield-alt text-primary" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title">Seguridad y Acceso</h5>
                            <p class="card-text">
                                Sistema seguro con diferentes niveles de acceso 
                                según el tipo de usuario y responsabilidades.
                            </p>
                            <ul class="list-unstyled text-start">
                                <li><i class="fas fa-check text-success me-2"></i>Roles de usuario</li>
                                <li><i class="fas fa-check text-success me-2"></i>Acceso controlado</li>
                                <li><i class="fas fa-check text-success me-2"></i>Datos protegidos</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mensajes de Contacto -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-5 fw-bold">📧 Sistema de Mensajes de Contacto</h2>
                    <p class="lead text-muted">Comunicación eficiente entre todos los usuarios del sistema</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="feature-icon mb-3 text-center">
                                <i class="fas fa-envelope text-primary" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title text-center">Comunicación Directa</h5>
                            <p class="card-text">
                                Los usuarios pueden enviar mensajes directos a los administradores 
                                para consultas, sugerencias o reportar problemas.
                            </p>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i>Envío de mensajes instantáneos</li>
                                <li><i class="fas fa-check text-success me-2"></i>Respuesta automática del sistema</li>
                                <li><i class="fas fa-check text-success me-2"></i>Seguimiento de conversaciones</li>
                                <li><i class="fas fa-check text-success me-2"></i>Historial de mensajes</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="feature-icon mb-3 text-center">
                                <i class="fas fa-headset text-success" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title text-center">Soporte Técnico</h5>
                            <p class="card-text">
                                Los administradores pueden gestionar y responder a todos los 
                                mensajes de contacto de manera organizada y eficiente.
                            </p>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i>Panel de administración</li>
                                <li><i class="fas fa-check text-success me-2"></i>Marcar como leído/no leído</li>
                                <li><i class="fas fa-check text-success me-2"></i>Respuestas personalizadas</li>
                                <li><i class="fas fa-check text-success me-2"></i>Estadísticas de mensajes</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h5 class="mb-2">
                                        <i class="fas fa-comments text-info me-2"></i>¿Necesitas ayuda o tienes alguna consulta?
                                    </h5>
                                    <p class="text-muted mb-0">
                                        Una vez que inicies sesión, podrás enviar mensajes directamente 
                                        a los administradores del sistema para cualquier consulta.
                                    </p>
                                </div>
                                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                    <a href="index.php?accion=login" class="btn btn-primary btn-lg">
                                        <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tipos de Usuario -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-5 fw-bold">👥 Tipos de Usuario</h2>
                    <p class="lead text-muted">Cada usuario tiene funciones específicas según su rol</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <div class="user-type-icon mb-3">
                            <i class="fas fa-user-shield text-primary" style="font-size: 4rem;"></i>
                        </div>
                        <h5>Administrador</h5>
                        <p class="text-muted">Control total del sistema</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-cog text-primary me-2"></i>Gestión completa</li>
                            <li><i class="fas fa-users text-primary me-2"></i>Administrar usuarios</li>
                            <li><i class="fas fa-chart-bar text-primary me-2"></i>Reportes avanzados</li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <div class="user-type-icon mb-3">
                            <i class="fas fa-chalkboard-teacher text-success" style="font-size: 4rem;"></i>
                        </div>
                        <h5>Docente</h5>
                        <p class="text-muted">Gestión académica</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-calendar text-success me-2"></i>Ver eventos</li>
                            <li><i class="fas fa-user-graduate text-success me-2"></i>Gestionar estudiantes</li>
                            <li><i class="fas fa-clipboard-list text-success me-2"></i>Control asistencia</li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <div class="user-type-icon mb-3">
                            <i class="fas fa-user-graduate text-warning" style="font-size: 4rem;"></i>
                        </div>
                        <h5>Estudiante</h5>
                        <p class="text-muted">Participación en eventos</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-calendar-check text-warning me-2"></i>Ver eventos</li>
                            <li><i class="fas fa-qrcode text-warning me-2"></i>QR personal</li>
                            <li><i class="fas fa-history text-warning me-2"></i>Historial personal</li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <div class="user-type-icon mb-3">
                            <i class="fas fa-user-friends text-info" style="font-size: 4rem;"></i>
                        </div>
                        <h5>Acudiente</h5>
                        <p class="text-muted">Seguimiento familiar</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-eye text-info me-2"></i>Ver información</li>
                            <li><i class="fas fa-calendar-alt text-info me-2"></i>Eventos familiares</li>
                            <li><i class="fas fa-bell text-info me-2"></i>Notificaciones</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Acerca del Sistema -->
    <section id="acerca" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold mb-4">📚 Acerca del Sistema</h2>
                    <p class="lead mb-4">
                        Este sistema de gestión de eventos fue desarrollado pensando en la gestión de eventos escolares.
                    </p>
                    <div class="row">
                        <div class="col-6">
                            <h6><i class="fas fa-check-circle text-success me-2"></i>Fácil de usar</h6>
                            <h6><i class="fas fa-check-circle text-success me-2"></i>Interfaz intuitiva</h6>
                        </div>
                        <div class="col-6">
                            <h6><i class="fas fa-check-circle text-success me-2"></i>Rápido y eficiente</h6>
                            <h6><i class="fas fa-check-circle text-success me-2"></i>Totalmente funcional</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="about-image">
                        <i class="fas fa-graduation-cap" style="font-size: 8rem; color: #007bff;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="display-5 fw-bold mb-4">🚀 ¿Listo para comenzar?</h2>
            <p class="lead mb-4">
                Únete a nuestro sistema y comienza a gestionar eventos de manera profesional
            </p>
            <div class="d-flex gap-3 justify-content-center">
                <a href="index.php?accion=login" class="btn btn-light btn-lg">
                    <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                </a>
                <a href="index.php?accion=contactanos" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-envelope me-2"></i>Contáctanos
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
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
    
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        }
        
        .hero-image {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .feature-icon {
            transition: transform 0.3s ease;
        }
        
        .card:hover .feature-icon {
            transform: scale(1.1);
        }
        
        .user-type-icon {
            transition: transform 0.3s ease;
        }
        
        .user-type-icon:hover {
            transform: scale(1.1);
        }
        
        .stat-item {
            transition: transform 0.3s ease;
        }
        
        .stat-item:hover {
            transform: translateY(-5px);
        }
        
        /* Carousel improvements */
        #carruselEventos .carousel-item {
            height: 420px;
        }
        @media (max-width: 576px) {
            #carruselEventos .carousel-item {
                height: 260px;
            }
        }
        #carruselEventos .carousel-item img {
            height: 100%;
            object-fit: cover;
        }
        #carruselEventos .bg-caption {
            background: rgba(0, 0, 0, 0.45);
            padding: 1rem 1.25rem;
        }
        #carruselEventos .carousel-indicators [data-bs-target] {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }
    </style>
</body>
</html>