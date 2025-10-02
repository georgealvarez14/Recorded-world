<?php
// Verificar que el usuario es administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'ADM') {
    header('Location: index.php?accion=login');
    exit;
}

// Obtener datos para los selectores
$stmt_grados = $pdo->query("SELECT * FROM grado ORDER BY descripcion");
$grados = $stmt_grados->fetchAll();

$stmt_ciudades = $pdo->query("SELECT * FROM ciudad ORDER BY descripcion");
$ciudades = $stmt_ciudades->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Persona - Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --info-color: #17a2b8;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: rgba(44, 62, 80, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }

        .main-container {
            margin-top: 2rem;
        }

        .page-header {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .form-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .form-label {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .required-field::after {
            content: " *";
            color: var(--danger-color);
        }

        .btn-submit {
            background: linear-gradient(45deg, var(--success-color), #2ecc71);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 2rem;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: white;
        }

        .btn-cancel {
            background: linear-gradient(45deg, #6c757d, #495057);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 2rem;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-cancel:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: white;
        }

        .conditional-fields {
            display: none;
            background: rgba(52, 152, 219, 0.05);
            border-radius: 10px;
            padding: 1.5rem;
            margin-top: 1rem;
        }

        .conditional-fields.show {
            display: block;
        }

        .photo-upload-container {
            position: relative;
        }

        .photo-preview {
            text-align: center;
            padding: 1rem;
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            background: rgba(52, 152, 219, 0.05);
        }

        .preview-image {
            max-width: 150px;
            max-height: 150px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            object-fit: cover;
        }

        .form-control[type="file"] {
            padding: 0.5rem;
        }

        .form-control[type="file"]::-webkit-file-upload-button {
            background: linear-gradient(45deg, var(--secondary-color), #5dade2);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 0.5rem 1rem;
            margin-right: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-control[type="file"]::-webkit-file-upload-button:hover {
            background: linear-gradient(45deg, #2980b9, var(--secondary-color));
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-crown me-2"></i>Sistema de Eventos - ADMIN
            </a>
            
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php?accion=inicio">
                    <i class="fas fa-home me-2"></i>Dashboard
                </a>
                <span class="navbar-text me-3">
                    <i class="fas fa-user-shield me-2"></i>
                    <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>
                </span>
                <a class="nav-link" href="index.php?accion=logout">
                    <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <div class="container main-container">
        <!-- Mensajes -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $_SESSION['error']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Header de la página -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="mb-2">
                        <i class="fas fa-user-plus me-3"></i>Crear Nueva Persona
                    </h1>
                    <p class="text-muted mb-0">Registra una nueva persona en el sistema educativo</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="index.php?accion=crud_personas" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-left me-2"></i>Volver a Lista
                    </a>
                </div>
            </div>
        </div>

        <!-- Formulario -->
        <div class="form-card">
            <form method="POST" action="index.php?accion=guardar_persona_admin" id="personaForm" enctype="multipart/form-data">
                <div class="row">
                    <!-- Información Básica -->
                    <div class="col-md-6">
                        <h5 class="mb-4">
                            <i class="fas fa-user me-2"></i>Información Básica
                        </h5>
                        
                        <div class="mb-3">
                            <label for="nombre" class="form-label required-field">Nombre Completo</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label required-field">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="tel" class="form-control" id="telefono" name="telefono">
                        </div>
                        
                        <div class="mb-3">
                            <label for="ciudad" class="form-label">Ciudad</label>
                            <select class="form-select" id="ciudad" name="ciudad">
                                <option value="">Seleccionar ciudad...</option>
                                <?php foreach ($ciudades as $ciudad): ?>
                                    <option value="<?php echo $ciudad['cod_ciudad']; ?>">
                                        <?php echo htmlspecialchars($ciudad['descripcion']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="foto_persona" class="form-label">
                                <i class="fas fa-camera me-2"></i>Foto de Perfil
                            </label>
                            <div class="photo-upload-container">
                                <input type="file" class="form-control" id="foto_persona" name="foto_persona" 
                                       accept="image/jpeg,image/png,image/gif" onchange="previewPhoto(this)">
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 5MB
                                </div>
                                <div id="photo-preview" class="photo-preview mt-2" style="display: none;">
                                    <img id="preview-img" src="" alt="Vista previa" class="preview-image">
                                    <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removePhoto()">
                                        <i class="fas fa-trash me-1"></i>Eliminar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Información Académica -->
                    <div class="col-md-6">
                        <h5 class="mb-4">
                            <i class="fas fa-graduation-cap me-2"></i>Información Académica
                        </h5>
                        
                        <div class="mb-3">
                            <label for="tipo" class="form-label required-field">Tipo de Persona</label>
                            <select class="form-select" id="tipo" name="tipo" required onchange="mostrarCamposAdicionales()">
                                <option value="">Seleccionar tipo...</option>
                                <option value="ADM">Administrador</option>
                                <option value="DOC">Docente</option>
                                <option value="EST">Estudiante</option>
                                <option value="ACU">Acudiente</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label required-field">Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" 
                                   value="123456" required>
                            <div class="form-text">Contraseña por defecto: 123456</div>
                        </div>
                        
                        <!-- Campos adicionales para estudiantes -->
                        <div id="camposEstudiante" class="conditional-fields">
                            <div class="mb-3">
                                <label for="grado" class="form-label">Grado</label>
                                <select class="form-select" id="grado" name="grado">
                                    <option value="">Seleccionar grado...</option>
                                    <?php foreach ($grados as $grado): ?>
                                        <option value="<?php echo $grado['cod_grado']; ?>">
                                            <?php echo htmlspecialchars($grado['descripcion']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="grupo" class="form-label">Grupo</label>
                                <input type="text" class="form-control" id="grupo" name="grupo" 
                                       placeholder="Ej: A, B, C...">
                            </div>
                        </div>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <!-- Botones -->
                <div class="row">
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-submit w-100">
                            <i class="fas fa-save me-2"></i>Crear Persona
                        </button>
                    </div>
                    <div class="col-md-6">
                        <a href="index.php?accion=crud_personas" class="btn btn-cancel w-100">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function mostrarCamposAdicionales() {
            const tipo = document.getElementById('tipo').value;
            const camposEstudiante = document.getElementById('camposEstudiante');
            
            if (tipo === 'EST') {
                camposEstudiante.classList.add('show');
            } else {
                camposEstudiante.classList.remove('show');
            }
        }

        // Función para mostrar vista previa de la foto
        function previewPhoto(input) {
            const file = input.files[0];
            const preview = document.getElementById('photo-preview');
            const previewImg = document.getElementById('preview-img');
            
            if (file) {
                // Validar tipo de archivo
                const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Solo se permiten archivos JPG, PNG y GIF.');
                    input.value = '';
                    return;
                }
                
                // Validar tamaño (5MB máximo)
                if (file.size > 5 * 1024 * 1024) {
                    alert('El archivo excede el tamaño máximo de 5MB.');
                    input.value = '';
                    return;
                }
                
                // Mostrar vista previa
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        }
        
        // Función para eliminar foto
        function removePhoto() {
            document.getElementById('foto_persona').value = '';
            document.getElementById('photo-preview').style.display = 'none';
        }

        // Validación del formulario
        document.getElementById('personaForm').addEventListener('submit', function(e) {
            const nombre = document.getElementById('nombre').value.trim();
            const email = document.getElementById('email').value.trim();
            const tipo = document.getElementById('tipo').value;
            const foto = document.getElementById('foto_persona').files[0];
            
            if (!nombre || !email || !tipo) {
                e.preventDefault();
                alert('Por favor, complete todos los campos obligatorios.');
                return false;
            }
            
            // Validar email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Por favor, ingrese un email válido.');
                return false;
            }
            
            // Validar foto si se seleccionó
            if (foto) {
                const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(foto.type)) {
                    e.preventDefault();
                    alert('Solo se permiten archivos JPG, PNG y GIF para la foto.');
                    return false;
                }
                
                if (foto.size > 5 * 1024 * 1024) {
                    e.preventDefault();
                    alert('La foto excede el tamaño máximo de 5MB.');
                    return false;
                }
            }
        });
    </script>
</body>
</html>
