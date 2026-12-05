
// Seleccionar todos los botones de las reflexiones
const botones = document.querySelectorAll(".boton");

// Recorrer cada botón
botones.forEach(function (boton) {

    boton.addEventListener("click", function () {

        // Obtener el ID de la reflexión correspondiente
        const id = boton.getAttribute("data-target");

        // Buscar la reflexión
        const reflexion = document.getElementById(id);

        // Mostrar u ocultar la reflexión
        reflexion.classList.toggle("visible");

        // Cambiar el texto del botón
        if (reflexion.classList.contains("visible")) {
            boton.textContent = "Ocultar reflexión";
        } else {
            boton.textContent = "Ver mi reflexión";
        }

    });

});
