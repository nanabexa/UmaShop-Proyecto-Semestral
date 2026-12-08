// =====================================================================
// js/tailwind-config.js: configuración GLOBAL de Tailwind (CDN).
// Se carga en includes/header.php justo después del script de Tailwind.
// Aquí se definen la paleta "uma", las fuentes y el modo oscuro.
// =====================================================================
tailwind.config = {
    darkMode: 'class', // el modo oscuro se activa con la clase "dark" en <html>
    theme: {
        extend: {
            fontFamily: {
                sans: ['Plus Jakarta Sans', 'sans-serif'],
                display: ['Outfit', 'sans-serif'],
            },
            colors: {
                uma: {
                    rosa: '#FF6FA5',      // rosa sakura protagonista
                    profundo: '#E0447F',  // rosa profundo (hover / énfasis)
                    lavanda: '#B79CFF',   // lavanda para degradados
                    celeste: '#6EC6FF',   // celeste secundario
                    morado: '#3B2A5E',    // morado oscuro para detalles
                    crema: '#FFF7FB',     // fondo crema rosado
                    noche: '#1A1330',     // fondo en modo oscuro
                    tarjeta: '#251B3F',   // tarjetas en modo oscuro
                    borde: '#43336B',     // bordes en modo oscuro
                },
            },
        },
    },
};
