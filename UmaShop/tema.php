<?php
// =====================================================================
// tema.php: cambia entre modo claro y oscuro (RF-12)
// Siempre dura la visita actual ($_SESSION). Solo si el usuario aceptó
// las cookies se guarda también en la cookie "tema" por 30 días.
// =====================================================================
require_once __DIR__ . '/includes/inicio.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();
    $guardado = guardar_tema($_POST['tema'] ?? 'claro');
    if (!$guardado) {
        poner_mensaje('aviso', 'Tema cambiado solo para esta visita (no aceptaste las cookies).');
    }
}
redirigir(ruta_segura($_POST['volver'] ?? ''));
