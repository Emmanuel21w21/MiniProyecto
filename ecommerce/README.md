# Mini e-commerce

Aplicación Laravel de venta de productos con login manual, catálogo, categorías, ventas, roles y bitácoras.

## Puesta en marcha

Requiere PHP 8.3 o superior con `mbstring`, `pdo_sqlite` (o el driver de base de datos elegido) y Composer.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Las cuentas de demostración creadas por `DatabaseSeeder` tienen la contraseña `password`. El seeder crea exactamente un administrador, dos gerentes, diez compradores y seis vendedores (los vendedores son cuentas cliente con productos):

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@ecommerce.test` | `password` |
| Gerentes | `gerente@ecommerce.test`, `gerente2@ecommerce.test` | `password` |
| Compradores | `comprador1@ecommerce.test` a `comprador10@ecommerce.test` | `password` |
| Vendedores | `vendedor1@ecommerce.test` a `vendedor6@ecommerce.test` | `password` |

### Envío real de correo con Gmail

El `.env` local está configurado para SMTP de Gmail en `smtp.gmail.com:587`. En la cuenta remitente, activa la verificación en dos pasos y genera una contraseña de aplicación. Colócala únicamente en `MAIL_PASSWORD` dentro del `.env` local; no uses ni publiques la contraseña normal de la cuenta. Después aplica los cambios de configuración:

```powershell
php artisan config:clear
```

Los correos 2FA y los de venta validada usan el mailer configurado. Las pruebas automatizadas simulan los envíos y no mandan correos reales.

`UsuarioFactory` usa únicamente los nombres y apellidos de la consigna, genera el correo `inicialapellido@tuxtla.tecnm.mx` y guarda la contraseña `123` con hash.

## Entidades y relaciones

- `Usuario` (`app/Models/Usuario.php`) autentica usando `correo` y `clave`; tiene productos, ventas como cliente y ventas como vendedor.
- `Producto` pertenece al vendedor (`usuario_id`), tiene muchas ventas y se relaciona muchos-a-muchos con categorías.
- `Categoria` tiene muchos productos mediante `categoria_producto`.
- `Venta` pertenece al producto, cliente y vendedor.
- `Usuario::categorias()` usa una relación Eloquent `HasManyThrough` que recorre productos y une la tabla pivote. El producto-categoría sigue siendo una relación muchos-a-muchos; esa tabla intermedia adicional es necesaria para conservar ambas relaciones.

Las migraciones de dominio están en `database/migrations/`: actualización compatible de usuarios, catálogo y pivote, y ventas.

## Roles y autorización

Valores de `rol`: `administrador`, `gerente`, `cliente`.

- El administrador crea, edita y elimina usuarios.
- En `UsuarioPolicy::update`, se autoriza al administrador para cualquier objetivo; al gerente únicamente cuando el objetivo es cliente. Así se impide explícitamente que el gerente edite a otro gerente o a un administrador.
- Los clientes administran productos y categorías; los administradores también pueden hacerlo, pero los gerentes no. Las acciones de controladores usan `authorize()` y las vistas usan `@can`.
- Los clientes consultan el catálogo, registran compras de productos de otros clientes y ven únicamente su propio historial. Una transacción valida y descuenta existencias, y no permite comprar productos propios.
- Las categorías del catálogo y las etiquetas de categoría de cada producto enlazan a un listado filtrado por esa categoría, con una opción para volver a todos los productos.
- Las Policies están en `app/Policies/`; el acceso a tickets se valida con `TicketPolicy`. El ticket se guarda en el disco privado; el comprador propietario, los gerentes y los administradores autorizados pueden descargarlo.
- Las imágenes JPG, JPEG, PNG y WEBP se validan por tipo, tamaño y dimensiones, se guardan en el disco público y se muestran en el catálogo. Cada producto puede tener una imagen principal y varias adicionales.
- El disco `public` guarda las imágenes bajo `storage/app/public` y permite mostrarlas con una URL pública mediante el enlace `public/storage`. El disco `private` guarda tickets fuera de esa ruta pública: se descargan únicamente pasando por una ruta autenticada y su autorización.
- El menú de accesos rápidos permanece visible al navegar por el área autenticada para saltar entre el panel, productos, categorías, ventas y, según el rol, usuarios.

Después de aplicar las migraciones, crea el enlace público de almacenamiento una vez:

```powershell
php artisan storage:link
```

## Validación, datos y bitácoras

El login es de dos pasos: primero comprueba el correo y la contraseña sin autenticar; crea y envía un código numérico de seis dígitos con vigencia de cinco minutos. Solo después de validar el código, que no puede reutilizarse, se inicia la sesión. No se usa Breeze, Fortify ni otro paquete de autenticación.

Los controladores reciben `FormRequest` (`app/Http/Requests/`) para validar y autorizar solicitudes. En particular, los formularios de productos y categorías contienen reglas de tipo, tamaño y longitud, así como mensajes personalizados.

Un CRUD agrupa crear, leer, actualizar y eliminar. En estas rutas REST se usan `POST` para crear, `GET` para leer formularios/listados, `PUT` o `PATCH` para actualizar, y `DELETE` para eliminar. Un `FormRequest` ejecuta `authorize()` y `rules()` antes del controlador; si las reglas fallan, Laravel redirige con los errores para mostrarlos junto a los campos. `messages()` personaliza ese texto.

Al validar una venta, el gerente cambia el estado de pendiente a validada y se registra su fecha. Se envía un correo al vendedor con el producto y los datos del comprador; otro correo informa al comprador el correo del vendedor para coordinar la entrega.

`VentaValidadaVendedorMail` personaliza asunto y vista, recibe el modelo `Venta` y presenta desde sus relaciones el producto, total y datos del comprador. El Mailable del comprador usa otra vista para mostrar los datos y correo del vendedor.

El dashboard principal del administrador y la ruta `admin.estadisticas`, definida en `routes/admin.php`, presentan totales de usuarios, vendedores y compradores, productos por categoría, el producto más vendido y el comprador frecuente de cada categoría. Comparten las consultas del servicio `DashboardStatisticsService`, basadas en relaciones Eloquent (`belongsTo`, `hasMany`, `belongsToMany` y `hasManyThrough`), sin SQL manual ni `DB::raw`.

`DatabaseSeeder` crea el administrador y el primer gerente, y luego ejecuta los seeders de categorías y datos de demostración. `DemoSeeder` crea el segundo gerente, 10 compradores y 6 cuentas vendedoras, cada una con 3 productos y al menos una categoría por producto, además de ventas de ejemplo. Los seeders usan `updateOrCreate` para permitir ejecuciones repetidas.

La evidencia visual de la validación del formulario de producto está en [`docs/evidencias/formulario-mal-llenado.png`](./docs/evidencias/formulario-mal-llenado.png) y [`docs/evidencias/formulario-con-errores.png`](./docs/evidencias/formulario-con-errores.png).

Los canales `autenticacion`, `productos` y `ventas`, definidos en `config/logging.php`, escriben respectivamente en:

- `storage/logs/autenticacion.log`
- `storage/logs/productos.log`
- `storage/logs/ventas.log`

Se registran por separado login correcto, usuario no encontrado, contraseña incorrecta, código inválido y código expirado, además de logout y acciones de catálogo y ventas. No se registran contraseñas.

## Rutas y pruebas

Las rutas web están en `routes/web.php`. Para probar:

```powershell
php artisan test
```
