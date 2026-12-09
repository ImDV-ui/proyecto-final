# Web App Design Document
## Tienda Online de Impresión 3D y Diseños Personalizados (Forge3D)

---

### Concepto
El proyecto consiste en el desarrollo de una plataforma web de comercio electrónico (E-Commerce) lista para producción, especializada en el sector de la fabricación aditiva e impresión 3D. La tienda combina dos líneas de negocio principales dentro de una misma experiencia de usuario: por un lado, la venta directa con precio cerrado y control de stock de artículos estándar organizados por categorías (gaming, piezas técnicas, decoración, organizadores y miniaturas de resina); y por otro lado, un servicio avanzado de ingeniería e impresión bajo demanda donde los usuarios registrados pueden subir sus propios modelos 3D (.STL, .OBJ, .STEP) o describir ideas técnicas desde cero para recibir una valoración de viabilidad y un presupuesto personalizado gestionado desde el panel de control.

---

### Características
La plataforma ofrece una experiencia omnicanal completa que une dos líneas de negocio complementarias dentro del mismo ecosistema digital:

La primera línea es la **venta de catálogo estándar**: piezas, figuras, accesorios, soportes de auriculares/mandos, piezas mecánicas y artículos decorativos o funcionales ya diseñados y testeados por nuestros ingenieros, con control de stock en tiempo real, selector visual de colores y filamentos, especificaciones de capa e infill y cálculo de envíos en tiempo real (con umbral de envío gratuito a partir de 50 €).

La segunda línea es el **servicio de impresión y diseño a medida**: los usuarios registrados acceden a un formulario técnico especializado donde pueden adjuntar archivos 3D o bocetos, seleccionar el material deseado (PLA, PETG, Resina 8K, TPU 95A, ABS), especificar el porcentaje de relleno (infill) y la altura de capa. Un encargo personalizado requiere valoración técnica previa, por lo que pasa por estados transparentes y trazables: **Solicitud recibida &rarr; En revisión / Presupuestado &rarr; Aceptado y pagado &rarr; En impresión 3D &rarr; Enviado por agencia**. Una vez que el administrador evalúa la viabilidad y asigna el precio desde el panel web, el cliente recibe un aviso destacado en su perfil y puede abonar el encargo mediante el sistema de pago simulado.

**Características que hacen destacar la aplicación:**
* **Catálogo categorizado y filtrado dinámico:** Búsqueda en tiempo real, filtros por categoría temática, filtro por material técnico (PLA, PETG, Resina, TPU) y ordenación por precio o novedad.
* **Ficha de producto detallada:** Galería de imágenes con selector de miniaturas, tabla de especificaciones técnicas (material, dimensiones exactas, peso en gramos, porcentaje de relleno e infill y altura de capa), selector interactivo de color y badge de disponibilidad de stock en tiempo real.
* **Carrito y checkout integrado:** Cesta con ajuste de unidades, barra de progreso para envío gratis, formulario de facturación/envío y pasarela de pago simulada (Tarjeta de crédito con botón de autocompletado demo de 1-clic, Bizum simulado y Contra Reembolso), sin depender de plataformas de host externas ni pasarelas que requieran credenciales de pago reales.
* **Encargos 3D a medida con archivo adjunto:** Formulario técnico con subida de archivos .STL / .OBJ / .STEP / imágenes de referencia, selección de material, tolerancias, infill y destino de entrega.
* **Seguimiento con Stepper visual interactivo:** Barra de progreso de 5 estados tanto en el detalle del encargo como en el perfil del usuario, con avisos inmediatos cuando el presupuesto está listo para pago.
* **Panel de administración web sin terminal:** Dashboard con KPIs de ingresos simulados, pedidos y avisos de stock bajo; CRUD completo de productos con imágenes; gestión de categorías; panel de valoración técnica y asignación de presupuestos; gestión de estados de pedidos de catálogo y administración de usuarios y roles.
* **Cumplimiento riguroso del RGPD:** Casilla de consentimiento obligatorio en registro y checkout, página de Política de Privacidad, Términos del Servicio con tolerancias mecánicas (±0.12 mm) y mecanismo directo de ejercicio del Derecho al Olvido (borrado permanente de cuenta de usuario con confirmación de contraseña).

---

### Ficha Técnica
A continuación se detalla la tabla de tecnologías, plugins y frameworks utilizados en el proyecto y su justificación técnica:

