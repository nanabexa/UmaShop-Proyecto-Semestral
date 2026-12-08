# API REST de UmaShop

API propia en PHP que intercambia **JSON** y trabaja con la entidad principal **productos**.

- **URL base:** `http://localhost/umashop/api`
- **Formato:** todas las respuestas son `application/json; charset=utf-8`.
- **Errores:** siempre con la forma `{"error": "mensaje"}` (las validaciones añaden `"detalles"`).
- **Autenticación:** por **sesión de PHP** (cookie `PHPSESSID`). Las operaciones de escritura exigen rol **admin**.
  Para obtener la sesión desde Postman se usa `POST /api/sesion.php`. Desde la web basta con iniciar sesión normalmente.
- **Datos sensibles:** la API nunca devuelve contraseñas, hashes ni tokens.
- **Consumo desde la aplicación:** `admin/productos.php` (con `js/admin-productos.js`) lista con `GET`, activa con `PUT` y desactiva con `DELETE`; `admin/importar.php` usa `GET exportar` y `POST importar`.

### Códigos HTTP usados

| Código | Significado en UmaShop |
|---|---|
| 200 OK | Consulta, actualización, desactivación o importación correcta |
| 201 Created | Producto creado (incluye cabecera `Location`) |
| 400 Bad Request | JSON inválido, falta `Content-Type: application/json`, id mal formado o datos que no pasan la validación |
| 401 Unauthorized | No hay sesión iniciada / credenciales incorrectas |
| 403 Forbidden | Hay sesión pero el usuario no es administrador |
| 404 Not Found | El producto no existe |
| 405 Method Not Allowed | Método HTTP no soportado (incluye cabecera `Allow`) |
| 500 Internal Server Error | Error inesperado del servidor o de la base de datos |

### Objeto Producto

```json
{
  "id": 4,
  "nombre": "Peluche Mochi Pony XL",
  "descripcion": "Peluche ultra suave de 35 cm con relleno hipoalergénico.",
  "precio": 34.99,
  "stock": 14,
  "id_categoria": 2,
  "categoria": "Peluches",
  "imagen": "peluche1.jpg",
  "imagen_url": "/umashop/imagenes/productos/peluche1.jpg",
  "insignia": "Top Ventas",
  "activo": true
}
```

Reglas de validación (POST/PUT):

| Campo | Regla |
|---|---|
| `nombre` | obligatorio, máx. 120 caracteres |
| `precio` | obligatorio, número > 0 |
| `stock` | obligatorio, entero ≥ 0 |
| `id_categoria` | obligatorio, debe existir (1 Figuras, 2 Peluches, 3 Llaveros, 4 Pósters, 5 Accesorios) |
| `descripcion` | opcional |
| `imagen` | opcional, solo nombre de archivo `.jpg/.jpeg/.png/.webp/.gif` (sin carpetas) |
| `insignia` | opcional: `Nuevo`, `Top Ventas` o `Edición Limitada` |
| `activo` | opcional, `true`/`false` (por defecto `true` al crear) |

---

## 1. Sesión (para probar con Postman)

### `POST /api/sesion.php` — Iniciar sesión
- **Autenticación:** no requiere.
- **Cuerpo (JSON):** `correo` (obligatorio), `contrasena` (obligatorio).

```http
POST /umashop/api/sesion.php
Content-Type: application/json

{"correo": "admin@umashop.test", "contrasena": "Admin2026"}
```
**200**
```json
{ "mensaje": "Sesión iniciada.", "usuario": { "id": 1, "nombre": "Administrador UmaShop", "correo": "admin@umashop.test", "rol": "admin" } }
```
**Errores:** `400` (faltan campos o JSON inválido), `401` `{"error": "Correo o contraseña incorrectos."}`.

### `GET /api/sesion.php` — Usuario conectado
**200** `{"usuario": {...}}` · **401** `{"error": "No hay una sesión iniciada."}`

### `DELETE /api/sesion.php` — Cerrar sesión
**200** `{"mensaje": "Sesión cerrada."}`

---

## 2. Productos

### `GET /api/productos.php` — Listar productos
- **Propósito:** consultar la colección (catálogo).
- **Autenticación:** pública. Los inactivos solo aparecen si un admin envía `todos=1`.
- **Parámetros (query, todos opcionales):**

| Parámetro | Descripción | Ejemplo |
|---|---|---|
| `buscar` | texto en nombre o descripción | `peluche` |
| `categoria` | id de la categoría | `2` |
| `orden` | `destacados`, `precio_asc`, `precio_desc`, `nombre_asc`, `nombre_desc` | `precio_asc` |
| `todos` | `1` = incluir inactivos (solo admin) | `1` |

```http
GET /umashop/api/productos.php?buscar=peluche&orden=precio_asc
```
**200**
```json
{ "total": 2, "productos": [ { "id": 5, "nombre": "Peluche Mini Jinete", "precio": 19.5, "...": "..." }, { "id": 4, "...": "..." } ] }
```
**Errores:** `400` `{"error": "Orden no válido. Usa: destacados, precio_asc, precio_desc, nombre_asc, nombre_desc."}`

