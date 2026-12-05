// Caja de diálogo para confirmar eliminación
function confirmarEliminacion() {
    return confirm("¿Estás seguro de que deseas eliminar este pedido de Starbucks?");
}

// Caja de diálogo informativa del menú
function mostrarInfo() {
    alert("Proyecto Final - Sistema de Pedidos Starbucks\nDesarrollado con HTML, CSS, JS, PHP y MySQL.");
}

// Validación antes de enviar
function validarFormulario() {
    let cliente = document.getElementById("cliente").value.trim();
    if (cliente === "") {
        alert("Por favor, escribe el nombre del cliente.");
        return false;
    }
    return true;
}

// Actualizar reloj en la barra de estado
setInterval(() => {
    const ahora = new Date();
    document.getElementById("reloj").innerText = "Hora: " + ahora.toLocaleTimeString();
}, 1000);