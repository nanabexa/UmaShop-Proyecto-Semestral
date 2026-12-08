# Casos de prueba – UmaShop

**Preparación:** importar `sql/umashop.sql` (deja la BD en su estado inicial) y usar las cuentas demo:
admin `admin@umashop.test / Admin2026`, cliente `sofia@umashop.test / Cliente2026`, cliente `carlos@umashop.test / Cliente2026`.
URL base: `http://localhost/umashop/`.

Columnas **Resultado obtenido** y **Evidencia** se llenan al ejecutar la prueba (ej. "Correcto" + `capturas/CP-01.png`).

## 1. Proceso de compra completo (proceso principal)

| ID | RF | Caso | Pasos | Resultado esperado | Resultado obtenido | Evidencia |
|---|---|---|---|---|---|---|
| CP-01 | RF-03 | Buscar y filtrar catálogo | 1. Abrir `index.php`. 2. Escribir "peluche" en el buscador. 3. Clic en categoría "Peluches". 4. Ordenar "Precio: menor a mayor". | Solo aparecen peluches que contienen "peluche", ordenados por precio ascendente; el contador muestra la cantidad. | | |
| CP-02 | RF-03 | Búsqueda sin resultados | Buscar "zzzz". | Mensaje "Sin resultados" y botón "Ver todo el catálogo". | | |
| CP-03 | RF-04 | Ver detalle | Clic en "Peluche Mochi Pony XL". | Se abre `producto.php?id=4` con imagen (o imagen por defecto), precio, stock y descripción. | | |
| CP-04 | RF-04 | Producto inexistente | Abrir `producto.php?id=999` y `producto.php?id=13` (inactivo). | Página de error 404 en ambos casos. | | |
| CP-05 | RF-05 | Agregar al carrito como visitante | Sin sesión, clic "Agregar" en 2 productos distintos. | Toast "Agregado: ..."; el contador del botón Carrito aumenta; el panel lateral muestra los productos y el total. | | |
| CP-06 | RF-05 | No superar el stock | En el detalle de "Figura Victoria en la Meta" (stock 3) poner cantidad 5 y agregar. | Toast de aviso "Solo hay 3 unidades..."; el carrito queda en 3; el botón "+" queda deshabilitado. | | |
| CP-07 | RF-05 | Cambiar cantidad, eliminar y vaciar | En `carrito.php`: cambiar una cantidad, eliminar un producto y luego "Vaciar carrito". | Subtotales y total se recalculan; al vaciar aparece "Tu carrito está vacío". | | |
| CP-08 | RF-06 | Finalizar compra como visitante | Con productos en el carrito y sin sesión, clic "Finalizar compra". | Redirige a `login.php` con aviso; tras iniciar sesión vuelve a `checkout.php` y el carrito se conserva. | | |
| CP-09 | RF-06 | Confirmar compra | Como Sofía, en `checkout.php` pulsar "Confirmar compra". | Se crea la orden `CMP-2026-####` en estado Pendiente con código `ENT-XXXXXX`; se muestra el pase; el carrito queda vacío; el stock de cada producto baja en la cantidad comprada. | | |
| CP-10 | RF-06 | Stock insuficiente al confirmar | 1. Sofía agrega 3 unidades de "Figura Victoria en la Meta". 2. En otra ventana, el admin edita su stock a 1. 3. Sofía confirma. | La compra no se registra (transacción revertida) y aparece "No hay stock suficiente..."; en el carrito la cantidad se ajusta a 1; el stock nunca queda negativo. | | |
| CP-11 | RF-07 | Historial y pase | Como Sofía abrir "Mis Órdenes" y pulsar "Ver pase". | Solo aparecen órdenes de Sofía; el pase muestra código, cliente, total y detalle; "Imprimir" imprime solo el pase. | | |
| CP-12 | RF-07 | Orden de otro usuario | Como Sofía abrir `orden.php?id=3` (orden de Carlos). | Error 404. | | |
| CP-13 | RF-10 | Entregar orden | Como admin: Órdenes → buscar el código ENT de CP-09 → "Entregar". | Estado cambia a "Entregado" con fecha de entrega; el cliente lo ve en su historial. | | |
| CP-14 | RF-10 | Entregar dos veces | Pulsar de nuevo "Entregar" en la misma orden. | Advertencia "esta orden YA fue entregada"; la fecha de entrega no cambia. | | |

## 2. Operaciones sobre la entidad principal (CRUD de productos)

