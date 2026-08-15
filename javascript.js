// ************** Mantener el menú fijo arriba **************
var header = document.getElementById(header)

window.addEventListener('scroll', () => {
    var scroll = window.scrollY
    if (scroll > 10) {
        header.style.backgroundColor = aliceblue
    } else {
        header.style.backgroundColor = 'transparent'
    }
})

// *************** Modal Registrarse *****************
const btnRegistrarse = document.querySelector("#btn_registrarse");
const btnCancelar = document.querySelector(".btn_cancelar");
const modalSelect = document.querySelector(".modal_select");
const artistas = document.querySelectorAll(".nombre_artista");
const likes = document.querySelectorAll(".like");

btnRegistrarse.addEventListener("click", (e) => {
    e.preventDefault();
    modalSelect.classList.add("mostrar_modal");
})
btnCancelar.addEventListener("click", (e) => {
    e.preventDefault();
    modalSelect.classList.remove("mostrar_modal");
})
artistas.forEach(artista => {
    artista.addEventListener("click", (e) => {
        e.preventDefault();
        modalSelect.classList.add("mostrar_modal");
    })
})
likes.forEach(like => {
    like.addEventListener("click", (e) => {
        e.preventDefault();
        modalSelect.classList.add("mostrar_modal");
    })
})

// *************** Modal Ingresar ******************
const btnIngresar = document.querySelector("#btn_ingresar");
const modalIngresar = document.querySelector(".modal_ingresar");
const btnCerrar = document.querySelector(".btn_cerrar");

btnIngresar.addEventListener("click", (e) => {
    e.preventDefault();
    modalIngresar.classList.add("modal_show");
})
btnCerrar.addEventListener("click", (e) => {
    e.preventDefault();
    modalIngresar.classList.remove("modal_show");
})

// **************** Modal Artista *********************
const btnArtista = document.querySelector(".btn_artista");
const modalArtista = document.querySelector(".modal_artista");
const btnCancelarArt = document.querySelector(".btn_cancelar_art");

btnArtista.addEventListener("click", (e) => {
    e.preventDefault();
    modalArtista.classList.add("mostrar_modal");
})
btnCancelarArt.addEventListener("click", (e) => {
    e.preventDefault();
    modalArtista.classList.remove("mostrar_modal");
})

// **** Contraseñas ****
const passwordArtUno = document.getElementById('contrasena_art');
const passwordArtDos = document.getElementById('confirmar_art');
const mensajeArt = document.getElementById('contrasenasMensajeArt');
const botonHecho = document.querySelector('.btn_hecho');

passwordArtDos.addEventListener('input', function () {
    if (passwordArtDos.value === passwordArtUno.value) {
        mensajeArt.textContent = 'Las contraseñas coinciden';
        mensajeArt.style.color = 'white';
        botonHecho.disabled = false;
    } else {
        mensajeArt.textContent = 'Las contraseñas no coinciden';
        mensajeArt.style.color = 'red';
        botonHecho.disabled = true;
    }
});
var passwordInput = document.getElementById('contrasena_art');
passwordInput.addEventListener('input', function () {
    var password = passwordInput.value;
    var longitud = password.length >= 8;
    var mayuscula = /[A-Z]/.test(password);
    var minuscula = /[a-z]/.test(password);
    var numero = /[0-9]/.test(password);
    var simbolo = /[^\p{L}\p{N}]/u.test(password);
    if (longitud && mayuscula && minuscula && numero && simbolo) {
        passwordInput.setCustomValidity('');
    } else {
        passwordInput.setCustomValidity('La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula, un número y un símbolo.');
    }
});
// **** Contraseñas ****
const passwordPartUno = document.getElementById('contrasena_part');
const passwordPartDos = document.getElementById('confirmar_part');
const mensajePart = document.getElementById('contrasenasMensajePart');
const botonHecho2 = document.getElementById('hecho2');

passwordPartDos.addEventListener('input', function () {
    if (passwordPartDos.value === passwordPartUno.value) {
        mensajePart.textContent = 'Las contraseñas coinciden';
        mensajePart.style.color = 'white';
        botonHecho2.disabled = false;
    } else {
        mensajePart.textContent = 'Las contraseñas no coinciden';
        mensajePart.style.color = 'red';
        botonHecho2.disabled = true;
    }
});
var passwordInput2 = document.getElementById('contrasena_part');
passwordInput2.addEventListener('input', function () {
    var password = passwordInput2.value;
    var longitud = password.length >= 8;
    var mayuscula = /[A-Z]/.test(password);
    var minuscula = /[a-z]/.test(password);
    var numero = /[0-9]/.test(password);
    var simbolo = /[^\p{L}\p{N}]/u.test(password);
    if (longitud && mayuscula && minuscula && numero && simbolo) {
        passwordInput2.setCustomValidity('');
    } else {
        passwordInput2.setCustomValidity('La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula, un número y un símbolo.');
    }
});

// **************** Modal Participante *********************
const btnParticipante = document.querySelector(".btn_participante");
const modalParticipante = document.querySelector(".modal_participante");
const btnCancelarPart = document.querySelector(".btn_cancelar_part");

btnParticipante.addEventListener("click", (e) => {
    e.preventDefault();
    modalParticipante.classList.add("mostrar_modal");
})
btnCancelarPart.addEventListener("click", (e) => {
    e.preventDefault();
    modalParticipante.classList.remove("mostrar_modal");
})

// **************** Modal Terminos y Condiciones *****************
const closeModal = document.querySelector(".cerrar-term");
const modalTerm = document.querySelector(".modal-term");
closeModal.addEventListener("click", function(){
    modalTerm.classList.add('modal-term-hide');
});