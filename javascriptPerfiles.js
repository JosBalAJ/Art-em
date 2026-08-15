function mostrarOtraImagen(src, nombrePieza, nombre, descripcion) {
  var otroModal = document.getElementById("miOtroModal");
  var otraImgModal = document.getElementById("otraImgModal");
  var otroNombrePieza = document.getElementById("otroNombrePieza");
  var otroNombreArtista = document.getElementById("otroNombreArtista");
  var otraDescripcion = document.getElementById("otraDescripcion");

  otraImgModal.src = src;
  otroNombrePieza.textContent = nombrePieza;
  otroNombreArtista.textContent = nombre;
  otraDescripcion.textContent = descripcion;

  otroModal.style.display = "block";
}

function cerrarOtroModal() {
  var otroModal = document.getElementById("miOtroModal");
  otroModal.style.display = "none";
}

// *************** Botón Descargar ************
var $ = (s, o = document) => o.querySelector(s);

$(".dl").addEventListener("click", function () {
  this.classList.add("run");
  setTimeout(() => this.classList.add("done"), 4000);
  setTimeout(() => this.classList.remove("done"), 5500);
  setTimeout(() => this.classList.remove("run"), 5500);
});

// ************ Botones Like *********************
var estrellas = document.querySelectorAll('.fa-heart');

for (var i = 0; i < estrellas.length; i++) {
  estrellas[i].addEventListener('click', function () {
    this.classList.toggle('fa-regular');
    this.classList.toggle('fa-solid');
  });
}

// ************** Modal Personalizar Perfil ***********
const btnPersPerf = document.querySelector(".persPerf");
const modalPersPerf = document.querySelector(".modalPersPerf");
const cerrarPersPerf = document.querySelector(".btn_cancelar_art");

btnPersPerf.addEventListener("click", (e) => {
  e.preventDefault();
  modalPersPerf.classList.add("mostrar_modal");
})
cerrarPersPerf.addEventListener("click", (e) => {
  e.preventDefault();
  modalPersPerf.classList.remove("mostrar_modal");
})

// ************** Modal Subir Pieza ****************
const btnSubirArte = document.querySelector(".subirArte");
const modalSubirPieza = document.querySelector(".modalSubirPieza");
const cerrarSubirPieza = document.querySelector(".btn_cerrar");

btnSubirArte.addEventListener("click", (e) => {
  e.preventDefault();
  modalSubirPieza.classList.add("mostrar_modal");
})
cerrarSubirPieza.addEventListener("click", (e) => {
  e.preventDefault();
  modalSubirPieza.classList.remove("mostrar_modal");
})

// ********** Enviar Correo ************
function enviarCorreo(correo) {
  window.location.href = 'mailto:' + correo;
}

// ******* Botón Descargar ********
function Descargar() {
  const imgSrc = document.getElementById('otraImgModal').src;
  const nombreArchivoElemento = document.getElementById('otroNombrePieza');
  const nombreArchivo = nombreArchivoElemento.innerText.trim();
  const linkDescarga = document.createElement('a');
  linkDescarga.href = imgSrc;
  linkDescarga.download = encodeURIComponent(nombreArchivo) + '.jpg';
  setTimeout(function () {
    linkDescarga.click();
  }, 4000);
}