<?php
/**
 * Vista de Lista de QR
 * Diseño sencillo y limpio
 */

// Incluir controlador
require_once __DIR__ . '/../../controllers/QRSystemController.php';
$qrSystem = new QRSystemController($pdo);

// Obtener tipo de QR
$tipo = $_GET['tipo'] ?? 'personas';
$filtro = $_GET['filtro'] ?? null;

// Obtener lista de QR
$listaQR = $qrSystem->obtenerListaQR($tipo, $filtro);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de QR - <?php echo ucfirst($tipo); ?></title>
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
            background: white;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .header-title {
            font-size: 1.8rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
        }

        .header-title i {
            margin-right: 12px;
            color: #007bff;
        }

        .header-subtitle {
            color: #6c757d;
            font-size: 1rem;
            margin-bottom: 15px;
        }

        .type-selector {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-type {
            border-radius: 6px;
            padding: 8px 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid #dee2e6;
            text-decoration: none;
        }

        .btn-type.active {
            background: #007bff;
            color: white;
            border-color: #007bff;
        }

        .btn-type:not(.active) {
            background: white;
            color: #007bff;
            border-color: #dee2e6;
        }

        .btn-type:hover {
            text-decoration: none;
            transform: translateY(-1px);
        }

        .filters-section {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .filter-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
        }

        .filter-title i {
            margin-right: 8px;
            color: #007bff;
        }

        .filter-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-filter {
            border-radius: 6px;
            padding: 6px 12px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid #dee2e6;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .btn-filter.active {
            background: #007bff;
            color: white;
            border-color: #007bff;
        }

        .btn-filter:not(.active) {
            background: white;
            color: #6c757d;
            border-color: #dee2e6;
        }

        .btn-filter:hover {
            text-decoration: none;
            transform: translateY(-1px);
        }

        .qr-list {
            background: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .qr-item {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .qr-item:hover {
            border-left-color: #007bff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .qr-item:last-child {
            margin-bottom: 0;
        }

        .qr-content {
            display: grid;
            grid-template-columns: 60px 1fr auto;
            gap: 15px;
            align-items: center;
        }

        .qr-image {
            width: 60px;
            height: 60px;
            border-radius: 6px;
            object-fit: cover;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .qr-info {
            flex: 1;
        }

        .qr-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 6px;
        }

        .qr-details {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .qr-detail {
            display: flex;
            align-items: center;
            color: #6c757d;
            font-size: 0.85rem;
        }

        .qr-detail i {
            margin-right: 6px;
            width: 12px;
            text-align: center;
        }

        .qr-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            margin-left: 8px;
        }

        .badge-est { background: #e3f2fd; color: #1976d2; }
        .badge-doc { background: #e8f5e8; color: #388e3c; }
        .badge-acu { background: #fff3e0; color: #f57c00; }
        .badge-adm { background: #fce4ec; color: #c2185b; }

        .qr-actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .btn-action {
            border-radius: 6px;
            padding: 6px 12px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 100px;
            font-size: 0.85rem;
        }

        .btn-action:hover {
            transform: translateY(-1px);
            text-decoration: none;
        }

        .btn-action i {
            margin-right: 6px;
        }

        .btn-view {
            background: #17a2b8;
            color: white;
        }

        .btn-download {
            background: #28a745;
            color: white;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .empty-state h5 {
            font-size: 1.3rem;
            margin-bottom: 8px;
            color: #2c3e50;
        }

        .empty-state p {
            font-size: 1rem;
            margin-bottom: 20px;
        }

        .btn-generate {
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-generate:hover {
            background: #0056b3;
            color: white;
            text-decoration: none;
        }

        .btn-generate i {
            margin-right: 8px;
        }

        @media (max-width: 768px) {
            .qr-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .qr-actions {
                flex-direction: row;
                justify-content: center;
                flex-wrap: wrap;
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
                <i class="fas fa-list"></i>
                Lista de QR - <?php echo ucfirst($tipo); ?>
            </h1>
            <p class="header-subtitle"><?php echo count($listaQR); ?> QR encontrados</p>
            
            <div class="type-selector">
                <a href="index.php?accion=qr_lista&tipo=personas" 
                   class="btn btn-type <?php echo $tipo === 'personas' ? 'active' : ''; ?>">
                    <i class="fas fa-users me-1"></i>Personas
                </a>
                <a href="index.php?accion=qr_lista&tipo=eventos" 
                   class="btn btn-type <?php echo $tipo === 'eventos' ? 'active' : ''; ?>">
                    <i class="fas fa-calendar me-1"></i>Eventos
                </a>
            </div>
        </div>
        
        <!-- Filtros -->
        <?php if ($tipo === 'personas'): ?>
        <div class="filters-section">
            <h6 class="filter-title">
                <i class="fas fa-filter"></i>
                Filtrar por Tipo:
            </h6>
            <div class="filter-buttons">
                <a href="index.php?accion=qr_lista&tipo=personas" 
                   class="btn-filter <?php echo !$filtro ? 'active' : ''; ?>">
                    Todos
                </a>
                <a href="index.php?accion=qr_lista&tipo=personas&filtro=EST" 
                   class="btn-filter <?php echo $filtro === 'EST' ? 'active' : ''; ?>">
                    Estudiantes
                </a>
                <a href="index.php?accion=qr_lista&tipo=personas&filtro=DOC" 
                   class="btn-filter <?php echo $filtro === 'DOC' ? 'active' : ''; ?>">
                    Docentes
                </a>
                <a href="index.php?accion=qr_lista&tipo=personas&filtro=ACU" 
                   class="btn-filter <?php echo $filtro === 'ACU' ? 'active' : ''; ?>">
                    Acudientes
                </a>
                <a href="index.php?accion=qr_lista&tipo=personas&filtro=ADM" 
                   class="btn-filter <?php echo $filtro === 'ADM' ? 'active' : ''; ?>">
                    Administradores
                </a>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Lista de QR -->
        <div class="qr-list">
            <?php if (!empty($listaQR)): ?>
                <?php foreach ($listaQR as $qr): ?>
                    <div class="qr-item">
                        <div class="qr-content">
                            <div>
                                <?php if ($tipo === 'personas'): ?>
                                    <img src="uploads/qr/personas/<?php echo $qr['ruta_qr']; ?>" 
                                         class="qr-image" alt="QR Code">
                                <?php else: ?>
                                    <img src="uploads/qr/eventos/<?php echo $qr['ruta_qr']; ?>" 
                                         class="qr-image" alt="QR Code">
                                <?php endif; ?>
                            </div>
                            
                            <div class="qr-info">
                                <?php if ($tipo === 'personas'): ?>
                                    <div class="qr-name">
                                        <?php echo $qr['nombre_user'] . ' ' . $qr['apellido_user']; ?>
                                        <span class="qr-badge badge-<?php echo strtolower($qr['tipo_persona']); ?>">
                                            <?php echo $qr['tipo_persona']; ?>
                                        </span>
                                    </div>
                                    <div class="qr-details">
                                        <div class="qr-detail">
                                            <i class="fas fa-envelope"></i>
                                            <?php echo $qr['correo_user']; ?>
                                        </div>
                                        <div class="qr-detail">
                                            <i class="fas fa-graduation-cap"></i>
                                            <?php echo $qr['nombre_grado'] ?? 'Sin grado'; ?>
                                        </div>
                                        <div class="qr-detail">
                                            <i class="fas fa-calendar"></i>
                                            Generado: <?php echo date('d/m/Y H:i', strtotime($qr['fecha_generacion'])); ?>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="qr-name"><?php echo $qr['nombre_evento']; ?></div>
                                    <div class="qr-details">
                                        <div class="qr-detail">
                                            <i class="fas fa-calendar"></i>
                                            <?php echo $qr['fecha_evento']; ?>
                                        </div>
                                        <div class="qr-detail">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <?php echo $qr['ubicacion_evento']; ?>
                                        </div>
                                        <div class="qr-detail">
                                            <i class="fas fa-clock"></i>
                                            Generado: <?php echo date('d/m/Y H:i', strtotime($qr['fecha_generacion'])); ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="qr-actions">
                                <a href="uploads/qr/<?php echo $tipo; ?>/<?php echo $qr['ruta_qr']; ?>" 
                                   target="_blank" class="btn-action btn-view">
                                    <i class="fas fa-eye"></i>Ver
                                </a>
                                <a href="uploads/qr/<?php echo $tipo; ?>/<?php echo $qr['ruta_qr']; ?>" 
                                   download class="btn-action btn-download">
                                    <i class="fas fa-download"></i>Descargar
                                </a>
                                <button onclick="eliminarQR('<?php echo $tipo; ?>', '<?php echo $tipo === 'personas' ? $qr['id_user'] : $qr['id_evento']; ?>')" 
                                        class="btn-action btn-delete">
                                    <i class="fas fa-trash"></i>Eliminar
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-qrcode"></i>
                    <h5>No hay QR generados</h5>
                    <p>Genera algunos QR para verlos aquí</p>
                    <a href="index.php?accion=qr_generar_masivo" class="btn-generate">
                        <i class="fas fa-plus"></i>Generar QR
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function eliminarQR(tipo, id) {
            if (confirm('¿Estás seguro de eliminar este QR? Esta acción no se puede deshacer.')) {
                // Crear formulario para eliminar
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'index.php';
                
                const accion = document.createElement('input');
                accion.type = 'hidden';
                accion.name = 'accion';
                accion.value = 'qr_eliminar';
                
                const tipoInput = document.createElement('input');
                tipoInput.type = 'hidden';
                tipoInput.name = 'tipo';
                tipoInput.value = tipo;
                
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'id';
                idInput.value = id;
                
                form.appendChild(accion);
                form.appendChild(tipoInput);
                form.appendChild(idInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>