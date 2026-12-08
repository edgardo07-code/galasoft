# Manual Técnico - GalaSoft Atelier

## 1. Alcance y resumen del sistema

GalaSoft Atelier es una aplicación web monolítica desarrollada con Laravel 13 y Blade. Gestiona visualmente un catálogo de prendas de gala, unidades físicas de inventario, citas de prueba, ajustes operativos del atelier y datos relacionados con reservas y pagos.

El repositorio contiene una interfaz administrativa/operativa completa para:

- Consultar y filtrar el catálogo de prendas.
- Incorporar prendas y unidades físicas al inventario.
- Cambiar el estado operativo de cada unidad.
- Crear, actualizar y eliminar citas.
- Consultar métricas básicas de citas e ingresos proyectados.
- Configurar datos comerciales y reglas generales del atelier.

No se encontró en el código una implementación de inicio/cierre de sesión ni autorización por roles para las rutas existentes. El campo `rol` existe en la tabla `users`, pero no hay middleware, puertas (`Gate`) ni filtros aplicados en el proyecto.

## 2. Stack tecnológico observado

### Backend

- **Laravel:** 13.44.1 instalado; el manifiesto declara `laravel/framework ^13.17`.
- **PHP:** el entorno analizado usa PHP 8.4.28; `composer.json` declara `^8.3`.
- **Composer:** 2.11.3 en el entorno analizado.
- **ORM:** Eloquent.
- **Motor de plantillas:** Blade.
- **Formato de moneda:** el dominio usa COP, pero Laravel no tiene una configuración monetaria central detectada.

### Frontend

- Tailwind CSS 4.0.
- Vite 8.0.
- `@tailwindcss/vite` 4.0.
- `laravel-vite-plugin` 3.1.
- JavaScript sencillo sin framework SPA; scripts dentro de las vistas y `resources/js/app.js`.
- Google Fonts: Playfair Display y Plus Jakarta Sans.
- Material Symbols Outlined.

### Base de datos

- SQLite por defecto en `.env.example` y en el entorno de pruebas.
- PostgreSQL, MySQL, MariaDB y SQL Server también tienen configuraciones disponibles en `config/database.php`, pero no hay una guía o configuración de despliegue que indique cuál se usa fuera de SQLite.
- El archivo SQLite incluido es `database/database.sqlite`.
- Se crean tablas de infraestructura de Laravel para sesiones, caché y colas en base de datos.

### Dependencias PHP directas

Manifiesto `composer.json`:

- `laravel/framework ^13.17`
- `laravel/tinker ^3.0`

Dependencias de desarrollo:

- `fakerphp/faker ^1.23`
- `laravel/boost ^2.2`
- `laravel/pail ^1.2.5`
- `laravel/pao ^1.0.6`
- `laravel/pint ^1.27`
- `mockery/mockery ^1.6`
- `nunomaduro/collision ^8.6`
- `pestphp/pest ^5.3`
- `pestphp/pest-plugin-laravel ^5.0`

Dependencias JavaScript directas:

- `@tailwindcss/vite ^4.0.0`
- `concurrently ^10.0.3`
- `laravel-vite-plugin ^3.1`
- `tailwindcss ^4.0.0`
- `vite ^8.0.0`
- `@laravel/multiplex ^0.4.1` como dependencia opcional

## 3. Estructura relevante del repositorio

```text
app/
  Http/Controllers/       Controladores de catálogo, citas, inventario y ajustes
  Models/                 Modelos Eloquent y relaciones
  Providers/              Servicio de aplicación
bootstrap/
config/                   Configuración de Laravel y servicios
database/
  factories/              Factory de usuarios
  migrations/             Esquema de base de datos
  seeders/                Datos iniciales
public/
  build/                  Assets compilados existentes
  images/                 Imágenes públicas usadas como respaldo
resources/
  css/app.css             Tema Tailwind 4
  js/app.js               Entrada JavaScript de Vite
  views/                  Plantillas Blade
routes/
  web.php                 Rutas HTTP públicas
  console.php             Comandos de consola
storage/
  logs/                   Logs de aplicación
tests/
  Feature/                Pruebas funcionales de Pest
  Unit/                   Ejemplo unitario
```

