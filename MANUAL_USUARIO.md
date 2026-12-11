# Manual de Usuario - GalaSoft Atelier

## 1. Introducción

Bienvenido a **GalaSoft Atelier**, la plataforma SaaS de gestión integral de alta costura, alquiler de prendas de gala, trajes y smokings, y agendamiento de citas de prueba. Este manual está diseñado para guiar paso a paso tanto a los **Clientes** que buscan lucir impecables en sus eventos especiales como a los **Administradores y Operadores** encargados de gestionar el inventario, las citas en el atelier y la configuración general del servicio.

---

## 2. Guía para el Cliente

Como cliente de GalaSoft Atelier, puedes explorar nuestro catálogo exclusivo, filtrar por categoría o estilo, solicitar citas de prueba presenciales y consultar las prendas disponibles para alquiler.

### 2.1. Exploración del Catálogo y Filtros
1. **Acceso principal:** Ingresa a la página de inicio del sistema (`/`). Verás el listado de prendas destacadas de alta costura, vestidos y trajes.
2. **Búsqueda por palabra clave:** Utiliza la barra de búsqueda superior para escribir términos específicos (por ejemplo, "esmeralda", "seda", "smoking"). El sistema filtrará instantáneamente las prendas que coincidan con tu búsqueda.
3. **Filtro por Categoría:** Haz clic en los botones de categoría (ej. *Vestidos*, *Trajes & Smokings*, *Alta Costura*) para acotar los resultados al tipo de prenda que necesitas.
4. **Detalle de la prenda:** Haz clic sobre cualquier tarjeta de prenda para visualizar su composición de tela, descripción detallada, tarifa diaria de alquiler y depósito de garantía.

### 2.2. Solicitud de Cita de Prueba
1. **Agendamiento:** Desde la tarjeta de cualquier prenda en el catálogo, haz clic en el botón **"Agendar Cita"** o **"Solicitar Cita de Prueba"**.
2. **Formulario de Cita:** Se abrirá un modal donde podrás indicar:
   - Tu nombre completo y número de teléfono de contacto.
   - La fecha y hora deseada para tu visita al atelier.
   - El tipo de servicio requerido (ej. *Prueba de vestido*, *Ajuste a medida*).
   - Notas adicionales o requerimientos especiales para el modista.
3. **Confirmación:** Haz clic en guardar/enviar. Recibirás confirmación en pantalla de que tu cita ha sido registrada exitosamente en nuestra agenda.

---

## 3. Guía para el Administrador del Atelier

El rol de Administrador y Operador del Atelier permite controlar de forma centralizada la disponibilidad física de cada unidad, la agenda de citas, el estado de las prendas y la configuración comercial.

### 3.1. Gestión de la Agenda de Citas (`/citas`)
1. **Vista general:** Accede a la sección de **Citas** desde la navegación principal para ver un resumen en tiempo real de:
   - Citas agendadas y reprogramadas.
   - Citas asistidas.
   - Citas canceladas.
   - Ingresos proyectados de reservas confirmadas.
2. **Actualización de estado:** Para cada cita listada, puedes cambiar su estado operativo (ej. marcar como *Asistida*, *Reprogramada* o *Cancelada*) haciendo clic en los controles de acción rápida.
3. **Eliminación:** Si una cita fue registrada por error o duplicada, puedes eliminarla directamente desde el botón de gestión de la tabla.

### 3.2. Gestión de Inventario Físico (`/inventario`)
1. **Control de Unidades:** Accede a la sección de **Inventario** (`/inventario`) para supervisar las unidades físicas individuales de cada prenda (identificadas por su SKU único, ej. `#GL-001`, talla y color).
2. **Filtrado por Estado:** Utiliza los filtros para consultar rápidamente qué unidades se encuentran *Disponibles*, *Reservadas*, *Alquiladas*, en *Tintorería / Mantenimiento* o dadas de baja.
3. **Incorporación de Nueva Prenda / Unidad:**
   - Haz clic en el botón de alta de inventario.
   - Completa el nombre de la prenda, categoría, descripción, composición de tela, tarifa de alquiler diaria y depósito de garantía.
   - Especifica la talla, color y notas particulares de la unidad física.
   - El sistema generará automáticamente un SKU secuencial y un código QR único para la trazabilidad de la prenda.
