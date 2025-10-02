<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Caritas - Recorded World</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 sidebar">
                <div class="text-center mb-4">
                    <h4 class="text-white">😊 Sistema de Caritas</h4>
                    <p class="text-white-50">Feedback Visual</p>
                </div>
                
                <nav class="nav flex-column">
                    <a class="nav-link active" href="#demo">Demo de Caritas</a>
                    <a class="nav-link" href="#alertas">Alertas con Caritas</a>
                    <a class="nav-link" href="#botones">Botones con Caritas</a>
                    <a class="nav-link" href="#flotantes">Caritas Flotantes</a>
                </nav>
            </div>
            
            <!-- Contenido Principal -->
            <div class="col-md-9">
                <div class="container-fluid py-4">
                    <!-- Header -->
                    <div class="welcome-section">
                        <h1>😊 Sistema de Caritas de Feedback</h1>
                        <p>Demostración del sistema de caritas para feedback visual en el sistema</p>
                    </div>

                    <!-- Contenedor para alertas -->
                    <div id="alerts-container"></div>
                    
                    <!-- Contenedor para caritas grandes -->
                    <div id="face-container"></div>

                    <!-- Demo de Caritas -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3>🎭 Demo de Caritas</h3>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <button class="btn btn-success btn-face w-100" data-face-test="success" data-face-message="¡Operación exitosa!">
                                                <span class="face-icon face-happy">😊</span>
                                                Carita Feliz
                                            </button>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <button class="btn btn-danger btn-face w-100" data-face-test="error" data-face-message="¡Error en la operación!">
                                                <span class="face-icon face-sad">😢</span>
                                                Carita Triste
                                            </button>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <button class="btn btn-warning btn-face w-100" data-face-test="warning" data-face-message="¡Advertencia!">
                                                <span class="face-icon face-warning">😟</span>
                                                Carita Advertencia
                                            </button>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <button class="btn btn-info btn-face w-100" data-face-test="info" data-face-message="Información importante">
                                                <span class="face-icon face-neutral">😐</span>
                                                Carita Neutral
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Alertas con Caritas -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3>🚨 Alertas con Caritas</h3>
                                </div>
                                <div class="card-body">
                                    <div class="alert alert-success-face alert-with-face">
                                        <span class="face-icon face-happy">😊</span>
                                        <span>¡Operación completada exitosamente!</span>
                                    </div>
                                    
                                    <div class="alert alert-danger-face alert-with-face">
                                        <span class="face-icon face-sad">😢</span>
                                        <span>Error: No se pudo completar la operación</span>
                                    </div>
                                    
                                    <div class="alert alert-warning-face alert-with-face">
                                        <span class="face-icon face-warning">😟</span>
                                        <span>Advertencia: Verifica los datos ingresados</span>
                                    </div>
                                    
                                    <div class="alert alert-info-face alert-with-face">
                                        <span class="face-icon face-neutral">😐</span>
                                        <span>Información: Sistema funcionando correctamente</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones con Caritas -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3>🔘 Botones con Caritas</h3>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <button class="btn btn-success btn-face w-100" onclick="showHappyFace('¡Guardado correctamente!')">
                                                <span class="face-icon face-happy">😊</span>
                                                Guardar
                                            </button>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <button class="btn btn-danger btn-face w-100" onclick="showSadFace('¡Error al eliminar!')">
                                                <span class="face-icon face-sad">😢</span>
                                                Eliminar
                                            </button>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <button class="btn btn-warning btn-face w-100" onclick="showWarningFace('¡Revisa los datos!')">
                                                <span class="face-icon face-warning">😟</span>
                                                Validar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Caritas Flotantes -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3>🎈 Caritas Flotantes</h3>
                                </div>
                                <div class="card-body">
                                    <p>Las caritas flotantes aparecen en la esquina superior derecha:</p>
                                    <div class="row">
                                        <div class="col-md-3 mb-2">
                                            <button class="btn btn-success w-100" onclick="faceFeedback.showFloatingFace('success', '¡Éxito flotante!')">
                                                😊 Flotante Feliz
                                            </button>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <button class="btn btn-danger w-100" onclick="faceFeedback.showFloatingFace('error', '¡Error flotante!')">
                                                😢 Flotante Triste
                                            </button>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <button class="btn btn-warning w-100" onclick="faceFeedback.showFloatingFace('warning', '¡Advertencia flotante!')">
                                                😟 Flotante Advertencia
                                            </button>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <button class="btn btn-info w-100" onclick="faceFeedback.showFloatingFace('info', '¡Info flotante!')">
                                                😐 Flotante Neutral
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Caritas Grandes -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3>🎭 Caritas Grandes</h3>
                                </div>
                                <div class="card-body">
                                    <p>Caritas grandes para mensajes importantes:</p>
                                    <div class="row">
                                        <div class="col-md-3 mb-2">
                                            <button class="btn btn-success w-100" onclick="faceFeedback.showLargeFace('success', '¡Operación exitosa!')">
                                                😊 Grande Feliz
                                            </button>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <button class="btn btn-danger w-100" onclick="faceFeedback.showLargeFace('error', '¡Error crítico!')">
                                                😢 Grande Triste
                                            </button>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <button class="btn btn-warning w-100" onclick="faceFeedback.showLargeFace('warning', '¡Advertencia importante!')">
                                                😟 Grande Advertencia
                                            </button>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <button class="btn btn-info w-100" onclick="faceFeedback.showLargeFace('info', '¡Información clave!')">
                                                😐 Grande Neutral
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Formulario de Prueba -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3>📝 Formulario de Prueba</h3>
                                </div>
                                <div class="card-body">
                                    <form data-face-feedback>
                                        <div class="mb-3">
                                            <label for="nombre" class="form-label">Nombre</label>
                                            <input type="text" class="form-control" id="nombre" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" class="form-control" id="email" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="mensaje" class="form-label">Mensaje</label>
                                            <textarea class="form-control" id="mensaje" rows="3" required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-face">
                                            <span class="face-icon face-happy">😊</span>
                                            Enviar Formulario
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Código de Ejemplo -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3>💻 Código de Ejemplo</h3>
                                </div>
                                <div class="card-body">
                                    <h5>JavaScript:</h5>
                                    <pre><code>// Mostrar carita feliz