| Tecnología / Framework | Versión | Uso y Razón de Elección |
| :--- | :--- | :--- |
| **Laravel (PHP)** | 12.x / 13.x (PHP 8.4) | Framework principal del backend: proporciona arquitectura MVC limpia, motor de plantillas Blade, sistema de autenticación seguro, Eloquent ORM para modelado de datos, validación robusta y routing eficiente. |
| **Tailwind CSS** | 4.0.x | Framework de utilidades CSS para diseño responsive, paleta de colores slate/cyan moderna, estados hover/focus interactivos, componentes glassmorphism y micro-animaciones. |
| **Vite & Laravel Vite Plugin** | 8.x / 3.x | Bundler y empaquetador ultrarrápido para compilación de estilos, fuentes y assets con Hot Module Replacement (HMR). |
| **SQLite / Eloquent ORM** | Nativo PHP 8.4 | Base de datos relacional integrada en el entorno local (Herd), libre de dependencias de servidores externos de base de datos, ideal para portabilidad y evaluación directa del proyecto. |
| **Pasarela de Pago Simulada** | Nativa Laravel | Sistema de simulación de pago seguro (Tarjeta bancaria interactiva, Bizum simulado y Contra Reembolso) que valida transacciones, descuenta stock y genera número de factura sin requerir APIs externas de host de pago que puedan fallar por falta de credenciales. |
| **Pest PHP / PHPUnit** | 5.3 / 11.x | Framework de pruebas automatizadas BDD/TDD para verificar la cobertura completa de rutas, catálogo, carrito, checkout, perfil de usuario, encargos a medida y panel de administración. |
| **Laravel Pint** | 1.27.x | Formateador de código PHP para garantizar el estándar de estilo PSR-12 y calidad limpia del código. |
| **Git & GitHub** | — | Sistema de control de versiones distribuido para entrega del repositorio «finalproject». |

---

### Vistas y Comportamiento de la Plataforma

#### 1. Inicio (`/`)
* **Contenido:** Hero con propuesta de valor, badges de tolerancia técnica y materiales, tarjetas explicativas de las dos líneas de negocio, cuadrícula de categorías con iconos, escaparate de piezas destacadas con stock y stepper explicativo de los 5 pasos del encargo personalizado.
* **Comportamiento:** Permite acceso directo al catálogo o al formulario de encargo a medida.

#### 2. Catálogo General (`/catalogo`)
* **Contenido:** Barra de búsqueda en tiempo real, menú lateral de filtros (categorías con contador de piezas, selector de material de impresión PLA/PETG/Resina/TPU, selector de ordenación por precio o fecha) y grid de productos con badges de stock y material.
* **Comportamiento:** Filtra los productos sin recargar la sesión y permite añadir directamente unidades a la cesta.

#### 3. Ficha Técnica de Producto (`/producto/{slug}`)
* **Contenido:** Galería de imágenes con selector de miniaturas, precio con IVA, selector interactivo de color (cambia en tiempo real el filamento seleccionado), selector de cantidad limitada por stock real, tabla con especificaciones de capa, infill, dimensiones y peso en gramos, y piezas relacionadas.
* **Comportamiento:** Añade la combinación de producto y color elegida al carrito y muestra alerta informativa.

#### 4. Cesta de la Compra (`/carrito`)
* **Contenido:** Lista de productos añadidos con selector de cantidad (+ / -), eliminación de líneas, barra de progreso interactiva para envío gratis (umbral de 50 €), desglose de subtotal, envío e IVA.
* **Comportamiento:** Actualiza importes dinámicamente y enlaza al checkout.

#### 5. Checkout y Pasarela Simulada (`/checkout`)
* **Contenido:** Formulario de datos de envío y contacto (autocompletados si el usuario ha iniciado sesión), selector de método de pago (Tarjeta con botón demo 1-clic, Bizum, Contra Reembolso), desglose final y casilla de aceptación de políticas RGPD.
* **Comportamiento:** Valida existencias en stock, descuenta las unidades compradas, genera un número de pedido único (`ORD-2026-XXXX`), vacía el carrito y redirige a la confirmación.

#### 6. Confirmación de Pedido (`/pedido/{orderNumber}`)
* **Contenido:** Comprobante visual con número de pedido, número de seguimiento de mensajería (GLS), estado actual, desglose de productos y botón para imprimir la factura/recibo.

