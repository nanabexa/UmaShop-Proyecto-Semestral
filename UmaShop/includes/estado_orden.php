<?php
// Etiqueta de color para el estado de una orden. Necesita la variable $o.
/** @var array $o  Orden (fila de ordenes) que define la página */
?>
<?php if ($o['estado'] === 'Entregado'): ?>
    <span class="chip bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800"><i class="fa-solid fa-check"></i> Entregado</span>
<?php else: ?>
    <span class="chip bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-800"><i class="fa-solid fa-hourglass-half"></i> Pendiente</span>
<?php endif; ?>
