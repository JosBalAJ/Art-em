<?php
session_start();
require_once 'conexionBD.php';

// Obtener los datos del formulario de registro
$username = mysqli_real_escape_string($conn, $_POST['nombre_part']);
$email = mysqli_real_escape_string($conn, $_POST['correo_part']);
$phone = mysqli_real_escape_string($conn, $_POST['telefono_part']);
$password = mysqli_real_escape_string($conn, $_POST['contrasena_part']);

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
$sql = "INSERT INTO participante (email_part, username_part, password_part, tel_part) VALUES ('$email', '$username', '$password', '$phone')";
if ($conn->query($sql) === TRUE) {
    $_SESSION['email_participante'] = $email;
    $_SESSION['nombre_participante'] = $username;
    header('Location: pantallaDeCarga.php');
} else {
    $_SESSION['tipo_error'] = "Error al registrar al Participante...";
    header('Location: pantallaDeError.php');
}

// Cerrar la conexión con la base de datos
$conn->close();
?>