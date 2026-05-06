<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Foreach</h1>
    <h2>Ejercicio 1</h2>
    <p>
        Dado el siguiente array, mostrar todos los elementos:
        $nombres = ["Ana", "Luis", "Pedro", "María"];
    </p>
    <?php
        $nombres = ["Ana", "Luis", "Pedro", "María"];
        foreach ($nombres as $nombre) {
            echo "$nombre ";
        }
    ?>
    <br>
    <h2>Ejercicio 2</h2>
    <p>
        Dado un array asociativo de productos y precios, mostrar nombre y precio de cada producto:
        $productos = [ "Pan" => 40, "Leche" => 60, "Queso" => 120 ];
    </p>
    <?php
        $productos = [ "Pan" => 40, "Leche" => 60, "Queso" => 120 ];
        foreach ($productos as $comida => $precio) {
            echo "$comida = $precio <br>";
        }
    ?>
</body>
</html>