<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Do While</h1>
    <h2>Ejercicio 1</h2>
    <p>Ejercicio 1: Imprimir los primeros 5 números al menos una vez</p>
    <?php
        $num = 0;
        do {
            $dado = rand(1, 6);
            echo "Salió: $dado <br>";
            $num++;
        } while ($num != 5);
    ?>
    <br>
    <h2>Ejercicio 2</h2>
    <p>
        Ejercicio 2: Simula solicitar al usuario un número hasta que ingrese un número mayor que 100. 
        (Simulación con variable como se muestra al inicio del test)
    </p>
    <?php
        do {
            $dado = rand(1, 125);
            echo "$dado ";
        } while ($dado <= 100);
    ?>
</body>
</html>