# Manual de Usuario - GalaSoft Atelier

## Índice

13. Introducción
13.1. ¿Qué es GalaSoft Atelier?
13.2. Acceso al sistema
13.3. Usuarios y roles registrados

14. Requisitos y acceso inicial
14.1. Requisitos para usar el sistema
14.2. Abrir la aplicación
14.3. Navegación general

15. Rol Administrador
15.1. Qué puede realizar
15.2. Consultar y administrar el inventario
15.3. Incorporar una prenda
15.4. Cambiar el estado de una unidad
15.5. Consultar el catálogo
15.6. Gestionar citas
15.7. Configurar el atelier

16. Rol Modista o Sastre
16.1. Qué puede realizar
16.2. Consultar la agenda
16.3. Agendar una cita
16.4. Actualizar una cita
16.5. Eliminar una cita
16.6. Consultar las unidades disponibles

17. Rol Cliente
17.1. Qué puede realizar
17.2. Explorar el catálogo
17.3. Buscar una prenda
17.4. Filtrar por categoría
17.5. Solicitar una cita o prueba
17.6. Funciones de reserva, carrito y pago

18. Pantalla Catálogo
18.1. Información mostrada
18.2. Buscar y filtrar
18.3. Alquilar o solicitar una prueba

19. Pantalla Citas
19.1. Consultar citas
19.2. Interpretar las métricas
19.3. Agregar una cita
19.4. Cambiar el estado
19.5. Eliminar una cita

20. Pantalla Inventario
20.1. Consultar unidades
20.2. Métricas y filtros
20.3. Incorporar una prenda
20.4. Cambiar el estado de una unidad

21. Pantalla Ajustes
21.1. Identidad y sede
21.2. Reglas de alquiler
21.3. Guardar cambios

22. Validaciones y mensajes habituales
22.1. Validaciones del catálogo
22.2. Validaciones de citas
22.3. Validaciones de inventario
22.4. Validaciones de ajustes
22.5. Mensajes de confirmación

23. Recomendaciones de uso diario
23.1. Antes de programar una cita
23.2. Durante el mantenimiento del inventario
23.3. Al registrar datos
23.4. Seguridad y responsabilidades

24. Límites actuales del sistema
24.1. Inicio de sesión
24.2. Diferencias entre roles
24.3. Reservas
24.4. Pagos
24.5. Carrito de compras

---

## 13. Introducción

### 13.1. ¿Qué es GalaSoft Atelier?

GalaSoft Atelier es una aplicación web para consultar prendas de gala, revisar el estado de las unidades disponibles, agendar pruebas y administrar información básica del atelier.

El sistema muestra cuatro pantallas principales:

- Catálogo.
- Citas y pruebas.
- Inventario de prendas.
- Ajustes del atelier.

[Insertar captura de pantalla]

Cada pantalla tiene una navegación fija en la parte superior. En equipos pequeños, la navegación se puede abrir mediante el botón con el símbolo de menú.

### 13.2. Acceso al sistema

El sistema no incluye actualmente una pantalla de inicio de sesión ni opciones de registro, recuperación de contraseña o cierre de sesión. Todas las pantallas descritas en este manual se pueden abrir directamente desde el menú.

Para iniciar el uso cotidiano:

1. Abra la dirección configurada del sistema, por ejemplo `http://localhost:8000`.
2. Espere a que aparezca la pantalla principal, denominada **Archivo de Gala & Etiqueta**.
3. Use las opciones superiores para entrar al catálogo, las citas, el inventario o los ajustes.

[Insertar captura de pantalla]

Aunque existen usuarios registrados en la base de datos, no hay un formulario de acceso que permita identificarse como uno de ellos. Una persona no puede acceder a un nivel de permiso distinto solo porque tenga una cuenta.

### 13.3. Usuarios y roles registrados

La base de datos tiene un campo llamado `rol`, que admite:

- `cliente`.
- `administrador`.
- `modista_sastre`.

Los datos iniciales incluyen:

| Rol | Usuario registrado |
|---|---|
| Administrador | Administrador Atelier |
| Modista o sastre | Elena Morales |
| Cliente | María Camila Restrepo |
| Cliente | Valeria Mendoza |

Sin embargo, el proyecto no aplica permisos por rol. Las funciones de catálogo, citas, inventario y ajustes están disponibles en las rutas configuradas sin verificar quién usa el sistema.

