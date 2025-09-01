<?php
// Archivo de prueba para verificar configuración de subida de archivos
echo "<h2>Configuración de PHP para subida de archivos:</h2>";
echo "<ul>";
echo "<li>upload_max_filesize: " . ini_get('upload_max_filesize') . "</li>";
echo "<li>post_max_size: " . ini_get('post_max_size') . "</li>";
echo "<li>max_execution_time: " . ini_get('max_execution_time') . "</li>";
echo "<li>memory_limit: " . ini_get('memory_limit') . "</li>";
echo "<li>max_input_time: " . ini_get('max_input_time') . "</li>";
echo "</ul>";

echo "<h2>Información del servidor:</h2>";
echo "<ul>";
echo "<li>PHP Version: " . phpversion() . "</li>";
echo "<li>Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "</li>";
echo "</ul>";

echo "<h2>Prueba de subida de archivo:</h2>";
if ($_FILES) {
    echo "<pre>";
    print_r($_FILES);
    echo "</pre>";
    
    if (isset($_FILES['archivo'])) {
        echo "<h3>Detalles del archivo:</h3>";
        echo "<ul>";
        echo "<li>Nombre: " . $_FILES['archivo']['name'] . "</li>";
        echo "<li>Tamaño: " . $_FILES['archivo']['size'] . " bytes</li>";
        echo "<li>Tipo: " . $_FILES['archivo']['type'] . "</li>";
        echo "<li>Error: " . $_FILES['archivo']['error'] . "</li>";
        echo "<li>Archivo temporal: " . $_FILES['archivo']['tmp_name'] . "</li>";
        echo "</ul>";
        
        if ($_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
            echo "<p style='color: green;'>✓ Archivo subido correctamente</p>";
        } else {
            echo "<p style='color: red;'>✗ Error en la subida del archivo</p>";
        }
    }
}
?>

<form action="test_upload.php" method="post" enctype="multipart/form-data">
    <input type="file" name="archivo" accept=".mp4">
    <input type="submit" value="Probar subida">
</form>
