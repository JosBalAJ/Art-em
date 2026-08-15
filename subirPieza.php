<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_SESSION['email_artista'];
    // Obtener los datos del formulario
    $nuevaPieza = $_FILES['nuevaPieza'];
    $nombrePieza = $_POST['nombrePieza'];
    $descripcionPieza = $_POST['descripcionPieza'];

    // Actualizar Foto
    $nombreDirectorioPieza = $email;
    if (!file_exists(__DIR__ . "/artistas/$nombreDirectorioPieza/piezas")) {
        $resultado = mkdir(__DIR__ . "/artistas/$nombreDirectorioPieza/piezas");
    }

    $nombreArchivo = $nombrePieza;
    $rutaDestino = "/artistas/$nombreDirectorioPieza/piezas/" . $nombreArchivo;
    move_uploaded_file($nuevaPieza['tmp_name'], __DIR__ . $rutaDestino);

    // Actualizar JSON
    $rutaArchivoJSON = "artistas/$nombreDirectorioPieza/piezas/datosObras.json";
    $datos = [];
    if (file_exists($rutaArchivoJSON)) {
        $contenidoJSON = file_get_contents($rutaArchivoJSON);
        $datos = json_decode($contenidoJSON, true);
    }
    $ultimoID = !empty($datos) ? end($datos)['id'] : 0;
    $nuevoID = $ultimoID + 1;
    $rutaImagen = "artistas/$nombreDirectorioPieza/piezas/" . $nombreArchivo;
    $nuevaPieza = [
        'id' => $nuevoID,
        'rutaImagen' => $rutaImagen,
        'nombre' => $nombrePieza,
        'descripcion' => $descripcionPieza,
        'likes' => 0
    ];
    $datos[] = $nuevaPieza;
    $contenidoJSON = json_encode($datos);
    file_put_contents($rutaArchivoJSON, $contenidoJSON);

    header('Location: perfiles.php');
    exit();
}
?>