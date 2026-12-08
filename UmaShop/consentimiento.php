<?php
// =====================================================================
// consentimiento.php: "Configuración de cookies" (RF-15)
// GET  -> explica las cookies y muestra la decisión actual.
// POST -> guarda la decisión ("si" / "no") en la cookie cookies_consent.
// =====================================================================
require_once __DIR__ . '/includes/inicio.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();
    $decision = ($_POST['decision'] ?? '') === 'si' ? 'si' : 'no';
    guardar_consentimiento($pdo, $decision);
    poner_mensaje('exito', $decision === 'si'
        ? 'Cookies aceptadas: tu tema y "Recordarme" se guardarán.'
        : 'Cookies opcionales rechazadas: solo usamos la cookie de sesión.');
    redirigir(ruta_segura($_POST['volver'] ?? url('consentimiento.php')));
}

$decision = consentimiento_cookies();
$titulo = 'Configuración de cookies';
require __DIR__ . '/includes/header.php';
?>
<main class="flex-1 max-w-3xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="titulo text-2xl sm:text-3xl mb-2"><i class="fa-solid fa-cookie-bite text-uma-rosa"></i> Configuración de cookies</h1>
    <p class="texto-suave text-sm mb-6">
        Decisión actual:
        <?php if ($decision === 'si'): ?>
            <span class="chip bg-emerald-100 text-emerald-700">Aceptadas</span>
        <?php elseif ($decision === 'no'): ?>
            <span class="chip bg-rose-100 text-rose-700">Rechazadas</span>
        <?php else: ?>
            <span class="chip bg-slate-200 text-slate-700">Sin decidir</span>
        <?php endif; ?>
    </p>

    <div class="tarjeta overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-pink-50/60 dark:bg-uma-noche/60 text-[11px] uppercase texto-suave">
                <tr><th class="p-3">Cookie</th><th class="p-3">Tipo</th><th class="p-3">Para qué sirve</th><th class="p-3">Duración</th></tr>
            </thead>
            <tbody class="divide-y divide-pink-100 dark:divide-uma-borde">
                <tr><td class="p-3 font-mono text-xs">PHPSESSID</td><td class="p-3">Necesaria</td><td class="p-3">Mantiene tu sesión y tu carrito.</td><td class="p-3">Hasta cerrar el navegador</td></tr>
                <tr><td class="p-3 font-mono text-xs">cookies_consent</td><td class="p-3">Necesaria</td><td class="p-3">Recuerda esta decisión.</td><td class="p-3">180 días</td></tr>
                <tr><td class="p-3 font-mono text-xs">tema</td><td class="p-3">Opcional</td><td class="p-3">Guarda el modo claro u oscuro.</td><td class="p-3">30 días</td></tr>
                <tr><td class="p-3 font-mono text-xs">umashop_remember</td><td class="p-3">Opcional</td><td class="p-3">"Recordarme": inicia sesión sin escribir la contraseña (guarda un token, nunca la contraseña).</td><td class="p-3">30 días</td></tr>
            </tbody>
        </table>
    </div>

    <div class="tarjeta p-6 mt-6">
        <p class="text-sm texto-suave">Si rechazas, el tema solo durará esta visita y la opción "Recordarme" quedará deshabilitada. Puedes cambiar de opinión cuando quieras.</p>
        <form method="post" class="flex flex-wrap gap-3 mt-4">
            <?= campo_csrf() ?>
            <button type="submit" name="decision" value="no" class="btn-secundario"><i class="fa-solid fa-xmark"></i> Rechazar opcionales</button>
            <button type="submit" name="decision" value="si" class="btn-primario"><i class="fa-solid fa-check"></i> Aceptar todas</button>
        </form>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