## 14. Requisitos y acceso inicial

### 14.1. Requisitos para usar el sistema

Para usar GalaSoft en un equipo o dispositivo se necesita:

- Acceso a la dirección web de la aplicación.
- Navegador web actualizado.
- Conexión a la red o al servidor donde esté publicada.

No es necesario instalar una aplicación adicional. Las pantallas están diseñadas para computadoras y dispositivos móviles.

### 14.2. Abrir la aplicación

1. Solicite al responsable técnico la dirección pública de GalaSoft.
2. Escriba la dirección en el navegador.
3. Confirme que la portada muestra el título **Archivo de Gala & Etiqueta**.
4. Seleccione el módulo que necesita desde la navegación.

[Insertar captura de pantalla]

Si la dirección no carga, consulte al responsable técnico antes de realizar cambios en los archivos o en la base de datos.

### 14.3. Navegación general

Desde el encabezado se puede abrir:

- **Catálogo:** prendas disponibles y su información.
- **Citas:** agenda de pruebas y eventos.
- **Inventario:** unidades físicas, tallas, colores y estados.
- **Ajustes:** datos comerciales y reglas configuradas del atelier.

En la versión móvil, el menú puede abrirse con el botón de las tres líneas horizontales.

[Insertar captura de pantalla]

## 15. Rol Administrador

### 15.1. Qué puede realizar

El rol administrador existe en la base de datos, pero no hay restricciones técnicas que impidan a otros usuarios ejecutar las mismas tareas.

Las tareas operativas aplicables al administrador son:

- Consultar el catálogo.
- Buscar prendas y unidades.
- Consultar las métricas del inventario.
- Incorporar prendas al inventario.
- Cambiar el estado de las unidades.
- Consultar y administrar citas.
- Eliminar citas.
- Configurar la identidad y las reglas del atelier.

No hay funciones implementadas para aprobar pagos, cancelar reservas, cerrar cuentas o administrar usuarios desde una interfaz.

### 15.2. Consultar y administrar el inventario

1. Seleccione **Inventario** en la navegación.
2. Revise las tarjetas superiores:
   - Total de unidades.
   - Disponibles.
   - En alquiler o reservadas.
   - En tintorería.
3. Use el buscador para localizar una prenda por SKU, talla, color o nombre.
4. Seleccione una opción de filtrado para ver únicamente las unidades que corresponden.

[Insertar captura de pantalla]

### 15.3. Incorporar una prenda

1. Abra **Inventario**.
2. Pulse **+ Incorporar Prenda**.
3. Complete el formulario.
4. Pulse **Guardar Prenda**.
5. Si los datos son válidos, la aplicación vuelve al inventario y muestra el mensaje **Prenda incorporada al inventario**.

Datos solicitados:

| Campo | Qué ingresar |
|---|---|
| Nombre de la prenda | Nombre comercial, máximo 180 caracteres |
| Categoría | Vestidos, Trajes & Smokings o Alta Costura |
| Composición del tejido | Ejemplo: 100% Seda Natural |
| Talla | Talla física, máximo 20 caracteres |
| Color | Opcional; si se deja vacío, se registra como Estándar |
| Tarifa diaria | Valor en COP; debe ser al menos 50.000 |
| Depósito garantía | Opcional; cero o una cantidad mayor |
| Descripción | Opcional; detalle de corte, escote o confección |

El sistema crea:

- La prenda si todavía no existía con el mismo nombre normalizado.
- Una unidad disponible.
- Un SKU automático con formato `#GL-###`.
- Un código QR automático.
- Una imagen predeterminada según la categoría.

[Insertar captura de pantalla]

### 15.4. Cambiar el estado de una unidad

1. Abra **Inventario**.
2. Localice la unidad en la tabla.
3. Use la lista desplegable de la columna **Estado en Taller**.
4. Seleccione uno de estos estados:
   - Disponible.
   - Reservado.
   - Alquilado.
   - Tintorería.
   - De baja.
5. El cambio se guarda automáticamente al seleccionar el estado.

[Insertar captura de pantalla]

Un cambio manual de estado no crea ni cancela una reserva. Se recomienda usarlo como una actualización operativa y revisar siempre los datos relacionados.

### 15.5. Consultar el catálogo

