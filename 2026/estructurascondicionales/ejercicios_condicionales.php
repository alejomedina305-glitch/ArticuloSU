<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicios</title>
</head>
<body>
    <!-- Ejercicio 1 -->
    <?php
        $numero = -4;
        if ($numero > 0) {
            echo "$numero es positivo";
        } elseif ($numero < 0) {
            echo "$numero es negativo";
        } elseif ($numero == 0) {
            echo "$numero es cero";
        }
    ?>
    <hr>
    <!-- Ejercicio 2 -->
    <?php
        $edad = 82;
        if ($edad < 18) {
            echo "Teniendo $edad años, eres menor de edad";
        } elseif ($edad >= 18) {
            echo "Teniendo $edad años, eres mayor de edad";
            if ($edad > 65) {
                echo ". Felicitaciones!";
            }
        }
    ?>
    <hr>
    <!-- Ejercicio 3 -->
    <?php
        $n1 = 3;
        $n2 = 2;
        if ($n1 > $n2) {
            echo "$n1 es mayor a $n2";
        } elseif ($n1 == $n2) {
            echo "$n1 y $n2 son iguales";
        } else {
            echo "$n2 es mayor a $n1";
        }
    ?>
    <hr>
    <!-- Ejercicio 4 -->
    <?php
        $n = 2;
        if ($n%2 == 0) {
            echo "$n es par";
        } else {
            echo "$n es impar";
        }
    ?>
    <hr>
    <!-- Ejercicio 5 -->
    <?php
        $n1 = 8;
        $n2 = 2;
        $operacion = '*';
        $resultado;
        switch ($operacion) {
            case '+':
                $resultado = $n1 + $n2;
                break;
            case '-':
                $resultado = $n1 - $n2;
                break;
            case '*':
                $resultado = $n1 * $n2;
                break;
            case '/':
            $resultado = $n1 / $n2;
            break;
        }
        echo "El resultado de $n1 $operacion $n2 es $resultado"
    ?>
    <hr>
    <!-- Ejercicio 6 -->
    <?php
        $puntaje = 92;
        if ($puntaje >= 90) {
            echo "La calificacion es A";
        } elseif ($puntaje >= 80) {
            echo "La calificacion es B";
        } elseif ($puntaje >= 70) {
            echo "La calificacion es C";
        } else {
            echo "La calificacion es F";
        }
    ?>
    <hr>
    <!-- Ejercicio 7 -->
    <?php
        $hora = 14;
        if ($hora <= 12) {
            echo "Buenos dias";
        } elseif ($hora > 12 && $hora <= 18) {
            echo "Buenas tardes";
        } elseif ($hora <= 24) {
            echo "Buenas noches";
        } else {
            echo "Esa hora esta incorrecta";
        }
    ?>
</body>
</html>