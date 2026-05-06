<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>For</h2>
    <h3>Ejercicio 1</h3>
    <p>Mostrar los números del 1 al 100</p>
    <?php 
        for ($i = 1; $i <= 100; $i++) {
            echo "$i ";
        }
    ?>
    <h3>Ejercicio 2</h3>
    <p>Imprimir la tabla del 5 (del 5 x 1 al 5 x 10)</p>
    <?php
        $res = 0;
        for ($i = 1; $i <= 10; $i++) {
            $res = $i * 5;
            echo "$res ";
        }
    ?>
    <br>
    <h3>Ejercicio 3</h3>
    <p>Mostrar la suma de los primeros 50 números pares</p>
    <?php
        $res = 0;
        for ($i = 0; $i <= 100; $i++) {
            if ($i % 2 == 0) {
                $res = $res + $i;
            }
        }
        echo "$res"
    ?>
</body>
</html>