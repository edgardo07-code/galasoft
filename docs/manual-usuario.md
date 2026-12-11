# Manual de usuario de GalaSoft

Versión de trabajo: 6 de diciembre de 2026  
Aplicación: GalaSoft — Archivo de Gala & Etiqueta

## Acceso y cuentas

### Empresas

1. Abra la página principal de GalaSoft y seleccione **Crear mi espacio**, o visite `/registro-empresa`.
2. Registre nombre comercial, correo de contacto y los datos de la cuenta administradora inicial.
3. La aplicación crea un espacio privado para la empresa y lo abre en `/{slug}`.
4. Desde **Ajustes**, configure los datos visibles de su atelier y use **Administrar dominios** para consultar y compartir el enlace público.
5. Si lo desea, agregue un dominio propio y complete la verificación DNS descrita en pantalla.

Cada empresa tiene su propia operación y base lógica de clientes, separada de las cuentas administrativas y del personal. Administradores y empleados entran al panel desde **Acceder** en GalaSoft (`/login`); el sistema identifica su empresa por el correo y la contraseña y abre el panel correspondiente. Si la misma combinación de correo y contraseña está activa en más de una empresa, escriba también el identificador de la tienda. Los clientes finales se registran e inician sesión desde el sitio de cada empresa (`/{slug}/registro` y `/{slug}/login`). Una persona puede usar el mismo correo para su cuenta de cliente y para una cuenta de personal; dentro de cada empresa y tipo de cuenta el correo sigue siendo único. El registro no cobra ni activa una suscripción de pago.

### Publicar la tienda

- **Enlace GalaSoft:** está disponible al crear la empresa en `/{slug}`.
- **Subdominio:** también se puede resolver como `slug.GALASOFT_DOMAIN` cuando la plataforma tiene DNS comodín y TLS configurados. La raíz del subdominio muestra el catálogo; los enlaces internos conservan el prefijo `/{slug}` para compatibilidad con las rutas actuales.
- **Dominio propio:** en **Ajustes → Administrar dominios**, escriba un hostname como `miatelier.com` (sin `https://` ni rutas). Copie el nombre y valor TXT que aparecen, créelos en el proveedor DNS del dominio y seleccione **Verificar DNS** cuando el registro se haya propagado. Después, el responsable del hosting debe apuntar el dominio a GalaSoft y configurar HTTPS; verificar el TXT por sí solo no cambia los DNS ni instala el certificado.
- La propiedad se vuelve a verificar si se elimina y agrega de nuevo el dominio. Eliminarlo deja de resolver esa dirección hacia la empresa.

### Clientes

1. Abra el enlace de la empresa y seleccione **Iniciar sesión** o use `/{slug}/registro`.
2. Escriba nombre, correo y, opcionalmente, teléfono.
3. Cree una contraseña de al menos 12 caracteres que incluya mayúsculas, minúsculas, números y símbolos.
4. Envíe el formulario. La cuenta queda asignada automáticamente al tipo de cuenta y rol `cliente`, aislada de las cuentas administrativas de esa empresa, y la sesión inicia.
5. Para volver a entrar, use el botón de inicio de sesión del sitio o visite `/{slug}/login`.

El formulario público no permite elegir roles administrativos. El correo se valida por formato y unicidad, pero la aplicación no tiene verificación de correo configurada.

### Administradores y personal

El registro público de empresa crea la primera cuenta con rol `administrador`. No existe registro público directo de cuentas internas.

1. Abra GalaSoft y seleccione **Acceder**, o visite `/login`. El sistema determina la empresa con sus credenciales y lo lleva al panel según sus permisos.
2. Si el mismo correo y contraseña se usan en más de una empresa, complete también el identificador de la tienda para resolver la cuenta correcta.
3. Desde **Usuarios**, cree y administre cuentas de personal y administradores. Las cuentas cliente no aparecen en esta lista: se registran desde el sitio de la empresa.
4. Desde **Administrar roles**, cree roles con permisos del catálogo de negocio y asígnelos a las cuentas de personal.
5. Desactive cuentas que ya no deban entrar. No se puede desactivar la cuenta propia ni la última cuenta administradora activa.
6. Entregue contraseñas iniciales por un canal seguro y distinto del correo público.

Los permisos de plataforma y desarrollo no se ofrecen en el catálogo de permisos de empresa.

### Recuperar una contraseña