El archivo `resources/views/welcome.blade.php` existe, pero no es la vista raíz en uso: `/` está asociado a `CatalogoController@index`.

## 4. Arquitectura y flujo de funcionamiento

### Patrón arquitectónico

La aplicación sigue el patrón MVC de Laravel con lógica concentrada en controladores Eloquent. No hay servicios, repositorios, Actions, Livewire ni API REST detectados en `app/`.

Flujo general:

```text
Navegador
  -> routes/web.php
  -> Controlador
  -> Modelo Eloquent
  -> Base de datos
  -> Vista Blade
  -> Browser/Vite/Tailwind
```

Las solicitudes mutables usan validación dentro de cada controlador y muestran errores o mensajes de estado mediante `session('status')` en el layout.

### Rutas HTTP

| Método | Ruta | Nombre | Controlador y acción | Función |
|---|---|---|---|---|
| GET | `/` | `catalogo.index` | `CatalogoController@index` | Página principal y listado de prendas activas |
| GET | `/catalogo` | `catalogo.list` | `CatalogoController@index` | Alias del catálogo |
| GET | `/citas` | `citas.index` | `CitaController@index` | Agenda y métricas |
| POST | `/citas` | `citas.store` | `CitaController@store` | Crear cita |
| PATCH | `/citas/{cita}` | `citas.update` | `CitaController@update` | Cambiar estado o notas |
| DELETE | `/citas/{cita}` | `citas.destroy` | `CitaController@destroy` | Eliminar cita |
| GET | `/inventario` | `inventario.index` | `InventarioController@index` | Unidades y métricas |
| POST | `/inventario` | `inventario.store` | `InventarioController@store` | Crear prenda/unidad |
| PATCH | `/inventario/{inventario}` | `inventario.update` | `InventarioController@update` | Cambiar estado de una unidad |
| GET | `/ajustes` | `ajustes.index` | `AjustesController@index` | Configuración del atelier |
| PUT | `/ajustes` | `ajustes.update` | `AjustesController@update` | Actualizar configuración |

También está registrada por Laravel la ruta estándar de salud `/up`, configurada desde `bootstrap/app.php`.

No existe un archivo `routes/api.php` cargado ni rutas de autenticación cargadas.

### Catálogo

`CatalogoController@index`:

- Consulta prendas activas.
- Precarga categoría y unidades ordenadas por ID.
- Permite búsquedas por nombre, composición o descripción con `q`.
- Permite filtrar por el slug de categoría con `categoria`.
- Renderiza `catalogo/index.blade.php`.

La vista realiza filtros adicionales en JavaScript sobre las tarjetas ya cargadas y presenta un modal para solicitar una cita.

El modal permite seleccionar una unidad, pero no calcula ni persiste una reserva. Al enviarlo, llama a `POST /citas` y crea una cita.

### Inventario

`InventarioController@index`:

- Lista todas las unidades con su prenda y categoría.
- Filtra por texto en SKU, talla, color y datos de la prenda.
- Filtra por `estado`:
  - `disponible`
  - `reservado`
  - `alquilado`
  - `tintoreria_mantenimiento`
  - `baja`
  - `en_alquiler`, que agrega `reservado` y `alquilado`
- Calcula totales por estado.

`store` crea o reutiliza una `Prenda` por slug y crea una nueva `UnidadPrenda`. Dentro de una transacción:

- Genera un SKU secuencial `#GL-###`.
- Asigna imagen predeterminada según el slug de categoría.
- Genera un token QR aleatorio.
- Asigna el estado `disponible`.

El formulario exige una tarifa mínima de 50.000 COP y permite depósito de garantía mínimo cero. El nombre usado para generar el slug no se valida contra colisiones antes de `firstOrCreate`, pero el modelo se busca por slug.

`update` permite cambiar únicamente el estado y las notas de una unidad.

### Citas

`CitaController@index` calcula:

- Citas agendadas o reprogramadas.
- Citas asistidas.
- Citas canceladas.
- Suma de montos proyectados de reservas con estado `confirmada` o `en_curso`.

`store` permite una unidad de prenda opcional. Una cita puede quedar sin usuario autenticado. Usa `Auth::id()` y conserva `null` si no hay sesión.