### `GET /api/productos.php?id={id}` — Consultar un producto
- **Autenticación:** pública (el admin también puede ver productos inactivos).

```http
GET /umashop/api/productos.php?id=4
```
**200** → objeto Producto.
**Errores:** `400` `{"error": "El parámetro id debe ser un número entero positivo."}` · `404` `{"error": "No existe un producto con id 999."}`

### `POST /api/productos.php` — Crear producto
- **Autenticación:** sesión de **admin**.
- **Cabecera:** `Content-Type: application/json`.

```http
POST /umashop/api/productos.php
Content-Type: application/json

{
  "nombre": "Figura Salida Rápida",
  "descripcion": "Figura de 15 cm",
  "precio": 29.9,
  "stock": 10,
  "id_categoria": 1,
  "imagen": "figura4.jpg",
  "insignia": "Nuevo"
}
```
**201** (cabecera `Location: /umashop/api/productos.php?id=14`) → objeto Producto creado.

**Errores:**
- `400` validación:
  ```json
  { "error": "Datos inválidos.", "detalles": { "nombre": "El nombre es obligatorio.", "precio": "El precio debe ser un número mayor que 0." } }
  ```
- `400` `{"error": "El cuerpo debe enviarse como JSON (Content-Type: application/json)."}`
- `401` sin sesión · `403` sesión de cliente.

### `PUT /api/productos.php?id={id}` — Actualizar producto
- **Autenticación:** sesión de **admin**.
- **Cuerpo:** solo los campos que cambian (los demás se conservan). Se valida el resultado completo.

```http
PUT /umashop/api/productos.php?id=4
Content-Type: application/json

{"precio": 32.5, "stock": 20}
```
**200** → objeto Producto actualizado.
**Errores:** `400` (falta id, id inválido o datos inválidos), `401`, `403`, `404`.

### `DELETE /api/productos.php?id={id}` — Desactivar producto
- **Autenticación:** sesión de **admin**.
- **Regla de negocio:** no se borra físicamente: se marca `activo = false` para conservar el historial de órdenes. Se puede reactivar con `PUT {"activo": true}`.

```http
DELETE /umashop/api/productos.php?id=12
```
**200**
```json
{ "mensaje": "Producto desactivado. Ya no aparece en la tienda, pero se conserva en el historial.", "producto": { "id": 12, "activo": false, "...": "..." } }
```
**Errores:** `400` (falta id), `401`, `403`, `404`.

### Otros métodos
`PATCH /api/productos.php` → **405** `{"error": "Método PATCH no permitido. Usa GET, POST, PUT o DELETE."}`

---

## 3. Exportación e importación

### `GET /api/exportar.php` — Exportar catálogo (RF-13)
- **Autenticación:** pública (solo datos visibles en la tienda: productos activos).
- **Parámetros:** `descargar=1` (opcional) → se descarga como archivo `umashop_catalogo_AAAA-MM-DD.json`.

**200**
```json
[
  { "id": 1, "nombre": "Figura Corredora Estrella 18 cm", "cantidad": 6, "precio": 49.5 },
  { "id": 2, "nombre": "Figura Chibi Sprint", "cantidad": 15, "precio": 24.99 }
]
```
**Errores:** `405` si no es GET.

### `POST /api/importar.php` — Importar productos (RF-14)
- **Autenticación:** sesión de **admin**.
- **Cuerpo:** arreglo JSON (máx. 500). Por cada elemento: `id` (entero > 0), `nombre`, `precio` obligatorios; `cantidad` opcional.
- **Comportamiento:** si el `id` existe → se actualizan `nombre` y `precio`. Si no existe → se crea con **cantidad 0** (o la enviada) y categoría **Accesorios** (valores por defecto).

```http
POST /umashop/api/importar.php
Content-Type: application/json

[
  {"id": 50, "nombre": "Llavero Herradura Dorada", "precio": 7.5},
  {"id": 2,  "nombre": "Figura Chibi Sprint", "precio": 26.0},
  {"id": "x", "nombre": "", "precio": -1}
]
```
**200**
```json
{ "mensaje": "Importación terminada.", "creados": 1, "actualizados": 1, "errores": ["Fila 3: el id debe ser un entero positivo."] }
```
**Errores:** `400` (no es un arreglo, está vacío o tiene más de 500), `401`, `403`, `405`.

---

## 4. Probar con Postman

1. Postman → **Import** → `docs/UmaShop.postman_collection.json`.
2. Revisa la variable de colección `base_url` (`http://localhost/umashop/api`).
3. Ejecuta primero **"Sesión › Login admin"**: Postman guarda la cookie `PHPSESSID` automáticamente.
4. Ejecuta el resto de peticiones. La carpeta **"Errores"** contiene los casos 400/401/403/404/405.
   Para probar el 401 ejecuta antes **"Sesión › Logout"**; para el 403 ejecuta **"Sesión › Login cliente"**.