1. **Clientes de tienda:** abra `/{slug}/login`, seleccione **¿Olvidaste tu contraseña?**, escriba el correo con el que se registró en esa empresa y envíe el formulario. El sistema busca únicamente cuentas de cliente de esa tienda.
2. **Administradores y personal:** abra `/login`, seleccione **¿Olvidaste tu contraseña?** y escriba el correo de su cuenta de equipo. Si el mismo correo está asociado a una sola empresa, el enlace se envía directamente. Si está asociado a varias, seleccione la empresa en la lista (o escriba su identificador) antes de enviar.
3. Revise el correo y abra el enlace **Crear nueva contraseña**. El enlace vence en 60 minutos y solo puede usarse una vez.
4. Cree una contraseña de al menos 12 caracteres que incluya mayúsculas, minúsculas, números y símbolos, confírmela y guarde. Después, inicie sesión desde el acceso correspondiente con la nueva contraseña.

Por seguridad, el formulario muestra el mismo mensaje de confirmación aunque el correo no esté registrado. Si el enlace venció o ya se usó, solicite uno nuevo. El envío utiliza el mailer configurado en la aplicación (`MAIL_MAILER`); en desarrollo puede revisarse en el archivo de registro cuando se usa `log`.

## Funciones por rol

| Rol | Puede hacer | No puede hacer |
|---|---|---|
| `administrador` | Gestionar citas, inventario, pedidos, ajustes del atelier y cuentas/roles. | Ninguna de las áreas de negocio listadas está fuera de su permiso. |
| `modista_sastre` | Consultar y gestionar citas, inventario y pedidos; registrar eventos de envío. | Gestionar ajustes, crear cuentas o asignar roles. |
| `cliente` | Consultar catálogo, gestionar su carrito, confirmar pedidos y consultar únicamente sus pedidos. | Consultar la agenda interna, inventario de gestión, pedidos de otros clientes, ajustes o administración de cuentas. |

El panel de GalaSoft es para administradores y empleados; el acceso del sitio es para clientes compradores. El menú del personal muestra únicamente las áreas autorizadas; el servidor verifica permisos en cada ruta y rechaza sesiones que intentan cambiar a otra empresa.

## Perfil personal

Abra **Mi perfil** desde el icono de cuenta para actualizar nombre, teléfono o contraseña. Para cambiar contraseña se solicita la actual. El correo se muestra de solo lectura y no se cambia desde el perfil.

## Cliente: catálogo y pedido

1. Explore `/{slug}` o `/{slug}/catalogo`; filtre por texto y categoría.
2. Seleccione una unidad disponible y las fechas de alquiler. La fecha final debe ser posterior a la inicial.
3. El carrito retiene temporalmente las unidades durante 30 minutos. Una retención vencida debe volver a agregarse.
4. Inicie sesión o regístrese dentro de esa empresa para asociar el carrito a su cuenta. También se admite finalizar como invitado.
5. Revise método de entrega y datos de contacto. En una cuenta iniciada, nombre, correo y teléfono guardados son la identidad del pedido; el teléfono se solicita y guarda si todavía no existe en el perfil.
6. Confirme el pedido. La aplicación calcula alquiler, depósito, envío y abono esperado, crea el pedido y entrega un enlace privado de seguimiento.
7. Una cuenta cliente puede consultar su historial en **Mis pedidos**. Un invitado conserva el enlace de seguimiento.

El enlace de seguimiento funciona como credencial: no lo publique ni lo reenvíe a personas no autorizadas. Muestra estado, prendas, fechas, montos y datos de guía; no muestra nombre, correo, teléfono ni dirección de entrega.

### Estado de pagos y QR Bre-B

El PMV actual registra un abono esperado y deja el pedido pendiente de confirmación manual. No está implementado el pago en línea, el QR Bre-B ni la validación/notificación por webhook. No se debe mostrar un pedido como pagado basándose solo en una captura o en un QR escaneado. El flujo requiere integrar una entidad que entregue eventos verificables y definir la conciliación con la cuenta del atelier.

## Personal: citas e inventario

### Citas

1. Abra **Citas**.
2. Revise agenda, contacto, prenda y notas.
3. Use el formulario para crear una cita. El turno debe estar permitido, ser futuro y no estar ocupado.
4. Cambie el estado a agendada, asistida, reprogramada o cancelada. El sistema evita duplicar un turno activo.

Las solicitudes públicas de cita también son posibles desde el catálogo. Las citas de invitados no quedan vinculadas a una cuenta.

### Inventario

