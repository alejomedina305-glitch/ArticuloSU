<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Practico 1</h1>
    <?php
        $productos = ["aceite", "levadura", "harina", "ajonjolí", "agua mineral"];
        
        echo "| Lista Antes <br>";
        foreach($productos as $producto) {
            echo "Producto: $producto <br>";
        }

        echo "<br>";

        array_push($productos, "zapallito");

        unset($productos[3]);

        echo "| Lista Despues <br>";
        foreach($productos as $producto) {
            echo "Producto: $producto <br>";
        }

        echo "<br>|Cantidad de productos: ".count($productos)."<br><br>";

        sort($productos);
        echo "| Lista Ordenada Alfabeticamente<br>";
        foreach($productos as $producto) {
            echo "Producto: $producto <br>";
        }
    ?>
    <h1>Practico 2</h1>
    <?php
        $estudiantes = [
            "Pepe" => 1,
            "Enrique" => 7,
            "Rafael" => 6,
            "Margarita" => 10,
            "Kassandra" => 9,
        ];

        echo "|Lista de estudiantes <br>";
        foreach($estudiantes as $estudiante => $nota) {
            echo "Estudiante: $estudiante | Nota: $nota <br>";
        }

        $promedio = array_sum($estudiantes) / count($estudiantes);
        echo "<br>|Promedio: $promedio";

        echo "<br>|La nota más alta es de ".max($estudiantes);
        echo "<br>|La nota más baja es de ".min($estudiantes);

        echo "<br><br>|Estudiantes aprobados";
        foreach($estudiantes as $estudiante => $nota) {
            if ($nota >= 6) {
                echo "<br>$estudiante $nota";
            }
        }

        arsort($estudiantes);
        echo "<br><br>|Estudiantes ordenados por nota <br>";
        foreach($estudiantes as $estudiante => $nota) {
            echo "Estudiante: $estudiante | Nota: $nota <br>";
        }
    ?>
</body>
</html>