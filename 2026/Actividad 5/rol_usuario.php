<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actividad 2</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php
        $tipoUsuario = "estudiante";
        switch ($tipoUsuario) {
            case "admin": ?>
                <table border="1">
                    <tr>
                        <th>Foto</th>
                        <th>Nombre</th>
                        <th>Rol</th>
                    </tr>
                    <tr>
                        <td><img src="imagenes/img1.avif"></td>
                        <td>Olivia Rodrigo</td>
                        <td>Admin</td>
                    </tr>
                </table>
                <?php
                break;
            case "docente": ?>
                <table border="1">
                    <tr>
                        <th>Foto</th>
                        <th>Nombre</th>
                        <th>Rol</th>
                        <th>Materia</th>
                    </tr>
                    <tr>
                        <td><img src="imagenes/img1.avif"></td>
                        <td>María Bouvier</td>
                        <td>Docente</td>
                        <td>APT</td>
                    </tr>
                </table>
                <?php
                break;
            case "estudiante": ?>
                <table border="1">
                    <tr>
                        <th>Foto</th>
                        <th>Nombre</th>
                        <th>Rol</th>
                        <th>Grado</th>
                    </tr>
                    <tr>
                        <td><img src="imagenes/img1.avif"></td>
                        <td>Carolina Correa</td>
                        <td>Estudiante</td>
                        <td>7°A</td>
                    </tr>
                </table>
                <?php
                break;
        }
    ?>
</body>
</html>