showHappyFace('¡Operación exitosa!');

// Mostrar carita triste
showSadFace('¡Error en la operación!');

// Mostrar carita de advertencia
showWarningFace('¡Revisa los datos!');

// Mostrar carita neutral
showNeutralFace('Información importante');

// Caritas flotantes
faceFeedback.showFloatingFace('success', '¡Éxito!');
faceFeedback.showFloatingFace('error', '¡Error!');

// Caritas grandes
faceFeedback.showLargeFace('success', '¡Operación exitosa!');
faceFeedback.showLargeFace('error', '¡Error crítico!');</code></pre>
                                    
                                    <h5>HTML:</h5>
                                    <pre><code>&lt;!-- Alerta con carita --&gt;
&lt;div class="alert alert-success-face alert-with-face"&gt;
    &lt;span class="face-icon face-happy"&gt;😊&lt;/span&gt;
    &lt;span&gt;¡Operación exitosa!&lt;/span&gt;
&lt;/div&gt;

&lt;!-- Botón con carita --&gt;
&lt;button class="btn btn-success btn-face"&gt;
    &lt;span class="face-icon face-happy"&gt;😊&lt;/span&gt;
    Guardar
&lt;/button&gt;</code></pre>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/faces.js"></script>
    
    <script>
        // Ejemplos adicionales de uso
        document.addEventListener('DOMContentLoaded', function() {
            // Mostrar mensaje de bienvenida
            setTimeout(() => {
                faceFeedback.showFloatingFace('success', '¡Bienvenido al sistema de caritas!');
            }, 1000);
        });
    </script>
</body>
</html>