1. Seleccione **Catálogo**.
2. Revise las prendas activas.
3. Use la búsqueda o las categorías para reducir el listado.
4. En cada tarjeta encontrará:
   - Nombre de la prenda.
   - Composición.
   - Tarifa por día.
   - Tallas registradas.
   - Estado actual si no existen unidades disponibles.

El catálogo no incluye una pantalla de edición de prendas. Solo el formulario del inventario permite incorporar una prenda nueva.

### 15.6. Gestionar citas

El administrador puede consultar todas las citas registradas desde **Citas**, crear nuevas citas y cambiar o eliminar citas existentes.

Consulte las secciones 19.2 a 19.5 para ejecutar estas operaciones.

### 15.7. Configurar el atelier

1. Seleccione **Ajustes**.
2. Complete los datos de identidad y sede.
3. Complete las reglas de alquiler.
4. Pulse **Guardar Ajustes**.

Los datos disponibles aparecen en la sección 21.

[Insertar captura de pantalla]

## 16. Rol Modista o Sastre

### 16.1. Qué puede realizar

El rol modista_sastre existe en la base de datos, pero no tiene opciones exclusivas ni permisos propios dentro de la interfaz actual.

Las tareas más relacionadas con este perfil son:

- Consultar el catálogo.
- Revisar unidades disponibles.
- Consultar la agenda.
- Agendar una cita.
- Actualizar el estado de una cita.
- Agregar notas para la modista.
- Eliminar una cita si es necesario.

No existe una vista separada para modistas ni restricciones basadas en el rol.

### 16.2. Consultar la agenda

1. Entre a **Citas**.
2. Las citas aparecen ordenadas por fecha y hora.
3. Para cada cita se muestran:
   - Nombre y teléfono del cliente.
   - Tipo de servicio.
   - Fecha y hora.
   - Unidad y talla, si fueron asignadas.
   - Nombre de la prenda.
   - Reserva asociada, si existe.
   - Notas de modista.

[Insertar captura de pantalla]

### 16.3. Agendar una cita

1. Pulse **+ Agendar Cita**.
2. Seleccione una prenda disponible si la prueba requiere una unidad específica.
3. Escriba el nombre del cliente.
4. Escriba el teléfono.
5. Seleccione fecha y hora.
6. Seleccione el tipo de servicio.
7. Agregue notas si hay ajustes o observaciones.
8. Pulse **Confirmar Cita**.

También puede agendar una cita desde el catálogo:

1. Abra **Catálogo**.
2. Pulse **Alquilar →** en la prenda deseada.
3. Revise o seleccione la unidad y talla.
4. Complete los datos del cliente y la cita.
5. Pulse **Confirmar Cita**.

[Insertar captura de pantalla]

### 16.4. Actualizar una cita

1. Abra **Citas**.
2. Localice la cita.
3. Cambie la opción **Estado**.
4. Seleccione una opción y espere el guardado automático.

Estados disponibles:

- Agendada.
- Asistida.
- Reprogramada.
- Cancelada.

En la pantalla no existe un campo separado para editar la fecha, hora o datos de contacto una vez creada. Para reprogramar, actualice el estado como reprogramada y cree otra cita si necesita cambiar la fecha o hora.

### 16.5. Eliminar una cita

1. Abra **Citas**.
2. Localice la cita.
3. Pulse **Eliminar**.
4. Confirme o complete la acción solicitada por el navegador.

La eliminación es definitiva. El sistema no ofrece una confirmación personalizada ni un historial de citas eliminadas.

### 16.6. Consultar las unidades disponibles

1. Abra **Inventario**.
2. Seleccione el filtro **Disponibles**.
3. Localice el SKU y la talla que necesita.
4. Si el usuario agendará una cita, use ese SKU al abrir el formulario.

[Insertar captura de pantalla]

## 17. Rol Cliente

### 17.1. Qué puede realizar

Los datos iniciales identifican a María Camila Restrepo y Valeria Mendoza como clientes. El sistema no dispone de una sesión de cliente ni de un área privada.

Por ello, las funciones reales visibles para este perfil son las mismas que las de cualquier visitante:

- Consultar el catálogo.
- Buscar y filtrar prendas.
- Solicitar una cita desde una prenda.
- Agendar una prueba sin crear una cuenta.

No existe un inicio de sesión, un perfil personal ni un historial de alquileres o citas asociadas al usuario.

