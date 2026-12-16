/* =========================================
1. FUNCIONES GENERALES Y SEGURIDAD DEMO
========================================= */

// Leer información de localStorage sin provocar errores.
function leerLocalStorage(clave, valorPredeterminado = []) {
try {
const datos = JSON.parse(localStorage.getItem(clave));
return datos ?? valorPredeterminado;
} catch (error) {
console.error("Error al leer " + clave, error);
return valorPredeterminado;
}
}

// Guardar información en localStorage.
function guardarLocalStorage(clave, datos) {
localStorage.setItem(clave, JSON.stringify(datos));
}

// Comprobar que el navegador permite utilizar PBKDF2.
function cryptoDisponible() {
return Boolean(window.crypto && window.crypto.subtle);
}

// Crear hash de contraseña.
async function crearHash(password, sal) {
const codificador = new TextEncoder();

const clave = await crypto.subtle.importKey(
"raw",
codificador.encode(password),
"PBKDF2",
false,
["deriveBits"]
);

const resultado = await crypto.subtle.deriveBits(
{
name: "PBKDF2",
salt: sal,
iterations: 150000,
hash: "SHA-256"
},
clave,
256
);

return Array.from(new Uint8Array(resultado))
.map(byte => byte.toString(16).padStart(2, "0"))
.join("");
}

// Convertir bytes a texto hexadecimal.
function convertirHexadecimal(bytes) {
return Array.from(bytes)
.map(byte => byte.toString(16).padStart(2, "0"))
.join("");
}

// Convertir hexadecimal a bytes.
function hexadecimalABytes(texto) {
if (!texto || texto.length % 2 !== 0 || !/^[0-9a-f]+$/i.test(texto)) {
throw new Error("La sal almacenada no es válida.");
}

const bytes = [];

for (let i = 0; i < texto.length; i += 2) {
bytes.push(parseInt(texto.substring(i, i + 2), 16));
}

return new Uint8Array(bytes);
}

// Verificar contraseña.
async function verificarPassword(password, usuario) {
const sal = hexadecimalABytes(usuario.sal);
const hashIngresado = await crearHash(password, sal);

return hashIngresado === usuario.passwordHash;
}


/* =========================================
2. INICIO DEL SISTEMA
========================================= */

document.addEventListener("DOMContentLoaded", () => {

console.log("COPACI se ha iniciado correctamente 💗");

activarNavegacion();
activarAnimaciones();
crearBotonInicio();
activarEnlaces();

});


/* =========================================
3. NAVEGACIÓN DEL MENÚ
========================================= */

function activarNavegacion() {

const enlaces = document.querySelectorAll(".menu a");

const secciones = document.querySelectorAll("main section[id]");

function actualizarMenu() {

let seccionActual = "";

secciones.forEach(seccion => {

const posicion = seccion.offsetTop - 150;

if (window.scrollY >= posicion) {
seccionActual = seccion.getAttribute("id");
}

});

enlaces.forEach(enlace => {

enlace.classList.remove("activo");

const destino = enlace.getAttribute("href");

if (destino === "#" + seccionActual) {
enlace.classList.add("activo");
}

});

if (window.scrollY < 200) {

enlaces.forEach(enlace => {
enlace.classList.remove("activo");
});

const inicio = document.querySelector(
'.menu a[href="index.html"]'
);

if (inicio) {
inicio.classList.add("activo");
}

}

}

window.addEventListener("scroll", actualizarMenu);

actualizarMenu();

}


/* =========================================
4. ANIMACIONES AL DESPLAZARSE
========================================= */

