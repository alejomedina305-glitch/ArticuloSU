<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <br>
        <h1>Subir Imagen</h1>
        <p>Pagina hecha por: <strong>Alejo Medina</strong> y <strong>Sebastian De Leon</strong></p>
        <br>
    </header>
    <main>
        <div class="container">
            <form action="galeria.php" method="POST" enctype="multipart/form-data">
                <label>Nombre de la foto:</label><br>
                <input type="text" name="nombre" required><br><br>

                <label>Descripción:</label><br>
                <textarea name="descripcion" required></textarea><br><br>

                <!-- Solo admite archivos JPG, JPEG y PNG -->
                <label>Imagen:</label><br>
                <input type="file" name="imagen" accept=".jpg,.jpeg,.png" required><br><br>

                <input type="submit" value="Subir Imagen">
            </form>
        </div>
    </main>
</body>
</html>