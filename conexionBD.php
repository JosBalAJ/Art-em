<?php
// Conexión a la base de datos
$host = "localhost";
$user = "u345880534_Josue";
$password = "rg!0apA6#";
$dbname = "u345880534_artem";

$conn = mysqli_connect($host, $user, $password, $dbname);

// Verificar si la conexión es exitosa
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>