### 17.2. Explorar el catálogo

1. Abra la página principal.
2. Revise las tarjetas con las prendas disponibles.
3. Consulte la composición y tarifa diaria.
4. Si desea solicitar una prueba, pulse **Alquilar →**.

[Insertar captura de pantalla]

### 17.3. Buscar una prenda

1. Seleccione el campo **Buscar por prenda o tejido**.
2. Escriba parte del nombre, tejido o descripción.
3. Las tarjetas se filtran mientras escribe.

Ejemplos:

- `Savile`.
- `Seda Natural`.
- `Vestido`.

### 17.4. Filtrar por categoría

1. Seleccione una categoría debajo del título:
   - Todos.
   - Vestidos.
   - Trajes & Smokings.
   - Alta Costura.
2. Combine el filtro con el buscador si desea una búsqueda más específica.

[Insertar captura de pantalla]

### 17.5. Solicitar una cita o prueba

1. Pulse **Alquilar →** en una prenda.
2. Revise la unidad y talla disponibles.
3. Escriba el nombre del cliente.
4. Escriba el teléfono de contacto.
5. Seleccione fecha y hora.
6. Seleccione el tipo de servicio.
7. Agregue comentarios para la modista si son necesarios.
8. Pulse **Confirmar Cita**.

La solicitud crea una cita. No crea una reserva ni cobra un anticipo.

### 17.6. Funciones de reserva, carrito y pago

El proyecto almacena datos de reservas, carrito y pagos, pero no ofrece pantallas ni botones para administrarlos.

El usuario cliente no puede actualmente:

- Confirmar una reserva desde el catálogo.
- Pagar un anticipo.
- Pagar el saldo.
- Registrar un depósito.
- Ver su carrito.
- Consultar sus reservas.
- Consultar su estado de pago.

No use el término **Alquilar** pensando que se realiza una reserva o pago: en el código actual, ese botón abre el formulario de una cita.

## 18. Pantalla Catálogo

### 18.1. Información mostrada

Cada tarjeta muestra:

- Nombre.
- Composición de tela.
- Tarifa por día.
- Tallas disponibles.
- Una imagen de referencia.
- Estado de la unidad si no hay una disponible.

[Insertar captura de pantalla]

### 18.2. Buscar y filtrar

El buscador revisa el nombre de la prenda, la tela, la descripción y la categoría.

Los botones de categoría funcionan junto al buscador:

- Ambos filtros deben coincidir para mostrar una tarjeta.
- Si no hay coincidencias, aparece el mensaje **No se encontraron piezas**.
- Puede seleccionar otra categoría o borrar el texto del buscador.

### 18.3. Alquilar o solicitar una prueba

Al pulsar **Alquilar →**, se abre un modal con:

- Nombre de la prenda.
- Composición.
- Tarifa diaria.
- Unidad y talla.
- Datos de contacto.
- Fecha y hora.
- Tipo de servicio.
- Notas para la modista.

[Insertar captura de pantalla]

## 19. Pantalla Citas

### 19.1. Consultar citas

La pantalla muestra todas las citas registradas, ordenadas por fecha y hora.

Para cada cita se puede revisar:

- Estado.
- Tipo de servicio.
- Nombre y teléfono.
- SKU y talla de la unidad.
- Nombre de la prenda.
- Tarifa diaria.
- Código de reserva si existe.
- Notas de la modista.

[Insertar captura de pantalla]

### 19.2. Interpretar las métricas

La parte superior muestra:

- **Citas Activas:** agendadas o reprogramadas.
- **Pruebas Asistidas:** citas con estado asistida.
- **Citas Canceladas:** citas con estado cancelada.
- **Ingresos Proyectados:** suma del alquiler de reservas confirmadas o en curso.

La cifra de ingresos proyectados no representa pagos recibidos ni un estado contable definitivo.

### 19.3. Agregar una cita

Pulse **+ Agendar Cita** y complete:

| Campo | Obligatorio | Qué ingresar |
|---|---|---|
| Prenda disponible | No | Unidad que se quiere probar |
| Nombre del cliente | Sí | Nombre completo |
| Teléfono | Sí | Número de contacto |
| Fecha | Sí | Hoy o una fecha posterior |
| Hora | Sí | Hora seleccionada |
| Tipo de servicio | No | Prueba, asesoría o entalle final |
| Notas | No | Ajustes o observaciones |

