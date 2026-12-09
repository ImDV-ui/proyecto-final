# Forge3D — Plataforma E-Commerce de Fabricación Aditiva e Impresión 3D

> **Proyecto Final de Aplicaciones Web (`finalproject`)**  
> Plataforma de comercio electrónico para fabricación aditiva con catálogo de piezas en stock y servicio de impresión 3D a medida con presupuestación web y checkout integrado.

---

## 🌟 Características Principales

### 1. Gestión Integral de Usuarios & Cumplimiento RGPD
* **Autenticación completa:** Registro con validación, inicio de sesión, logout y recuperación/restablecimiento de contraseña.
* **Consentimiento RGPD explícito:** Casilla obligatoria con enlace a la Política de Privacidad tanto en el registro como en el checkout.
* **Gestión de perfil y dirección:** Actualización de datos de contacto y entrega habitual desde `/perfil`.
* **Derecho al Olvido (RGPD):** Borrado definitivo e irreversible de la cuenta de usuario con confirmación de contraseña en la sección de peligro del perfil.

### 2. Catálogo de Productos y Fichas Técnicas 3D
* **Filtros avanzados:** Filtrado por categoría temática (Gaming & Setup, Decoración & Arte, Repuestos Técnicos, Organizadores de Oficina, Miniaturas 8K), por material (PLA, PETG, Resina, TPU, ABS) y ordenación por precio o novedad.
* **Ficha de producto con parámetros de impresión:** Galería de imágenes, selector interactivo de color, indicador de stock en tiempo real y tabla con especificaciones mecánicas: dimensiones exactas, peso en gramos, altura de capa (mm) y porcentaje de relleno / infill (%).

### 3. Cesta Dinámica y Checkout con Pago Simulado
* **Cesta interactiva:** Ajuste dinámico de unidades, comprobación de existencias y barra de progreso de envío gratis (a partir de 50 €).
* **Checkout seguro sin dependencia de host externo:** Formulario de envío y selección de método de pago:
  * **Tarjeta de Crédito / Débito:** Interfaz de tarjeta con botón de autocompletado demo de 1-clic (`⚡ Rellenar Tarjeta Demo`).
  * **Bizum Simulado:** Autorización instantánea mediante número de teléfono.
  * **Contra Reembolso:** Pago en efectivo en la entrega (+2 €).
* **Gestión de stock:** Deducción automática del inventario de cada producto en la base de datos tras confirmar el pedido.
* **Comprobante y factura imprimible:** Vista de confirmación con número de pedido (`ORD-2026-XXXX`), desglose económico, tracking GLS y botón para imprimir el recibo (`window.print()`).

### 4. Servicio de Encargos 3D a Medida (Archivos .STL / .OBJ)
* **Formulario técnico de solicitud:** Subida de modelos 3D (.STL, .OBJ, .STEP, .ZIP o imágenes de referencia de hasta 25MB), selección de material sugerido, color, dimensiones aproximadas, porcentaje de relleno (15%, 30%, 60%, 100%) y resolución de capa.
* **Flujo transparente en 5 estados:**
  $$\text{Solicitud Recibida} \longrightarrow \text{Presupuestado} \longrightarrow \text{Aceptado y Pagado} \longrightarrow \text{En Impresión 3D} \longrightarrow \text{Enviado}$$
* **Aviso de presupuesto en el perfil:** El cliente recibe una notificación visual en su perfil en cuanto el administrador asigna el precio en el panel de control.
* **Abono del encargo:** Pasarela de pago simulada para confirmar el presupuesto asignado y pasar la pieza automáticamente a la cola de fabricación.

