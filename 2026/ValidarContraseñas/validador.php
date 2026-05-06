<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validar Contraseñas</title>
</head>
<body>
    <?php
        $user;
        $contra;
        if ($_SERVER["REQUEST_METHOD"]=="POST") {
            $user = htmlspecialchars($_POST["user"]);
            $contra = htmlspecialchars($_POST["contra"]);
        }

        //variables
        $mayus = 0;
        $nums = 0;
        $alnums = 0;
        $valida = true;

        if ($user == "") {
            echo "Usuario no valido, intente con otro"; ?> <br> <?php
        }
        
        //comprobar si la contraseña tiene minimo 6 caracteres
        if (strlen($contra) < 6) {
            echo "Contraseña invalida, minimo 6 caracteres";
            $valida = false; ?> <br> <?php
        }

        //comprobar si la contraseña tiene mayusculas
        for ($i = 0; $i < strlen($contra); $i++) {
            if (ctype_upper($contra[$i])) {
                $mayus = $mayus + 1;
            }
        }
        if ($mayus == 0) {
            echo "Contraseña invalida, no contiene mayuscula";
            $valida = false; ?> <br> <?php
        }

        //comprobar si la contraseña tiene numeros
        for ($i = 0; $i < strlen($contra); $i++) {
            if (ctype_digit($contra[$i])) {
                $nums = $nums + 1;
            }
        }
        if ($nums == 0) {
            echo "Contraseña invalida, no contiene numeros";
            $valida = false; ?> <br> <?php
        }

        //comprobar si la contraseña tiene caracteres no alfanumericos
        for ($i = 0; $i < strlen($contra); $i++) {
            if (!ctype_alnum($contra[$i])) {
                $alnums = $alnums + 1;
            }
        }
        if ($alnums == 0) {
            echo "Contraseña invalida, faltan no alfanumericos (- _ # ! ...)";
            $valida = false; ?> <br> <?php
        }

        //comprobar si la contraseña es correcta
        if ($valida == true) {
            echo "Contraseña valida";
        }
    ?>
</body>
</html>