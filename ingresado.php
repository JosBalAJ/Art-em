<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css.css">
    <link rel="stylesheet" href="cssIngresado.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a695990a72.js" crossorigin="anonymous"></script>
    <title>Art'em</title>
</head>

<body>
    <header>
        <img src="img/icono_artem.jpeg" alt="Ícono Art'em" class="icono" width="90" height="90">
        <img src="img/logo_artem.png" alt="Logo Art'em" class="logo" width="210" height="100">
        <div class="usuario">
            <?php
            if (isset($_SESSION['nombre_artista'])) {
                $nombre = $_SESSION['nombre_artista'];
            } else if (isset($_SESSION['nombre_participante'])) {
                $nombre = $_SESSION['nombre_participante'];
            } else {
                header("Location: pantallaDeError.php");
                exit;
            }
            echo '<div class="nombre" onclick="desplegar()">' . $nombre . '<span class="fa-solid fa-user"></span>
                    <div class="flecha"></div>
                </div>';
            ?>
            <div class="despliegue">
                <?php
                if (isset($_SESSION['nombre_artista'])) {
                    echo '<p onclick="verPerfil()">Perfil <span class="fa-solid fa-user"></span></p>';
                }
                ?>
                <p onclick="location.href='pantallaDeSalida.php'">Cerrar Sesión <span
                        class="fa-solid fa-right-from-bracket"></span></p>
            </div>
        </div>
    </header>
    <div class="carrusel_contenedor">
        <div class="tarjetas_carrusel">
            <?php
            require_once 'conexionBD.php';
            $sql = "SELECT username_art FROM artistas";
            $resultado = mysqli_query($conn, $sql);
            $artistas = array();
            while ($fila = mysqli_fetch_assoc($resultado)) {
                $artistas[] = $fila['username_art'];
            }
            $sql = "SELECT email_art FROM artistas";
            $resultado = mysqli_query($conn, $sql);
            $correoArtistas = array();
            while ($fila = mysqli_fetch_assoc($resultado)) {
                $correoArtistas[] = $fila['email_art'];
            }
            for ($i = 1; $i <= 5; $i++) {
                echo '
                <div class="tarjeta" id="' . $i . '">
                    <div class="img_contenedor"></div>
                    <p id="letreroArtista' . $i . '" onclick="redirigirPerfiles(\'' . $i . '\')">' . $artistas[$i - 1] . '</p>
                        <p class="fa-regular fa-star"></p>
                    </div>
                ';
                $_SESSION['artistaProvisional'][$i - 1] = $artistas[$i - 1];
            }
            ?>
            <style>
                <?php for ($i = 1; $i <= 5; $i++) {
                    $correoDef = $correoArtistas[$i - 1] ?>
                    .tarjeta:nth-of-type(

                        <?php echo $i; ?>
                    ) .img_contenedor {
                        background-image: url("artistas/<?php echo $correoDef; ?>/FotoPerfil");
                    }

                <?php } ?>
            </style>
        </div>
    </div>
    <div class="fila">
        <?php
        $datosObras = []; // Array para almacenar los datos de las obras
        $rutasImagenes = []; // Array para almacenar las rutas de las imágenes
        $descripcionesObras = []; // Array para almacenar las descripciones de las obras
        $nombreArtistas = [];

        $otroCont = -1;

        // Obtener los datos de las obras, rutas de imágenes, nombres de artistas y descripciones de obras
        foreach ($correoArtistas as $correo) {
            $rutaDestinoDefJSON = "artistas/$correo/piezas/datosObras.json";
            $otroCont++;
            if (file_exists($rutaDestinoDefJSON)) {
                $jsonDataDef = file_get_contents($rutaDestinoDefJSON);
                $datosObrasDef = json_decode($jsonDataDef, true);
                foreach ($datosObrasDef as $obra) {
                    $datosObras[] = $obra;
                    $rutasImagenes[] = $obra['rutaImagen'];
                    $descripcionesObras[] = $obra['descripcion'];
                    $nombreArtistas[] = $artistas[$otroCont];
                }
            }
        }

        // Variables de control
        $totalObras = count($datosObras);
        $contObra = 0;

        // Iterar sobre los datos almacenados en los arrays
        for ($i = 0; $i < 4; $i++) {
            echo '<div class="columna">';
            for ($j = 0; $j < 3; $j++) {
                $rutaImagenMostrarDef = $rutasImagenes[$contObra];
                $descripcionObra = $descripcionesObras[$contObra];
                echo '
            <div class="elemento">
                <img src="' . $rutaImagenMostrarDef . '" alt="Foto ' . $num . '" onclick="mostrarImagen(\'' . $rutaImagenMostrarDef . '\', \'' . $datosObras[$contObra]['nombre'] . '\', \'' . $nombreArtistas[$contObra] . '\', \'' . $descripcionObra . '\')">
                <div>
                    <div>
                        <h3>' . $datosObras[$contObra]['nombre'] . '</h3>
                        <span class="nombre_artista" onclick="verPerfil()">
                            <h5>' . $nombreArtistas[$contObra] . '</h5>
                        </span>
                    </div>
                    <span class="like">
                        <h1 class="fa-regular fa-heart"></h1>
                    </span>
                </div>
            </div>
        ';
                $contObra++;
            }
            echo '</div>';
        }
        ?>

    </div>

    <!-- Ventana modal -->
    <div id="miModal" class="modal">
        <div class="modal-contenido">
            <div class="izq">
                <img id="imgModal">
            </div>
            <div class="der">
                <div class="arr">
                    <h1 id="nombrePieza">Obra</h1>
                    <h2 id="nombreArtista">Artista</h2>
                    <p id="descripcion">Lorem ipsum dolor sit amet consectetur adipisicing elit. Deleniti magni
                        quaerat cumque impedit
                        aliquam numquam deserunt. Repellendus explicabo excepturi maxime similique reiciendis at iusto
                        obcaecati sed autem magni ipsam provident, illo asperiores porro qui, corrupti aperiam iste
                        perspiciatis inventore aspernatur? Officia accusantium in a dolorum aut alias ipsum aperiam
                        adipisci.</p>
                </div>
                <div class="dl">
                    <div class="dl-box">
                        <div class="dl-button" onclick="Descargar()">
                            <div class="arrow"></div>
                            <div class="basket">
                                <div class="basket-top"></div>
                            </div>
                        </div>
                        <div class="dl-progress">
                            <div class="check">
                                <svg>
                                    <use xlink:href="#check" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                    <symbol xmlns="http://www.w3.org/2000/svg" viewBox="0 0 130 130" id="check">
                        <polyline points="100.2,40.2 51.5,88.8 29.8,67.5 " />
                    </symbol>
                </svg>
            </div>
            <div class="cerrarder">
                <span class="cerrar" onclick="cerrarModal()">&times;</span>
            </div>
        </div>
    </div>
</body>
<script src="javascriptIngresado.js"></script>

</html>