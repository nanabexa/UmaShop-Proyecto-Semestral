// =====================================================================
// js/admin-productos.js: tabla de productos del panel admin.
// CONSUME LA API PROPIA con fetch():
//   GET    api/productos.php?todos=1   -> listar
//   PUT    api/productos.php?id=X      -> activar
//   DELETE api/productos.php?id=X      -> desactivar
// =====================================================================
const panel = document.getElementById('panel-productos');
const URL_API = panel.dataset.api;
const tabla = document.getElementById('tabla-productos');
const filtroTexto = document.getElementById('filtro-texto');
const filtroCategoria = document.getElementById('filtro-categoria');

// Escapa texto para meterlo en HTML sin riesgo (evita XSS)
function escapar(texto) {
    const div = document.createElement('div');
    div.textContent = texto ?? '';
    return div.innerHTML;
}

// 1) Pedir los productos a la API y dibujar la tabla
async function cargarProductos() {
    const parametros = new URLSearchParams({
        todos: 1,
        buscar: filtroTexto.value.trim(),
        categoria: filtroCategoria.value,
    });
    try {
        const respuesta = await fetch(`${URL_API}?${parametros}`);
        const datos = await respuesta.json();
        if (!respuesta.ok) throw new Error(datos.error || 'Error al cargar');
        dibujarTabla(datos.productos);
        document.getElementById('total-productos').textContent = `${datos.total} registros`;
    } catch (error) {
        tabla.innerHTML = `<tr><td colspan="7" class="py-8 text-center text-rose-600">No se pudo cargar: ${escapar(error.message)}</td></tr>`;
    }
}

function dibujarTabla(productos) {
    if (productos.length === 0) {
        tabla.innerHTML = '<tr><td colspan="7" class="py-8 text-center texto-suave">No hay productos con ese filtro.</td></tr>';
        return;
    }
    tabla.innerHTML = productos.map((p) => `
        <tr class="hover:bg-pink-50/30 dark:hover:bg-uma-noche/30 ${p.activo ? '' : 'opacity-60'}">
            <td class="py-3 px-4 font-mono text-xs text-slate-400">#${String(p.id).padStart(3, '0')}</td>
            <td class="py-3 px-4">
                <div class="flex items-center gap-2.5">
                    <img src="${escapar(p.imagen_url)}" alt="" class="w-9 h-9 rounded-lg object-cover bg-pink-50 shrink-0">
                    <span class="font-bold">${escapar(p.nombre)}</span>
                </div>
            </td>
            <td class="py-3 px-4"><span class="px-2 py-0.5 rounded bg-sky-50 dark:bg-sky-950/40 text-sky-700 dark:text-uma-celeste text-xs font-bold">${escapar(p.categoria)}</span></td>
            <td class="py-3 px-4 font-bold">$${p.precio.toFixed(2)}</td>
            <td class="py-3 px-4 font-mono text-xs font-bold ${p.stock === 0 ? 'text-rose-500' : ''}">${p.stock}</td>
            <td class="py-3 px-4">
                ${p.activo
                    ? '<span class="chip bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">Activo</span>'
                    : '<span class="chip bg-slate-200 text-slate-600 dark:bg-slate-700 dark:text-slate-200">Inactivo</span>'}
            </td>
            <td class="py-3 px-4 text-right whitespace-nowrap">
                <a href="${panel.dataset.editar}?id=${p.id}" class="p-1.5 rounded-lg text-slate-500 hover:text-uma-profundo hover:bg-pink-50" title="Editar"><i class="fa-solid fa-pen"></i></a>
                <button type="button" onclick="cambiarEstado(${p.id}, ${p.activo})" class="p-1.5 rounded-lg text-slate-500 hover:text-sky-600 hover:bg-sky-50" title="${p.activo ? 'Desactivar (DELETE API)' : 'Activar (PUT API)'}">
                    <i class="fa-solid ${p.activo ? 'fa-eye-slash' : 'fa-eye'}"></i>
                </button>
                <form action="${panel.dataset.eliminar}" method="post" class="inline" onsubmit="return confirm('¿Eliminar el producto #${p.id}? Si tiene órdenes solo se desactivará.')">
                    <input type="hidden" name="csrf" value="${panel.dataset.csrf}">
                    <input type="hidden" name="id" value="${p.id}">
                    <button class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50" title="Eliminar"><i class="fa-solid fa-trash"></i></button>
                </form>
            </td>
        </tr>
    `).join('');
}

// 2) Activar (PUT) o desactivar (DELETE) usando la API
async function cambiarEstado(id, estaActivo) {
    const opciones = estaActivo
        ? { method: 'DELETE' }
        : { method: 'PUT', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ activo: true }) };
    try {
        const respuesta = await fetch(`${URL_API}?id=${id}`, opciones);
        const datos = await respuesta.json();
        if (!respuesta.ok) throw new Error(datos.error || 'Error en la API');
        mostrarToast(estaActivo ? `Producto #${id} desactivado` : `Producto #${id} activado`);
        cargarProductos();
    } catch (error) {
        mostrarToast(error.message, 'error');
    }
}

// Filtrar mientras se escribe (con una pequeña espera para no saturar la API)
let espera;
filtroTexto.addEventListener('input', () => {
    clearTimeout(espera);
    espera = setTimeout(cargarProductos, 300);
});
filtroCategoria.addEventListener('change', cargarProductos);

cargarProductos();