Estados válidos:

- `agendada`
- `asistida`
- `reprogramada`
- `cancelada`

La fecha debe ser hoy o posterior y la hora debe seguir el formato `H:i`.

`destroy` elimina directamente la cita. No se implementó una confirmación de servidor ni borrado lógico.

### Ajustes del atelier

`AjusteAtelier::actual()` devuelve el primer registro o un objeto transitorio con valores predeterminados. `AjustesController@update` crea el registro si no existe y lo actualiza si ya existe.

Campos:

- Nombre comercial
- Estilista principal
- Dirección del salón
- Teléfono de conserjería
- Horario de atención
- Porcentaje de anticipo: 10-100
- Días sugeridos de alquiler: 1-14
- Duración de cita: 15-180 minutos

Los ajustes no están importados globalmente al header ni usados por los demás controladores; su persistencia se limita a la página de ajustes en el código analizado.

### Autenticación, sesiones y roles

- `config/auth.php` define el guard de sesión `web` y el proveedor Eloquent sobre `User`.
- `User` usa contraseña cifrada automáticamente con el cast `hashed`.
- Existe la columna `rol` con valores `cliente`, `administrador` y `modista_sastre`.
- No hay rutas de login, registro, recuperación ni verificación implementadas.
- `bootstrap/app.php` no registra middleware personalizado ni aliases.
- Todas las rutas web están disponibles sin `auth`, `can`, roles ni grupos protegidos.
- El acceso a datos y operaciones se considera abierto públicamente en el estado actual.

`resources/views/welcome.blade.php` contiene enlaces a rutas llamadas `login` y `register`, pero estas rutas no existen en `routes/web.php`.

## 5. Modelo de datos

### Relaciones principales

```text
Categoria 1 ---- * Prenda
Prenda   1 ---- * UnidadPrenda
Prenda   1 ---- * ImagenPrenda
User     1 ---- * ItemCarrito
User     1 ---- * Reserva
User     1 ---- * Cita
UnidadPrenda 1 ---- * ItemCarrito
UnidadPrenda 1 ---- * Reserva
UnidadPrenda 1 ---- * Cita
Reserva 1 ---- * Pago
Reserva 1 ---- * Cita
```

### Tabla `users`

- `id`
- `name`
- `email`, único
- `email_verified_at`, nullable
- `password`
- `telefono`, nullable
- `rol`: `cliente`, `administrador`, `modista_sastre`; por defecto `cliente`
- `remember_token`
- timestamps

Tablas asociadas:

- `password_reset_tokens`
- `sessions`

### Tabla `categorias`

- `id`
- `nombre`
- `slug`, único
- `descripcion`, nullable
- timestamps

Categorías sembradas:

- Vestidos - `vestidos`
- Trajes & Smokings - `trajes-smokings`
- Alta Costura - `alta-costura`

### Tabla `prendas`

- `categoria_id`
- `nombre`
- `slug`, único
- `descripcion`
- `composicion_tela`
- `tarifa_alquiler_dia`, decimal 10,2
- `deposito_garantia`, decimal 10,2
- `url_imagen`, nullable
- `activo`, por defecto verdadero
- timestamps

Relación restrictiva desde prendas a categoría en eliminación.

### Tabla `imagenes_prendas`

- `prenda_id`
- `url_imagen`
- `es_principal`
- `orden`
- timestamps

Elimina en cascada las imágenes al eliminar una prenda.

### Tabla `unidades_prenda`

- `prenda_id`
- `sku`, único
- `talla`
- `color`, nullable
- `estado`: disponible, reservado, alquilado, tintorería/mantenimiento o baja
- `token_codigo_qr`, único
- `notas`, nullable
- timestamps

Es la unidad física concreta que puede tener talla, color y estado independiente de la prenda.

### Tabla `items_carrito`

- `usuario_id`
- `unidad_prenda_id`
- `fecha_inicio`
- `fecha_fin`
- `bloqueado_hasta`
- `expira_en`
- timestamps

Tiene eliminaciones en cascada hacia usuario y unidad.

Aunque existe en el modelo y los datos sembrados, no se encontró un controlador ni una ruta HTTP que gestione el carrito.

