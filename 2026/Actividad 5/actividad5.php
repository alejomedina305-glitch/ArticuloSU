<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actividad 1</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php
        $seccion = "nav";
        switch ($seccion) {
            case "header": ?>
                <header>
                    <h1>Olivia Rodrigo</h1>
                    <hr>
                    <p>
                        Olivia Isabel Rodrigo (Murrieta, California, 20 de febrero de 2003) 
                        es una cantautora y actriz estadounidense
                    </p>
                </header>
                <?php
                break;
            case "nav": ?>
                <nav>
                    <a href="rol_usuario.php">Actividad 2</a>
                </nav>
                <?php
                break;
            case "main": ?>
                <main>
                    <img src="imagenes/img1.avif">
                    <p>
                        Obtuvo reconocimiento a finales de la década de 2010 con sus papeles 
                        principales en los programas de televisión Bizaardvark y High School 
                        Musical: el musical: la serie. Después de firmar con Geffen e Interscope 
                        Records en 2021, Rodrigo lanzó su sencillo debut «Drivers License», que 
                        rompió varios récords y se convirtió en una de las baladas en inglés más 
                        vendidas de 2021, impulsándola a la fama mundial. Siguió ese año con los 
                        sencillos <i>«Deja Vu»</i> y <i>«Good 4 U»</i>. Luego, Olivia Rodrigo lanzó su álbum de 
                        estudio debut en solitario, Sour (2021), que recibió un amplio reconocimiento 
                        de la crítica y éxito comercial, ganando diversos premios, incluidos tres 
                        Premios Grammy. Al año siguiente, Disney+ lanzó el documental Olivia Rodrigo: 
                        Driving Home 2 U, que narra el proceso creativo de Olivia Rodrigo con Sour
                    </p>
                    <p>
                        Rodrigo ha logrado tres sencillos número uno en Billboard Hot 100 y dos 
                        álbum número uno en Billboard 200, así como cinco certificaciones multiplatino 
                        de la Recording Industry Association of America (RIAA). Además de otros 
                        reconocimientos, ha ganado un premio American Music, siete premios Billboard 
                        Music, cuatro premios MTV Video Music y tres premios Grammy. En el año 2021, 
                        la revista Time la nombró artista del año y Billboard la nombró mujer del año 
                        en 2022. Fue galardonada como la "Compositora del año" por la Asociación 
                        Estadounidense de Compositores, Autores y Editores en 2022 y 2024.
                    </p>
                    <p>
                        En 2023 estrenó <i>«Vampire»</i>, como sencillo líder de su segundo álbum de estudio, 
                        <i>«Guts»</i>, logrando ser su tercer éxito número uno en Estados Unidos, además de 
                        estar la cima en varias listas tras su lanzamiento, entre ellos en Spotify. De 
                        ese mismo álbum también se desprendieron los sencillos <i>«Bad Idea Right?»</i>, <i>«Get 
                        Him Back!»</i> y <i>«Obsessed»</i>, logrando los tres llegar al top 15 en Estados Unidos. 
                        La última de estas canciones fue incluida en la versión deluxe del álbum, <i>«Guts 
                        (Spilled)»</i>.
                    </p>
                </main>
                <?php
                break;
            case "section": ?>
                <section>
                    <h2>Biografía</h2>
                    <p>
                        Olivia Isabel Rodrigo nació el 20 de febrero de 2003, en el Rancho Springs 
                        Medical Center de Murrieta, California. Es hija de Jennifer, profesora de 
                        escuela, y Chris, terapeuta familiar. Vivió y creció en el barrio de Temecula. 
                        Si bien Olivia Rodrigo es estadounidense de nacimiento, es de origen filipino 
                        por parte de su padre y estadounidense por parte de madre. Ha declarado que su 
                        bisabuelo paterno, el padre de su abuela, se mudó de Filipinas a los Estados 
                        Unidos cuando era adolescente, mientras que su abuelo era filipino y su familia 
                        sigue las tradiciones y la cocina filipina.
                    </p>
                    <p>
                        Olivia Rodrigo recibió clases de 
                        canto en preescolar y poco después aprendió a tocar el piano. Recibió clases de 
                        actuación a los seis años y comenzó a actuar en producciones teatrales en 
                        primaria. Tocaba la guitarra a los 12 años. Creció escuchando la música rock 
                        alternativa favorita de sus padres, como las bandas No Doubt, Pearl Jam, White 
                        Stripes y Green Day. Rodrigo se interesó en componer canciones después de 
                        escuchar música country, especialmente de la cantautora estadounidense Taylor 
                        Swift. Se mudó a Los Ángeles después de conseguir su papel en Bizaardvark.
                    </p>
                </section>
                <?php
                break;
            case "article": ?>
                <article>
                    <img src="imagenes/img2.png">
                    <h2>2026-presente: You Seem Pretty Sad for a Girl So in Love</h2>
                    <p>
                        El 6 de marzo de 2026, la organización benéfica War Child Records público 
                        el álbum colaborativo Help(2) con fines para la caridad, Rodrigo participó 
                        en el proyecto junto al guitarrista de Blur Graham Coxon en una versión de 
                        la canción "The Book of Love", de the Magnetic Fields. El mismo día, un 
                        video musical fue publicado en las plataformas de War Child Records, siendo 
                        filmado por niños y niñas en Gaza, Sudán, Ucrania y Yemen, bajo la dirección 
                        creativa de Jonathan Glazer.
                    </p>
                    <p>
                        El 2 de abril de 2026, Rodrigo anunció su tercer álbum de estudio: You Seem 
                        Pretty Sad for a Girl So in Love, programado para su lanzamiento el 12 de 
                        junio del mismo año. Días después, Rodrigo anunció el lanzamiento del sencillo 
                        líder del álbum, titulado: <i>«Drop Dead»</i> para el 17 de abril del mismo año.
                    </p>
                </article>
                <?php
                break;
            case "aside": ?>
                <aside>
                    <p>Páginas Relevantes:</p>
                    <a href="https://es.wikipedia.org/wiki/Olivia_Rodrigo">Wikipedia</a> |
                    <a href="https://www.oliviarodrigo.com/">Página Oficial</a> |
                    <a href="https://open.spotify.com/intl-es/artist/1McMsnEElThX1knmY4oliG">Spotify</a>
                </aside>
                <?php
                break;
            case "footer": ?>
                <footer>
                    <hr>
                    <a href="https://www.instagram.com/oliviarodrigo"><img src="imagenes/insta.png"></a>
                    <a href="https://www.tiktok.com/@livbedumb"><img src="imagenes/tiktok.png"></a>
                    <a href="https://www.facebook.com/OliviaRodrigoOfficial/"><img src="imagenes/facebook.png"></a>
                    <a href="https://discord.com/invite/livieshq"><img src="imagenes/discord.png"></a>
                    <a href="https://www.youtube.com/channel/UCy3zgWom-5AGypGX_FVTKpg"><img src="imagenes/youtube.png"></a>
                </footer>
                <?php
                break;
        }
    ?>
</body>
</html>