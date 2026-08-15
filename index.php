<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a695990a72.js" crossorigin="anonymous"></script>
    <title>Bienvenido a Art'em</title>
</head>

<!-- Menú -->
<header>
    <img src="img/icono_artem.jpeg" alt="Ícono Art'em" class="icono" width="90" height="90">
    <img src="img/logo_artem.png" alt="Logo Art'em" class="logo" width="210" height="100">
    <ul class="menu_index">

        <section class="modal-term">
            <div class="term-cont">
                <h2>Términos y Condiciones del Sitio Web Art'em</h2>
                <p>Fecha de entrada en vigencia: Junio 1, 2023
                    Bienvenido a Art’em. Antes de utilizar este Sitio, lea detenidamente los siguientes Términos y
                    Condiciones, ya que establecen los términos y condiciones legalmente vinculantes para su uso
                    del Sitio y los servicios relacionados ofrecidos a través de este. Al acceder o utilizar el Sitio,
                    usted
                    acepta cumplir y quedar legalmente vinculado por estos Términos y Condiciones. Si no está de
                    acuerdo con estos términos, no acceda ni utilice el Sitio.
                    1. Descripción del Servicio
                    El Sitio es una plataforma en línea que permite a los usuarios registrados Artistas compartir y
                    publicar su arte y obras de cualquier tipo, y permite a otros Usuarios dar "Me gusta", seguir y
                    comentar dichas obras. Sin embargo, tenga en cuenta que todas las obras cargadas en el Sitio
                    se considerarán de dominio público y no estarán protegidas por derechos de autor.
                    2. Registro y Cuentas de Usuario
                    2.1. Para utilizar ciertas características del Sitio, debe registrarse y crear una cuenta de
                    usuario. Al registrarse, debe proporcionar información precisa, actualizada y completa.
                    Usted es responsable de mantener la confidencialidad de su información de inicio de
                    sesión y de todas las actividades que ocurran en su cuenta.
                    2.2. Usted acepta no crear una cuenta en nombre de otra persona sin su autorización o
                    utilizar una identidad falsa.
                    3. Propiedad Intelectual
                    3.1. Todos los derechos de propiedad intelectual sobre el Sitio y su contenido, incluidos,
                    entre otros, los textos, gráficos, logotipos, imágenes, clips de audio, descargas digitales
                    y software, son propiedad del Sitio o de sus licenciantes y están protegidos por las leyes
                    de propiedad intelectual aplicables.
                    3.2. Al cargar su arte en el Sitio, usted acepta que las obras pasan a ser de dominio
                    público y renuncia a cualquier derecho de autor u otros derechos de propiedad intelectual
                    que pueda tener sobre las mismas.
                    4. Uso Aceptable
                    4.1. Usted acepta utilizar el Sitio de manera responsable y de conformidad con estos
                    Términos y Condiciones, así como con todas las leyes y regulaciones aplicables.
                    4.2. Usted acepta no realizar ninguna de las siguientes acciones:
                    a) Cargar contenido que sea ilegal, obsceno, difamatorio, fraudulento o que viole
                    los derechos de propiedad intelectual de terceros.
                    b) Realizar actividades que interfieran o interrumpan el funcionamiento normal del
                    Sitio.
                    c) Publicar contenido no autorizado o no solicitado, como spam o material
                    promocional no deseado.
                    d) Acceder a cuentas de otros Usuarios o recopilar información personal de los
                    Usuarios sin su consentimiento.
                    5. Exclusión de Garantías y Limitación de Responsabilidad
                    5.1. El Sitio se proporciona "tal cual" y "según disponibilidad". No se otorgan garantías de
                    ningún tipo, ya sean expresas o implícitas, incluidas, entre otras, las garantías de
                    comerciabilidad, idoneidad para un propósito particular y no infracción.
                    5.2. En ningún caso, el Sitio será responsable por daños directos, indirectos, incidentales,
                    especiales, consecuentes o punitivos, incluyendo, entre otros, la pérdida de beneficios,
                    datos, uso o cualquier otra pérdida intangible, derivados del uso o la imposibilidad de usar
                    el Sitio.
                    6. Modificaciones y Terminación
                    Nos reservamos el derecho de modificar o interrumpir el Sitio, total o parcialmente, en cualquier
                    momento y sin previo aviso. Asimismo, nos reservamos el derecho de modificar estos Términos
                    y Condiciones en cualquier momento.
                    7. Ley Aplicable y Jurisdicción
                    Estos Términos y Condiciones se regirán e interpretarán de acuerdo con las leyes de México.
                    Cualquier disputa que surja en relación con estos Términos y Condiciones estará sujeta a la
                    jurisdicción exclusiva de los tribunales.
                    Si tiene alguna pregunta o inquietud sobre estos Términos y Condiciones, comuníquese con
                    nosotros a través de a19300372@ceti.mx.
                    Al utilizar el Sitio, usted confirma que ha leído, entendido y aceptado estos Términos y
                    Condiciones.</p>
                    <button class="cerrar-term btn_hecho">Acepto</button>
            </div>
        </section>

        <button id="btn_registrarse">Registrarse</button>

        <!-- Ventana Modal De Registro -->
        <section class="modal_select">
            <div class="select_contenedor">
                <h2>¿Cómo desea registrarse?</h2>
                <div class="flex_select">
                    <div>
                        <button class="btn_select btn_artista">Quiero ser Artista</button>

                        <!-- Ventana modal de datos artista -->
                        <section class="modal_artista">
                            <div class="contenedor_artista">
                                <h2>Registrar Artista</h2>
                                <form method="post" action="registrarArtista.php">
                                    <div class="form_artista">
                                        <div class="form_vert">
                                            <label for="nombre_art">Nombre:</label>
                                            <label for="correo_art">Correo electrónico:</label>
                                            <label for="telefono_art">Teléfono</label>
                                            <label for="contrasena_art"
                                                title="Debe incluir Mayúsculas, Minúsculas, Números y Símbolos">Contraseña:
                                                <span class="fa-solid fa-circle-info"></span></label>
                                            <label for="confirmar_art">Confirmar contraseña:</label>
                                        </div>
                                        <div class="form_vert">
                                            <p>
                                                <span class="input">
                                                    <input type="text" name="nombre_art" id="nombre_art"
                                                        placeholder="Ramiro Palomera" required autocomplete="off">
                                                    <span></span>
                                                </span>
                                            </p>
                                            <p>
                                                <span class="input">
                                                    <input type="email" name="correo_art" id="correo_art"
                                                        placeholder="ejemplo@dominio.com" required autocomplete="off">
                                                    <span></span>
                                                </span>
                                            </p>
                                            <p>
                                                <span class="input">
                                                    <input type="tel" name="telefono_art" id="telefono_art"
                                                        placeholder="3333333333" required autocomplete="off">
                                                    <span></span>
                                                </span>
                                            </p>
                                            <p>
                                                <span class="input">
                                                    <input type="password" name="contrasena_art" id="contrasena_art"
                                                        required placeholder="Ingresa contraseña" autocomplete="off">
                                                    <span></span>
                                                </span>
                                            </p>
                                            <p>
                                                <span class="input">
                                                    <input type="password" name="confirmar_art" id="confirmar_art"
                                                        required placeholder="Confirma contraseña" autocomplete="off">
                                                    <span></span>
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="form_final">
                                        <button class="btn_cancelar_art">Cancelar</button>
                                        <input type="submit" class="btn_hecho" value="Hecho">
                                    </div>
                                    <div>
                                        <p id="contrasenasMensajeArt"></p>
                                    </div>
                                </form>
                            </div>
                        </section>

                        <button class="btn_select btn_participante">Quiero ser Participante</button>

                        <!-- Ventana modal de datos participante -->
                        <section class="modal_participante">
                            <div class="contenedor_participante">
                                <h2>Registar Participante</h2>
                                <form method="post" action="registrarParticipante.php">
                                    <div class="form_participante">
                                        <div class="form_vert">
                                            <label for="nombre_part">Nombre:</label>
                                            <label for="correo_part">Correo electrónico:</label>
                                            <label for="telefono_part">Teléfono</label>
                                            <label for="contrasena_part">Contraseña:</label>
                                            <label for="confirmar_part">Confirmar contraseña:</label>
                                        </div>
                                        <div class="form_vert">
                                            <p>
                                                <span class="input">
                                                    <input type="text" name="nombre_part" id="nombre_part"
                                                        placeholder="Ramiro Palomera" required autocomplete="off">
                                                    <span></span>
                                                </span>
                                            </p>
                                            <p>
                                                <span class="input">
                                                    <input type="email" name="correo_part" id="correo_part"
                                                        placeholder="ejemplo@dominio.com" required autocomplete="off">
                                                    <span></span>
                                                </span>
                                            </p>
                                            <p>
                                                <span class="input">
                                                    <input type="tel" name="telefono_part" id="telefono_part"
                                                        placeholder="3333333333" required autocomplete="off">
                                                    <span></span>
                                                </span>
                                            </p>
                                            <p>
                                                <span class="input">
                                                    <input type="password" name="contrasena_part" id="contrasena_part"
                                                        required placeholder="Ingresa contraseña" autocomplete="off">
                                                    <span></span>
                                                </span>
                                            </p>
                                            <p>
                                                <span class="input">
                                                    <input type="password" name="confirmar_part" id="confirmar_part"
                                                        required placeholder="Confirma contraseña" autocomplete="off">
                                                    <span></span>
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="form_final">
                                        <button class="btn_cancelar_part">Cancelar</button>
                                        <input type="submit" class="btn_hecho" id="hecho2" value="Hecho">
                                    </div>
                                    <div>
                                        <p id="contrasenasMensajePart"></p>
                                    </div>
                                </form>
                            </div>
                        </section>
                    </div>
                    <div class="select_artista">
                        <p>Sube tus piezas de arte para que todas las personas puedan apreciarlo. Expresa tus
                            sentimientos en tu arte y haz que las personas experimenten esos sentimientos con él.</p>
                        <hr>
                        <p>Explora arte de todo tipo y sumérgete en las emociones que te produce. Interactúa con el
                            arte, sigue a tus artistas favoritos y aprecia arte de todo tipo.</p>
                    </div>
                    <div class="div_cancelar">
                        <button class="btn_cancelar">Cancelar</button>
                    </div>
                </div>
            </div>
        </section>

        <button id="btn_ingresar">Ingresar</button>

        <!-- Ventana Modal De Ingreso -->
        <section class="modal_ingresar">
            <div class="contenedor_ingresar">
                <h2>Ingrese sus datos</h2>
                <form id="form_ingresar" method="post" action="ingresar.php">
                    <div class="contenedor_horizontal">
                        <div class="form_vert">
                            <label for="correo_ing">Correo electrónico:</label>
                            <label for="contrasena_ing">Contraseña:</label>
                        </div>
                        <div class="form_vert">
                            <p>
                                <span class="input">
                                    <input type="email" name="correo_ing" id="correo_ing"
                                        placeholder="ejemplo@dominio.com" required autocomplete="off">
                                    <span></span>
                                </span>
                            </p>
                            <p>
                                <span class="input">
                                    <input type="password" name="contrasena_ing" id="contrasena_ing" required
                                        placeholder="Ingresa contraseña" autocomplete="off">
                                    <span></span>
                                </span>
                            </p>
                        </div>
                    </div>
                    <div class="form_final">
                        <button class="btn_cerrar btn_cancelar">Cancelar</button>
                        <input type="submit" class="btn_hecho" value="Hecho">
                    </div>
                </form>
            </div>
        </section>
    </ul>
</header>

<body>
    <!-- Encabezado -->
    <img src="img/encabezado_artem.png" alt="El mejor sitio en el cual compartir tu arte y apreciar el de los demás"
        class="encabezado">

    <!-- Galería -->

    <div class="fila">

        <?php
        $num = 0;
        for ($i = 0; $i < 4; $i++) {
            echo '<div class="columna">';
            for ($j = 0; $j < 10; $j++) {
                echo '
                    <div class="elemento">
                        <img src="img/art_ex/ex' . $num . '.png" alt="Foto ' . $num . '">
                        <div>
                            <div>
                                <h3>Obra</h3>
                                <span class="nombre_artista">
                                    <h5>Artista</h5>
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
</body>

<script src="javascript.js"></script>

</html>