| ID | RF | Caso | Pasos | Resultado esperado | Resultado obtenido | Evidencia |
|---|---|---|---|---|---|---|
| CP-15 | RF-09 | Listar productos (consume API) | Admin → Inventario de productos. | La tabla se carga con `fetch` (ver pestaña Red: `api/productos.php?todos=1`, 200) e incluye el producto inactivo #13. | | |
| CP-16 | RF-09 | Crear producto | "Nuevo producto" → llenar nombre, categoría, precio 15, stock 5, imagen `prueba.jpg` → Guardar. | Toast "Producto #N creado"; aparece en la tabla y en la tienda con la imagen por defecto (el archivo no existe). | | |
| CP-17 | RF-09 | Editar producto | Editar el producto de CP-16 y cambiar precio a 18. | Toast "actualizado"; nuevo precio en tabla y tienda. | | |
| CP-18 | RF-09 | Eliminar producto sin órdenes | Eliminar el producto de CP-16. | Se borra (toast "eliminado") y desaparece de la tabla. | | |
| CP-19 | RF-09 | Eliminar producto con órdenes | Eliminar "Peluche Mochi Pony XL" (#4, tiene órdenes). | Aviso "se desactivó en lugar de eliminarse"; queda "Inactivo" y deja de verse en la tienda; la orden CMP-2026-0001 sigue mostrando el producto. | | |
| CP-20 | RF-09 | Activar / desactivar por API | Clic en el icono del ojo de un producto. | Se envía DELETE o PUT a la API; toast de confirmación y el estado cambia. | | |
| CP-21 | RF-14 | Importar JSON | Admin → Importar → pulsar "Importar" con el ejemplo. | Respuesta 200 con creados/actualizados; los productos nuevos tienen stock 0 y categoría Accesorios. | | |
| CP-22 | RF-13 | Exportar JSON | Admin → Exportar → "Ver JSON" y "Descargar archivo". | Arreglo con `id, nombre, cantidad, precio`; se descarga `umashop_catalogo_AAAA-MM-DD.json`. | | |

## 3. Datos inválidos y campos obligatorios

| ID | RF | Caso | Pasos | Resultado esperado | Resultado obtenido | Evidencia |
|---|---|---|---|---|---|---|
| CP-23 | RF-01 | Registro con campos vacíos | Enviar el registro vacío. | Mensajes por campo: nombre, correo y contraseña obligatorios. No se crea el usuario. | | |
| CP-24 | RF-01 | Contraseña débil | Registrar con clave `abcdefgh` y luego `1234567`. | "mínimo 8 caracteres, con letras y números". | | |
| CP-25 | RF-01 | Correo duplicado / inválido | Registrar con `sofia@umashop.test` y luego con `correo-malo`. | "Ese correo ya está registrado" / "formato válido". | | |
| CP-26 | RF-01 | Registro correcto | Registrar `ana@umashop.test`, clave `Prueba2026`. | Cuenta creada e inicio de sesión automático (barra superior: Rol cliente). | | |
| CP-27 | RF-02 | Login incorrecto | Iniciar sesión con clave errónea. | "Correo o contraseña incorrectos." | | |
| CP-28 | RF-08 | Perfil: correo duplicado | En Perfil cambiar el correo a `carlos@umashop.test`. | "Ese correo ya está registrado"; no se guarda. | | |
| CP-29 | RF-08 | Perfil: cambiar contraseña | Clave actual correcta + nueva `Nueva2026`. Cerrar sesión y entrar con la nueva. | Toast "Perfil actualizado"; el login funciona con la nueva clave. Con clave actual incorrecta → error. | | |
| CP-30 | RF-09 | Producto inválido | Crear producto con nombre vacío, precio -5, stock 2.5, imagen `../x.php`. | Errores en cada campo; no se guarda. | | |
| CP-31 | Seg. | Token CSRF | Con las herramientas del navegador borrar el valor del campo `csrf` de un formulario y enviarlo. | Error 403 "token de seguridad incorrecto". | | |

## 4. Acceso sin permisos (verificado en el servidor)

| ID | RF | Caso | Pasos | Resultado esperado | Resultado obtenido | Evidencia |
|---|---|---|---|---|---|---|
| CP-32 | RF-11 | Visitante en páginas de cliente | Sin sesión abrir `mis-ordenes.php`, `perfil.php`, `checkout.php`. | Redirige a `login.php?volver=...` con aviso. | | |
| CP-33 | RF-11 | Visitante en admin | Sin sesión abrir `admin/index.php`. | Redirige al login. | | |
| CP-34 | RF-11 | Cliente en admin | Como Sofía escribir en la URL `admin/productos.php` y `admin/ordenes.php`. | Error 403 "No tienes permiso...". | | |
| CP-35 | RF-11 | Archivos internos | Abrir `includes/auth.php`, `config/config.php`, `sql/umashop.sql`. | Apache responde 403 (bloqueo por `.htaccess`). | | |
| CP-36 | RF-02 | Cerrar sesión | Pulsar "Salir" y luego abrir `mis-ordenes.php`. | Sesión cerrada; redirige al login. | | |

## 5. Consentimiento de cookies (RF-15, RF-12, RF-02)

> Usar una ventana de incógnito o borrar las cookies de `localhost` antes de cada caso.

| ID | RF | Caso | Pasos | Resultado esperado | Resultado obtenido | Evidencia |
|---|---|---|---|---|---|---|
| CP-37 | RF-15 | Banner en primera visita | Abrir la tienda en incógnito. | Banner rosa/lavanda fijo abajo con "Aceptar" y "Rechazar". Solo existe la cookie `PHPSESSID`. | | |
| CP-38 | RF-15 | Aceptar cookies | Pulsar "Aceptar". | Cookie `cookies_consent=si` (180 días); el banner no vuelve a aparecer al navegar. | | |
| CP-39 | RF-12 | Tema con consentimiento | Con cookies aceptadas cambiar a modo oscuro; cerrar el navegador y volver. | Existe la cookie `tema=oscuro` (30 días); el sitio abre en oscuro. | | |
| CP-40 | RF-02 | Recordarme con consentimiento | Login marcando "Recordarme"; cerrar el navegador y volver. | Existe `umashop_remember` (30 días) con un token (no la contraseña); la sesión se inicia sola. En la BD `token_recordar` contiene un hash. | | |
| CP-41 | RF-15 | Rechazar cookies | En incógnito pulsar "Rechazar". | `cookies_consent=no`; banner oculto. | | |
| CP-42 | RF-12 | Tema sin consentimiento | Con cookies rechazadas cambiar a oscuro. | El tema cambia durante la visita (toast "solo para esta visita"), pero NO se crea la cookie `tema`; al abrir otra sesión del navegador vuelve a claro. | | |
| CP-43 | RF-02 | Recordarme deshabilitado | Con cookies rechazadas abrir `login.php`. | Casilla "Recordarme" deshabilitada con el texto "Acepta las cookies para usar esta opción". Aunque se fuerce `recordar=1` (DevTools) no se crea la cookie (validación en PHP). | | |
| CP-44 | RF-15 | Cambiar la decisión | Footer → "Configuración de cookies" → "Aceptar todas" (después de haber rechazado y elegido tema oscuro). | `cookies_consent=si` y desde ese momento se crea la cookie `tema` con el tema actual. | | |
| CP-45 | RF-15 | Revocar | Con cookies aceptadas y "Recordarme" activo, ir a Configuración de cookies → "Rechazar opcionales". | Se eliminan las cookies `tema` y `umashop_remember` y el token en la BD. | | |

## 6. API (éxitos y errores) – colección `docs/UmaShop.postman_collection.json`

| ID | RF | Caso | Pasos | Resultado esperado | Resultado obtenido | Evidencia |
|---|---|---|---|---|---|---|
| CP-46 | RF-13 | GET colección | `GET /api/productos.php` | 200, `{"total":12,"productos":[...]}` sin campos sensibles. | | |
| CP-47 | API | GET por id | `GET /api/productos.php?id=4` | 200 con el producto. | | |
| CP-48 | API | GET inexistente / id inválido | `?id=9999` y `?id=abc` | 404 y 400 con `{"error": ...}`. | | |
| CP-49 | API | POST sin sesión | Logout y `POST /api/productos.php` | 401. | | |
| CP-50 | API | POST como cliente | Login cliente y `POST /api/productos.php` | 403. | | |
| CP-51 | API | POST válido (admin) | Login admin y crear producto. | 201, cabecera `Location`, producto creado. | | |
| CP-52 | API | POST inválido (admin) | Enviar nombre vacío, precio negativo, JSON mal formado. | 400 con `detalles` por campo / "JSON no es válido". | | |
| CP-53 | API | PUT (admin) | `PUT ?id={{id_creado}}` con `{"precio":32.5}` | 200 con el producto actualizado. | | |
| CP-54 | API | DELETE (admin) | `DELETE ?id={{id_creado}}` | 200, `activo:false`. | | |
| CP-55 | API | Método no permitido | `PATCH /api/productos.php?id=1` | 405 y cabecera `Allow`. | | |
| CP-56 | RF-14 | Importar con errores | `POST /api/importar.php` con una fila inválida. | 200 con `creados`, `actualizados` y `errores` por fila. | | |

## 7. Vista móvil y escritorio

| ID | RF | Caso | Pasos | Resultado esperado | Resultado obtenido | Evidencia |
|---|---|---|---|---|---|---|
| CP-57 | Diseño | Escritorio (1366×768) | Recorrer catálogo, detalle, carrito, checkout, pase y admin. | Grid de 4 columnas, buscador en el header, tablas completas. | | |
| CP-58 | Diseño | Móvil (375×812, DevTools) | Recorrer las mismas páginas. | 1 columna; buscador móvil bajo el header; botones con iconos; carrito lateral a pantalla completa; tablas con desplazamiento horizontal; banner de cookies legible. | | |
| CP-59 | Diseño | Modo oscuro | Activar modo oscuro y recorrer las páginas. | Fondos morado oscuro con acentos rosa/lavanda, texto legible en todas las pantallas. | | |
| CP-60 | Diseño | Navegación sin enlaces rotos | Pulsar todos los botones del menú, footer y panel admin con cada rol. | Todos llevan a una página funcional (sin 404 inesperados). | | |
| CP-61 | Info | Sobre nosotros | Footer → "Sobre nosotros". Clic en una categoría. | Secciones en orden (Misión y visión, Cómo comprar, Qué vendemos, Visítanos, Equipo); los contadores de categorías coinciden con el catálogo; el clic abre el catálogo filtrado. | | |

## Limitaciones pendientes

- No hay pago en línea ni recuperación de contraseña por correo (fuera del alcance).
- Las imágenes se copian manualmente a `imagenes/productos/` (no hay subida de archivos).
- El "código visual" del pase es decorativo, no un QR escaneable.
