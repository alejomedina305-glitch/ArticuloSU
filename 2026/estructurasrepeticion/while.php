<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>While</h2>
    <h3>Ejercicio 1</h3>
    <p>Contar del 10 al 1</p>
    <?php
        $num = 10;
        while ($num != 0) {
            echo "$num ";
            $num--;
        }
    ?>
    <br>
    <h3>Ejercicio 2</h3>
    <p>Mostrar los múltiplos de 3 menores que 50</p>
    <?php
        $num = 0;
        while ($num < 50) {
            $num++;
            if ($num % 3 == 0) {
                echo "$num ";
            }
        }
    ?>
    <br>
    <h3>Ejercicio 3</h3>
    <p>Sumar los números del 1 al 10 y mostrar el total</p>
    <?php
        $num = 0;
        $res = 0;
        while ($num < 10) {
            $num++;
            $res = $res + $num;
        }
        echo "$res ";
    ?>
</body>
</html>