### 5. Panel de Administración Web (Sin Terminal)
* Acceso exclusivo para administradores (`/admin` con middleware `admin`).
* **Dashboard con métricas clave (KPIs):** Ingresos simulados totales, pedidos de tienda, encargos pendientes de presupuestar, alerta de productos con stock crítico (≤ 5 uds) y usuarios registrados.
* **CRUD de Productos:** Creación, edición, subida de imágenes y borrado de productos de catálogo.
* **Gestor Rápido de Stock:** Ajustador directo de unidades sin tener que abrir la edición completa.
* **CRUD de Categorías:** Gestión de taxonomías e iconos representativos.
* **Gestión y Valoración de Encargos 3D:** Vista para descargar el archivo 3D del cliente, inspeccionar requisitos, asignar el precio en euros (€), redactar notas técnicas con recomendaciones y actualizar el estado.
* **Gestión de Pedidos de Tienda:** Control de estados de preparación y asignación de números de seguimiento (tracking).
* **Administración de Usuarios:** Listado de usuarios, asignación/revocación del rol de administrador y borrado.

---

## 🛠️ Tecnologías Utilizadas

* **Backend:** PHP 8.4 + Laravel 12.x / 13.x
* **Frontend:** Blade Templates + Tailwind CSS 4.0 + Google Fonts (Space Grotesk & Plus Jakarta Sans)
* **Bundler & Build Tool:** Vite 8.x
* **Base de Datos:** SQLite (con migraciones y seeder completo)
* **Testing:** Pest PHP 5.3 (10 pruebas funcionales, 36 aserciones)
* **Estándar de Código:** Laravel Pint (PSR-12)

---

## 🔑 Cuentas de Acceso de Demostración

La base de datos incluye dos cuentas listas para probar todos los flujos de la aplicación:

| Rol | Correo Electrónico | Contraseña | Capacidades |
| :--- | :--- | :--- | :--- |
| **Administrador** | `admin@forge3d.com` | `password123` | Acceso a `/admin`, valoración de encargos, CRUD de productos, categorías, pedidos y usuarios. |
| **Cliente** | `carlos@ejemplo.com` | `password123` | Realizar compras, consultar pedidos, solicitar encargos 3D y abonar presupuestos. |

*(La pantalla de inicio de sesión `/login` incluye botones de 1-clic para autocompletar estas credenciales).*

---

## 🚀 Puesta en Marcha en Local

### 1. Requisitos Previos
* PHP 8.3 o superior (se recomienda PHP 8.4 en Laravel Herd).
* Composer 2.x
* Node.js 18+ y npm

### 2. Instalación de Dependencias

```bash
# Dependencias de PHP
composer install

# Dependencias de Frontend
npm install
```

### 3. Configuración del Entorno y Base de Datos

```bash
# Crear base de datos y sembrar datos de prueba
php artisan migrate:fresh --seed

# Enlazar almacenamiento de archivos subidos
php artisan storage:link

# Compilar assets con Vite
npm run build
```

### 4. Ejecución del Servidor Local

Si utilizas **Laravel Herd**, el proyecto estará disponible directamente en:
`http://proyecto-final.test`

O bien puedes ejecutar el servidor integrado de desarrollo de Laravel:

```bash
php artisan serve
```
Y acceder a `http://localhost:8000`.

---

## 🧪 Ejecución de Pruebas Automatizadas (Pest)

El proyecto cuenta con un banco completo de pruebas funcionales para validar todas las rutas, carrito, checkout, registro con RGPD, creación de encargos y permisos de administrador:

```bash
php artisan test --compact
```

---

## 📁 Documentos del Proyecto

* **[DOCUMENTO_DISENO.md](file:///c:/Users/_DV_/Herd/proyecto-final/DOCUMENTO_DISENO.md):** Documento formal de diseño técnico con Concepto, Características, Ficha técnica, Vistas detalladas y Diagramas de flujo.
* **[PLAN_DE_NEGOCIO.md](file:///c:/Users/_DV_/Herd/proyecto-final/PLAN_DE_NEGOCIO.md):** Plan de negocio con Business Model Canvas, análisis de costes de filamento/resina, márgenes comerciales y escalabilidad de la Print Farm.
