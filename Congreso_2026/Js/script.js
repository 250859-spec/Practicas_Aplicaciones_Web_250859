
// Seleccionamos el botón y el apartado de reflexión
const botonReflexion = document.getElementById("botonReflexion");
const reflexion = document.getElementById("reflexion");

// Mostrar u ocultar la reflexión
botonReflexion.addEventListener("click", function () {

    reflexion.classList.toggle("visible");

    if (reflexion.classList.contains("visible")) {
        botonReflexion.textContent = "Ocultar reflexión";
    } else {
        botonReflexion.textContent = "Ver mi reflexión";
    }

});
