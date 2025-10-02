<?php
/**
 * Navegación específica para acudientes
 * Proporciona un menú de navegación consistente y organizado
 */
?>

<!-- Navegación Principal para Acudientes -->
<nav class="navbar navbar-expand-lg navbar-dark bg-warning">
    <div class="container">
        <a class="navbar-brand" href="index.php?accion=dashboard_acudiente">
            <i class="fas fa-users"></i> Panel de Acudiente
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAcudiente">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarAcudiente">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php?accion=dashboard_acudiente">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="estudiantesDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-graduate"></i> Mis Estudiantes
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="index.php?accion=dashboard_acudiente">
                            <i class="fas fa-list"></i> Ver Todos
                        </a></li>
                        <?php
                        // Obtener lista de estudiantes para el menú
                        if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_tipo'] === 'ACU') {
                            try {
                                require_once '../src/controllers/AcudienteController.php';
                                $acudienteController = new AcudienteController();
                                $estudiantes = $acudienteController->getEstudiantes($_SESSION['usuario_id']);
                                
                                foreach (array_slice($estudiantes, 0, 5) as $estudiante) {
                                    echo '<li><a class="dropdown-item" href="index.php?accion=ver_estudiante_acudiente&id=' . $estudiante['id_user'] . '">';
                                    echo '<i class="fas fa-user"></i> ' . htmlspecialchars($estudiante['nom_user']);
                                    echo '</a></li>';
                                }
                                
                                if (count($estudiantes) > 5) {
                                    echo '<li><hr class="dropdown-divider"></li>';
                                    echo '<li><a class="dropdown-item" href="index.php?accion=dashboard_acudiente">';
                                    echo '<i class="fas fa-ellipsis-h"></i> Ver todos los estudiantes';
                                    echo '</a></li>';
                                }
                            } catch (Exception $e) {
                                echo '<li><span class="dropdown-item-text text-muted">Error cargando estudiantes</span></li>';
                            }
                        }
                        ?>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?accion=eventos">
                        <i class="fas fa-calendar"></i> Eventos
                    </a>
                </li>
            </ul>
            
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="perfilDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="index.php?accion=editar_perfil_acudiente">
                            <i class="fas fa-user-edit"></i> Editar Perfil
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="index.php?accion=logout">
                            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                        </a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Breadcrumb Navigation -->
<?php if (isset($breadcrumb) && !empty($breadcrumb)): ?>
<nav aria-label="breadcrumb" class="bg-light py-2">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="index.php?accion=dashboard_acudiente">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </li>
            <?php foreach ($breadcrumb as $item): ?>
                <?php if (isset($item['url'])): ?>
                    <li class="breadcrumb-item">
                        <a href="<?php echo $item['url']; ?>">
                            <?php echo htmlspecialchars($item['title']); ?>
                        </a>
                    </li>
                <?php else: ?>
                    <li class="breadcrumb-item active" aria-current="page">
                        <?php echo htmlspecialchars($item['title']); ?>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ol>
    </div>
</nav>
<?php endif; ?>

<!-- Mensajes de notificación -->
<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <div class="container">
            <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <div class="container">
            <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['info'])): ?>
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <div class="container">
            <i class="fas fa-info-circle"></i> <?php echo $_SESSION['info']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php unset($_SESSION['info']); ?>
<?php endif; ?>
