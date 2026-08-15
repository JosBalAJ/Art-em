<?php
session_start();
$numero = $_GET['numero'];
$nombreArtista = $_SESSION['artistaProvisional'][$numero];

require_once 'conexionBD.php';
$sql = "SELECT email_art FROM artistas WHERE username_art = '$nombreArtista'";
$resultado = $conn->query($sql);
if ($resultado->num_rows > 0) {
    $row = $resultado->fetch_assoc();
    $emailArtista = $row['email_art'];
}
$_SESSION['nombre_artista_provisional'] = $nombreArtista;
$_SESSION['email_artista_perfil'] = $emailArtista;
$conn->close();
header("Location: perfiles.php");
exit();
?>