function activarAnimaciones() {

const elementos = document.querySelectorAll(
".titulo-seccion, .nosotros-contenido, " +
".tarjeta-servicio, .paso, .acceso-contenido"
);

elementos.forEach(elemento => {

elemento.style.opacity = "0";
elemento.style.transform = "translateY(25px)";
elemento.style.transition =
"opacity 0.7s ease, transform 0.7s ease";

});

if (!("IntersectionObserver" in window)) {

elementos.forEach(elemento => {

elemento.style.opacity = "1";
elemento.style.transform = "translateY(0)";

});

return;
}

const observador = new IntersectionObserver(
(entradas, observer) => {

entradas.forEach(entrada => {

if (entrada.isIntersecting) {

entrada.target.style.opacity = "1";
entrada.target.style.transform = "translateY(0)";

observer.unobserve(entrada.target);

}

});

},
{
threshold: 0.15
}
);

elementos.forEach(elemento => {
observador.observe(elemento);
});

}


/* =========================================
5. BOTÓN PARA VOLVER AL INICIO
========================================= */

function crearBotonInicio() {

const boton = document.createElement("button");

boton.innerHTML = "↑";

boton.setAttribute(
"aria-label",
"Volver al inicio de la página"
);

boton.id = "volver-inicio";

boton.style.cssText = `
position: fixed;
bottom: 25px;
right: 25px;
width: 48px;
height: 48px;
border: none;
border-radius: 50%;
background: #d98caf;
color: white;
font-size: 25px;
cursor: pointer;
box-shadow: 0 5px 18px rgba(120,80,100,0.20);
z-index: 999;
opacity: 0;
visibility: hidden;
transform: translateY(10px);
transition: 0.3s;
`;

document.body.appendChild(boton);

window.addEventListener("scroll", () => {

if (window.scrollY > 400) {

boton.style.opacity = "1";
boton.style.visibility = "visible";
boton.style.transform = "translateY(0)";

} else {

boton.style.opacity = "0";
boton.style.visibility = "hidden";
boton.style.transform = "translateY(10px)";

}

});

boton.addEventListener("click", () => {

window.scrollTo({
top: 0,
behavior: "smooth"
});

});

}


/* =========================================
6. NAVEGACIÓN DE ENLACES INTERNOS
========================================= */

function activarEnlaces() {

const enlaces = document.querySelectorAll('a[href^="#"]');

enlaces.forEach(enlace => {

enlace.addEventListener("click", evento => {

const destino = enlace.getAttribute("href");

if (destino === "#") return;

const seccion = document.querySelector(destino);

if (seccion) {

evento.preventDefault();

seccion.scrollIntoView({
behavior: "smooth",
block: "start"
});

}

});

});

}


/* =========================================
7. MENSAJE DE BIENVENIDA EN CONSOLA
========================================= */

console.log(
"%c COPACI ",
"background: #f4c9dc; color: #684b5b; " +
"font-size: 22px; font-weight: bold; padding: 10px;"
);

console.log(
"Sistema de Control Ciudadano. Tu comunidad, tu voz. 💗"
);


/* =========================================
8. REGISTRO DE CIUDADANOS COPACI
========================================= */

