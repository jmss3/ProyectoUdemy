<?php

$mysqli = mysqli_connect("localhost", "root", "", "phptube");

if ($mysqli == false) {
    echo "no se pudo conectar con BD";
    die();
}


function graba_imagen($archivo)
{
    $mysqli = $GLOBALS['mysqli'];
    $msg = "";
    $target_dir = "archivos/";
    $target_file = $target_dir . basename($_FILES['archivo']['name']);
    $uploadOk = 1;
    $imagefiletype = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if (isset($_POST["submit"])) {
        $check = getimagesize($archivo['archivo']['tmp_name']);

        if ($check !== false) {
            $uploadOk = 1;
        } else {
            $msg .= "Sube una imagen<br>";
            $uploadOk = 0;
        }
    }

    if(file_exists($target_file)){

        $msg.= "La image ya existe.<br>";
        $uploadOk=1;
    }

    if ($archivo ['archivo']['size'] > 500000){
        $msg.="La imagen es muy pesada<br>";
        $uploadOk=0;
    }

    if($imagefiletype !="jpg" && $imagefiletype !="png" && $imagefiletype !="jpeg" && $imagefiletype !="gif") {
        $msg.="Solo se admiten archivos JPG, JPEG, PNG & GIF<br>";  
        $uploadOk=0;
    }

    if($uploadOk==0){
        $msg.="La imagen no se pudo subir<br>";
    }else{
        if (move_uploaded_file($archivo['archivo']['tmp_name'], $target_file)) {
            $msg.= "Archivo ".basename($archivo['archivo']['name']). " subido con exito.<br>";

            $mysqli->query("UPDATE usuarios SET usuarios_imagen = '" .$target_file. "' WHERE usuarios_id = '" . $_SESSION['usuarios_id'] . "' ");

        } else {
            $msg.= "Algo salió mal...<br>";
        }
    }
    return $msg;
}

function obtener_imagen_usuario(){

    $mysqli= $GLOBALS['mysqli'];

    $consulta = "SELECT usuarios_imagen FROM usuarios WHERE usuarios_id ='".$_SESSION['usuarios_id']."'  ";
    $resultado = $mysqli->query($consulta);
    $fila=$resultado->fetch_assoc();

    $ruta=$fila['usuarios_imagen'];
    return $ruta;

    
}

function graba_video($archivo)
{
    $mysqli = $GLOBALS['mysqli'];
    $msg = "";
    $target_dir = "archivos/";
    $target_file = $target_dir . basename($_FILES['archivo']['name']);
    $uploadOk = 1;
    $videofiletype = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Verificar si se subió un archivo
    if (!isset($archivo['archivo']) || $archivo['archivo']['error'] !== UPLOAD_ERR_OK) {
        $msg .= "Error al subir el archivo: ";
        switch($archivo['archivo']['error']) {
            case UPLOAD_ERR_INI_SIZE:
                $msg .= "El archivo excede el tamaño máximo permitido por PHP<br>";
                break;
            case UPLOAD_ERR_FORM_SIZE:
                $msg .= "El archivo excede el tamaño máximo permitido por el formulario<br>";
                break;
            case UPLOAD_ERR_PARTIAL:
                $msg .= "El archivo se subió parcialmente<br>";
                break;
            case UPLOAD_ERR_NO_FILE:
                $msg .= "No se subió ningún archivo<br>";
                break;
            default:
                $msg .= "Error desconocido<br>";
        }
        $uploadOk = 0;
    }

    // Verificar si el archivo temporal existe
    if ($uploadOk && !file_exists($archivo['archivo']['tmp_name'])) {
        $msg .= "El archivo temporal no existe<br>";
        $uploadOk = 0;
    }

    // Verificar si es un video válido (verificar que no esté vacío)
    if ($uploadOk) {
        $check = filesize($archivo['archivo']['tmp_name']);
        if ($check === false || $check == 0) {
            $msg .= "Sube un video válido (archivo vacío o corrupto)<br>";
            $uploadOk = 0;
        }
    }

    if($uploadOk && file_exists($target_file)){
        $msg.= "El video ya existe.<br>";
        $uploadOk=0;
    }

    // Tamaño máximo 5MB
    if ($uploadOk && $archivo['archivo']['size'] > 100000000){
        $msg.="El video es muy pesado (máximo 5MB)<br>";
        $uploadOk=0;
    }

    // Solo permitir MP4
    if($uploadOk && $videofiletype != "mp4") {
        $msg.="Solo se admiten archivos MP4<br>";  
        $uploadOk=0;
    }

    if($uploadOk==0){
        $msg.="El video no se pudo subir<br>";
    }else{
        // Crear directorio si no existe
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        
        if (move_uploaded_file($archivo['archivo']['tmp_name'], $target_file)) {
            $msg.= "Archivo ".basename($archivo['archivo']['name']). " subido con éxito.<br>";

            // Verificar si la tabla videos existe
            $table_check = $mysqli->query("SHOW TABLES LIKE 'videos'");
            if ($table_check->num_rows == 0) {
                // Crear la tabla si no existe
                $create_table = "CREATE TABLE videos (
                    videos_id INT AUTO_INCREMENT PRIMARY KEY,
                    videos_url VARCHAR(255) NOT NULL,
                    videos_usuario_id INT NOT NULL,
                    videos_fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (videos_usuario_id) REFERENCES usuarios(usuarios_id)
                )";
                
                if ($mysqli->query($create_table)) {
                    $msg .= "Tabla videos creada correctamente.<br>";
                } else {
                    $msg .= "Error al crear la tabla videos: " . $mysqli->error . "<br>";
                    return $msg;
                }
            }

            // Insertar en base de datos
            $stmt = $mysqli->prepare("INSERT INTO videos (videos_url, videos_usuario_id) VALUES (?, ?)");
            if ($stmt) {
                $stmt->bind_param("si", $target_file, $_SESSION['usuarios_id']);
                
                if($stmt->execute()) {
                    $msg.= "Video registrado correctamente en la base de datos.<br>";
                } else {
                    $msg.= "Error al registrar el video en la base de datos: " . $stmt->error . "<br>";
                }
                $stmt->close();
            } else {
                $msg.= "Error al preparar la consulta: " . $mysqli->error . "<br>";
            }
        } else {
            $msg.= "Error al subir el archivo al servidor.<br>";
        }
    }
    return $msg;
}


?>

