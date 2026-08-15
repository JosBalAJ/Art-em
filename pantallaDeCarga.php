<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cssPantallaCarga.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;700&display=swap" rel="stylesheet">
    <title>Cargando...</title>
</head>

<body>
    <section class="abs-center container">
        <?php
        for ($i = 1; $i < 28; $i++) {
            echo '
            <div class="cube cube' . $i . '">
                <div class="front"></div>
                <div class="left"></div>
                <div class="top"></div>
            </div>
            ';
        }
        ?>
    </section>
    <h1>Cargando...</h1>
    <?php
    if (isset($_SESSION['email_artista'])) {
        $email_artista = $_SESSION['email_artista'];
        echo '<h1>' . $email_artista . '</h1>';
    }
    if (isset($_SESSION['email_participante'])) {
        $email_participante = $_SESSION['email_participante'];
        echo '<h1>' . $email_participante . '</h1>';
        $_SESSION['email_participante'] = "";
    }
    ?>
</body>
<script>
    setTimeout(function () {
        window.location.href = 'ingresado.php';
    }, 5000);
</script>

</html>