[Insertar captura de pantalla]

### 19.4. Cambiar el estado

1. Ubique la cita.
2. Abra el selector junto a la cita.
3. Cambie el estado.
4. Espere a que vuelva a aparecer la pantalla con el nuevo estado.

Seleccione:

- **Agendada** para una cita próxima.
- **Asistida** cuando el cliente asistió.
- **Reprogramada** si se acordó un nuevo momento.
- **Cancelada** si ya no se realizará.

### 19.5. Eliminar una cita

Pulse **Eliminar** junto a la cita correspondiente.

No existe un historial de citas eliminadas y no hay que confundir la eliminación con el cambio a estado cancelado.

## 20. Pantalla Inventario

### 20.1. Consultar unidades

La tabla muestra:

- Prenda.
- SKU.
- Categoría.
- Talla.
- Color.
- Tarifa diaria.
- Estado en taller.

[Insertar captura de pantalla]

### 20.2. Métricas y filtros

Las tarjetas superiores permiten filtrar:

- **Total Unidades:** todas las unidades.
- **Disponibles:** estado disponible.
- **En Alquiler / Reservadas:** estados alquilado o reservado.
- **En Tintorería:** estado tintorería/mantenimiento.

El campo de búsqueda puede revisar SKU, talla, color, nombre de prenda y composición.

### 20.3. Incorporar una prenda

Siga las instrucciones descritas en la sección 15.3.

### 20.4. Cambiar el estado de una unidad

Seleccione el estado directamente en la lista desplegable de la fila correspondiente. El sistema guarda el cambio automáticamente.

Estados disponibles:

| Estado | Uso habitual |
|---|---|
| Disponible | Lista para alquiler o prueba |
| Reservado | Apartada para una reserva futura |
| Alquilado | Actualmente entregada o en uso |
| Tintorería | Limpieza o mantenimiento |
| De baja | Retirada del archivo activo |

[Insertar captura de pantalla]

## 21. Pantalla Ajustes

### 21.1. Identidad y sede

Complete:

| Campo | Qué ingresar |
|---|---|
| Nombre comercial | Nombre visible del establecimiento |
| Estilista principal | Nombre y cargo |
| Dirección del salón | Dirección completa |
| Teléfono de conserjería | Número de atención |
| Horario de atención | Horario en formato textual |

[Insertar captura de pantalla]

### 21.2. Reglas de alquiler

| Campo | Límite |
|---|---|
| Anticipo | Entre 10% y 100% |
| Días sugeridos | Entre 1 y 14 |
| Duración de cita | Entre 15 y 180 minutos |

Estos valores se almacenan como ajustes de configuración. La versión actual no los usa automáticamente para calcular reservas o citas.

### 21.3. Guardar cambios

1. Revise todos los campos.
2. Pulse **Guardar Ajustes**.
3. Espere el mensaje **Ajustes del atelier guardados correctamente**.

[Insertar captura de pantalla]

## 22. Validaciones y mensajes habituales

### 22.1. Validaciones del catálogo

- Solo se muestran prendas marcadas como activas.
- Si no hay prendas, aparece **No se encontraron piezas**.
- Al combinar un término de búsqueda y una categoría, ambos deben coincidir.

### 22.2. Validaciones de citas

Al crear una cita:

- El nombre es obligatorio y admite máximo 150 caracteres.
- El teléfono es obligatorio y admite máximo 25 caracteres.
- La fecha no puede ser anterior a hoy.
- La hora debe tener formato válido.
- El tipo de servicio admite máximo 80 caracteres.
- La unidad seleccionada debe existir.
- Las notas son opcionales.

Cuando los datos son válidos, el sistema muestra el mensaje de confirmación:

**Cita agendada para [nombre del cliente] ([prenda], si fue seleccionada).**

Si faltan datos, la pantalla muestra el encabezado:

**Revise los campos ingresados**

seguido de la lista de campos que deben corregirse.

[Insertar captura de pantalla]

### 22.3. Validaciones de inventario

Al incorporar una prenda:

- Nombre: obligatorio y máximo 180 caracteres.
- Composición: obligatoria y máximo 150 caracteres.
- Categoría: obligatoria y existente.
- Talla: obligatoria y máximo 20 caracteres.
- Color: opcional y máximo 60 caracteres.
- Tarifa: obligatoria, numérica y mínimo 50.000.
- Depósito: opcional y no puede ser negativo.
- Descripción: opcional.

