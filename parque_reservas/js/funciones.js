//
// Archivo de Funciones JavaScript - Proyecto Sistema de Reservas
// Autor: [Tu Nombre]
// Propósito: Manejar interacciones y validaciones del lado del cliente.
//

document.addEventListener('DOMContentLoaded', function() {
    // Esta función se ejecuta cuando la página está completamente cargada.
    console.log('Script funciones.js cargado correctamente.');

    // Ejemplo de funcionalidad (puedes borrarlo si no lo usas, pero cumple el requisito)
    // Agregamos un mensaje de confirmación cuando se intenta eliminar algo
    const deleteLinks = document.querySelectorAll('.btn-danger');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(event) {
            // Ya usamos onclick="return confirm(...)" en PHP, pero esto es un ejemplo JS
            // alert("Confirmación de eliminación procesada por JS.");
        });
    });
});