### Tabla `reservas`

- `codigo_reserva`, único
- `usuario_id`
- `unidad_prenda_id`
- `fecha_inicio`
- `fecha_fin`
- `bloqueado_hasta`
- `monto_total_alquiler`
- `monto_abono`
- `saldo_pendiente`
- `costo_envio`
- `direccion_envio`, nullable
- `estado`: pendiente_abono, confirmada, en_curso, completada o cancelada
- `metodo_entrega`: retiro_boutique o domicilio_vip
- timestamps

No existen rutas ni controladores que creen, editen o cancelen reservas.

### Tabla `pagos`

- `reserva_id`
- `referencia_transaccion`, único
- `tipo_pago`: abono_30, saldo_70 o deposito_garantia
- `metodo_pago`: tarjeta, pse, nequi o efectivo
- `monto`
- `estado_pago`: aprobado, pendiente o rechazado
- `pagado_en`, nullable
- timestamps

No existe integración con pasarela de pagos ni controladores de cobro.

### Tabla `citas`

- `usuario_id`, nullable
- `unidad_prenda_id`, nullable
- `reserva_id`, nullable
- nombre y teléfono de contacto
- `fecha_cita`
- `hora_cita`
- `tipo_servicio`
- `estado`
- `notas_modista`, nullable
- timestamps

El usuario, unidad y reserva permiten borrado nulo mediante `nullOnDelete`.

### Tabla `ajustes_atelier`

- Datos comerciales y operativos listados en la sección de ajustes.
- timestamps

El seeder crea el registro inicial solo si la tabla está vacía.

### Migraciones disponibles

Todas las migraciones actuales están bajo `database/migrations`:

1. `0001_01_01_000000_create_users_table.php`
2. `0001_01_01_000001_create_cache_table.php`
3. `0001_01_01_000002_create_jobs_table.php`
4. `0001_01_01_000003_create_categorias_table.php`
5. `0001_01_01_000004_create_prendas_table.php`
6. `0001_01_01_000005_create_imagenes_prendas_table.php`
7. `0001_01_01_000006_create_unidades_prenda_table.php`
8. `0001_01_01_000007_create_items_carrito_table.php`
9. `0001_01_01_000008_create_reservas_table.php`
10. `0001_01_01_000009_create_pagos_table.php`
11. `0001_01_01_000010_create_citas_table.php`
12. `2026_11_28_035932_create_ajuste_ateliers_table.php`

### Seeders

`DatabaseSeeder` ejecuta en este orden:

1. `UserSeeder`
2. `CategoriaSeeder`
3. `PrendaSeeder`
4. `ImagenPrendaSeeder`
5. `UnidadPrendaSeeder`
6. `ItemCarritoSeeder`
7. `ReservaSeeder`
8. `PagoSeeder`
9. `CitaSeeder`
10. `AjusteAtelierSeeder`

Datos principales incluidos:

- 3 categorías.
- 8 prendas.
- 9 unidades físicas.
- 4 usuarios.
- 1 item de carrito.
- 3 reservas.
- 4 pagos.
- 3 citas.
- 1 ajuste inicial.

Usuarios sembrados para desarrollo:

| Usuario | Email | Rol |
|---|---|---|
| Administrador Atelier | `admin@galasoft.co` | administrador |
| Elena Morales | `modista@galasoft.co` | modista_sastre |
| María Camila Restrepo | `camila.restrepo@correo.com` | cliente |
| Valeria Mendoza | `valeria.mendoza@correo.com` | cliente |

Las contraseñas están codificadas en `UserSeeder`: `GalaSoft2026*` para administradores/modistas y `Cliente2026*` para clientes. Son datos de desarrollo y no deben conservarse en una instancia pública de producción.

## 6. Instalación local

### Requisitos

- Windows, Linux o macOS.
- PHP 8.3 o superior con extensiones compatibles con Laravel y SQLite.
- Composer.
- Node.js y npm compatibles con Vite 8.
- Para SQLite: extensión PDO SQLite habilitada.
- Para otra base de datos: el controlador PDO correspondiente.

En el equipo analizado PHP fue 8.4.28 y Composer 2.11.3.

### Paso 1: clonar el repositorio