document.addEventListener("DOMContentLoaded", () => {

const formulario = document.getElementById("registroForm");

if (!formulario) return;

formulario.addEventListener("submit", async evento => {

evento.preventDefault();

const nombre = document.getElementById("nombre")?.value.trim();
const direccion = document.getElementById("direccion")?.value.trim();
const correo = document.getElementById("correo")?.value.trim().toLowerCase();
const password = document.getElementById("password")?.value;
const confirmarPassword = document.getElementById("confirmarPassword")?.value;
const privacidad = document.getElementById("privacidad")?.checked;

if (!nombre || !direccion || !correo || !password || !confirmarPassword) {
alert("Por favor, completa todos los campos.");
return;
}

if (nombre.length < 3) {
alert("El nombre debe tener al menos 3 caracteres.");
return;
}

if (password.length < 8) {
alert("La contraseña debe tener al menos 8 caracteres.");
return;
}

if (password !== confirmarPassword) {
alert("Las contraseñas no coinciden.");
return;
}

if (!privacidad) {
alert("Debes aceptar el aviso de privacidad.");
return;
}

if (!cryptoDisponible()) {
alert("Abre COPACI mediante Live Server o HTTPS para registrar tu cuenta.");
return;
}

const usuarios = leerLocalStorage("copaci_usuarios");

if (!Array.isArray(usuarios)) {
alert("No se pudieron leer los usuarios guardados.");
return;
}

const usuarioExistente = usuarios.find(
usuario => usuario.correo === correo
);

if (usuarioExistente) {
alert("Este correo electrónico ya está registrado.");
return;
}

// Evitar que alguien registre el correo reservado del administrador.
if (correo === "admin@copaci.local") {
alert("Este correo está reservado para la cuenta administrativa.");
return;
}

try {

const sal = crypto.getRandomValues(new Uint8Array(16));
const hash = await crearHash(password, sal);

const nuevoUsuario = {

id: Date.now(),

nombre: nombre,

direccion: direccion,

correo: correo,

sal: convertirHexadecimal(sal),

passwordHash: hash,

rol: "ciudadano",

fechaRegistro: new Date().toISOString()

};

usuarios.push(nuevoUsuario);

guardarLocalStorage("copaci_usuarios", usuarios);

alert(
"¡Registro exitoso! 💗\n\n" +
"Bienvenido a COPACI, " + nombre + ".\n\n" +
"Tu cuenta de ciudadano ha sido creada."
);

formulario.reset();

} catch (error) {

console.error("Error en el registro:", error);

alert("Ocurrió un error al registrar tu cuenta. Inténtalo nuevamente.");

}

});

});


/* =========================================
9. CUENTA DE DEMOSTRACIÓN ADMINISTRATIVA
========================================= */

// IMPORTANTE:
// Esta cuenta es únicamente para demostración escolar.
// No representa un sistema de autenticación seguro para producción.

const ADMIN_DEMO = {

nombre: "Administrador COPACI",

correo: "admin@copaci.local",

password: "COPACI_Admin_2026!"

};

async function crearAdministradorDemo() {

if (!cryptoDisponible()) {
throw new Error("Se necesita HTTPS o Live Server para crear la cuenta.");
}

const usuarios = leerLocalStorage("copaci_usuarios");

if (!Array.isArray(usuarios)) {
throw new Error("La lista de usuarios no es válida.");
}

const administradorExistente = usuarios.find(
usuario => usuario.correo === ADMIN_DEMO.correo
);

// Si ya existe, comprobar que tenga el rol administrativo.
if (administradorExistente) {

if (administradorExistente.rol !== "administrador") {
throw new Error(
"El correo reservado del administrador ya está registrado con otro rol."
);
}

return;
}

const sal = crypto.getRandomValues(new Uint8Array(16));
const hash = await crearHash(ADMIN_DEMO.password, sal);

const administrador = {

id: "admin-copaci-demo",

nombre: ADMIN_DEMO.nombre,

direccion: "Administración COPACI",

correo: ADMIN_DEMO.correo,

sal: convertirHexadecimal(sal),

passwordHash: hash,

rol: "administrador",

fechaRegistro: new Date().toISOString()

};

usuarios.push(administrador);

guardarLocalStorage("copaci_usuarios", usuarios);

}


/* =========================================
10. INICIO DE SESIÓN COPACI
========================================= */

