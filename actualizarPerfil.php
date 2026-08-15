<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_SESSION['email_artista'];
    // Obtener los datos del formulario
    $fotoPerfil = $_FILES['FotoPerfil'];
    $nombreArtista = $_POST['nombreArt'];
    $habilidad1 = $_POST['habilidad1'];
    $habilidad2 = $_POST['habilidad2'];
    $habilidad3 = $_POST['habilidad3'];
    $habilidad4 = $_POST['habilidad4'];
    $habilidad5 = $_POST['habilidad5'];
    $habilidad6 = $_POST['habilidad6'];
    $adornos = $_POST['adornos'];

    // Procesar los datos
    // Actualizar Foto
    $nombreDirectorio = $email;
    if (!file_exists(__DIR__ . "/artistas/$nombreDirectorio")) {
        $resultado = mkdir(__DIR__ . "/artistas/$nombreDirectorio");
    }
    $nombreArchivo = "FotoPerfil";
    $rutaDestino = "artistas/" . $nombreDirectorio . "/" . $nombreArchivo;
    move_uploaded_file($fotoPerfil['tmp_name'], $rutaDestino);

    // Actualizar Datos
    require_once 'conexionBD.php';
    $sql = "UPDATE artistas SET username_art = '$nombreArtista' WHERE email_art = '$email'";
    $conn->query($sql);
    $sql = "SELECT username_art FROM artistas WHERE email_art = '$email'";
    $resultado = $conn->query($sql);
    if ($resultado->num_rows > 0) {
        $row = $resultado->fetch_assoc();
        $_SESSION['nombre_artista'] = $row['username_art'];
    }
    $conn->close();

    // Actualizar JSON
    $nombreArchivoJSON = "Datos.json";
    $rutaDestinoJSON = "artistas/" . $nombreDirectorio . "/" . $nombreArchivoJSON;
    if (!file_exists("/artistas/$nombreDirectorio")) {
        file_put_contents($rutaDestinoJSON, '{}');
    }
    $datos = array(
        'habilidad1' => $habilidad1,
        'habilidad2' => $habilidad2,
        'habilidad3' => $habilidad3,
        'habilidad4' => $habilidad4,
        'habilidad5' => $habilidad5,
        'habilidad6' => $habilidad6,
        'adornos' => $adornos
    );
    $contenidoJSON = json_encode($datos);
    file_put_contents($rutaDestinoJSON, $contenidoJSON);
    
    // Redireccionar al perfil actualizado
    header("Location: perfiles.php");
    exit();
}
?>