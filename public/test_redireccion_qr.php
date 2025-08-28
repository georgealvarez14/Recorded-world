<?php
session_start();

echo "<h1>🔍 Debug: Problema de Redirección QR</h1>";

// Verificar estado de la sesión
echo "<h3>📋 Estado de la Sesión:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Verificar si el usuario está logueado
if (isset($_SESSION['usuario_id'])) {
    echo "<p style='color: green;'>✅ Usuario ID: {$_SESSION['usuario_id']}</p>";
} else {
    echo "<p style='color: red;'>❌ No hay usuario_id en la sesión</p>";
}

// Verificar tipo de usuario
if (isset($_SESSION['usuario_tipo'])) {
    echo "<p style='color: green;'>✅ Tipo de Usuario: {$_SESSION['usuario_tipo']}</p>";
    
    if ($_SESSION['usuario_tipo'] === 'ADM') {
        echo "<p style='color: green;'>✅ Es Administrador</p>";
    } else {
        echo "<p style='color: red;'>❌ NO es Administrador (tipo: {$_SESSION['usuario_tipo']})</p>";
    }
} else {
    echo "<p style='color: red;'>❌ No hay usuario_tipo en la sesión</p>";
}

// Verificar si puede acceder a generar_qr
echo "<h3>🔐 Verificación de Acceso:</h3>";
if (isset($_SESSION['usuario_id']) && isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] === 'ADM') {
    echo "<p style='color: green;'>✅ Puede acceder a generar_qr</p>";
} else {
    echo "<p style='color: red;'>❌ NO puede acceder a generar_qr</p>";
}

// Probar acceso directo a la vista
echo "<h3>🧪 Prueba de Acceso Directo:</h3>";
if (file_exists('../src/vistas/admin/generar_qr.php')) {
    echo "<p style='color: green;'>✅ generar_qr.php existe</p>";
    
    // Verificar que no haya errores de sintaxis
    $content = file_get_contents('../src/vistas/admin/generar_qr.php');
    if ($content !== false) {
        echo "<p style='color: green;'>✅ Se puede leer el archivo</p>";
    } else {
        echo "<p style='color: red;'>❌ No se puede leer el archivo</p>";
    }
} else {
    echo "<p style='color: red;'>❌ generar_qr.php no existe</p>";
}

// Verificar la ruta en index.php
echo "<h3>🔍 Verificación de Rutas:</h3>";
if (file_exists('index.php')) {
    echo "<p style='color: green;'>✅ index.php existe</p>";
    
    // Buscar la ruta generar_qr
    $content = file_get_contents('index.php');
    if (strpos($content, "case 'generar_qr':") !== false) {
        echo "<p style='color: green;'>✅ Ruta 'generar_qr' encontrada en index.php</p>";
    } else {
        echo "<p style='color: red;'>❌ Ruta 'generar_qr' NO encontrada en index.php</p>";
    }
    
    // Buscar la ruta generar_qr_masivo_grado
    if (strpos($content, "case 'generar_qr_masivo_grado':") !== false) {
        echo "<p style='color: green;'>✅ Ruta 'generar_qr_masivo_grado' encontrada en index.php</p>";
    } else {
        echo "<p style='color: red;'>❌ Ruta 'generar_qr_masivo_grado' NO encontrada en index.php</p>";
    }
} else {
    echo "<p style='color: red;'>❌ index.php no existe</p>";
}

// Simular el proceso de generación de QR
echo "<h3>🧪 Simulación de Proceso QR:</h3>";
if (isset($_SESSION['usuario_id']) && isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] === 'ADM') {
    echo "<p>Simulando proceso de generación de QR...</p>";
    
    // Simular datos POST
    $_POST['accion'] = 'generar_qr_masivo_grado';
    $_POST['cod_grado'] = '001';
    
    echo "<p><strong>Datos POST simulados:</strong></p>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    echo "<p><strong>Redirección esperada:</strong> index.php?accion=generar_qr</p>";
    
} else {
    echo "<p style='color: red;'>❌ No se puede simular el proceso (no es administrador)</p>";
}

// Enlaces de prueba
echo "<hr>";
echo "<h3>🎯 Enlaces de Prueba:</h3>";
echo "<ul>";
echo "<li><a href='index.php?accion=generar_qr'>🔧 Ir a Sistema de QR (Admin)</a></li>";
echo "<li><a href='index.php?accion=login'>🔐 Ir a Login</a></li>";
echo "<li><a href='index.php?accion=inicio'>🏠 Ir a Inicio</a></li>";
echo "<li><a href='index_simple.php'>📱 Dashboard Simple</a></li>";
echo "</ul>";

// Verificar si hay algún problema con las cookies o sesiones
echo "<h3>🍪 Información de Cookies y Sesiones:</h3>";
echo "<p><strong>ID de Sesión:</strong> " . session_id() . "</p>";
echo "<p><strong>Nombre de Sesión:</strong> " . session_name() . "</p>";
echo "<p><strong>Estado de Sesión:</strong> " . (session_status() === PHP_SESSION_ACTIVE ? 'Activa' : 'Inactiva') . "</p>";

// Verificar configuración de PHP
echo "<h3>⚙️ Configuración de PHP:</h3>";
echo "<p><strong>session.cookie_lifetime:</strong> " . ini_get('session.cookie_lifetime') . "</p>";
echo "<p><strong>session.gc_maxlifetime:</strong> " . ini_get('session.gc_maxlifetime') . "</p>";
echo "<p><strong>session.use_cookies:</strong> " . ini_get('session.use_cookies') . "</p>";

?>
