# Manual Técnico - GalaSoft Atelier SaaS

## 1. Arquitectura General y Stack Tecnológico

GalaSoft es una plataforma SaaS (Software as a Service) multiempresa (multitenant) desarrollada para la gestión integral de ateliers de alta costura, casas de novias y sastrerías.

### Patrón Arquitectónico y Enfoque Multiempresa
- **Patrón MVC (Modelo-Vista-Controlador):** Implementado nativamente sobre Laravel, con lógica de negocio desacoplada en controladores robustos y modelos Eloquent optimizados.
- **Modelo Multiempresa por Tenant (Aislamiento lógico):** 
  - Cada atelier opera de forma aislada dentro de la misma instancia mediante el campo identificador `empresa_id` en las tablas transaccionales y de catálogo.
  - El enrutamiento y resolución del tenant se gestionan mediante subdominios o parámetros de ruta (slug/dominio de la empresa), garantizando que las consultas de usuarios, clientes, prendas y citas estén rigurosamente filtradas por el contexto del tenant activo.

### Stack Tecnológico
- **Backend:** 
  - PHP 8.4+
  - Laravel 13 Framework (con soporte para Eloquent ORM, migraciones transaccionales y colas asíncronas).
- **Frontend:** 
  - Motor de plantillas Blade para renderizado del lado del servidor.
  - Tailwind CSS (v4) para diseño responsivo y utilitario.
  - JavaScript nativo sin frameworks SPA pesados, complementado con Vite como empaquetador de assets.
- **Base de Datos:** 
  - Sistema relacional altamente compatible con **SQLite** (entorno local y pruebas) y **MySQL / PostgreSQL / MariaDB** (entornos de producción).
  - Integración con el paquete **Spatie Laravel Permission** para la gestión granular de roles y permisos por usuario y tenant.

---

## 2. Instalación y Configuración del Entorno

### Requisitos Previos
- PHP 8.3 o superior con extensiones PDO, Mbstring, OpenSSL, BCMath y Tokenizer.
- Composer 2.x.
- Node.js (v18+) y npm para la compilación de assets con Vite.
- Servidor web (Nginx o Apache) o el servidor integrado de desarrollo de PHP.

### Pasos de Instalación Local
1. **Clonar el repositorio:**
   ```bash
   git clone <URL_DEL_REPOSITORIO> galasoft
   cd galasoft
   ```
2. **Instalar dependencias de PHP y JavaScript:**
   ```bash
   composer install
   npm install
   ```
3. **Configurar el archivo de entorno:**
   Copiar la plantilla `.env.example` a `.env` y generar la clave de aplicación:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. **Configurar la Base de Datos:**
   Editar `.env` según el motor seleccionado (por defecto `sqlite` en `database/database.sqlite`):
   ```env
   DB_CONNECTION=sqlite
   # O para MySQL:
   # DB_CONNECTION=mysql
   # DB_HOST=127.0.0.1
   # DB_PORT=3306
   # DB_DATABASE=galasoft_prod
   # DB_USERNAME=root
   # DB_PASSWORD=tu_contraseña
   ```
5. **Ejecutar Migraciones y Seeders:**
   ```bash
   php artisan migrate --seed
   ```
6. **Enlazar almacenamiento público:**
   ```bash
   php artisan storage:link
   ```
7. **Compilar assets y levantar servidor de desarrollo:**
   ```bash
   npm run build
   # Para desarrollo en tiempo real:
   # php artisan serve
   # npm run dev
   ```

### Despliegue en Producción (URL Oficial: `https://galasoft.ocus.com.co`)
1. Configurar el servidor web (Nginx) apuntando el `root` del dominio `galasoft.ocus.com.co` hacia la carpeta `/public` del proyecto.
2. Asegurar que las variables de entorno en producción estén configuradas con:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://galasoft.ocus.com.co
   ```
3. Optimizar la aplicación para producción:
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan migrate --force
   ```
4. Verificar la salud de la aplicación accediendo a `https://galasoft.ocus.com.co/up`.

---

## 3. Seguridad, Roles y Reglas Críticas de Negocio

