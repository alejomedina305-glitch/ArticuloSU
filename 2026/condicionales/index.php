<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicios</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            background-image: url('imagenes/735775.png');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            background-attachment: fixed;
            color: white;
        }
        span {
            width: 1285px;
            height: 2000px;
            background-color: #0000007e;
            color: white;
            display: flex;
            margin: 15px;
            padding: 10px;
        }
    </style>
</head>
<body>
    <span>
        <header>
            <h1>Ejercicios Condicionales</h1>
            <hr>
        </header>
        <main>
            <h2>Ejercicio 1</h2>

            <?php
                $usuario = "admin";
                if ($usuario == "admin") { 
            ?>
                <h3>Pagina de administracion</h3>

            <?php } else { ?>
                <h3>Home Page</h3>

            <?php } ?>

            <hr>
            <h2>Ejercicio 2</h2>

            <p>Paginas esenciales para aprender php</p>
            <nav>
                <ul>
                    <li><a href="https://www.w3schools.com/php/">w3schools</a></li>
                    <li><a href="https://www.arsys.es/blog/php">arsys</a></li>
                    <li><a href="https://youtube.com">youtube</a></li>
                </ul>
            </nav>

            <hr>
            <h2>Ejercicio 3</h2>

            <?php
                $idioma = "ingles";
                if ($idioma == "ingles") {
            ?>
                <p>Hi, how are you?</p>

            <?php } elseif ($idioma == "español") { ?>
                <p>Hola, como estas?</p>
            
            <?php } ?>

            <hr>
            <h2>Ejercicio 4</h2>

            <?php
                $color = "rojo";
                if ($color == "rojo") {
            ?>
                <table border="1">
                    <tr class="html">
                        <th>HTML</th>
                        <td>strong</td>
                        <td>span</td>
                        <td>style</td>
                    </tr>
                </table>

            <?php } elseif ($color == "azul") { ?>
                <table border="1">
                    <tr class="php">
                        <th>PHP</th>
                        <td>if</td>
                        <td>while</td>
                        <td>for</td>
                    </tr>
                </table>
            
            <?php } ?>

            <hr>
            <h2>Ejercicio 5</h2>

        </main>
        <footer>
            <ul>
                <?php
                    $instagram = true;
                    if ($instagram == true) {
                ?>
                    <li><a href="https://www.instagram.com/">Instagram</a></li>

                <?php } ?>

                <?php
                    $facebook = true;
                    if ($facebook == true) {
                ?>
                    <li><a href="https://www.facebook.com/">Facebook</a></li>

                <?php } ?>

                <?php
                    $snapchat = false;
                    if ($snapchat == true) {
                ?>
                    <li><a href="https://www.snapchat.com/">Snapchat</a></li>

                <?php } ?>

            </ul>
        </footer>
    </span>
</body>
</html>