```bash
git clone [Completar URL DEL REPOSITORIO]
cd [Completar nombre/directorio del repositorio]
```

La URL y el nombre real del repositorio no están presentes en el código analizado.

### Paso 2: preparar PHP y JavaScript

```bash
composer install
npm install
```

Si se quiere reconstruir todo desde cero usando el script incluido:

```bash
composer run setup
```

El script `setup` ejecuta, en orden:

1. `composer install`
2. Copia `.env.example` a `.env` si no existe.
3. `php artisan key:generate`
4. `php artisan migrate --force`
5. `npm install --ignore-scripts`
6. `npm run build`

No ejecuta automáticamente `db:seed`.

### Paso 3: crear el archivo de entorno

```bash
cp .env.example .env
php artisan key:generate
```

En Windows PowerShell, para copiar si `.env` no existe:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

### Paso 4: preparar SQLite

El repositorio ya incluye `database/database.sqlite`. Si se elimina o clona sin ese archivo:

```bash
touch database/database.sqlite
```

En Windows PowerShell:

```powershell
New-Item -ItemType File -Path database/database.sqlite -Force
```

Luego configure `.env`:

```dotenv
DB_CONNECTION=sqlite
# DB_DATABASE no es obligatorio en SQLite
```

Si se usa `DB_DATABASE`, Laravel acepta una ruta. La configuración predeterminada usa `database_path('database.sqlite')`.

### Paso 5: migrar y sembrar

```bash
php artisan migrate
php artisan db:seed
```

Para reconstruir los datos durante desarrollo o pruebas:

```bash
php artisan migrate:fresh --seed
```

### Paso 6: levantar backend y assets

Servidor Laravel:

```bash
php artisan serve
```

Vite en modo desarrollo, en otra terminal:

```bash
npm run dev
```

Abrir:

- Aplicación: `http://localhost:8000`
- Salud: `http://localhost:8000/up`

El script Composer `composer run dev` también existe y ejecuta `php artisan dev`, aunque el conjunto exacto de procesos lanzados por ese comando no está definido fuera del framework en este repositorio.

Para publicar assets producidos:

```bash
npm run build
```

Los assets compilados ya existen actualmente en `public/build`.

## 7. Despliegue en servidor

Ejemplo general validado solo por el código:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
cp .env.example .env
php artisan key:generate
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
```

Restricciones y pendientes:

- `[Completar]` ruta real del documento y usuario del servidor.
- `[Completar]` proceso de web server para apuntar a `public/`.
- `[Completar]` usuario/grupo de archivos y permisos.
- `[Completar]` certificados HTTPS y dominio.
- `[Completar]` motor de base de datos productivo.
- `[Completar]` estrategia de backups.
- `[Completar]` gestión de credenciales y secretos.

`php artisan storage:link` solo es necesario si se almacenarán imágenes mediante el disco `public`; las vistas actuales usan principalmente imágenes públicas bajo `public/images`.

El seeder no debe ejecutarse automáticamente en cada despliegue si debe preservar datos existentes. Crea datos con `updateOrCreate`, pero no representa una migración de datos y puede sobrescribir valores existentes.

## 8. Variables de entorno

### Aplicación

| Variable | Valor de ejemplo | Uso |
|---|---|---|
| `APP_NAME` | `Laravel` | Nombre Laravel, aunque el producto visible usa marcas propias |
| `APP_ENV` | `local` | Entorno |
| `APP_KEY` | vacío | Clave requerida para cifrado y sesiones |
| `APP_DEBUG` | `true` | Mostrar detalles de errores |
| `APP_URL` | `http://localhost:8000` | URL pública |
| `APP_LOCALE` | `en` | Idioma |
| `APP_FALLBACK_LOCALE` | `en` | Idioma alternativo |
| `APP_FAKER_LOCALE` | `en_US` | Locale de Faker |
| `APP_MAINTENANCE_DRIVER` | `file` | Modo mantenimiento |

En producción se recomienda `APP_ENV=production`, `APP_DEBUG=false` y una `APP_URL` real.

### Base de datos

