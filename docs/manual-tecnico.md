# Manual técnico de GalaSoft

Versión de trabajo: 6 de diciembre de 2026  
Repositorio: `https://github.com/edgardo07-code/galasoft`  
Estado: código Laravel disponible; despliegue público pendiente de verificación.

## Componentes y requisitos

- Laravel `^13.17`, PHP `^8.4.1` y Composer.
- Node.js/npm para compilar Vite y Tailwind CSS.
- Base de datos soportada por Laravel; el ejemplo local usa SQLite. Para producción, configurar una base persistente y respaldada.
- Spatie Laravel Permission para roles y permisos.
- Aplicación web tradicional con sesiones, CSRF y rutas de `routes/web.php`.
- Multi-tenancy de base compartida con `empresa_id`, middleware `IdentifyEmpresa`, `TenantContext` y scopes globales fail-closed.
- Resolución de tenant por slug de ruta, subdominio de `GALASOFT_DOMAIN` o hostname propio con TXT verificado.

## Instalación local

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
npm install
npm run build
php artisan migrate
php artisan storage:link
```

Configurar la conexión de base de datos en `.env` antes de migrar. Para datos de demostración en local, establecer `DEMO_ADMIN_PASSWORD`, `DEMO_STAFF_PASSWORD` y `DEMO_CLIENT_PASSWORD`, y ejecutar:

```powershell
php artisan db:seed
```

El seeder omite cuentas de demostración en producción. La migración multiempresa crea el tenant legado `gala-atelier` y asigna los datos anteriores a ese tenant. Las empresas nuevas se crean por `/registro-empresa`; la transacción crea su administrador, roles base, categorías y ajustes.

La migración `2026_12_06_140000_create_empresas_and_scope_legacy_data` es una migración de conversión forward-only: su rollback automático se bloquea deliberadamente para impedir que los datos de varios tenants se mezclen o se eliminen. Antes de aplicarla en producción, hacer respaldo restaurable y ensayar en staging.

## Autenticación y autorización

- `/` es la página comercial de GalaSoft; `/login` y `/logout` son el acceso de plataforma para administradores y personal. `/{empresa}/registro` y `/{empresa}/login` son el acceso de clientes finales por tenant; `/registro-empresa` es el onboarding público de empresa y administrador.
- El login de plataforma busca cuentas activas de tipo `personal` por correo y contraseña en los tenants y exige permisos operativos. Si las credenciales coinciden con más de una empresa, se solicita el slug como desambiguador. El login de tienda solo admite cuentas de tipo `cliente` con el rol correspondiente; la autenticación administrativa en ese formulario se rechaza.
- `users.tipo_cuenta` separa las identidades de personal y clientes. El índice único `(empresa_id, tipo_cuenta, email)` permite que una persona use el mismo correo para una cuenta administrativa y una cuenta cliente de la misma empresa, sin duplicar la cuenta dentro de cada tipo. El registro y la consulta de clientes siguen aislados por `empresa_id`; el panel de usuarios solo expone cuentas de personal.
- El registro y el inicio de sesión tienen limitación de intentos; las sesiones se regeneran al autenticar.
- El modelo `User` oculta `password` y `remember_token` en serialización y aplica hash al guardar contraseñas.
- La autorización se aplica en middleware de rutas con permisos Spatie, además de los controles de carrito para rol cliente/invitado.
- Las rutas de negocio mantienen el prefijo `/{empresa}`; el segmento es el slug público de la compañía. `IdentifyEmpresa` también reconoce el subdominio directo y hostnames en `empresa_dominios` cuyo `verified_at` no sea nulo. Si la ruta y el host identifican empresas distintas, devuelve 404.
- La página de plataforma y el onboarding no activan por defecto el tenant legado. Sin host o slug de empresa no hay contexto de tienda; los scopes de negocio permanecen fail-closed.
- La raíz de un subdominio o dominio propio muestra el catálogo directamente. Sus enlaces internos conservan el prefijo `/{slug}` para reutilizar rutas, formularios y enlaces existentes.
- Los modelos de empresa usan `BelongsToEmpresa`: filtran por `empresa_id` y fallan cerrado si no existe contexto; al crear, asignan el tenant desde el servidor.
- En las rutas de plataforma, `IdentifyEmpresa` restaura la sesión de forma segura: consulta el ID de sesión sin scopes para encontrar el tenant, activa temporalmente ese contexto para que el proveedor de autenticación recargue el usuario y lo limpia antes de continuar. Esto mantiene funcionando las sesiones en `/login` y `/logout` sin relajar el scope de los modelos.
- Los IDs internos de recursos se cifran con `Crypt` en el route key; el binding los descifra y conserva el scope de empresa. El cifrado oculta IDs, pero no sustituye autenticación, permisos ni aislamiento.
- El panel `/usuarios` está restringido a `gestionar-usuarios`, lista solo cuentas `personal` y no asigna el rol reservado `cliente`; `roles` también está filtrado por `empresa_id`. Los permisos disponibles se limitan a un catálogo de negocio.
- `users.email` es único por empresa y tipo de cuenta (`empresa_id`, `tipo_cuenta`, `email`); las cuentas pueden activarse/desactivarse y la última cuenta administradora activa está protegida.
- La columna histórica `rol` se elimina al migrar. Los roles actuales se guardan en la tabla de Spatie `roles` con `empresa_id`; el pivote vincula usuarios y roles del mismo tenant.

| Permiso | Administrador | Modista/sastre | Cliente |
|---|---:|---:|---:|
| `ver-citas`, `gestionar-citas` | Sí | Sí | No |
| `ver-inventario`, `gestionar-inventario` | Sí | Sí | No |
| `ver-pedidos`, `gestionar-pedidos` | Sí | Sí | No |
| `gestionar-ajustes` | Sí | No | No |
| `gestionar-usuarios` | Sí | No | No |
| `ver-mis-pedidos` | No | No | Sí |

Los permisos base y el catálogo administrable se definen en `app/Services/AtelierRolePermissions.php`. La plataforma no expone roles de sistema a administradores de tenant.

## Rutas principales

| Área | Rutas | Acceso |
|---|---|---|
| Área | Rutas | Acceso |
|---|---|---|
| Plataforma GalaSoft | `/` | Público, sin contexto de tienda |
| Login de plataforma | `GET /login`, `POST /login`, `POST /logout` | Administradores y personal de cualquier tenant |
| Tenant legado | `/gala-atelier` | Público |
| Onboarding empresa | `/registro-empresa` | Invitado, limitación de intentos |
| Catálogo | `/{empresa}`, `/{empresa}/catalogo` | Público dentro de empresa |
| Registro/login de clientes | `/{empresa}/registro`, `/{empresa}/login` | Invitados; registro y acceso solo cliente |
| Carrito | `/{empresa}/carrito`, `/{empresa}/carrito/articulos`, `/{empresa}/carrito/confirmar` | Invitado o cliente del tenant |
| Seguimiento | `/{empresa}/pedidos/seguimiento/{token}` | Token aleatorio como credencial y tenant scoped |
| Mis pedidos | `/{empresa}/mis-pedidos` | Sesión y `ver-mis-pedidos` |
| Citas/inventario/pedidos | Prefijo `/{empresa}/...` | Sesión y permiso de negocio |
| Usuarios/roles | `/{empresa}/usuarios...` | Sesión y `gestionar-usuarios` |
| Perfil | `/{empresa}/perfil` | Sesión del mismo tenant |
| Ajustes | `/{empresa}/ajustes` | Sesión con `gestionar-ajustes` |
| Dominios | `/{empresa}/ajustes/dominios` | Sesión con `gestionar-ajustes` |

### Dominios

- Configurar `GALASOFT_DOMAIN` con el dominio base real (por ejemplo, `galasoft.ocus.com.co`). Los hostnames de desarrollo permitidos están en `config/galasoft.php`.
- La tabla `empresa_dominios` registra hostnames normalizados en minúscula, únicos globalmente. Solo registros con `verified_at` resuelven a un tenant.
- La verificación consulta el TXT `_galasoft-verification.<hostname>` y exige el valor exacto `galasoft-verification=<verification_token>`.
- Los registros de la plataforma (DNS comodín), los dominios propios (A/AAAA/CNAME) y los certificados TLS se configuran fuera de la aplicación. La app no emite ni renueva certificados.
- Un dominio personalizado no puede ser el dominio base ni uno de sus subdominios. Los propietarios pueden eliminar únicamente los dominios asociados a su propio tenant desde el controlador tenant-scoped.

## Diccionario de datos

Nombres y columnas siguientes corresponden a las migraciones actuales. Todas las tablas de negocio incluyen `created_at` y `updated_at`, salvo indicación distinta. El proyecto conserva nombres reales mixtos: la tabla de cuentas es `users`, no `usuarios`; el sistema de roles usa tablas relacionales separadas.

### `users`

`id`, `empresa_id`, `tipo_cuenta` (`personal` o `cliente`), `name`, `email`, `email_verified_at` (nullable), `password`, `telefono` (nullable), `activo`, `remember_token` (nullable), `created_at`, `updated_at`. El índice `(empresa_id, tipo_cuenta, email)` hace único el correo dentro de cada base lógica de cuentas. No existe una columna vigente `rol`.

### `empresas`

`id`, `nombre_comercial`, `slug` (único), `identificacion` (nullable), `email_contacto` (nullable), `telefono` (nullable), `direccion` (nullable), `activa`, `created_at`, `updated_at`.

### `empresa_dominios`

`id`, `empresa_id` (FK a `empresas`), `hostname` (único y normalizado), `verification_token`, `verified_at` (nullable), `created_at`, `updated_at`. Los dominios no verificados no participan en el enrutamiento.

### `categorias`

`id`, `empresa_id`, `nombre`, `slug` (único dentro de empresa), `descripcion` (nullable), `created_at`, `updated_at`.

### `prendas`

`id`, `empresa_id`, `categoria_id`, `nombre`, `slug` (único dentro de empresa), `descripcion`, `composicion_tela`, `tarifa_alquiler_dia` (DECIMAL 10,2), `deposito_garantia` (DECIMAL 10,2), `url_imagen` (nullable), `activo`, `created_at`, `updated_at`.

### `imagenes_prendas`

`id`, `empresa_id`, `prenda_id`, `url_imagen`, `es_principal`, `orden`, `created_at`, `updated_at`.

### `unidades_prenda`

`id`, `empresa_id`, `prenda_id`, `sku` (único dentro de empresa), `talla`, `color` (nullable), `estado`, `token_codigo_qr` (único), `notas` (nullable), `created_at`, `updated_at`.

### `items_carrito`

`id`, `empresa_id`, `usuario_id` (nullable), `sesion_id` (nullable), `unidad_prenda_id`, `fecha_inicio`, `fecha_fin`, `bloqueado_hasta`, `expira_en`, `created_at`, `updated_at`.

### `reservas`

`id`, `empresa_id`, `codigo_reserva` (único dentro de empresa), `usuario_id` (nullable), `pedido_id` (nullable), `unidad_prenda_id`, `fecha_inicio`, `fecha_fin`, `bloqueado_hasta`, `monto_total_alquiler`, `monto_deposito_garantia`, `monto_abono`, `saldo_pendiente`, `costo_envio`, `direccion_envio` (nullable), `estado`, `metodo_entrega`, `created_at`, `updated_at`.

### `pagos`

`id`, `empresa_id`, `reserva_id`, `referencia_transaccion` (único), `tipo_pago`, `metodo_pago`, `monto`, `estado_pago`, `pagado_en` (nullable), `created_at`, `updated_at`. La enumeración actual permite `tarjeta`, `pse`, `nequi` y `efectivo`; no incluye Bre-B ni tiene un manejador de webhook.

### `citas`

`id`, `empresa_id`, `usuario_id` (nullable), `unidad_prenda_id` (nullable), `reserva_id` (nullable), `nombre_contacto`, `telefono_contacto`, `fecha_cita`, `hora_cita`, `tipo_servicio`, `estado`, `notas_modista` (nullable), `slot_activo` (nullable, único dentro de empresa), `created_at`, `updated_at`.

### `ajustes_atelier`

`id`, `empresa_id` (único; una fila por empresa), `nombre_comercial`, `estilista_principal`, `direccion_salon`, `telefono_conserjeria`, `horario_atencion`, `porcentaje_anticipo`, `dias_alquiler_sugeridos`, `duracion_cita_minutos`, `logo_path` (nullable, ruta en el disco público), `tema`, `estilo_tarjetas`, `estilo_navbar`, `cookies_analitica`, `cookies_marketing`, `url_politica_privacidad` (nullable), `created_at`, `updated_at`.

La identidad de marca se guarda en `ajustes_atelier` bajo el scope de empresa. Las claves de tema y variantes se validan contra `config/galasoft.php`; no se aceptan valores CSS proporcionados por el usuario. Los logos se validan como JPG/PNG/WebP con límite de 2 MB, se sirven desde el disco público y se eliminan del almacenamiento cuando se reemplazan o quitan.

Las categorías de cookies configuradas también son tenant-scoped. El consentimiento se guarda en una cookie de navegador con nombre que incluye el ID de empresa, caducidad de seis meses y versión calculada de la configuración. Las cookies necesarias se consideran siempre activas; analítica y marketing requieren elección explícita. El banner no integra ni carga proveedores de seguimiento. Los ajustes de roles reutilizan Spatie y el permiso `gestionar-usuarios`.

El layout de tienda inicializa el indicador de carga solo durante navegaciones de página, hasta `load`/`pageshow`, con un límite de seguridad de 30 segundos. El estado pendiente de navegación es efímero y vive en `sessionStorage`. El loader usa el logotipo o monograma y los tokens de color de la empresa; el catálogo conserva placeholders de imagen hasta los eventos `load`/`error`, incluso para imágenes lazy. Los ajustes de marca guardan `color_primario` y `color_acento` por tenant, ambos validados como HEX de seis dígitos; la vista previa y el layout resuelven tokens del tema y contraste de texto desde `AjusteAtelier::themeTokens()`.

### Tablas añadidas al flujo de pedidos y autorización

- `pedidos`: `id`, `empresa_id`, `codigo_pedido` (único dentro de empresa), `token_seguimiento`, `usuario_id` (nullable), `nombre_cliente`, `correo_cliente`, `telefono_cliente`, `metodo_entrega`, `direccion_envio` (nullable), `subtotal_alquiler`, `monto_deposito_garantia`, `costo_envio`, `total`, `monto_abono`, `saldo_pendiente`, `estado`, `estado_envio`, `transportadora` (nullable), `numero_guia` (nullable), `enviado_en` (nullable), `entregado_en` (nullable), `created_at`, `updated_at`.
- `seguimientos_envio`: `id`, `empresa_id`, `pedido_id`, `usuario_id` (nullable), `estado`, `descripcion`, `created_at`, `updated_at`.
- Spatie: `roles` incluye `empresa_id`; `permissions` es el catálogo global inmutable; `model_has_roles` y `model_has_permissions` vinculan modelos; `role_has_permissions` asigna permisos al rol tenant-local.
- Laravel también crea tablas de sesiones, caché, colas y restablecimiento de contraseña según los drivers configurados.

## Producción

El destino indicado es `https://galasoft.ocus.com.co`; el 06-12-2026 TLS y el preflight SSH validaron, y PHP 8.4.28 con el pool dedicado quedó disponible. El despliegue sigue bloqueado por permisos sobre `/var/www/galasoft` y la configuración del `DocumentRoot`/handler en los virtual hosts de GalaSoft. La última comprobación HTTP dio 404 en `/` y `/up`. No se transfirieron archivos. Ver `docs/despliegue.md` para el preflight Paramiko y los requisitos. No publicar secretos en Git ni en el informe.

## Pagos QR Bre-B

La petición de negocio es recibir por QR de llave Bre-B, validar pagos por webhook y notificar al atelier. No se debe marcar un pago como aprobado a partir de una transferencia no conciliada. Antes de integrar se necesita definir la entidad financiera/proveedor que ofrece notificación servidor-a-servidor, su especificación de firma, estados y mecanismo de consulta/reconciliación. El QR/llave privada y secretos de integración deben configurarse directamente en el hosting, nunca en documentación ni commits.

## Referencias y uso de IA

- Laravel: <https://laravel.com/docs>
- Spatie Laravel Permission: <https://spatie.be/docs/laravel-permission>

Se utilizaron asistentes de inteligencia artificial como apoyo en revisión, generación y actualización de código y documentación. Las decisiones, validaciones y aceptación del resultado corresponden al equipo responsable de GalaSoft.