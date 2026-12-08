# Tabla de trazabilidad – UmaShop

Relaciona cada requisito funcional con su caso de uso, la pantalla o ruta, el componente que lo implementa y la prueba que lo verifica (ver `casos_de_prueba.md`).

| RF | Requisito | Caso de uso (actor) | Pantalla / ruta | Archivos PHP (presentación → lógica/datos) | Pruebas |
|---|---|---|---|---|---|
| RF-01 | Registro de usuarios | CU-01 Registrarse (Visitante) | `/registro.php` | `registro.php` → `funciones/usuarios.php` (`validar_datos_usuario`, `clave_valida`, `crear_usuario`), `includes/auth.php` (`iniciar_sesion_usuario`) | CP-23, CP-24, CP-25, CP-26 |
| RF-02 | Inicio/cierre de sesión y "Recordarme" | CU-02 Iniciar sesión / CU-03 Cerrar sesión (Cliente, Admin) | `/login.php`, `/logout.php`, `/api/sesion.php` | `login.php`, `logout.php` → `funciones/usuarios.php` (`verificar_credenciales`, tokens), `includes/auth.php` (`crear_cookie_recordar`, `iniciar_sesion_con_cookie`, `cerrar_sesion_usuario`) | CP-27, CP-36, CP-40, CP-43 |
| RF-03 | Catálogo con búsqueda, filtro y orden | CU-04 Consultar catálogo (todos) | `/index.php?buscar=&categoria=&orden=` | `index.php`, `includes/tarjeta_producto.php` → `funciones/productos.php` (`buscar_productos`, `obtener_categorias`) | CP-01, CP-02 |
| RF-04 | Detalle de producto (404) | CU-05 Ver detalle (todos) | `/producto.php?id=X` | `producto.php` → `funciones/productos.php` (`obtener_producto`), `includes/inicio.php` (`mostrar_error`) | CP-03, CP-04 |
| RF-05 | Carrito en sesión | CU-06 Gestionar carrito (todos) | `/carrito.php`, panel lateral, `POST /carrito_accion.php` | `carrito.php`, `carrito_accion.php`, `includes/footer.php` → `funciones/carrito.php` | CP-05, CP-06, CP-07 |
| RF-06 | Finalizar compra (transacción, CMP/ENT) | CU-07 Realizar compra (Cliente) | `/checkout.php` → `/orden.php?id=X` | `checkout.php` → `funciones/ordenes.php` (`crear_orden`, `generar_codigo_retiro`), `includes/auth.php` (`requerir_login`) | CP-08, CP-09, CP-10 |
| RF-07 | Historial y pase de entrada | CU-08 Consultar mis órdenes (Cliente) | `/mis-ordenes.php`, `/orden.php?id=X` | `mis-ordenes.php`, `orden.php`, `includes/estado_orden.php`, `js/app.js` → `funciones/ordenes.php` (`obtener_ordenes_usuario`, `obtener_orden`, `obtener_detalle_orden`) | CP-11, CP-12 |
| RF-08 | Actualizar perfil | CU-09 Editar perfil (Cliente, Admin) | `/perfil.php` | `perfil.php` → `funciones/usuarios.php` (`validar_datos_usuario`, `actualizar_perfil`) | CP-28, CP-29 |
| RF-09 | CRUD de productos (desactivar si tiene órdenes) | CU-10 Gestionar productos (Admin) | `/admin/productos.php`, `/admin/producto_form.php`, `POST /admin/producto_eliminar.php` | `admin/productos.php` + `js/admin-productos.js` (consume API), `admin/producto_form.php`, `admin/producto_eliminar.php` → `funciones/productos.php` (`validar_producto`, `crear_producto`, `actualizar_producto`, `eliminar_o_desactivar_producto`) | CP-15 a CP-20, CP-30 |
| RF-10 | Órdenes: buscar ENT y entregar una vez | CU-11 Entregar orden (Admin) | `/admin/ordenes.php?buscar=ENT-...` | `admin/ordenes.php` → `funciones/ordenes.php` (`listar_ordenes`, `marcar_entregada`) | CP-13, CP-14 |
| RF-11 | Control de acceso por roles en el servidor | CU-12 Restringir acceso (Sistema) | Todas las rutas protegidas (403 / login) | `includes/auth.php` (`requerir_login`, `requerir_admin`), `api/comun.php` (`exigir_admin_api`), `.htaccess` de carpetas internas | CP-32 a CP-35, CP-49, CP-50 |
| RF-12 | Tema claro/oscuro | CU-13 Cambiar tema (todos) | Botón luna/sol del header → `POST /tema.php` | `tema.php`, `includes/header.php` → `includes/cookies.php` (`tema_actual`, `guardar_tema`) | CP-39, CP-42, CP-59 |
| RF-13 | API de exportación | CU-14 Exportar catálogo (Admin / sistema externo) | `GET /api/exportar.php`, `/admin/importar.php` | `api/exportar.php`, `js/admin-importar.js` → `funciones/productos.php` (`exportar_catalogo`) | CP-22, CP-46 |
| RF-14 | API de importación | CU-15 Importar productos (Admin) | `POST /api/importar.php`, `/admin/importar.php` | `api/importar.php`, `js/admin-importar.js` → `funciones/productos.php` (`importar_productos`) | CP-21, CP-56 |
| RF-15 | Consentimiento de cookies | CU-16 Decidir cookies (todos) | Banner del footer, `/consentimiento.php` | `includes/footer.php`, `consentimiento.php` → `includes/cookies.php` (`consentimiento_cookies`, `crear_cookie_opcional`, `guardar_consentimiento`) | CP-37, CP-38, CP-41, CP-44, CP-45 |
| Info | Página informativa (problema, cómo comprar, equipo) | CU-18 Conocer la tienda (todos) | `/sobre-nosotros.php` | `sobre-nosotros.php` → `funciones/productos.php` (`contar_productos_por_categoria`) | CP-61 |
| API | REST de productos (GET, POST, PUT, DELETE) | CU-17 Gestionar productos vía API (Admin) | `/api/productos.php` | `api/productos.php`, `api/comun.php`, `api/sesion.php` → `funciones/productos.php` | CP-46 a CP-55 |

## Actores

| Actor | Descripción | Casos de uso |
|---|---|---|
| Visitante | Persona sin sesión | CU-01, CU-04, CU-05, CU-06, CU-13, CU-16 |
| Cliente | Usuario registrado (rol `cliente`) | Los del visitante + CU-02, CU-03, CU-07, CU-08, CU-09 |
| Administrador | Usuario con rol `admin` | CU-02, CU-03, CU-09, CU-10, CU-11, CU-14, CU-15, CU-17 |

## Mapa del sitio (resumen por rol)

```
Visitante: Catálogo ─┬─ Detalle ─ Carrito ─ Checkout → Login/Registro → Checkout → Pase
                     ├─ Login ─ Registro
                     ├─ Sobre nosotros
                     └─ Configuración de cookies
Cliente:   (lo anterior) + Mis Órdenes ─ Pase de retiro │ Perfil │ Salir
Admin:     Panel ─┬─ Inventario (API) ─ Nuevo/Editar producto
                  ├─ Órdenes ─ Pase ─ Marcar entregado
                  └─ Importar / Exportar (API)
```