document.addEventListener("DOMContentLoaded", () => {

const formulario = document.getElementById("loginForm");

if (!formulario) return;

formulario.addEventListener("submit", async evento => {

evento.preventDefault();

const correo = document.getElementById("loginCorreo")?.value.trim().toLowerCase();

const password = document.getElementById("loginPassword")?.value;

const rolSeleccionado = document.getElementById("loginRol")?.value;

const mensaje = document.getElementById("mensajeLogin");

const boton = document.getElementById("btnLogin");

function mostrarMensaje(texto, tipo) {

if (!mensaje) {
alert(texto);
return;
}

mensaje.textContent = texto;
mensaje.className = "mensaje-login " + tipo;

}

if (!correo || !password || !rolSeleccionado) {

mostrarMensaje(
"Completa todos los campos y selecciona el tipo de acceso.",
"error"
);

return;
}

if (!["ciudadano", "administrador"].includes(rolSeleccionado)) {

mostrarMensaje(
"El tipo de acceso seleccionado no es válido.",
"error"
);

return;
}

if (!cryptoDisponible()) {

mostrarMensaje(
"Abre COPACI mediante Live Server o HTTPS para iniciar sesión.",
"error"
);

return;
}

if (boton) {
boton.disabled = true;
boton.textContent = "Verificando...";
}

try {

// Crear la cuenta de administrador si todavía no existe.
await crearAdministradorDemo();

const usuarios = leerLocalStorage("copaci_usuarios");

if (!Array.isArray(usuarios)) {
throw new Error("La lista de usuarios no es válida.");
}

const usuario = usuarios.find(
item => item.correo === correo
);

if (!usuario) {

mostrarMensaje(
"El correo electrónico o la contraseña son incorrectos.",
"error"
);

return;
}

// Comprobar que el rol seleccionado coincida con el de la cuenta.
if (usuario.rol !== rolSeleccionado) {

mostrarMensaje(
rolSeleccionado === "administrador"
? "Esta cuenta no tiene permisos de administrador."
: "Esta cuenta no está registrada como ciudadano.",
"error"
);

return;
}

if (!usuario.sal || !usuario.passwordHash) {

mostrarMensaje(
"La cuenta tiene datos incompletos. Contacta con el administrador.",
"error"
);

return;
}

// Verificar contraseña.
const passwordCorrecta = await verificarPassword(password, usuario);

if (!passwordCorrecta) {

mostrarMensaje(
"El correo electrónico o la contraseña son incorrectos.",
"error"
);

return;
}

// Crear sesión sin almacenar la contraseña.
const sesion = {

id: usuario.id,

nombre: usuario.nombre,

correo: usuario.correo,

rol: usuario.rol,

fechaInicio: new Date().toISOString()

};

guardarLocalStorage("copaci_sesion", sesion);

mostrarMensaje(
"¡Bienvenido a COPACI! Acceso correcto.",
"exito"
);

// Redirigir según el rol REAL de la cuenta.
setTimeout(() => {

if (usuario.rol === "administrador") {

window.location.href = "admin.html";

} else if (usuario.rol === "ciudadano") {

window.location.href = "ciudadano.html";

}

}, 1000);

} catch (error) {

console.error("Error al iniciar sesión:", error);

mostrarMensaje(
error.message || "Ocurrió un error al verificar tu cuenta.",
"error"
);

} finally {

if (boton) {
boton.disabled = false;
boton.textContent = "Iniciar sesión →";
}

}

});

});


/* =========================================
11. PANEL DEL CIUDADANO COPACI
========================================= */

