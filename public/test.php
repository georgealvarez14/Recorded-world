<?php
echo "<h1>¡PHP está funcionando!</h1>";
echo "<p>Fecha y hora actual: " . date('Y-m-d H:i:s') . "</p>";
echo "<p>Versión de PHP: " . phpversion() . "</p>";
echo "<p>Directorio actual: " . __DIR__ . "</p>";
echo "<p>Archivos en el directorio:</p>";
echo "<ul>";
$files = scandir(__DIR__);
foreach($files as $file) {
    if($file != '.' && $file != '..') {
        echo "<li>$file</li>";
    }
}
echo "</ul>";
?>
