<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="cssPantallaSalida.css">
    <title>Pantalla de Salida</title>
</head>

<body>
    <div class="scene">
        <div class="cube-wrapper">
            <div class="cube">
                <div class="cube-faces">
                    <div class="cube-face shadow"></div>
                    <div class="cube-face bottom"></div>
                    <div class="cube-face top"></div>
                    <div class="cube-face left"></div>
                    <div class="cube-face right"></div>
                    <div class="cube-face back"></div>
                    <div class="cube-face front"></div>
                </div>
            </div>
        </div>
        <?php
        if (isset($_SESSION['nombre_artista'])) {
            $nombre = $_SESSION['nombre_artista'];
        } else if (isset($_SESSION['nombre_participante'])) {
            $nombre = $_SESSION['nombre_participante'];
        } else {
            header("Location: index.php");
            exit;
        }
        echo '<h1>Hasta luego ' . $nombre . '...</h1>';
        ?>
    </div>
</body>
<script>
    setTimeout(function () {
        window.location.href = 'cerrarSesion.php';
    }, 5000);
</script>

</html>