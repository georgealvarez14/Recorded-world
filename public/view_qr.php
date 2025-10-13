<?php
/**
 * Visor de QR - Redirige a la URL correcta
 */

// Obtener parámetros
$tipo = $_GET['tipo'] ?? 'personas';
$archivo = $_GET['archivo'] ?? '';

if (!$archivo) {
    http_response_code(404);
    echo "Archivo no especificado";
    exit;
}

// Construir la URL correcta
$url_correcta = "uploads/qr/{$tipo}/{$archivo}";

// Verificar que el archivo existe
if (!file_exists($url_correcta)) {
    http_response_code(404);
    echo "Archivo no encontrado: {$url_correcta}";
    exit;
}

// Redirigir a la URL correcta
header("Location: ../{$url_correcta}");
exit;
?>