Al cambiar el estado:

- El estado es obligatorio.
- Solo se aceptan los cinco estados definidos por el sistema.

Mensajes habituales:

- **Prenda incorporada al inventario.**
- **Estado de [prenda] ([SKU]) actualizado.**
- **No hay unidades registradas con los filtros seleccionados.**

### 22.4. Validaciones de ajustes

Todos los datos principales son obligatorios:

- Nombre comercial: máximo 120 caracteres.
- Estilista principal: máximo 120 caracteres.
- Dirección: máximo 200 caracteres.
- Teléfono: máximo 40 caracteres.
- Horario: máximo 80 caracteres.
- Anticipo: entero entre 10 y 100.
- Días: entero entre 1 y 14.
- Duración: entero entre 15 y 180.

### 22.5. Mensajes de confirmación

Los mensajes aparecen en la parte superior del contenido con fondo oscuro.

Ejemplos:

- Prenda incorporada al inventario.
- Estado actualizado.
- Cita agendada.
- Estado de la cita actualizado.
- Cita eliminada de la agenda.
- Ajustes guardados correctamente.

Si aparece un recuadro de errores rojos o claros, corrija primero los campos indicados antes de repetir la operación.

[Insertar captura de pantalla]

## 23. Recomendaciones de uso diario

### 23.1. Antes de programar una cita

- Confirme que la unidad tenga estado disponible.
- Verifique el SKU y la talla.
- Confirme el teléfono del cliente.
- Seleccione una fecha igual o posterior al día actual.
- Use las notas para indicar altura de tacón, ajustes o tipo de prueba.

### 23.2. Durante el mantenimiento del inventario

- Use tintorería para prendas en limpieza o reparación.
- Use disponible solo cuando la prenda pueda entregarse.
- Use reservado o alquilado cuando exista una situación operativa correspondiente.
- Use de baja para unidades retiradas definitivamente.
- Revise que el estado manual coincida con cualquier reserva o cita conocida.

### 23.3. Al registrar datos

- Escriba nombres completos y legibles.
- Mantenga el mismo formato para tallas y colores.
- Revise los valores numéricos antes de guardar.
- Use COP para las tarifas y depósitos.
- Evite repetir una prenda con nombres ligeramente distintos.

### 23.4. Seguridad y responsabilidades

Como el sistema no contiene autenticación ni permisos por rol en su versión actual:

- No deje el sistema accesible públicamente sin protección adicional.
- Use contraseñas y cuentas solo según las instrucciones del responsable técnico.
- No comparta datos sensibles del cliente fuera del sistema.
- Limite quién puede usar las funciones de inventario y eliminación.
- Mantenga respaldos de la base de datos.

Los usuarios registrados no tienen actualmente una sesión de acceso y no deben intentar usar el campo `rol` como medida de seguridad.

## 24. Límites actuales del sistema

### 24.1. Inicio de sesión

El sistema no incluye inicio de sesión, registro ni recuperación de contraseña. No hay cierre de sesión ni pantalla de perfil conectado.

### 24.2. Diferencias entre roles

El campo de rol existe, pero no controla las funciones. Un visitante puede abrir directamente todas las pantallas y ejecutar las operaciones disponibles.

### 24.3. Reservas

Las reservas se encuentran almacenadas en la base de datos y tienen estados registrados, pero no hay una pantalla para:

- Crear una reserva.
- Confirmarla.
- Cancelarla.
- Cambiarla a en curso.
- Marcarla como completada.
- Mostrar el historial de reservas al cliente.

### 24.4. Pagos

Los pagos se encuentran representados en la base de datos, pero no hay integración ni pantallas para:

- Registrar un cobro.
- Revisar transacciones.
- Aprobar un pago.
- Rechazar un pago.
- Consultar la información desde el perfil del cliente.
- Conectarse a una pasarela real.

### 24.5. Carrito de compras

Aunque existe el registro de ítems de carrito y usuarios, no hay pantalla ni botón para agregar una prenda al carrito, modificar fechas o confirmar desde el carrito.

El flujo visible actual termina en la creación de una cita; no continúa hacia una reserva ni hacia un pago.
