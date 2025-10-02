<?php
/**
 * Sistema de Navegación QR Unificado
 * Diseño sencillo y limpio
 */

// Verificar que el usuario esté logueado y sea administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    header('Location: index.php?accion=login');
    exit;
}

$currentAction = $_GET['accion'] ?? 'qr_dashboard';
?>

<style>
    .qr-navbar {
        background: #007bff !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .qr-navbar .navbar-brand {
        font-weight: 600;
        font-size: 1.2rem;
        color: white !important;
    }

    .qr-navbar .navbar-brand:hover {
        color: rgba(255,255,255,0.9) !important;
    }

    .qr-navbar .nav-link {
        color: rgba(255,255,255,0.9) !important;
        font-weight: 500;
        transition: all 0.3s ease;
        border-radius: 4px;
        margin: 0 2px;
    }

    .qr-navbar .nav-link:hover {
        color: white !important;
        background: rgba(255,255,255,0.1);
    }

    .qr-navbar .nav-link.active {
        color: white !important;
        background: rgba(255,255,255,0.2);
        font-weight: 600;
    }

    .qr-navbar .dropdown-menu {
        border: none;
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        padding: 8px;
        margin-top: 8px;
    }

    .qr-navbar .dropdown-item {
        border-radius: 4px;
        padding: 8px 12px;
        transition: all 0.3s ease;
        margin: 2px 0;
    }

    .qr-navbar .dropdown-item:hover {
        background: #007bff;
        color: white;
    }

    .qr-navbar .dropdown-item i {
        margin-right: 8px;
        width: 14px;
        text-align: center;
    }

    .breadcrumb-section {
        background: white;
        border-radius: 6px;
        padding: 12px 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .breadcrumb {
        margin: 0;
        background: none;
        padding: 0;
    }

    .breadcrumb-item {
        font-weight: 500;
    }

    .breadcrumb-item a {
        color: #007bff;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .breadcrumb-item a:hover {
        color: #0056b3;
        text-decoration: none;
    }

    .breadcrumb-item.active {
        color: #6c757d;
        font-weight: 600;
    }

    .breadcrumb-item + .breadcrumb-item::before {
        content: "›";
        color: #6c757d;
        font-weight: bold;
    }

    .alert-section {
        margin-bottom: 20px;
    }

    .alert {
        border: none;
        border-radius: 6px;
        padding: 12px 16px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        border-left: 3px solid;
    }

    .alert-success {
        background: #d4edda;
        border-left-color: #28a745;
        color: #155724;
    }

    .alert-danger {
        background: #f8d7da;
        border-left-color: #dc3545;
        color: #721c24;
    }

    .alert-info {
        background: #d1ecf1;
        border-left-color: #17a2b8;
        color: #0c5460;
    }

    .alert i {
        margin-right: 8px;
    }

    .btn-close {
        background: none;
        border: none;
        font-size: 1.1rem;
        opacity: 0.7;
        transition: all 0.3s ease;
    }

    .btn-close:hover {
        opacity: 1;
    }

    @media (max-width: 768px) {
        .qr-navbar .navbar-nav {
            text-align: center;
        }
        
        .qr-navbar .nav-link {
            margin: 4px 0;
        }
        
        .breadcrumb-section {
            padding: 8px 12px;
        }
    }
</style>

<!-- Navegación QR Unificada -->
<nav class="navbar navbar-expand-lg navbar-dark qr-navbar">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php?accion=qr_dashboard">
            <i class="fas fa-qrcode me-2"></i>Sistema QR
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#qrNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="qrNavbar">
            <ul class="navbar-nav me-auto">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentAction === 'qr_dashboard' ? 'active' : ''; ?>" 
                       href="index.php?accion=qr_dashboard">
                        <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                    </a>
                </li>
                
                <!-- Generación -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo in_array($currentAction, ['qr_generar', 'qr_generar_masivo']) ? 'active' : ''; ?>" 
                       href="#" id="generarDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-plus-circle me-1"></i>Generar QR
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="index.php?accion=qr_generar">
                            <i class="fas fa-user-plus"></i>Individual
                        </a></li>
                        <li><a class="dropdown-item" href="index.php?accion=qr_generar_masivo">
                            <i class="fas fa-users"></i>Masivo
                        </a></li>
                    </ul>
                </li>
                
                <!-- Gestión -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo in_array($currentAction, ['qr_gestionar', 'qr_lista']) ? 'active' : ''; ?>" 
                       href="#" id="gestionarDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-cogs me-1"></i>Gestionar
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="index.php?accion=qr_lista&tipo=personas">
                            <i class="fas fa-users"></i>QR Personas
                        </a></li>
                        <li><a class="dropdown-item" href="index.php?accion=qr_lista&tipo=eventos">
                            <i class="fas fa-calendar"></i>QR Eventos
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="index.php?accion=qr_estadisticas">
                            <i class="fas fa-chart-bar"></i>Estadísticas
                        </a></li>
                    </ul>
                </li>
            </ul>
            
            <!-- Navegación secundaria -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="index.php?accion=crud_personas">
                        <i class="fas fa-users me-1"></i>Personas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?accion=crud_eventos">
                        <i class="fas fa-calendar me-1"></i>Eventos
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Breadcrumb -->
<div class="breadcrumb-section">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="index.php?accion=qr_dashboard">
                    <i class="fas fa-qrcode me-1"></i>Sistema QR
                </a>
            </li>
            <?php
            $breadcrumbs = [
                'qr_dashboard' => 'Dashboard',
                'qr_generar' => 'Generar Individual',
                'qr_generar_masivo' => 'Generar Masivo',
                'qr_lista' => 'Lista de QR',
                'qr_estadisticas' => 'Estadísticas'
            ];
            
            if (isset($breadcrumbs[$currentAction])) {
                echo '<li class="breadcrumb-item active">' . $breadcrumbs[$currentAction] . '</li>';
            }
            ?>
        </ol>
    </nav>
</div>

<!-- Mensajes del sistema se manejan en cada vista individual -->