// =====================================================================
// js/app.js: comportamiento visual común (carrito lateral, toasts y pase).
// La lógica importante (stock, precios, permisos) está en PHP, no aquí.
// =====================================================================

// Abre o cierra el carrito lateral
function abrirCarrito(abrir) {
    document.getElementById('carrito-fondo').classList.toggle('hidden', !abrir);
    const panel = document.getElementById('carrito-panel');
    panel.classList.toggle('drawer-open', abrir);
    panel.classList.toggle('drawer-closed', !abrir);
}

// Cierra el carrito con la tecla Escape
document.addEventListener('keydown', (evento) => {
    if (evento.key === 'Escape') abrirCarrito(false);
});

// Muestra una notificación pequeña abajo a la derecha
function mostrarToast(texto, tipo = 'exito') {
    const colores = {
        exito: 'bg-uma-morado',
        aviso: 'bg-amber-500',
        error: 'bg-rose-600',
    };
    const toast = document.createElement('div');
    toast.className = `${colores[tipo] || colores.exito} text-white px-4 py-2.5 rounded-2xl shadow-lg text-xs sm:text-sm font-semibold transition-opacity duration-300 max-w-xs`;
    toast.textContent = texto; // textContent: nunca interpreta HTML
    document.getElementById('toast-container').appendChild(toast);
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, tipo === 'aviso' ? 5000 : 3000);
}

// Si PHP dejó un mensaje pendiente, lo mostramos como toast
const mensajeFlash = document.getElementById('mensaje-flash');
if (mensajeFlash) {
    mostrarToast(mensajeFlash.dataset.texto, mensajeFlash.dataset.tipo);
}

// ---------------------------------------------------------------------
// Pase de retiro: dibujos decorativos generados a partir del código ENT
// (no son un QR real; el código que vale es el texto ENT-XXXXXX)
// ---------------------------------------------------------------------
function dibujarCodigoVisual(texto) {
    const tamano = 9;
    let hash = 2166136261;
    for (let i = 0; i < texto.length; i++) {
        hash ^= texto.charCodeAt(i);
        hash = Math.imul(hash, 16777619);
    }
    let cuadros = '';
    for (let fila = 0; fila < tamano; fila++) {
        for (let col = 0; col < tamano; col++) {
            const esquina = (fila < 2 && col < 2) || (fila < 2 && col >= tamano - 2) || (fila >= tamano - 2 && col < 2);
            const bit = ((hash >>> ((fila * tamano + col) % 24)) ^ (fila * 3 + col)) & 1;
            if (esquina || bit === 1) {
                cuadros += `<rect x="${col * 10 + 5}" y="${fila * 10 + 5}" width="8" height="8" rx="1.5" fill="#3B2A5E"/>`;
            }
        }
    }
    return `<svg viewBox="0 0 100 100" class="w-full h-full"><rect width="100" height="100" rx="8" fill="#FFF0F6"/>${cuadros}</svg>`;
}

function dibujarBarras(texto) {
    let barras = '';
    let x = 4;
    for (let i = 0; i < texto.length; i++) {
        const codigo = texto.charCodeAt(i);
        const ancho1 = (codigo % 3) + 1;
        const ancho2 = ((codigo >> 2) % 2) + 1;
        barras += `<rect x="${x}" y="2" width="${ancho1}" height="28" fill="#3B2A5E"/>`;
        x += ancho1 + 2;
        barras += `<rect x="${x}" y="2" width="${ancho2}" height="28" fill="#FF6FA5"/>`;
        x += ancho2 + 3;
    }
    return `<svg viewBox="0 0 ${Math.max(x, 120)} 32" class="w-full h-full" preserveAspectRatio="none">${barras}</svg>`;
}

document.querySelectorAll('[data-qr]').forEach((caja) => {
    caja.innerHTML = dibujarCodigoVisual(caja.dataset.qr);
});
document.querySelectorAll('[data-barras]').forEach((caja) => {
    caja.innerHTML = dibujarBarras(caja.dataset.barras);
});