#### 7. Solicitud de Encargo 3D a Medida (`/encargo-a-medida`)
* **Contenido:** Formulario técnico exclusivo para usuarios registrados: nombre del proyecto, descripción de uso, selector de material (PLA, PETG, Resina, TPU, ABS), color, dimensiones aproximadas, infill (15%, 30%, 60%, 100%), altura de capa, subida de archivo .STL/.OBJ/.STEP y datos de entrega.
* **Comportamiento:** Genera un código de referencia único (`ENC-2026-XXXX`) con estado inicial "Solicitud recibida" y lo asigna al perfil del usuario.

#### 8. Seguimiento de Encargo Personalizado (`/encargo/{referenceCode}`)
* **Contenido:** Stepper visual interactivo con los 5 estados, desglose de especificaciones, archivo adjunto descargable y notas técnicas del administrador.
* **Comportamiento:** Si el encargo ha sido presupuestado por el administrador, muestra un banner destacado con el precio calculado y el botón "Abonar Encargo".

#### 9. Pago de Encargo Presupuestado (`/encargo/{referenceCode}/pagar`)
* **Contenido:** Desglose del presupuesto asignado (precio de fabricación + gastos logísticos) y selector de pasarela simulada.
* **Comportamiento:** Al confirmar, actualiza el estado a "Aceptado y Pagado", registra la fecha de pago y avanza el stepper para que comience la impresión en el taller.

#### 10. Perfil de Usuario (`/perfil`)
* **Contenido:** 
  * Banner de aviso inmediato si hay encargos presupuestados pendientes de abono.
  * Listado de encargos 3D con accesos directos al tracking y botones de abono.
  * Historial de pedidos de catálogo estándar.
  * Formulario de edición de datos personales y dirección habitual.
  * Formulario de actualización de contraseña.
  * Sección de "Derecho al Olvido": borrado definitivo de cuenta con validación de clave de seguridad.

#### 11. Panel de Administración Web (`/admin`)
* **Contenido:**
  * **Dashboard:** Tarjetas KPI de facturación total, pedidos de tienda, encargos pendientes de presupuestar y alerta de stock bajo (≤ 5 uds) con ajustador rápido de stock.
  * **Productos (`/admin/productos`):** Tabla con CRUD completo, creación y edición con subida de imagen, y ajuste directo de unidades de stock.
  * **Categorías (`/admin/categorias`):** Gestión y creación de categorías temáticas.
  * **Encargos 3D (`/admin/encargos`):** Lista con filtro por estado; vista de detalle para descargar el archivo 3D del cliente, fijar el precio de fabricación en euros, añadir notas técnicas y avanzar el estado del encargo.
  * **Pedidos (`/admin/pedidos`):** Lista y edición de estados de pedidos de catálogo con asignación de tracking.
  * **Usuarios (`/admin/usuarios`):** Lista de clientes registrados, asignación de privilegios de administrador y eliminación de usuarios.

---

### Flujos de Navegación entre Páginas

```mermaid
flowchart TD
    subgraph Flujo_Compra_Catalogo["1. Flujo Compra Catálogo Estándar"]
        A[Inicio] --> B[Catálogo con Filtros]
        B --> C[Ficha de Producto con Specs]
        C --> D[Cesta de la Compra]
        D --> E[Checkout con Pago Simulado]
        E --> F[Confirmación de Pedido y Factura]
    end

    subgraph Flujo_Encargo_Personalizado["2. Flujo Encargo a Medida"]
        G[Solicitud de Encargo 3D] --> H[Estado: Solicitud Recibida]
        H --> I[Admin valora y fija precio]
        I --> J[Estado: Presupuestado]
        J --> K[Aviso en Perfil del Usuario]
        K --> L[Pasarela de Pago del Encargo]
        L --> M[Estado: Aceptado y Pagado]
        M --> N[Estado: En Impresión 3D]
        N --> O[Estado: Enviado con Tracking]
    end

    subgraph Flujo_Administracion["3. Flujo Panel de Administración"]
        P[Login como Admin] --> Q[Dashboard KPIs]
        Q --> R[CRUD Productos & Stock Rápido]
        Q --> S[Valoración de Encargos 3D]
        Q --> T[Gestión de Pedidos & Tracking]
        Q --> U[Gestión de Categorías y Usuarios]
    end
```
