<?php
// =====================================================================
// admin/importar.php: pantalla para exportar (RF-13) e importar (RF-14)
// el catálogo en JSON. Ambas operaciones se hacen con fetch() a la API.
// =====================================================================
require_once __DIR__ . '/../includes/inicio.php';
requerir_admin();

$ejemplo = json_encode([
    ['id' => 50, 'nombre' => 'Llavero Herradura Dorada', 'precio' => 7.5],
    ['id' => 51, 'nombre' => 'Póster Mini A4 Sakura', 'precio' => 5.25, 'cantidad' => 12],
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

$titulo = 'Importar / Exportar';
$scripts_extra = ['js/admin-importar.js'];
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/menu.php';
?>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6" id="panel-importar"
         data-exportar="<?= url('api/exportar.php') ?>" data-importar="<?= url('api/importar.php') ?>">
        <section class="tarjeta p-6 space-y-4">
            <h2 class="font-display font-extrabold text-lg"><i class="fa-solid fa-file-export text-uma-celeste"></i> Exportar catálogo</h2>
            <p class="text-sm texto-suave">Obtiene los productos activos con <code>id, nombre, cantidad, precio</code> desde <code>GET api/exportar.php</code>.</p>
            <div class="flex flex-wrap gap-2">
                <button type="button" id="btn-exportar" class="btn-primario"><i class="fa-solid fa-eye"></i> Ver JSON</button>
                <a href="<?= url('api/exportar.php?descargar=1') ?>" class="btn-secundario"><i class="fa-solid fa-download"></i> Descargar archivo</a>
            </div>
            <pre id="resultado-exportar" class="text-xs bg-uma-crema dark:bg-uma-noche border border-pink-100 dark:border-uma-borde rounded-2xl p-4 max-h-96 overflow-auto">Pulsa "Ver JSON".</pre>
        </section>

        <section class="tarjeta p-6 space-y-4">
            <h2 class="font-display font-extrabold text-lg"><i class="fa-solid fa-file-import text-uma-rosa"></i> Importar productos</h2>
            <p class="text-sm texto-suave">
                Pega un arreglo JSON con <code>id, nombre, precio</code>. Si el id existe se actualizan nombre y precio;
                si no existe se crea con <strong>cantidad 0</strong> y categoría <strong>Accesorios</strong> (valores por defecto).
                Opcional: <code>cantidad</code>.
            </p>
            <textarea id="json-importar" rows="10" class="campo font-mono !text-xs"><?= e($ejemplo) ?></textarea>
            <button type="button" id="btn-importar" class="btn-primario"><i class="fa-solid fa-upload"></i> Importar</button>
            <pre id="resultado-importar" class="text-xs bg-uma-crema dark:bg-uma-noche border border-pink-100 dark:border-uma-borde rounded-2xl p-4 max-h-60 overflow-auto">Aquí verás la respuesta de la API.</pre>
        </section>
    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
