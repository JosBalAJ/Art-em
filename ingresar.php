<?php
session_start();
require_once 'conexionBD.php';

// Obtener los datos del formulario de ingreso
$email = mysqli_real_escape_string($conn, $_POST['correo_ing']);
$password = mysqli_real_escape_string($conn, $_POST['contrasena_ing']);

// Verificar si el correo ya existe en Artista
$email_check_sql_art = "SELECT * FROM artistas WHERE email_art='$email'";
$email_check_result_art = $conn->query($email_check_sql_art);

if ($email_check_result_art->num_rows > 0) {
    // Consultar la base de datos para obtener el hash de la contraseña del usuario
    $sql = "SELECT password_art FROM artistas WHERE email_art='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $hashed_password = $row['password_art'];
        // Verificar si coinciden las contraseñas
        if (password_verify($password, $hashed_password)) {
            $sql_name = "SELECT username_art FROM artistas WHERE email_art='$email'";
            $res_name = mysqli_query($conn, $sql_name);
            if(mysqli_num_rows($res_name) > 0){
                $row = mysqli_fetch_assoc($res_name);
                $_SESSION['nombre_artista'] = $row['username_art'];
            }
            $_SESSION['email_artista'] = $email;
            header('Location: pantallaDeCarga.php');
        } else {
            // Contraseña incorrecta
            $_SESSION['tipo_error'] = "Contraseña incorrecta...";
            header('Location: pantallaDeError.php');
        }
    } else {
        // El usuario no existe
        $_SESSION['tipo_error'] = "El usuario no existe...";
        header('Location: pantallaDeError.php');
    }
}

// Verificar si el correo ya existe en Participante
$email_check_sql_part = "SELECT * FROM participante WHERE email_part='$email'";
$email_check_result_part = $conn->query($email_check_sql_part);

if ($email_check_result_part->num_rows > 0) {
    // Consultar la base de datos para obtener el hash de la contraseña del usuario
    $sql = "SELECT password_part FROM participante WHERE email_part='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $hashed_password = $row['password_part'];
        // Verificar si coinciden las contraseñas
        if (password_verify($password, $hashed_password)) {
            $sql_name = "SELECT username_part FROM participante WHERE email_part='$email'";
            $res_name = mysqli_query($conn, $sql_name);
            if(mysqli_num_rows($res_name) > 0){
                $row = mysqli_fetch_assoc($res_name);
                $_SESSION['nombre_participante'] = $row['username_part'];
            }
            $_SESSION['email_participante'] = $email;
            header('Location: pantallaDeCarga.php');
        } else {
            // Contraseña incorrecta
            $_SESSION['tipo_error'] = "Contraseña incorrecta...";
            header('Location: pantallaDeError.php');
        }
    } else {
        // El usuario no existe
        $_SESSION['tipo_error'] = "El usuario no existe...";
        header('Location: pantallaDeError.php');
    }
}
?>