### Control de Acceso (Spatie Laravel Permission)
El sistema implementa control de acceso basado en roles (RBAC) mediante **Spatie Laravel Permission**, estructurado en tres perfiles principales:
- **`administrador`:** Control total sobre la configuración de la empresa, inventario global, alta de prendas, gestión de usuarios, asignación de roles y supervisión financiera de reservas.
- **`modista_sastre`:** Acceso operativo enfocado en la agenda de citas, notas de sastrería, control de estados de unidades y supervisión de pruebas.
- **`cliente`:** Acceso al catálogo interactivo multitenant, carrito de compras, historial de alquileres y agendamiento de citas de prueba personales.

### Reglas Críticas de Negocio
1. **Bloqueo Temporal del Carrito (30 Minutos):**
   - Cuando un cliente selecciona una unidad física (`unidad_prenda_id`) para alquiler en su carrito, el sistema registra un bloqueo temporal (`bloqueado_hasta` / `expira_en`) por un período estricto de **30 minutos**.
   - Durante esta ventana, la unidad se marca como bloqueada para evitar doble reserva concurrente por otros usuarios. Transcurrido el tiempo sin concretar el anticipo, el item expira y la unidad libera su disponibilidad automáticamente.
2. **Validación de Franjas Horarias en Citas (`slot_activo`):**
   - Las citas de prueba en el atelier validan la disponibilidad de la agenda mediante restricciones de franja horaria (`slot_activo`).
   - El sistema impide la superposición de citas para un mismo recurso o modista, validando que la fecha y hora seleccionadas no colisionen con bloques ya agendados o fuera del horario comercial configurado en `ajustes_atelier`.
3. **Trazabilidad Absoluta por SKU, Código QR y Token:**
   - Cada unidad física de inventario posee un **SKU único** autogenerado (ej. `#GL-###`) y un **token de código QR** único e irrepetible.
   - Este mecanismo permite realizar un seguimiento riguroso del ciclo de vida de la prenda (Disponible -> Reservado -> Alquilado -> Tintorería/Mantenimiento -> Baja) mediante lectura óptica de códigos en el atelier.

---

## 4. Estructura de Directorios y Mantenimiento

### Organización del Repositorio
```text
galasoft/
├── app/
│   ├── Http/Controllers/   # Controladores de Catálogo, Citas, Inventario y Ajustes
│   ├── Models/             # Modelos Eloquent (Tenant, Prenda, UnidadPrenda, Reserva, Cita, etc.)
│   └── Providers/          # Proveedores de servicios de la aplicación
├── bootstrap/              # Arranque del framework y configuración de app
├── config/                 # Archivos de configuración (auth, database, Spatie permission, etc.)
├── database/
│   ├── factories/          # Factories para generación de datos de prueba (Faker)
│   ├── migrations/         # Esquema de base de datos multiempresa y transaccional
│   └── seeders/            # Sembradores iniciales (roles, categorías, prendas y datos demo)
├── public/                 # Punto de entrada web y assets compilados (build/, images/)
├── resources/
│   ├── css/                # Hojas de estilo y configuración de Tailwind CSS 4
│   ├── js/                 # Entrada principal de JavaScript (Vite)
│   └── views/              # Plantillas Blade (vistas de cliente, admin, componentes)
├── routes/
│   ├── web.php             # Definición de rutas web y middleware de tenant
│   └── console.php         # Comandos personalizados de consola Artisan
├── storage/                # Almacenamiento de logs, caché y archivos subidos
└── tests/                  # Pruebas automatizadas (Feature y Unit con Pest)
```

### Buenas Prácticas de Mantenimiento y Respaldo
- **Respaldos de Base de Datos:** Realizar respaldos programados diarios de la base de datos relacional y de la tabla de migraciones. En entornos SQLite, respaldar periódicamente el archivo `database/database.sqlite`. En motores SQL, programar dumps mediante `mysqldump` o utilidades equivalentes.
- **Actualizaciones de Dependencias:** Ejecutar actualizaciones de paquetes Composer y NPM únicamente en entornos de staging previo pase a producción (`https://galasoft.ocus.com.co`), validando la integridad mediante la suite de pruebas (`php artisan test`).
- **Limpieza de Caché tras Actualizaciones:**
  ```bash
  php artisan optimize:clear
  php artisan config:cache
  php artisan route:cache
  php artisan view:cache
  ```