| Variable | Valor observado | Uso |
|---|---|---|
| `DB_CONNECTION` | `sqlite` | Conexión predeterminada |
| `DB_URL` | sin valor en el ejemplo | URL alternativa de conexión |
| `DB_DATABASE` | no usado por defecto | Ruta o nombre de base |
| `DB_HOST` | configurado comentado | Base externa |
| `DB_PORT` | `3306`/según motor | Puerto externo |
| `DB_USERNAME` | `[Completar]` | Usuario externo |
| `DB_PASSWORD` | `[Completar]` | Contraseña externa |
| `DB_FOREIGN_KEYS` | `true` por defecto | Integridad referencial SQLite |

`config/database.php` incluye:

- sqlite
- mysql
- mariadb
- pgsql
- sqlsrv

### Sesiones, caché y colas

| Variable | Valor predeterminado | Uso |
|---|---|---|
| `SESSION_DRIVER` | `database` | Sesiones almacenadas en tabla `sessions` |
| `SESSION_LIFETIME` | `120` | Minutos |
| `SESSION_ENCRYPT` | `false` | Cifrado de sesión |
| `SESSION_PATH` | `/` | Path de cookie |
| `SESSION_DOMAIN` | `null` | Dominio de cookie |
| `CACHE_STORE` | `database` | Caché almacenada en tabla `cache` |
| `QUEUE_CONNECTION` | `database` | Colas almacenadas en `jobs` |
| `BROADCAST_CONNECTION` | `log` | Sin broadcasting activo; usa log |

No hay trabajadores de cola ni programas planificados definidos por el código del proyecto. `routes/console.php` no registra tareas propias.

### Logs y correo

| Variable | Valor | Uso |
|---|---|---|
| `LOG_CHANNEL` | `stack` | Canal principal |
| `LOG_STACK` | `single` | Canal único por defecto |
| `LOG_LEVEL` | `debug` | Nivel local |
| `LOG_DEPRECATIONS_CHANNEL` | `null` | Avisos de obsolescencia |
| `MAIL_MAILER` | `log` | El correo se escribe en log |

No se encontró un servicio real de correo llamado desde controladores o modelos.

### Archivos y frontend

| Variable | Valor | Uso |
|---|---|---|
| `FILESYSTEM_DISK` | `local` | Disco privado por defecto |
| `VITE_APP_NAME` | `${APP_NAME}` | Nombre disponible para Vite |

Las credenciales AWS/Redis son parte de la plantilla Laravel, pero no hay uso activo observado en la aplicación.

## 9. Pruebas

El proyecto usa Pest 5 sobre PHPUnit 12 como suite observada.

Comandos:

```bash
php artisan test
```

La validación ejecutada en el entorno informó:

- 7 pruebas ejecutadas.
- 7 pruebas aprobadas.
- 42 aserciones.

Configuración destacada de `phpunit.xml`:

- Entorno `testing`.
- SQLite en memoria.
- Caché y sesión en memoria.
- Cola síncrona.
- Mailer de prueba.

Pruebas funcionales actuales:

- Catálogo principal.
- Filtros de búsqueda y categoría.
- Ciclo agendar/actualizar/eliminar cita.
- Filtrado y administración básica de inventario.
- Incorporación de prenda.
- Actualización de ajustes.

## 10. Puntos de mantenimiento

### Imágenes

`Prenda::imagenUrl()` admite:

1. URL HTTP/HTTPS.
2. Archivo relativo dentro de `public/`.
3. Archivo existente en el disco `public`.
4. Mapeo por slug.
5. Fallback `public/images/colonne.jpg`.

Las imágenes públicas disponibles actualmente incluyen:

- `public/images/aurelia.jpg`
- `colonne.jpg`
- `etoile.jpg`
- `milano.jpg`
- `nocturne.jpg`
- `savile.jpg`

Los registros sembrados usan rutas `garments/...`, pero no hay archivos encontrados en `public/garments` ni seed de archivos físicos. Esas rutas terminan en las imágenes públicas por defecto o en el mapeo por slug.

### Estados de unidades

Al cambiar estados manualmente, no se sincronizan reservas ni pagos. Por ejemplo, marcar una unidad como `alquilado` no crea ni actualiza una reserva.

### Estados de citas

Cambiar una cita no modifica su unidad ni reserva asociada.

### Reservas y pagos

