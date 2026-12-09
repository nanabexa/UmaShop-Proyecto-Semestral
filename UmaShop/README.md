# UmaShop 🏇🌸

Tienda web de figuras, peluches y coleccionables con **retiro en el local** (sin pago en línea).
Proyecto semestral de **Ingeniería Web** – Universidad Tecnológica de Panamá.

- PHP procedural + PDO (consultas preparadas), MySQL/MariaDB
- Tailwind CSS (CDN), FontAwesome, fuentes Outfit y Plus Jakarta Sans
- API REST propia en JSON (`/api/productos.php`) consumida con `fetch()` en el panel admin

---

## 1. Requisitos

| Herramienta | Versión recomendada |
|---|---|
| XAMPP (Apache + MariaDB + PHP) | PHP **8.0 o superior** (usa `str_contains` y `str_starts_with`) |
| Navegador | Chrome, Edge o Firefox actualizados |
| Conexión a Internet | Para cargar Tailwind, FontAwesome y Google Fonts por CDN |
| Postman (opcional) | Para probar la API |

## 2. Instalación paso a paso

1. **Copiar el proyecto**: copia la carpeta completa como `C:\xampp\htdocs\umashop`.
2. **Iniciar servicios**: abre el *XAMPP Control Panel* y pulsa **Start** en **Apache** y **MySQL**.
3. **Crear la base de datos**:
   - Entra a <http://localhost/phpmyadmin>.
   - Pestaña **Importar** → selecciona `umashop/sql/umashop.sql` → **Continuar**.
   - Se crea la base `umashop` con tablas y datos de demostración (el script borra y recrea la base si ya existía).
4. **Configurar**:
   - Revisa el archivo config y verifica que tu usuario y contraseña sean los correctos.
   - Si tu MySQL tiene contraseña o usas otra carpeta, edita `DB_USUARIO`, `DB_CLAVE` y `URL_BASE`.
   - `config.php` no se sube al repositorio (está en `.gitignore`): nunca entregues credenciales personales.
5. **Ejecutar**: abre <http://localhost/umashop/>.

> Si ves el mensaje *"Falta el archivo config/config.php"*, revisa el paso 4.

## 3. Cuentas de demostración

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@umashop.test` | `Admin2026` |
| Cliente | `sofia@umashop.test` | `Cliente2026` |
| Cliente | `carlos@umashop.test` | `Cliente2026` |

El **visitante** es cualquier persona sin sesión: ve el catálogo y llena el carrito, pero para comprar debe iniciar sesión.

## 4. Imágenes de productos

- Cada producto tiene un campo `imagen` con **solo el nombre del archivo** (ej. `figura1.jpg`).
- Copia tus imágenes en `imagenes/productos/` con ese mismo nombre.
- Los datos demo esperan: `figura1-3.jpg`, `peluche1-3.jpg`, `llavero1-2.jpg`, `poster1-2.jpg`, `accesorio1-2.jpg` (ver `imagenes/productos/LEEME.txt`).
- Si el archivo no existe o el campo está vacío, se muestra `imagenes/sin-imagen.png`.
- Para cambiar la imagen de un producto: **Panel Admin → Inventario → Editar → "Archivo de imagen"**.

## 5. Estructura de carpetas

```
umashop/
├── index.php, producto.php, carrito.php, carrito_accion.php, checkout.php
├── login.php, registro.php, logout.php, perfil.php
├── mis-ordenes.php, orden.php, consentimiento.php, tema.php, sobre-nosotros.php
├── admin/      index.php, productos.php, producto_form.php, producto_eliminar.php,
│               ordenes.php, importar.php, menu.php
├── api/        productos.php, exportar.php, importar.php, sesion.php, comun.php
├── config/     conexion.php, config.ejemplo.php   (config.php lo creas tú)
├── includes/   inicio.php, header.php, footer.php, auth.php, cookies.php,
│               tarjeta_producto.php, estado_orden.php
├── funciones/  productos.php, ordenes.php, usuarios.php, carrito.php   (lógica + SQL)
├── css/        estilos.css   (hoja de estilos GLOBAL: botones, tarjetas, campos, modo oscuro)
├── js/         tailwind-config.js (paleta "uma"), app.js, admin-productos.js, admin-importar.js
├── imagenes/   sin-imagen.png, productos/
├── sql/        umashop.sql
└── docs/       API.md, UmaShop.postman_collection.json, casos_de_prueba.md, trazabilidad.md
```

**Separación de capas:**
- *Presentación*: páginas PHP de la raíz y `/admin`, `includes/header.php` y `footer.php`, `css`, `js`.
- *Lógica de negocio y acceso a datos*: `/funciones` (todas las consultas SQL están aquí).
- *Configuración*: `/config`. *API*: `/api`.

Cada página sigue el mismo patrón: **1) incluye `inicio.php` → 2) valida permisos y datos → 3) llama funciones → 4) muestra HTML.**

## 6. Seguridad implementada

| Medida | Dónde |
|---|---|
| `password_hash` / `password_verify` | `funciones/usuarios.php` |
| Consultas preparadas (PDO) | todo `/funciones` |
| `htmlspecialchars` al imprimir (función `e()`) | `includes/inicio.php` y todas las vistas |
| `session_regenerate_id` al iniciar sesión | `includes/auth.php` → `iniciar_sesion_usuario()` |
| Token CSRF en todos los formularios POST | `includes/auth.php` → `campo_csrf()` / `verificar_csrf()` |
| Roles verificados en el servidor (403 / login) | `requerir_login()`, `requerir_admin()`, `exigir_admin_api()` |
| "Recordarme" con token aleatorio (en BD solo su hash SHA-256) | `includes/auth.php` |
| Cookies opcionales solo con consentimiento (verificado en PHP) | `includes/cookies.php` |
| Bloqueo de acceso directo a carpetas internas | `.htaccess` en `config`, `includes`, `funciones`, `sql` |

## 7. API

Documentación completa en [`docs/API.md`](docs/API.md). Colección de Postman en
[`docs/UmaShop.postman_collection.json`](docs/UmaShop.postman_collection.json) (Postman → *Import*).

## 8. Pruebas

- Casos de prueba: [`docs/casos_de_prueba.md`](docs/casos_de_prueba.md)
- Trazabilidad RF → caso de uso → pantalla → archivo → prueba: [`docs/trazabilidad.md`](docs/trazabilidad.md)

## 9. Notas para PhpStorm / VS Code

- `$pdo` se crea en `config/conexion.php` y llega a cada página por `require_once`. Algunos editores no siguen ese
  `require` y marcan *"Undefined variable $pdo"*; por eso cada página tiene el comentario `/** @var PDO $pdo */`.
- Los avisos *"Typo: In word ..."* son del corrector en inglés (el código está en español). En PhpStorm:
  *Settings → Editor → Natural Languages → +* y agrega **Español**.

## 10. Limitaciones conocidas

- No hay pago en línea: se paga al retirar (decisión de alcance).
- El "código visual" del pase es decorativo; el dato válido es el código `ENT-XXXXXX`.
- No hay recuperación de contraseña por correo ni subida de imágenes desde el navegador (se copian a la carpeta).
- Tailwind se carga por CDN, por eso la primera carga necesita Internet.
