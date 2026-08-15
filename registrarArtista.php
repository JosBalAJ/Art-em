<?php
session_start();
require_once 'conexionBD.php';

// Obtener los datos del formulario de registro
$username = mysqli_real_escape_string($conn, $_POST['nombre_art']);
$email = mysqli_real_escape_string($conn, $_POST['correo_art']);
$phone = mysqli_real_escape_string($conn, $_POST['telefono_art']);
$password = mysqli_real_escape_string($conn, $_POST['contrasena_art']);

// Verificar si el correo ya está registrado
$sql = "(SELECT email_art FROM artistas WHERE email_art = '$email') UNION (SELECT email_part FROM participante WHERE email_part = '$email')";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $_SESSION['tipo_error'] = "El usuario ya existe...";
    header('Location: pantallaDeError.php');
    exit();
}

// Hashear la contraseña para almacenarla en la base de datos
$password = password_hash($password, PASSWORD_DEFAULT);

// Insertar los datos del usuario en la base de datos
$sql = "INSERT INTO artistas (email_art, username_art, password_art, tel_art) VALUES ('$email', '$username', '$password', '$phone')";
if ($conn->query($sql) === TRUE) {
    $_SESSION['email_artista'] = $email;
    $_SESSION['nombre_artista'] = $username;
    header('Location: pantallaDeCarga.php');
} else {
    $_SESSION['tipo_error'] = "Error al registrar al Artista...";
    header('Location: pantallaDeError.php');
}

// Cerrar la conexión con la base de datos
$conn->close();
?>