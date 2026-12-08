// =====================================================================
// js/admin-importar.js: exportar (GET) e importar (POST) con fetch().
// =====================================================================
const panelImportar = document.getElementById('panel-importar');

// Exportar: muestra el JSON que devuelve la API
document.getElementById('btn-exportar').addEventListener('click', async () => {
    const salida = document.getElementById('resultado-exportar');
    try {
        const respuesta = await fetch(panelImportar.dataset.exportar);
        const datos = await respuesta.json();
        salida.textContent = JSON.stringify(datos, null, 2);
    } catch (error) {
        salida.textContent = 'Error: ' + error.message;
    }
});

// Importar: envía el JSON del textarea a la API
document.getElementById('btn-importar').addEventListener('click', async () => {
    const salida = document.getElementById('resultado-importar');
    const texto = document.getElementById('json-importar').value;

    // Revisamos que sea JSON antes de enviarlo (el servidor también valida)
    try {
        JSON.parse(texto);
    } catch (error) {
        salida.textContent = 'El texto no es un JSON válido: ' + error.message;
        mostrarToast('JSON inválido', 'error');
        return;
    }

    try {
        const respuesta = await fetch(panelImportar.dataset.importar, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: texto,
        });
        const datos = await respuesta.json();
        salida.textContent = `HTTP ${respuesta.status}\n` + JSON.stringify(datos, null, 2);
        if (respuesta.ok) {
            mostrarToast(`Creados: ${datos.creados} · Actualizados: ${datos.actualizados}`, datos.errores.length ? 'aviso' : 'exito');
        } else {
            mostrarToast(datos.error, 'error');
        }
    } catch (error) {
        salida.textContent = 'Error de red: ' + error.message;
    }
});
