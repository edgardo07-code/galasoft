<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## GalaSoft PMV

GalaSoft usa una base compartida con aislamiento por empresa. La raíz `/` presenta el sitio comercial de la plataforma y el registro SaaS está en `/registro-empresa`. Cada empresa administra su propio espacio y catálogo en `/{slug}`; las tiendas también se pueden resolver por subdominio cuando DNS comodín está configurado. Un administrador puede vincular un dominio propio desde Ajustes después de verificar su propiedad mediante DNS TXT.

Los modelos empresariales incluyen `empresa_id` y aplican un scope global fail-closed; `IdentifyEmpresa` activa el tenant desde la URL, subdominio o dominio propio verificado y rechaza sesiones de otra empresa. Los IDs de recursos en rutas usan cifrado autenticado de Laravel, además de los scopes y permisos. Roles y asignaciones son tenant-locales; los permisos vienen de un catálogo fijo de funcionalidades de negocio. El administrador gestiona cuentas, roles personalizados y estados activos; no puede asignar permisos de plataforma.

La resolución de dominios requiere `GALASOFT_DOMAIN` con el dominio base de la plataforma, DNS comodín para subdominios y un virtual host/certificado TLS configurados en el servidor. La verificación TXT demuestra control del dominio personalizado; no configura el DNS ni emite certificados automáticamente. El onboarding actual no procesa cobros ni crea suscripciones de pago.

Para cargar cuentas de demostración en local, define `DEMO_ADMIN_PASSWORD`, `DEMO_STAFF_PASSWORD` y `DEMO_CLIENT_PASSWORD` en `.env` y ejecuta `php artisan db:seed`. El seeder informa las variables faltantes y omite cuentas demo en producción.

Las fotografías de productos se cargan en formato JPG, PNG o WebP (hasta 5 MB) y se guardan en el disco público de Laravel. Después de configurar la aplicación, crea el enlace de almacenamiento público para servirlas:

```bash
php artisan storage:link
```

El inventario permite editar productos, cambiar sus fotografías y controlar si aparecen en el catálogo público. Ejecuta las verificaciones con:

```bash
php artisan test
npm run build
```

### Carrito de alquiler y pedidos

El catálogo permite seleccionar una unidad y un período de alquiler para agregarlo al carrito. El carrito está disponible para clientes con cuenta y para invitados; sus unidades se retienen durante 30 minutos y, al iniciar sesión como cliente, se asocian a su cuenta. Al confirmar, cada unidad genera una reserva dentro de un pedido y el cliente recibe un enlace privado de seguimiento. Los pedidos de invitados permanecen vinculados al enlace de seguimiento y no a una cuenta.

Administradores y personal del atelier pueden consultar pedidos, actualizar su estado y, para entregas a domicilio, registrar manualmente la transportadora, el número de guía y los eventos de envío. Los pedidos quedan pendientes de confirmación manual del abono: no se procesa ningún pago en línea ni se consulta una API de transportadoras.

Las guías documentan el onboarding por empresa, perfiles, permisos, aislamiento y cifrado de IDs. La migración `2026_12_06_140000_create_empresas_and_scope_legacy_data` asigna los datos existentes al tenant `gala-atelier` y debe aplicarse antes de servir la versión multiempresa.

La documentación vigente y las pruebas se mantienen en [`docs/`](docs/): [manual de usuario](docs/manual-usuario.md), [manual técnico](docs/manual-tecnico.md), [matriz de pruebas](docs/matriz-pruebas.md), [evidencias de interfaz](docs/evidencias-interfaz.md) y [estado del despliegue](docs/despliegue.md). El archivo DOCX histórico requiere edición y paginación final en una herramienta ofimática antes de entregarlo como informe final.