1. Abra **Inventario** y busque por nombre, SKU, talla o color.
2. Para crear una prenda, complete nombre, composición, categoría, talla, tarifa diaria e imagen.
3. La tarifa diaria debe estar entre COP 50.000 y COP 99.999.999,99; el depósito entre COP 0 y COP 99.999.999,99.
4. La imagen debe ser JPG, PNG o WebP de hasta 5 MB.
5. La aplicación genera la unidad, SKU y token QR de inventario. El color es opcional; vacío se guarda como `Estándar`.
6. Para editar los datos de una prenda, use **Editar producto**. Para una unidad, cambie su estado en la tabla.

## Administrador: pedidos, ajustes y cuentas

- **Pedidos:** revise cliente, entrega, reservas y estado. Puede cambiar estado y agregar actualizaciones de envío. Una guía solo aplica a pedidos a domicilio.
- **Ajustes:** actualice datos del atelier, anticipo, duración de cita y días sugeridos. En **Identidad visual de tu tienda**, puede cargar o quitar el logotipo (PNG, JPG o WebP de hasta 2 MB), elegir una paleta base, especificar los colores principales con selector o código HEX, y seleccionar la forma de las tarjetas de producto y la barra de navegación. La vista previa muestra el catálogo y su cargador y se actualiza en vivo; **Abrir tienda publicada** permite comparar con la configuración guardada.
- **Cookies y privacidad:** active las categorías opcionales de analítica o marketing que quiera ofrecer y agregue el enlace a su política de privacidad. Las cookies necesarias siempre están activas; las opcionales solo se guardan tras una elección expresa del visitante. GalaSoft no instala por sí mismo servicios de analítica o publicidad.
- **Usuarios:** consulte y administre cuentas de personal de la empresa, cree otras, asigne roles existentes y active/desactive personal. Los clientes no se mezclan en esta lista; sus cuentas se crean en el registro del sitio.
- **Roles:** desde **Permisos del equipo** en Ajustes o el menú de administración, cree roles personalizados seleccionando permisos de negocio disponibles. Los permisos de plataforma no son asignables desde el panel.

La recuperación de contraseña está disponible desde el enlace **¿Olvidaste tu contraseña?** de los accesos de clientes y de equipo. La verificación de correo no está configurada. El primer administrador de la empresa se crea durante el registro de la empresa; `php artisan galasoft:create-administrator` es solo para bootstrap de la empresa legado.

### Personalizar la identidad de la tienda

1. Inicie sesión como administrador y abra **Ajustes**.
2. Escriba el nombre comercial que debe aparecer en el sitio.
3. En **Identidad visual de tu tienda**, cargue un logotipo PNG, JPG o WebP de máximo 2 MB. Para volver al monograma con la inicial de la marca, marque **Quitar logotipo actual** y guarde.
4. Seleccione una paleta base: **Atelier cálido**, **Bosque**, **Océano** o **Terracota**. Si quiere colores específicos, escriba sus códigos HEX en **Color principal** y **Color de acento**, o use el selector de color. **Usar colores de la paleta** restaura los tonos predeterminados.
5. Elija el estilo de tarjetas **Editorial**, **Esquinas suaves** o **Compacta**, y la navegación **Clásica**, **Marca centrada** o **Contraste oscuro**.
6. Revise en vivo la muestra del catálogo y del cargador, y seleccione **Guardar Ajustes**. El catálogo y el cargador público de esa empresa mostrarán la marca, los colores y los estilos elegidos; las demás empresas conservan su propia configuración.

La opción **Marca centrada** centra el logotipo y nombre en pantallas grandes; en móvil se mantiene una distribución compacta para no ocultar los controles. El texto de los botones adapta su contraste al color principal. No se admiten valores que no sean colores HEX de seis dígitos ni archivos SVG.

### Consentimiento de cookies y permisos

1. En **Ajustes → Cookies y privacidad**, marque solo las categorías opcionales pertinentes y guarde la configuración.
2. Escriba una dirección HTTPS a su política de privacidad/cookies si ya dispone de ella. El banner mostrará el enlace en el sitio público.
3. En el pie del sitio, el visitante puede elegir **Solo necesarias**, aceptar las categorías disponibles o personalizar y guardar su selección. Puede reabrir el gestor con **Preferencias de cookies**.
4. La preferencia queda guardada durante seis meses en una cookie separada por empresa. Si cambia la configuración de categorías o la política enlazada, se solicitará una elección nueva.
5. Para limitar las acciones del personal, abra **Permisos del equipo** desde Ajustes y asigne únicamente permisos de negocio necesarios al rol. El servidor aplica la autorización en cada ruta.

La configuración de analítica y marketing controla qué opciones ofrece el gestor; no activa un proveedor externo ni carga scripts de seguimiento. Cualquier integración de terceros requiere una implementación adicional que respete el consentimiento.