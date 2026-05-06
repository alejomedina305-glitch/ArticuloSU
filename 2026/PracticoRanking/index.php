<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranking Streamers</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <i class="fa-solid fa-trophy" style="color: rgb(255, 255, 255);"></i>
    <link href="https://fonts.googleapis.com/css2?family=Karla:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <?php
        $streamers = [
            $streamer = [
            "nombre" => "MartinCirioOk",
            "edad" => 42,
            "avatar" => 'imagenes/MarCir.jfif',
            "seguidores" => 547686,
            "horas_streameadas" => 4500,
            "likes" => 10000000,
            "dislikes" => 700000,
            "engagement" => 0,
            "nivel" => null,
            ],

            $streamer = [
                "nombre" => "Aqumadre",
                "edad" => 66,
                "avatar" => 'imagenes/aqumadre.jpg',
                "seguidores" => 72952,
                "horas_streameadas" => 3000,
                "likes" => 500000,
                "dislikes" => 4000,
                "engagement" => 0,
                "nivel" => null,
            ],

             $streamer = [
                "nombre" => "Pochipoom",
                "edad" => 33,
                "avatar" => 'imagenes/pochipoom.webp',
                "seguidores" => 431522,
                "horas_streameadas" => 2500,
                "likes" => 7000000,
                "dislikes" => 90000,
                "engagement" => 0,
                "nivel" => null,
            ],
            
             $streamer = [
                "nombre" => "Angie Velazco",
                "edad" => 27,
                "avatar" => 'imagenes/angieve.jfif',
                "seguidores" => 6142091,
                "horas_streameadas" => 3500,
                "likes" => 45000000,
                "dislikes" => 800000,
                "engagement" => 0,
                "nivel" => null,
            ],

            $streamer = [
                "nombre" => "BaityBait",
                "edad" => 35,
                "avatar" => 'imagenes/baitybait.jfif',
                "seguidores" => 1440000,
                "horas_streameadas" => 3400,
                "likes" => 21000000,
                "dislikes" => 650000,
                "engagement" => 0,
                "nivel" => null,
            ],
            
            $streamer = [
                "nombre" => "Robleis",
                "edad" => 27,
                "avatar" => 'imagenes/robleis.webp',
                "seguidores" => 21000000,
                "horas_streameadas" => 6500,
                "likes" => 47000000,
                "dislikes" => 830000,
                "engagement" => 0,
                "nivel" => null,
            ],
        ];
        
        function Engagement ($likes,$dislikes,$seguidores) {
            $engagement = ($likes - $dislikes) + $seguidores / 1000;
            return $engagement;
        }

        foreach ($streamers as $index => $streamer) {
            $streamers[$index]["engagement"] = Engagement(
                $streamer["likes"],
                $streamer["dislikes"],
                $streamer["seguidores"]
            );
        }

        foreach ($streamers as $index => $streamer) {
            if ($streamers[$index]["engagement"] < 5000000) {
                $streamers[$index]["nivel"] = "Bajo";
            } elseif ($streamers[$index]["engagement"] < 20000000) {
                $streamers[$index]["nivel"] = "Intermedio";
            } elseif ($streamers[$index]["engagement"] < 40000000) {
                $streamers[$index]["nivel"] = "Avanzado";
            } else {
                $streamers[$index]["nivel"] = "Pro";
            }
        }
        
    ?>

    <table border=1>
        <tr>
            <th>Avatar</th>
            <th>Posición</th>
            <th>Nombre</th>
            <th>Seguidores</th>
            <th>Horas</th>
            <th>Likes</th>
            <th>Dislikes</th>
            <th>Engagement</th>
            <th>Nivel</th>
        </tr>
        <?php
            usort($streamers, function($a, $b) {
                return $b["engagement"] <=> $a["engagement"];
            });
            $i = 0;
            foreach ($streamers as $index => $streamer) {
                $i++;
                ?> <tr>
                        <td>
                            <img src=" <?php echo $streamers[$index]["avatar"]; ?> " width="70px">
                        </td> 
                        <td>
                            <strong> <?php echo $i;?> </
                        </td>
                        <td>
                            <?php echo $streamers[$index]["nombre"]; ?>
                        </td>
                        <td>
                            <?php echo $streamers[$index]["seguidores"]; ?>
                        </td>
                        <td>
                            <?php echo $streamers[$index]["horas_streameadas"]; ?>
                        </td>
                        <td>
                            <?php echo $streamers[$index]["likes"]; ?>
                        </td>
                        <td>
                            <?php echo $streamers[$index]["dislikes"]; ?>
                        </td>
                        <td>
                            <?php echo $streamers[$index]["engagement"]; ?>
                        </td>
                        <td>
                            <?php if ($streamers[$index]["nivel"] == "Pro") {
                               ?> 
                                    <span class="pro"> <i class="fa-solid fa-trophy" style="color: rgb(255, 255, 255);"></i>   
                                    <?php echo $streamers[$index]["nivel"]; ?> </span> 
                                <?php
                            }     elseif ($streamers[$index]["nivel"] == "Avanzado") {
                                ?> 
                                    <span class="avanzado"> <i class="fa-solid fa-angles-up" style="color: rgb(255, 255, 255);"></i> 
                                    <?php echo $streamers[$index]["nivel"]; ?> </span> 
                                <?php
                            } elseif ($streamers[$index]["nivel"] == "Intermedio") {
                                ?> 
                                    <span class="intermedio"> <i class="fa-solid fa-arrow-trend-up" style="color: rgb(255, 255, 255);"></i> 
                                    <?php echo $streamers[$index]["nivel"]; ?> </span> 
                                <?php
                            } else {
                                ?> 
                                    <span class="bajo"> <i class="fa-solid fa-flag" style="color: rgb(255, 255, 255);"></i> 
                                    <?php echo $streamers[$index]["nivel"]; ?> </span> 
                                <?php
                            }
                                ?>
                        </td>
                   </tr> <?php
            }
        ?>
    </table>
    <hr>
    <p>Hecho por Alejo Medina y Mateo Medero</p>
</body>
</html>
