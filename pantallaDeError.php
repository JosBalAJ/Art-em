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
    <link rel="stylesheet" href="cssPantallaError.css">
    <title>Error</title>
</head>

<body>
    <?php
    if (isset($_SESSION['tipo_error'])) {
        $error = $_SESSION['tipo_error'];
        echo '<h1>' . $error . '</h1>';
        $_SESSION['tipo_error'] = "";
    }
    ?>
    <div id="byebyecube"></div>
</body>
<script>
    setTimeout(function () {
        window.location.href = 'index.php';
    }, 5000);
</script>

</html>