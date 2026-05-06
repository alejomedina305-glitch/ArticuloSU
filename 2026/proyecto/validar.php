<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $correo;
        $contra;
        if ($_SERVER["REQUEST_METHOD"]=="POST") {
            $correo = htmlspecialchars($_POST["correo"]);
            $contra = htmlspecialchars($_POST["contra"]);
            
            $mayus = 0;
            $nums = 0;
            $alnums = 0;
            $valida = true;

            //comprobar mail
            if (filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                echo "Correo valido"; ?> <br> <?php
            } else {
                echo "Correo invalido";
                $valida = false; ?> <br> <?php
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
                echo "Contraseña invalida, falta de mayusculas";
                $valida = false; ?> <br> <?php
            }

            //comprobar si la contraseña tiene numeros
            for ($i = 0; $i < strlen($contra); $i++) {
                if (ctype_digit($contra[$i])) {
                    $nums = $nums + 1;
                }
            }
            if ($nums == 0) {
                echo "Contraseña invalida, falta de numeros";
                $valida = false; ?> <br> <?php
            }

            //comprobar si la contraseña tiene caracteres no alfanumericos
            for ($i = 0; $i < strlen($contra); $i++) {
                if (!ctype_alnum($contra[$i])) {
                    $alnums = $alnums + 1;
                }
            }
            if ($alnums == 0) {
                echo "Contraseña invalida, falta de no alfanumericos (- _ # ! ...)";
                $valida = false; ?> <br> <?php
            }

            //comprobar si la contraseña es correcta
            if ($valida == true) {
                echo "Contraseña valida";
            }
        }
        if ($valida == true) {
            ?>
                <form action="pagina1.html">
                    <br>
                    <label>Seleccione su rol:</label> <br>
                    <input type="radio" name="tipo" value="usu" required> Usuario (quien usa el servicio)<br>
                    <input type="radio" name="tipo" value="per" required> Personal (choferes y gente de la empresa)<br><br>
                    <button type="submit">Aceptar</button>
                </form>
            <?php
        } elseif ($valida == false) {
            ?>
                <form action="index.html">
                    <br> <label>Intente de nuevo</label> <br>
                    <button type="submit">Aceptar</button>
                </form>
            <?php
        }
    ?>
</body>
</html>