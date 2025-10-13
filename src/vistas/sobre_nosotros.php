<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Nosotros - Sistema de Gestión de Eventos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
        }
        
        .feature-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 15px;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .team-member {
            text-align: center;
            padding: 30px 20px;
            border-radius: 15px;
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .team-member:hover {
            transform: translateY(-5px);
        }
        
        .tech-stack {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            border-radius: 15px;
            padding: 40px;
        }
        
        .stats-section {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            border-radius: 15px;
            padding: 40px;
        }
        
        .timeline-item {
            position: relative;
            padding-left: 40px;
            margin-bottom: 30px;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 20px;
            height: 20px;
            background: #667eea;
            border-radius: 50%;
            border: 4px solid white;
            box-shadow: 0 0 0 4px #667eea;
        }
        
        .timeline-item::after {
            content: '';
            position: absolute;
            left: 9px;
            top: 20px;
            width: 2px;
            height: calc(100% + 10px);
            background: #e9ecef;
        }
        
        .timeline-item:last-child::after {
            display: none;
        }
        
        .floating-icon {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .section-title {
            position: relative;
            display: inline-block;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }
    </style>
</head>
<body>
    <!-- Navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-calendar-alt me-2"></i>Sistema de Eventos
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home me-1"></i>Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#caracteristicas">
                            <i class="fas fa-star me-1"></i>Características
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php?accion=sobre_nosotros">
                            <i class="fas fa-info-circle me-1"></i>Sobre Nosotros
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?accion=contactanos">
                            <i class="fas fa-envelope me-1"></i>Contáctanos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?accion=login">
                            <i class="fas fa-sign-in-alt me-1"></i>Iniciar Sesión
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">
                        🎯 Sobre Nosotros
                    </h1>
                    <p class="lead mb-4">
                        Conoce la historia, misión y visión detrás del Sistema de Gestión de Eventos, 
                        una solución innovadora desarrollada para revolucionar la administración escolar.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#nuestra-historia" class="btn btn-light btn-lg">
                            <i class="fas fa-book me-2"></i>Nuestra Historia
                        </a>
                        <a href="#equipo" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-users me-2"></i>Conoce al Equipo
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="floating-icon">
                        <i class="fas fa-graduation-cap" style="font-size: 8rem; opacity: 0.8;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Nuestra Historia -->
    <section id="nuestra-historia" class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-5 fw-bold section-title">📚 Nuestra Historia</h2>
                    <p class="lead text-muted mt-4">El camino que nos llevó a crear esta solución innovadora</p>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="timeline-item">
                        <h4 class="fw-bold text-primary">🎯 El Problema</h4>
                        <p class="text-muted">
                            Identificamos la necesidad urgente de modernizar la gestión de eventos escolares. 
                            Los métodos tradicionales de registro manual, control de asistencia y organización 
                            de eventos resultaban ineficientes y propensos a errores.
                        </p>
                    </div>
                    
                    <div class="timeline-item">
                        <h4 class="fw-bold text-primary">💡 La Inspiración</h4>
                        <p class="text-muted">
                            Durante nuestro proceso de formación académica, observamos las limitaciones 
                            en la gestión de eventos institucionales. Esto nos motivó a desarrollar 
                            una solución tecnológica que transformara completamente este proceso.
                        </p>
                    </div>
                    
                    <div class="timeline-item">
                        <h4 class="fw-bold text-primary">🚀 El Desarrollo</h4>
                        <p class="text-muted">
                            Utilizando las mejores prácticas de desarrollo web y las tecnologías más 
                            modernas, creamos un sistema integral que combina gestión de usuarios, 
                            organización de eventos, códigos QR y reportes avanzados.
                        </p>
                    </div>
                    
                    <div class="timeline-item">
                        <h4 class="fw-bold text-primary">✨ El Resultado</h4>
                        <p class="text-muted">
                            Hoy presentamos un sistema completo, funcional y escalable que revoluciona 
                            la forma en que las instituciones educativas gestionan sus eventos y 
                            controlan la asistencia de sus estudiantes.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Misión y Visión -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-5 fw-bold section-title">🎯 Misión y Visión</h2>
                    <p class="lead text-muted mt-4">Los principios que guían nuestro trabajo</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="feature-card card h-100">
                        <div class="card-body text-center p-5">
                            <div class="mb-4">
                                <i class="fas fa-bullseye text-primary" style="font-size: 4rem;"></i>
                            </div>
                            <h3 class="card-title fw-bold text-primary">Nuestra Misión</h3>
                            <p class="card-text lead">
                                Desarrollar soluciones tecnológicas innovadoras que simplifiquen y 
                                optimicen la gestión de eventos escolares, proporcionando herramientas 
                                eficientes que mejoren la experiencia educativa de estudiantes, 
                                docentes y administradores.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="feature-card card h-100">
                        <div class="card-body text-center p-5">
                            <div class="mb-4">
                                <i class="fas fa-eye text-success" style="font-size: 4rem;"></i>
                            </div>
                            <h3 class="card-title fw-bold text-success">Nuestra Visión</h3>
                            <p class="card-text lead">
                                Ser la plataforma líder en gestión de eventos educativos, reconocida 
                                por su innovación, facilidad de uso y capacidad de adaptación a las 
                                necesidades específicas de cada institución educativa.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Valores -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-5 fw-bold section-title">💎 Nuestros Valores</h2>
                    <p class="lead text-muted mt-4">Los principios que definen nuestro trabajo</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-lightbulb text-warning" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Innovación</h5>
                            <p class="card-text">
                                Buscamos constantemente nuevas formas de mejorar y optimizar 
                                los procesos educativos.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-heart text-danger" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Pasión</h5>
                            <p class="card-text">
                                Amamos lo que hacemos y nos esforzamos por entregar 
                                soluciones de la más alta calidad.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-handshake text-success" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Colaboración</h5>
                            <p class="card-text">
                                Trabajamos en equipo para crear soluciones que beneficien 
                                a toda la comunidad educativa.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-star text-info" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Excelencia</h5>
                            <p class="card-text">
                                Nos comprometemos a entregar productos y servicios 
                                de la más alta calidad.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Equipo de Desarrollo -->
    <section id="equipo" class="py-5 bg-light">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-5 fw-bold section-title">👥 Nuestro Equipo</h2>
                    <p class="lead text-muted mt-4">Los desarrolladores detrás de esta innovación</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="team-member">
                        <div class="mb-4">
                            <img src="../../uploads/Felipe_Rojas.jpg" alt="Felipe Rojas" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #667eea;" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-size: 2rem; font-weight: bold; border: 4px solid #667eea; display: none;">FR</div>
                        </div>
                        <h4 class="fw-bold">Felipe Rojas</h4>
                        <p class="text-muted mb-3">Desarrollador Full-Stack</p>
                        <p class="small">
                            Especializado en desarrollo web completo con PHP, MySQL, HTML, CSS y JavaScript. 
                            Trabaja en todas las áreas del proyecto desde el backend hasta el frontend.
                        </p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="#" class="text-primary"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-primary"><i class="fab fa-github"></i></a>
                            <a href="#" class="text-primary"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="team-member">
                        <div class="mb-4">
                            <img src="../../uploadsJeronimo_Giraldo.jpg" alt="Jeronimo Giraldo" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #28a745;" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; font-size: 2rem; font-weight: bold; border: 4px solid #28a745; display: none;">JG</div>
                        </div>
                        <h4 class="fw-bold">Jeronimo Giraldo</h4>
                        <p class="text-muted mb-3">Desarrollador Full-Stack</p>
                        <p class="small">
                            Experto en análisis de sistemas, diseño de base de datos y desarrollo de aplicaciones web. 
                            Participa activamente en todas las fases del desarrollo del proyecto.
                        </p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="#" class="text-success"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-success"><i class="fab fa-github"></i></a>
                            <a href="#" class="text-success"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="team-member">
                        <div class="mb-4">
                            <img src="../../uploads/Jorge_Baena.jpg" alt="Jorge Baena" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #ffc107;" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%); color: white; font-size: 2rem; font-weight: bold; border: 4px solid #ffc107; display: none;">JB</div>
                        </div>
                        <h4 class="fw-bold">Jorge Baena</h4>
                        <p class="text-muted mb-3">Desarrollador Full-Stack</p>
                        <p class="small">
                            Especialista en diseño de interfaces, experiencia de usuario y desarrollo frontend. 
                            También contribuye en el desarrollo backend y la arquitectura del sistema.
                        </p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="#" class="text-warning"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-warning"><i class="fab fa-github"></i></a>
                            <a href="#" class="text-warning"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="team-member">
                        <div class="mb-4">
                            <img src="../../uploads/Brahiam_Ibarra.jpg" alt="Brahiam Ibarra" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #dc3545;" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; background: linear-gradient(135deg, #dc3545 0%, #e83e8c 100%); color: white; font-size: 2rem; font-weight: bold; border: 4px solid #dc3545; display: none;">BI</div>
                        </div>
                        <h4 class="fw-bold">Brahiam Ibarra</h4>
                        <p class="text-muted mb-3">Desarrollador Full-Stack</p>
                        <p class="small">
                            Experto en desarrollo de aplicaciones web, testing y mantenimiento de sistemas. 
                            Contribuye en todas las áreas del proyecto con enfoque en calidad y rendimiento.
                        </p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="#" class="text-danger"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-danger"><i class="fab fa-github"></i></a>
                            <a href="#" class="text-danger"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Información adicional sobre el equipo -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-5 text-center">
                            <h3 class="fw-bold text-primary mb-4">
                                <i class="fas fa-users me-2"></i>Nuestro Enfoque de Trabajo
                            </h3>
                            <p class="lead mb-4">
                                <strong>Cada miembro de nuestro equipo trabaja en todas las áreas del proyecto.</strong>
                            </p>
                            <p class="text-muted">
                                Creemos en la colaboración total y el conocimiento compartido. Todos los desarrolladores 
                                participan activamente en el análisis, diseño, desarrollo, testing y mantenimiento 
                                del sistema, garantizando una comprensión completa del proyecto y la máxima calidad.
                            </p>
                            <div class="row mt-4">
                                <div class="col-md-3">
                                    <div class="text-center">
                                        <i class="fas fa-code text-primary" style="font-size: 2rem;"></i>
                                        <h6 class="mt-2">Desarrollo</h6>
                                        <small class="text-muted">Todos programamos</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center">
                                        <i class="fas fa-palette text-success" style="font-size: 2rem;"></i>
                                        <h6 class="mt-2">Diseño</h6>
                                        <small class="text-muted">Todos diseñamos</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center">
                                        <i class="fas fa-bug text-warning" style="font-size: 2rem;"></i>
                                        <h6 class="mt-2">Testing</h6>
                                        <small class="text-muted">Todos probamos</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center">
                                        <i class="fas fa-cogs text-info" style="font-size: 2rem;"></i>
                                        <h6 class="mt-2">Mantenimiento</h6>
                                        <small class="text-muted">Todos mantenemos</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tecnologías Utilizadas -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-5 fw-bold section-title">🛠️ Tecnologías Utilizadas</h2>
                    <p class="lead text-muted mt-4">Las herramientas que hacen posible nuestro sistema</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="tech-stack">
                        <h3 class="fw-bold mb-4">
                            <i class="fas fa-code me-2"></i>Backend
                        </h3>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fab fa-php text-warning me-3" style="font-size: 2rem;"></i>
                                    <div>
                                        <h6 class="mb-0 fw-bold">PHP 7.4+</h6>
                                        <small>Lenguaje de programación</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-database text-info me-3" style="font-size: 2rem;"></i>
                                    <div>
                                        <h6 class="mb-0 fw-bold">MySQL</h6>
                                        <small>Base de datos</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-server text-success me-3" style="font-size: 2rem;"></i>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Apache</h6>
                                        <small>Servidor web</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-cube text-primary me-3" style="font-size: 2rem;"></i>
                                    <div>
                                        <h6 class="mb-0 fw-bold">XAMPP</h6>
                                        <small>Entorno de desarrollo</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="stats-section">
                        <h3 class="fw-bold mb-4">
                            <i class="fas fa-paint-brush me-2"></i>Frontend
                        </h3>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fab fa-html5 text-danger me-3" style="font-size: 2rem;"></i>
                                    <div>
                                        <h6 class="mb-0 fw-bold">HTML5</h6>
                                        <small>Estructura web</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fab fa-css3-alt text-primary me-3" style="font-size: 2rem;"></i>
                                    <div>
                                        <h6 class="mb-0 fw-bold">CSS3</h6>
                                        <small>Estilos y diseño</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fab fa-js-square text-warning me-3" style="font-size: 2rem;"></i>
                                    <div>
                                        <h6 class="mb-0 fw-bold">JavaScript</h6>
                                        <small>Interactividad</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fab fa-bootstrap text-purple me-3" style="font-size: 2rem;"></i>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Bootstrap</h6>
                                        <small>Framework CSS</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Estadísticas del Proyecto -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-5 fw-bold section-title">📊 Estadísticas del Proyecto</h2>
                    <p class="lead text-muted mt-4">Números que reflejan nuestro compromiso</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-code text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h2 class="fw-bold text-primary">15,000+</h2>
                        <h5 class="text-muted">Líneas de Código</h5>
                        <p class="small text-muted">Código limpio y bien documentado</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-file-code text-success" style="font-size: 3rem;"></i>
                        </div>
                        <h2 class="fw-bold text-success">50+</h2>
                        <h5 class="text-muted">Archivos PHP</h5>
                        <p class="small text-muted">Estructura modular y organizada</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-database text-warning" style="font-size: 3rem;"></i>
                        </div>
                        <h2 class="fw-bold text-warning">20+</h2>
                        <h5 class="text-muted">Tablas de BD</h5>
                        <p class="small text-muted">Diseño normalizado y eficiente</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-clock text-info" style="font-size: 3rem;"></i>
                        </div>
                        <h2 class="fw-bold text-info">4</h2>
                        <h5 class="text-muted">Desarrolladores</h5>
                        <p class="small text-muted">Equipo completo de desarrollo</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Características Técnicas -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-5 fw-bold section-title">⚙️ Características Técnicas</h2>
                    <p class="lead text-muted mt-4">Aspectos técnicos que hacen único nuestro sistema</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-shield-alt text-primary" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Seguridad</h5>
                            <p class="card-text">
                                Sistema de autenticación robusto con roles y permisos, 
                                validación de datos y protección contra vulnerabilidades.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-mobile-alt text-success" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Responsive</h5>
                            <p class="card-text">
                                Diseño adaptable que funciona perfectamente en dispositivos 
                                móviles, tablets y computadoras de escritorio.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-rocket text-warning" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Rendimiento</h5>
                            <p class="card-text">
                                Optimizado para alta velocidad de carga y procesamiento 
                                eficiente de datos con consultas SQL optimizadas.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-cogs text-info" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Escalabilidad</h5>
                            <p class="card-text">
                                Arquitectura modular que permite fácil expansión y 
                                adaptación a diferentes necesidades institucionales.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-bug text-danger" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Mantenibilidad</h5>
                            <p class="card-text">
                                Código bien estructurado y documentado que facilita 
                                el mantenimiento y futuras actualizaciones.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-users text-secondary" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold">Usabilidad</h5>
                            <p class="card-text">
                                Interfaz intuitiva y fácil de usar que requiere 
                                mínima capacitación para los usuarios finales.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="display-5 fw-bold mb-4">🚀 ¿Listo para Experimentar?</h2>
            <p class="lead mb-4">
                Descubre todas las funcionalidades de nuestro sistema y únete a la revolución 
                de la gestión de eventos escolares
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
</body>
</html>