4. **Modificación de Estado Operativo:** Actualiza el estado de cualquier unidad física directamente desde la lista de inventario según el ciclo de vida de la prenda (por ejemplo, enviarla a *Tintorería* tras un alquiler).

### 3.3. Configuración del Atelier (`/ajustes`)
1. **Parámetros del Salón:** Ingresa a la sección de **Ajustes** (`/ajustes`) para definir o modificar los datos públicos y operativos del negocio:
   - Nombre comercial del atelier y estilista principal.
   - Dirección física del salón y teléfono de conserjería.
   - Horarios de atención al público.
   - Porcentaje de anticipo requerido para reservas (rango de 10% a 100%).
   - Días sugeridos estándar de alquiler (1 a 14 días).
   - Duración estándar de las citas de prueba (15 a 180 minutos).
2. **Guardado:** Haz clic en guardar cambios para aplicar las políticas comerciales en el sistema.

---

## 4. Descripción de las Prendas Cargadas en el Sistema

El catálogo inicial de GalaSoft Atelier incluye una selección curada de piezas de alta costura y sastrería de etiqueta. A continuación se detallan las 8 prendas predeterminadas disponibles en el sistema:

1. **Vestido de Gala Aura Esmeralda**
   - **Categoría:** Alta Costura
   - **Descripción:** Seda salvaje drapeada con micro-pedrería bordada a mano, cuello halter alto y abertura lateral estilizada.
   - **Composición:** 100% Seda Natural
   - **Tarifa diaria:** $180.000 COP | **Depósito:** $50.000 COP

2. **Vestido Colonne**
   - **Categoría:** Vestidos
   - **Descripción:** Silueta columna minimalista de corte asimétrico con caída fluida en crepé de seda marfil.
   - **Composición:** Crepé de seda marfil
   - **Tarifa diaria:** $180.000 COP | **Depósito:** $50.000 COP

3. **Smoking Savile**
   - **Categoría:** Trajes & Smokings
   - **Descripción:** Smoking clásico de corte sastre británico con solapa de pico en raso brillante y pantalón con galón lateral.
   - **Composición:** Lana virgen y solapa en raso
   - **Tarifa diaria:** $140.000 COP | **Depósito:** $40.000 COP

4. **Vestido Aurelia**
   - **Categoría:** Alta Costura
   - **Descripción:** Diseño etéreo en capas escalonadas de organza plisada tono champagne con escote en V profundo.
   - **Composición:** Organza plisada champagne
   - **Tarifa diaria:** $210.000 COP | **Depósito:** $60.000 COP

5. **Traje Milano**
   - **Categoría:** Trajes & Smokings
   - **Descripción:** Traje cruzado de doble botonadura en azul medianoche, confección italiana ligera de caída impecable.
   - **Composición:** Cachemira y seda medianoche
   - **Tarifa diaria:** $165.000 COP | **Depósito:** $45.000 COP

6. **Vestido Silk Column Champagne**
   - **Categoría:** Vestidos
   - **Descripción:** Vestido largo de gala en seda satinada tono champagne con escote drapeado.
   - **Composición:** Seda Natural
   - **Tarifa diaria:** $145.000 COP | **Depósito:** $40.000 COP

7. **Esmoquin Velvet Midnight**
   - **Categoría:** Trajes & Smokings
   - **Descripción:** Chaqueta de etiqueta en terciopelo italiano negro profundo con botones forrados.
   - **Composición:** Terciopelo Italiano
   - **Tarifa diaria:** $180.000 COP | **Depósito:** $50.000 COP

8. **Vestido Escote Bardot Noir**
   - **Categoría:** Vestidos
   - **Descripción:** Vestido negro de gala con hombros descubiertos y estructura interna tipo corsé.
   - **Composición:** Crepé Pesado
   - **Tarifa diaria:** $155.000 COP | **Depósito:** $45.000 COP
