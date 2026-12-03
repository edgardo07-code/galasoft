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

El catálogo público está disponible en `/` y `/catalogo`. Administradores, empleados y clientes utilizan el mismo formulario de inicio de sesión en `/login`; después de autenticar, el sistema redirige según el rol de la cuenta. Las cuentas de cliente deben existir previamente en `users`; no se ofrece registro público. Las citas y el inventario están limitados a administradores y personal del atelier; los ajustes son exclusivos del administrador.

Los roles y permisos se administran con Spatie Laravel Permission. El administrador puede gestionar citas, inventario y ajustes; el personal puede gestionar citas e inventario; los clientes no tienen acceso a esas áreas. Para cargar las cuentas de demostración en local, define `DEMO_ADMIN_PASSWORD`, `DEMO_STAFF_PASSWORD` y `DEMO_CLIENT_PASSWORD` en `.env` y ejecuta `php artisan db:seed --class=UserSeeder`. El seeder informa todas las variables faltantes y omite las cuentas de demostración en producción.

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