document.addEventListener("DOMContentLoaded", () => {

const panel = document.querySelector(".pagina-ciudadano");

if (!panel) return;

// Verificar sesión.
const sesion = leerLocalStorage("copaci_sesion", null);

if (!sesion || sesion.rol !== "ciudadano") {

alert("Debes iniciar sesión con una cuenta de ciudadano.");

window.location.href = "login.html";

return;
}

// Elementos del panel.
const nombreUsuario = document.getElementById("nombreUsuario");
const bienvenidaNombre = document.getElementById("bienvenidaNombre");

const totalSolicitudes = document.getElementById("totalSolicitudes");
const totalLuminarias = document.getElementById("totalLuminarias");
const totalBaches = document.getElementById("totalBaches");
const totalConstancias = document.getElementById("totalConstancias");

const tablaHistorial = document.getElementById("tablaHistorial");

if (nombreUsuario) nombreUsuario.textContent = sesion.nombre;

if (bienvenidaNombre) {
bienvenidaNombre.textContent = sesion.nombre.split(" ")[0];
}

// Obtener solicitudes.
function obtenerSolicitudes() {

const solicitudes = leerLocalStorage("copaci_solicitudes");

return Array.isArray(solicitudes) ? solicitudes : [];

}

// Guardar una solicitud.
function guardarSolicitud(solicitud) {

const solicitudes = obtenerSolicitudes();

solicitudes.push(solicitud);

guardarLocalStorage("copaci_solicitudes", solicitudes);

}

// Generar folios únicos.
function generarFolio(tipo) {

const prefijos = {
constancia: "CON",
luminaria: "LUM",
bache: "BAC"
};

const prefijo = prefijos[tipo] || "COP";

const fecha = new Date();

const fechaTexto =
fecha.getFullYear().toString() +
String(fecha.getMonth() + 1).padStart(2, "0") +
String(fecha.getDate()).padStart(2, "0");

const identificador =
Date.now().toString().slice(-6) +
Math.floor(Math.random() * 100).toString().padStart(2, "0");

return prefijo + "-" + fechaTexto + "-" + identificador;

}

// Obtener solicitudes del ciudadano actual.
function obtenerMisSolicitudes() {

return obtenerSolicitudes().filter(
solicitud => String(solicitud.usuarioId) === String(sesion.id)
);

}

// Actualizar estadísticas.
function actualizarResumen() {

const misSolicitudes = obtenerMisSolicitudes();

if (totalSolicitudes) {
totalSolicitudes.textContent = misSolicitudes.length;
}

if (totalLuminarias) {
totalLuminarias.textContent = misSolicitudes.filter(
solicitud => solicitud.tipo === "Luminaria"
).length;
}

if (totalBaches) {
totalBaches.textContent = misSolicitudes.filter(
solicitud => solicitud.tipo === "Bache"
).length;
}

if (totalConstancias) {
totalConstancias.textContent = misSolicitudes.filter(
solicitud => solicitud.tipo === "Constancia"
).length;
}

}

// Mostrar historial.
function mostrarHistorial() {

if (!tablaHistorial) return;

const misSolicitudes = obtenerMisSolicitudes();

misSolicitudes.sort((a, b) => {
return new Date(b.fecha) - new Date(a.fecha);
});

tablaHistorial.replaceChildren();

if (misSolicitudes.length === 0) {

const fila = document.createElement("tr");
const celda = document.createElement("td");

celda.colSpan = 4;
celda.textContent = "Aún no tienes solicitudes registradas.";

fila.appendChild(celda);
tablaHistorial.appendChild(fila);

return;
}

misSolicitudes.forEach(solicitud => {

const fila = document.createElement("tr");

const folio = document.createElement("td");
const tipo = document.createElement("td");
const fecha = document.createElement("td");
const estado = document.createElement("td");

folio.textContent = solicitud.folio;
tipo.textContent = solicitud.tipo;

fecha.textContent = new Date(
solicitud.fecha
).toLocaleDateString("es-MX");

const etiqueta = document.createElement("span");

etiqueta.className = "estado-solicitud";
etiqueta.textContent = solicitud.estado;

estado.appendChild(etiqueta);

fila.append(folio, tipo, fecha, estado);

tablaHistorial.appendChild(fila);

});

}

function actualizarPanel() {
actualizarResumen();
mostrarHistorial();
}


/* =====================================
12. SOLICITUD DE CONSTANCIAS
===================================== */

const formConstancia = document.getElementById("formConstancia");

if (formConstancia) {

formConstancia.addEventListener("submit", evento => {

evento.preventDefault();

const tipo = document.getElementById("tipoConstancia")?.value;

const motivo = document.getElementById("motivoConstancia")?.value.trim();

if (!tipo || !motivo) {
alert("Completa todos los campos de la constancia.");
return;
}

const folio = generarFolio("constancia");
const fecha = new Date().toISOString();

const solicitud = {

id: folio,
folio: folio,
usuarioId: sesion.id,
nombre: sesion.nombre,
correo: sesion.correo,
tipo: "Constancia",
documento: tipo,
motivo: motivo,
fecha: fecha,
estado: "Pendiente"

};

try {

guardarSolicitud(solicitud);

const folioComprobante = document.getElementById("folioComprobante");
const nombreComprobante = document.getElementById("nombreComprobante");
const tipoComprobante = document.getElementById("tipoComprobante");
const fechaComprobante = document.getElementById("fechaComprobante");
const motivoComprobante = document.getElementById("motivoComprobante");
const comprobante = document.getElementById("comprobanteConstancia");

if (folioComprobante) folioComprobante.textContent = folio;
if (nombreComprobante) nombreComprobante.textContent = sesion.nombre;
if (tipoComprobante) tipoComprobante.textContent = tipo;

if (fechaComprobante) {
fechaComprobante.textContent = new Date(fecha).toLocaleString("es-MX");
}

if (motivoComprobante) motivoComprobante.textContent = motivo;

if (comprobante) comprobante.hidden = false;

formConstancia.reset();

actualizarPanel();

alert(
"¡Solicitud registrada correctamente!\n\n" +
"Tu folio es: " + folio
);

} catch (error) {

console.error(error);
alert("No se pudo guardar la solicitud.");

}

});

}


/* =====================================
13. REPORTE DE LUMINARIAS
===================================== */

const formLuminaria = document.getElementById("formLuminaria");

if (formLuminaria) {

formLuminaria.addEventListener("submit", evento => {

evento.preventDefault();

const ubicacion = document.getElementById("ubicacionLuminaria")?.value.trim();
const entreCalles = document.getElementById("entreCalles")?.value.trim();
const descripcion = document.getElementById("descripcionLuminaria")?.value.trim();

if (!ubicacion || !entreCalles || !descripcion) {
alert("Completa todos los campos del reporte.");
return;
}

const folio = generarFolio("luminaria");

const solicitud = {

id: folio,
folio: folio,
usuarioId: sesion.id,
nombre: sesion.nombre,
correo: sesion.correo,
tipo: "Luminaria",
ubicacion: ubicacion,
entreCalles: entreCalles,
descripcion: descripcion,
fecha: new Date().toISOString(),
estado: "Pendiente"

};

try {

guardarSolicitud(solicitud);

formLuminaria.reset();

actualizarPanel();

alert(
"¡Reporte de luminaria enviado correctamente!\n\n" +
"Folio: " + folio
);

} catch (error) {

console.error(error);
alert("No se pudo registrar el reporte.");

}

});

}


/* =====================================
14. REPORTE DE BACHES
===================================== */

const formBache = document.getElementById("formBache");

if (formBache) {

formBache.addEventListener("submit", evento => {

evento.preventDefault();

const ubicacion = document.getElementById("ubicacionBache")?.value.trim();
const gravedad = document.getElementById("gravedadBache")?.value;
const descripcion = document.getElementById("descripcionBache")?.value.trim();

if (!ubicacion || !gravedad || !descripcion) {
alert("Completa todos los campos del reporte.");
return;
}

const folio = generarFolio("bache");

const solicitud = {

id: folio,
folio: folio,
usuarioId: sesion.id,
nombre: sesion.nombre,
correo: sesion.correo,
tipo: "Bache",
ubicacion: ubicacion,
gravedad: gravedad,
descripcion: descripcion,
fecha: new Date().toISOString(),
estado: "Pendiente"

};

try {

guardarSolicitud(solicitud);

formBache.reset();

actualizarPanel();

alert(
"¡Reporte de bache enviado correctamente!\n\n" +
"Folio: " + folio
);

} catch (error) {

console.error(error);
alert("No se pudo registrar el reporte.");

}

});

}


/* =====================================
15. IMPRIMIR COMPROBANTE
===================================== */

const btnImprimir = document.getElementById("btnImprimir");

if (btnImprimir) {
btnImprimir.addEventListener("click", () => {
window.print();
});
}


/* =====================================
16. CERRAR SESIÓN DEL CIUDADANO
===================================== */

const btnCerrarSesion = document.getElementById("btnCerrarSesion");

if (btnCerrarSesion) {

btnCerrarSesion.addEventListener("click", () => {

const confirmar = confirm(
"¿Estás seguro de que deseas cerrar sesión?"
);

if (!confirmar) return;

localStorage.removeItem("copaci_sesion");

window.location.href = "login.html";

});

}


/* =====================================
17. NAVEGACIÓN DEL MENÚ LATERAL
===================================== */

const enlacesLaterales = document.querySelectorAll(".enlace-lateral");

enlacesLaterales.forEach(enlace => {

enlace.addEventListener("click", () => {

enlacesLaterales.forEach(item => {
item.classList.remove("activo");
});

enlace.classList.add("activo");

});

});


/* =====================================
18. CARGAR INFORMACIÓN INICIAL
===================================== */

actualizarPanel();

console.log("Panel ciudadano COPACI cargado correctamente 💗");

});


