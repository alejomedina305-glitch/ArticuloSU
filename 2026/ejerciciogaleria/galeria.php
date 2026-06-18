<?php
    if (isset($_FILES["imagen"])) {
        $nombre = $_POST["nombre"];
        $descripcion = $_POST["descripcion"];
        $archivo = $_FILES["imagen"];
        $extension = strtolower(pathinfo($archivo["name"], PATHINFO_EXTENSION));
        if ($extension == "jpg" || $extension == "jpeg" || $extension == "png") {
            if (!is_dir("Imagenes")) {
                mkdir("Imagenes");
            }
            $ruta = "Imagenes/" . basename($archivo["name"]);
            if (move_uploaded_file($archivo["tmp_name"], $ruta)) {
                file_put_contents (
                    "datos.txt",
                    $archivo["name"] . "|" . $nombre . "|" . $descripcion . PHP_EOL,
                    FILE_APPEND
                );
            } else {
                echo "Error al subir la imagen";
            }
        } else {
            echo "Solo se permiten archivos JPG, JPEG o PNG";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Galería de Fotos</h1>
    </header>
    <div class="galeria">
        <?php
            if (file_exists("datos.txt")) {
                $lineas = file("datos.txt");
                foreach ($lineas as $linea) {
                    $datos = explode("|", trim($linea));
                    if (count($datos) == 3) {
                        echo "
                        <div class='foto'>
                            <img src='Imagenes/$datos[0]' alt='$datos[1]'>
                            <h3>$datos[1]</h3>
                            <p>$datos[2]</p>
                        </div>
                        ";
                    }
                }
            }
        ?>
    </div><br>
    <a href="index.php">Subir otra imagen</a>
</body>
</html>