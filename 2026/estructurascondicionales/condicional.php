<?php
// Simulación de usuario (puede venir de sesión)
$usuario = "admin"; // cambiar a "usuario" para probar
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú dinámico</title>
</head>
<body>

<h2>Menú de navegación</h2>

<ul>
    <li><a href="inicio.php">Inicio</a></li>

    <?php if ($usuario == "admin") { ?>
        <!-- Menú para administrador -->
        <li><a href="admin.php">Panel de Administración</a></li>

    <?php } else { ?>
        <!-- Menú para usuario común -->
        <li><a href="perfil.php">Mi Perfil</a></li>
      
    <?php } ?>
    
    <li><a href="logout.php">Cerrar sesión</a></li>
</ul>

</body>
</html>