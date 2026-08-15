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
    <link rel="stylesheet" href="cssPerfiles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;700&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a695990a72.js" crossorigin="anonymous"></script>
    <title>Perfil</title>
</head>

<body>
    <header>
        <img src="img/icono_artem.jpeg" alt="Ícono Art'em" class="icono" width="90" height="90">
        <?php
        if (isset($_SESSION['email_artista_perfil']) && isset($_SESSION['nombre_participante'])) {
            $nombreVista = $_SESSION['nombre_participante'];
            $nombre = $_SESSION['nombre_artista_provisional'];
            $email = $_SESSION['email_artista_perfil'];
        } elseif (isset($_SESSION['nombre_artista'])) {
            $nombre = $_SESSION['nombre_artista'];
            $nombreVista = $_SESSION['nombre_artista'];
            $email = $_SESSION['email_artista'];
        }
        echo '<h1 class="nombreArtEnc">' . $nombre . '</h1>';
        ?>
        <div class="usuario">
            <div class="nombre" onclick="desplegar()">
                <?php echo $nombreVista ?><span class="fa-solid fa-user"></span>
                <div class="flecha"></div>
            </div>
            <div class="despliegue">
                <p onclick="location.href='ingresado.php'">Inicio <span class="fa-solid fa-house"></span></p>
                <?php
                if (isset($_SESSION['nombre_artista'])) {
                    echo '
                    <p class="subirArte">Subir Arte <span class="fa-solid fa-paintbrush"></span></p>
                    <p class="persPerf">Personalizar <span class="fa-solid fa-pen"></span></p>';
                }
                ?>
                <p onclick="location.href='pantallaDeSalida.php'">Cerrar Sesión <span
                        class="fa-solid fa-right-from-bracket"></span></p>
            </div>
        </div>
    </header>
    <div class="modalSubirPieza">
        <div class="contenedorSP">
            <h2 class="tituloSup">Subir Nueva Pieza</h2>
            <form id="form_ingresar" method="POST" action="subirPieza.php" enctype="multipart/form-data">
                <div class="contenedor_horizontal">
                    <div class="form_vert">
                        <label for="nuevaPieza">Nueva Pieza:</label>
                        <label for="nombrePieza">Nombre de la Pieza:</label>
                        <label for="descripcionPieza">Descripción o Significado:</label>
                    </div>
                    <div class="form_vert">
                        <input type="file" class="archivo" accept="image/png, .jpeg, .jpg" name="nuevaPieza" required>
                        <p>
                            <span class="input">
                                <input type="text" name="nombrePieza" id="nombrePieza" required autocomplete="off">
                                <span></span>
                            </span>
                        </p>
                        <textarea name="descripcionPieza" id="descripcionPieza" cols="50" rows="15" required></textarea>
                    </div>
                </div>
                <div class="form_final">
                    <button class="btn_cerrar btn_cancelar">Cancelar</button>
                    <input type="submit" class="btn_hecho" value="Hecho">
                </div>
            </form>
        </div>
    </div>
    <div class="modalPersPerf">
        <div class="contenedorPP">
            <h2 class="tituloSup">Personalización</h2>
            <form method="POST" action="actualizarPerfil.php" class="formIngresar" enctype="multipart/form-data">
                <div class="contenedor_horizontal">
                    <div class="form_vert">
                        <label>Foto de Perfil (Cuadrada):</label>
                        <label for="nombreArt">Nombre:</label>
                        <hr class="separadores">
                        <label for="habilidad1">Habilidades o Características:</label>
                        <label for="habilidad2">
                            <pre></pre>
                        </label>
                        <label for="habilidad3">
                            <pre></pre>
                        </label>
                        <label for="habilidad4">
                            <pre></pre>
                        </label>
                        <label for="habilidad5">
                            <pre></pre>
                        </label>
                        <label for="habilidad6">
                            <pre></pre>
                        </label>
                        <hr id="hrHab">
                        <label for="adornos">Adornos:</label>
                    </div>
                    <div class="form_vert datos">
                        <input type="file" class="archivo" accept="image/png, .jpeg, .jpg" name="FotoPerfil">
                        <p>
                            <span class="input">
                                <input type="text" name="nombreArt" id="nombreArt" required autocomplete="off"
                                    value="<?php echo $_SESSION['nombre_artista'] ?>">
                                <span></span>
                            </span>
                        </p>
                        <hr class="separadores">
                        <?php
                        $nombreDirectorio = $email;
                        $nombreArchivoJSON = "Datos.json";
                        $rutaDestinoJSON = "artistas/" . $nombreDirectorio . "/" . $nombreArchivoJSON;
                        $jsonData = file_get_contents($rutaDestinoJSON);
                        $datos = json_decode($jsonData, true);
                        $habilidad1 = $datos['habilidad1'];
                        $habilidad2 = $datos['habilidad2'];
                        $habilidad3 = $datos['habilidad3'];
                        $habilidad4 = $datos['habilidad4'];
                        $habilidad5 = $datos['habilidad5'];
                        $habilidad6 = $datos['habilidad6'];
                        $adornos = $datos['adornos'];

                        ?>
                        <p>
                            <span class="input">
                                <input type="text" name="habilidad1" id="habilidad1" autocomplete="off"
                                    placeholder="Ej. Artista Digital" required value="<?php echo $habilidad1 ?>">
                                <span></span>
                            </span>
                        </p>
                        <p>
                            <span class="input">
                                <input type="text" name="habilidad2" id="habilidad2" autocomplete="off"
                                    placeholder="Ej. Fantasioso" required value="<?php echo $habilidad2 ?>">
                                <span></span>
                            </span>
                        </p>
                        <p>
                            <span class="input">
                                <input type="text" name="habilidad3" id="habilidad3" autocomplete="off"
                                    placeholder="Ej. Retratos" required value="<?php echo $habilidad3 ?>">
                                <span></span>
                            </span>
                        </p>
                        <p>
                            <span class="input">
                                <input type="text" name="habilidad4" id="habilidad4" autocomplete="off" required
                                    value="<?php echo $habilidad4 ?>">
                                <span></span>
                            </span>
                        </p>
                        <p>
                            <span class="input">
                                <input type="text" name="habilidad5" id="habilidad5" autocomplete="off" required
                                    value="<?php echo $habilidad5 ?>">
                                <span></span>
                            </span>
                        </p>
                        <p>
                            <span class="input">
                                <input type="text" name="habilidad6" id="habilidad6" autocomplete="off" required
                                    value="<?php echo $habilidad6 ?>">
                                <span></span>
                            </span>
                        </p>
                        <hr class="separadores">
                        <p>
                            <span class="input">
                                <select name="adornos" id="adornos" required>
                                    <option value="">Selecciona un adorno</option>
                                    <option value="1">Elegante Dorado</option>
                                    <option value="2">Rosas Rojas</option>
                                    <option value="3">Flores Azules</option>
                                    <option value="4">Grietas</option>
                                    <option value="5">Glitch Tecnológico</option>
                                    <option value="6">Interconexiones</option>
                                    <option value="7">Nubes</option>
                                    <option value="8">Cielo del Atardecer</option>
                                    <option value="9">Tecnología</option>
                                    <option value="10">Música</option>
                                </select>
                            </span>
                        </p>
                    </div>
                </div>
                <div class="form_final">
                    <button class="btn_cancelar_art">Cancelar</button>
                    <input type="submit" class="btn_hecho" value="Hecho">
                </div>
            </form>
        </div>
    </div>
    <div class="presentacion">
        <?php
        if (file_exists('artistas/' . $email . '/FotoPerfil')) {
            $rutaImagenSinPersonalizar = 'artistas/' . $email . '/FotoPerfil';
        } else {
            $rutaImagenSinPersonalizar = "img/ImagenAlternativaPers.png";
        }
        ?>
        <div class="adornoIzq">
            <img src="img/adornos/adornosIzq/adorno<?php echo $adornos ?>.png" alt="Adorno Falló" width="100%"
                height="100%">
        </div>
        <div class="infoArtista">
            <div class="info">
                <h3 class="fa-solid fa-thumbtack"></h3>
                <?php
                echo '
                <h3>' . $habilidad1 . '</h3>
                <h3>' . $habilidad3 . '</h3>
                <h3>' . $habilidad5 . '</h3>';
                ?>
            </div>
            <img src="<?php echo $rutaImagenSinPersonalizar ?>" alt="Artista" width="65%" height="65%"
                class="fotoPerfilArtista">
            <div class="info">
                <h3 class="fa-solid fa-thumbtack"></h3>
                <?php
                echo '
                <h3>' . $habilidad2 . '</h3>
                <h3>' . $habilidad4 . '</h3>
                <h3>' . $habilidad6 . '</h3>';
                ?>
            </div>
        </div>
        <div class="adornoDer">
            <img src="img/adornos/adornosDer/adorno<?php echo $adornos ?>.png" alt="Adorno Falló" width="100%"
                height="100%">
        </div>
    </div>
    <button class="btn_hecho" onclick="enviarCorreo('<?php echo $email ?>')">Enviar Correo</button>
    <div class="fila">

        <?php

        $nombreArchivoObrasJSON = "datosObras.json";
        $rutaDestinoObrasJSON = "artistas/$nombreDirectorio/piezas/" . $nombreArchivoObrasJSON;
        $jsonDataObras = file_get_contents($rutaDestinoObrasJSON);
        $datosObras = json_decode($jsonDataObras, true);


        $num = 0;
        for ($i = 0; $i < 4; $i++) {
            echo '<div class="columna">';
            for ($j = 0; $j < 2; $j++) {
                if (file_exists($datosObras[$num]['rutaImagen'])) {
                    $rutaImagenMostrar = $datosObras[$num]['rutaImagen'];
                } else {
                    $rutaImagenMostrar = "img/ImagenAlternativa.png";
                }
                $descripcion = custom_n12br($datosObras[$num]['descripcion']);
                echo '
                    <div class="elemento">
                        <img src="' . $rutaImagenMostrar . '" alt="Foto ' . $num . '"onclick="mostrarOtraImagen(\'' . $rutaImagenMostrar . '\', \'' . $datosObras[$num]['nombre'] . '\', \'' . $nombre . '\', \'' . $descripcion . '\')">
                        <div>
                            <div>
                                <h3>' . $datosObras[$num]['nombre'] . '</h3>
                                <span class="nombre_artista">
                                    <h5>' . $nombre . '</h5>
                                </span>
                            </div>
                            <span class="like">
                                <h1 class="fa-regular fa-heart"></h1>
                            </span>
                        </div>
                    </div>
                ';
                $num++;
            }
            echo '</div>';
        }
        ?>

    </div>
    <!-- Ventana modal -->
    <div id="miOtroModal" class="otroModal">
        <div class="otroModal-contenido">
            <div class="otraIzq">
                <img id="otraImgModal">
            </div>
            <div class="otraDer">
                <div class="otroArr">
                    <h1 id="otroNombrePieza">Obra</h1>
                    <h2 id="otroNombreArtista">Artista</h2>
                    <p id="otraDescripcion">Lorem ipsum dolor sit amet consectetur adipisicing elit. Deleniti magni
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
            <div class="otroCerrarder">
                <span class="otroCerrar" onclick="cerrarOtroModal()">&times;</span>
            </div>
        </div>
    </div>
</body>
<script src="javascriptIngresado.js"></script>
<script src="javascriptPerfiles.js"></script>

</html>
<?php
function custom_n12br($string)
{
    return str_replace(["\r\n", "\r", "\n"], " ", $string);
}
?>