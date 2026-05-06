<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actividad 1</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Hotel Chonax</h1>
    </header>
    <img src="imagenes/img1.jpg" width="101.2%" id="img1">
    <p><strong>Servicios más populares</strong></p>
    <?php
        $servicios = [
            "Piscina interior", "Parking gratis", "WiFi gratis", "Habitaciones familiares", "Restaurante",
            "Spa y centro de bienestar", "Servicio de habitaciones", "Gimnasio", "Bar", "Desayuno excepcional"
        ];
        foreach ($servicios as $ser) {
            echo "$ser | ";
        }
    ?>
    <br><br>
    <table>
        <tr class="encabezadotabla">
            <th>Tipo de Habitación</th>
            <th>Número de Personas</th>
            <th></th>
        </tr>
        <tr>
            <td>
                <a href="">Suite Estándar</a> <br>
                Cama doble <img src="imagenes/logos/logo_cama.png" width="10px">
            </td>
            <td>
                <img src="imagenes/logos/logo_persona.png" width="15px">
                <img src="imagenes/logos/logo_persona.png" width="15px">
            </td>
            <td>
                <button>Mostrar precios</button>
            </td>
        </tr>
    </table>
</body>
</html>