Los modelos, migraciones y seeders existen, pero no hay endpoints CRUD para administrarlos.

### Cálculo de ingresos

La métrica de “Ingresos proyectados” suma `monto_total_alquiler` de reservas confirmadas o en curso. No suma pagos ni descuenta costos reales.

### Búsqueda

La búsqueda del catálogo y del inventario usa `like`. Debe validarse su comportamiento según la colación real de SQLite, MySQL o PostgreSQL.

### Seguridad

Antes de producción se requiere implementar como mínimo:

- Autenticación real.
- Middleware de autorización.
- Protección basada en los roles existentes.
- Ocultación o eliminación de credenciales sembradas.
- Mecanismo para recuperar/restablecer contraseñas si se habilita el acceso.
- Revisión de CSRF en todas las mutaciones; Laravel ya incluye CSRF para formularios web, pero no hay rutas de login que provean sesiones autenticadas.
- Confirmación para eliminaciones críticas.
- Validación de unicidad y restricciones adicionales en reservas y carritos.

## 11. Troubleshooting

### Error `APP_KEY` vacío

Ejecutar:

```bash
php artisan key:generate
```

Si el entorno ya tiene una clave válida, no sobrescribirla al desplegar.

### Error de base de datos SQLite

Comprobar:

```bash
Test-Path database/database.sqlite
```

En PowerShell debe devolver `True`. Crear el archivo si falta y ejecutar:

```bash
php artisan migrate
```

### Tablas de sesión, caché o colas no existen

Ejecutar las migraciones:

```bash
php artisan migrate
```

La configuración predeterminada usa tablas de base de datos para todas ellas.

### `npm run dev` no carga assets

Revisar que Vite esté en ejecución y comprobar que `public/hot` exista temporalmente.

Si no se usa Vite en modo desarrollo:

```bash
npm run build
php artisan optimize:clear
```

### Cambios no visibles en vistas o configuración

```bash
php artisan view:clear
php artisan config:clear
php artisan cache:clear
php artisan optimize:clear
```

### Error al sembrar por relaciones no disponibles

La ejecución correcta es:

```bash
php artisan migrate:fresh --seed
```

Ejecutar seeders individuales fuera de `DatabaseSeeder` puede fallar si sus dependencias no existen. El orden definido en `DatabaseSeeder` es obligatorio.

### Error de ruta `login` o `register`

Las vistas `welcome.blade.php` contienen enlaces a rutas no registradas. No se encontró un sistema de autenticación instalado. Implementar las rutas o retirar esos enlaces.

### Las rutas permiten cambios sin iniciar sesión

Es el comportamiento real actual: no hay middleware `auth` ni autorización por `rol`. Es necesario añadir protección antes de exponer el sistema.

### Los datos sembrados no aparecen

Confirmar que se ejecutó:

```bash
php artisan db:seed
```

Para inspeccionar el estado de migraciones:

```bash
php artisan migrate:status
```

### Pruebas fallan

Ejecutar:

```bash
php artisan test
```

Las pruebas usan SQLite en memoria y ejecutan los seeders completos en cada caso.

## 12. Pendientes explícitos

- `[Completar]` URL y nombre oficial del repositorio.
- `[Completar]` dominio, servidor web y certificados.
- `[Completar]` motor de base de datos productivo y credenciales.
- `[Completar]` estrategia de backups y restauración.
- `[Completar]` usuarios y permisos de sistema de archivos.
- `[Completar]` proceso CI/CD y despliegue automatizado.
- `[Completar]` integración real de pagos.
- `[Completar]` integración real de envío y entrega.
- `[Completar]` implementación de autenticación y recuperación de cuentas.
- `[Completar]` reglas de autorización por cada rol.
- `[Completar]` controlador y operaciones HTTP para carrito.
- `[Completar]` controlador y operaciones HTTP para reservas.
- `[Completar]` controlador y operaciones HTTP para pagos.
- `[Completar]` almacenamiento físico real de las imágenes `garments/...`.
- `[Completar]` timezone productivo; el código Laravel usa UTC por defecto.
- `[Completar]` proveedor SMTP y configuración de correo real.
- `[Completar]` configuración Redis/productiva si se requiere cambiar los drivers.