/* =========================================
19. PANEL ADMINISTRATIVO COPACI
========================================= */

document.addEventListener("DOMContentLoaded", () => {

const panelAdmin = document.querySelector(".admin-layout");

if (!panelAdmin) return;

// Verificar sesión administrativa.
const sesion = leerLocalStorage("copaci_sesion", null);

if (!sesion || sesion.rol !== "administrador") {

alert("No tienes permiso para entrar al panel administrativo.");

window.location.href = "login.html";

return;
}

// Mostrar nombre del administrador.
const nombreAdmin = document.getElementById("nombreAdmin");

if (nombreAdmin) {
nombreAdmin.textContent = sesion.nombre;
}

// Obtener solicitudes.
function obtenerSolicitudes() {

const datos = leerLocalStorage("copaci_solicitudes");

return Array.isArray(datos) ? datos : [];

}

// Guardar solicitudes.
function guardarSolicitudes(solicitudes) {

guardarLocalStorage("copaci_solicitudes", solicitudes);

}

// Guardar movimiento administrativo.
function guardarMovimiento(solicitud, nuevoEstado) {

const historial = leerLocalStorage("copaci_historial_admin");

historial.unshift({

folio: solicitud.folio,

tipo: solicitud.tipo,

estado: nuevoEstado,

administrador: sesion.nombre,

fecha: new Date().toISOString()

});

guardarLocalStorage("copaci_historial_admin", historial);

}

// Crear celda de tabla.
function crearCelda(texto) {

const celda = document.createElement("td");

celda.textContent = texto || "—";

return celda;

}

// Crear selector de estado.
function crearSelector(solicitud) {

const selector = document.createElement("select");

const estados = [
"Pendiente",
"En proceso",
"Atendido"
];

estados.forEach(estado => {

const opcion = document.createElement("option");

opcion.value = estado;
opcion.textContent = estado;

if (solicitud.estado === estado) {
opcion.selected = true;
}

selector.appendChild(opcion);

});

selector.addEventListener("change", () => {

const solicitudes = obtenerSolicitudes();

const encontrada = solicitudes.find(
item => item.folio === solicitud.folio
);

if (!encontrada) return;

const estadoAnterior = encontrada.estado;

if (estadoAnterior === selector.value) return;

encontrada.estado = selector.value;

encontrada.fechaActualizacion = new Date().toISOString();

guardarSolicitudes(solicitudes);

guardarMovimiento(encontrada, selector.value);

actualizarAdministrador();

});

return selector;

}

// Crear fila de solicitud.
function crearFila(solicitud, tipo) {

const fila = document.createElement("tr");

fila.appendChild(crearCelda(solicitud.folio));
fila.appendChild(crearCelda(solicitud.nombre));

if (tipo === "Constancia") {

fila.appendChild(crearCelda(solicitud.documento));

fila.appendChild(crearCelda(
new Date(solicitud.fecha).toLocaleDateString("es-MX")
));

} else if (tipo === "Luminaria") {

fila.appendChild(crearCelda(
solicitud.ubicacion + " | Entre " +
(solicitud.entreCalles || "—")
));

fila.appendChild(crearCelda(solicitud.descripcion));

} else if (tipo === "Bache") {

fila.appendChild(crearCelda(solicitud.ubicacion));

fila.appendChild(crearCelda(solicitud.gravedad));

}

const estadoCelda = crearCelda(solicitud.estado);

const selectorCelda = document.createElement("td");

selectorCelda.appendChild(crearSelector(solicitud));

fila.appendChild(estadoCelda);
fila.appendChild(selectorCelda);

return fila;

}

// Mostrar solicitudes en las tablas.
function mostrarTabla(tipo, idTabla) {

const tabla = document.getElementById(idTabla);

if (!tabla) return;

tabla.replaceChildren();

const solicitudes = obtenerSolicitudes().filter(
solicitud => solicitud.tipo === tipo
);

if (solicitudes.length === 0) {

const fila = document.createElement("tr");

const celda = document.createElement("td");

celda.colSpan = 6;
celda.className = "admin-vacio";
celda.textContent = "No hay solicitudes registradas.";

fila.appendChild(celda);

tabla.appendChild(fila);

return;
}

solicitudes.forEach(solicitud => {
tabla.appendChild(crearFila(solicitud, tipo));
});

}

// Mostrar estadísticas.
function actualizarEstadisticas() {

const solicitudes = obtenerSolicitudes();

const pendientes = solicitudes.filter(
item => item.estado === "Pendiente"
).length;

const enProceso = solicitudes.filter(
item => item.estado === "En proceso"
).length;

const resueltas = solicitudes.filter(
item => item.estado === "Atendido"
).length;

const total = document.getElementById("totalSolicitudes");
const totalPendientes = document.getElementById("totalPendientes");
const totalProceso = document.getElementById("totalProceso");
const totalResueltas = document.getElementById("totalResueltas");

if (total) total.textContent = solicitudes.length;
if (totalPendientes) totalPendientes.textContent = pendientes;
if (totalProceso) totalProceso.textContent = enProceso;
if (totalResueltas) totalResueltas.textContent = resueltas;

}

// Mostrar historial administrativo.
function mostrarHistorialAdmin() {

const contenedor = document.getElementById("listaHistorial");

if (!contenedor) return;

const historial = leerLocalStorage("copaci_historial_admin");

contenedor.replaceChildren();

if (historial.length === 0) {

const mensaje = document.createElement("p");

mensaje.className = "admin-vacio";
mensaje.textContent = "No hay movimientos registrados.";

contenedor.appendChild(mensaje);

return;
}

historial.forEach(movimiento => {

const tarjeta = document.createElement("div");

tarjeta.className = "admin-movimiento";

tarjeta.textContent =
movimiento.administrador +
" actualizó el folio " +
movimiento.folio +
" (" + movimiento.tipo + ") a: " +
movimiento.estado +
" | " +
new Date(movimiento.fecha).toLocaleString("es-MX");

contenedor.appendChild(tarjeta);

});

}

// Actualizar todo el panel.
function actualizarAdministrador() {

mostrarTabla("Constancia", "tablaConstancias");

mostrarTabla("Luminaria", "tablaLuminarias");

mostrarTabla("Bache", "tablaBaches");

actualizarEstadisticas();

mostrarHistorialAdmin();

}

// Cerrar sesión administrativa.
const btnCerrarSesion = document.getElementById("btnCerrarSesion");

if (btnCerrarSesion) {

btnCerrarSesion.addEventListener("click", () => {

if (!confirm("¿Deseas cerrar tu sesión administrativa?")) {
return;
}

localStorage.removeItem("copaci_sesion");

window.location.href = "login.html";

});

}

// Cargar información.
actualizarAdministrador();

console.log("Panel administrativo COPACI iniciado correctamente.");

});

