# Guía del Proyecto — Tienda de Zapatillas (Laravel)

Esta guía te permite abrir el proyecto en **Visual Studio Code**, ubicar rápidamente cualquier pantalla, estilo, imagen o tabla, y editarlo con seguridad.

---

## 1. Estructura general del proyecto

```text
SiSZapasG1/
├── app/
│   ├── Http/
│   │   ├── Controllers/          # Lógica de páginas públicas, carrito y comprobantes
│   │   │   ├── StoreController.php
│   │   │   ├── CartController.php
│   │   │   └── ReceiptController.php
│   │   └── Middleware/
│   │       └── EnsureUserIsAdmin.php   # Protege las rutas del panel administrativo
│   ├── Livewire/                 # Módulos del panel administrativo
│   │   ├── DashboardStats.php
│   │   ├── ProductMain.php
│   │   ├── CategoryMain.php
│   │   ├── BrandMain.php
│   │   ├── BannerMain.php
│   │   ├── OrderMain.php
│   │   └── ContactConfigMain.php
│   ├── Models/                   # Modelos Eloquent (tablas de la BD)
│   └── Support/
│       └── StoreContactConfig.php      # Lee/guarda datos de contacto del panel
├── database/
│   └── migrations/               # Estructura de tablas MySQL / SQLite
├── public/
│   ├── css/                      # Estilos de la tienda separados por módulo
│   ├── js/                       # Scripts sencillos (carrusel, filtros, carrito)
│   └── images/                   # Imágenes estáticas de respaldo
├── resources/
│   ├── css/
│   │   ├── app.css               # Estilos base Tailwind/Flux del panel
│   │   └── panel.css             # Estilos propios del panel (previews, botones)
│   └── views/
│       ├── components/
│       │   └── store-layout.blade.php  # Plantilla base de la tienda pública
│       ├── partials/             # Cabecera, pie y tarjeta de producto reutilizable
│       ├── livewire/             # Vistas del panel administrativo y login
│       └── *.blade.php           # Páginas públicas de la tienda y comprobantes
├── routes/
│   ├── web.php                   # Mapa completo de URLs de la tienda y panel
│   └── settings.php              # Rutas de perfil y seguridad de cuenta
└── tests/Feature/                # Pruebas automatizadas (Pest)
```

---

## 2. Dónde se encuentra cada apartado

| Apartado | URL | Controlador / Livewire | Vista Blade | CSS principal | JS |
| --- | --- | --- | --- | --- | --- |
| **Inicio** | `/` | `app/Http/Controllers/StoreController.php` (`inicio`) | `resources/views/home.blade.php` | `public/css/inicio.css`, `marcas.css`, `categorias.css` | `public/js/store-home.js` |
| **Catálogo** | `/tienda` | `app/Http/Controllers/StoreController.php` (`catalogo`) | `resources/views/catalog.blade.php` | `public/css/catalogo.css` | `public/js/store-catalog.js` |
| **Detalle de zapatilla** | `/tienda/{product}` | `app/Http/Controllers/StoreController.php` (`producto`) | `resources/views/product-detail.blade.php` | `public/css/catalogo.css` | `public/js/store-product.js` |
| **Marcas** | `/tienda/marcas` | `app/Http/Controllers/StoreController.php` (`marcas`) | `resources/views/brands.blade.php` | `public/css/marcas.css` | `public/js/store-home.js` |
| **Categorías (en Inicio)** | `/#categorias` | `app/Http/Controllers/StoreController.php` (`inicio`) | `resources/views/home.blade.php` | `public/css/categorias.css` | `public/js/store-home.js` |
| **Ofertas** | `/ofertas` | `app/Http/Controllers/StoreController.php` (`ofertas`) | `resources/views/offers.blade.php` | `public/css/ofertas.css` | `public/js/store-home.js` |
| **Contacto** | `/contacto` | `app/Http/Controllers/StoreController.php` (`contacto`, `enviarContacto`) | `resources/views/contact.blade.php` | `public/css/contacto.css` | `public/js/store-home.js` |
| **Carrito y compra** | `/carrito` | `app/Http/Controllers/CartController.php` | `resources/views/cart.blade.php` | `public/css/carrito.css` | `public/js/store-cart.js` |
| **Mis pedidos (cliente)** | `/mis-pedidos` | `app/Http/Controllers/StoreController.php` (`misPedidos`) | `resources/views/orders.blade.php` | `public/css/carrito.css` | `public/js/store-home.js` |
| **Comprobante cliente + PDF** | `/comprobante/{order}` y `/pdf` | `app/Http/Controllers/ReceiptController.php` | `resources/views/receipt.blade.php`, `receipt-pdf.blade.php` | `public/css/carrito.css` | `public/js/store-home.js` |
| **Impresión POS / A4 (admin)** | `/comprobante/{order}/ticket` y `/a4` | `app/Http/Controllers/ReceiptController.php` | `resources/views/receipt-ticket.blade.php`, `receipt-a4.blade.php` | `public/css/ticket-pos.css`, `ticket-80mm.css`, `ticket-58mm.css` | `public/js/ticket-pos.js` |
| **Login / Registro** | `/login`, `/register` | Fortify (`config/fortify.php`) | `resources/views/livewire/auth/login.blade.php` | `public/css/store-auth.css` | `public/js/store-auth.js` |

### Elementos compartidos de la tienda pública

- **Plantilla base HTML:** `resources/views/components/store-layout.blade.php`
- **Cabecera y menú superior:** `resources/views/partials/store-header.blade.php`
- **Pie de página:** `resources/views/partials/store-footer.blade.php`
- **Tarjeta de producto reutilizable:** `resources/views/partials/product-card.blade.php`

### Módulos del Panel Administrativo (requieren `is_admin = true`)

| Módulo | URL | Componente Livewire | Vista Blade |
| --- | --- | --- | --- |
| **Panel (resumen)** | `/dashboard` | `app/Livewire/DashboardStats.php` | `resources/views/livewire/dashboard-stats.blade.php` |
| **Zapatillas y descuentos** | `/productos` | `app/Livewire/ProductMain.php` | `resources/views/livewire/product-main.blade.php` |
| **Categorías (imagen y orden)** | `/categorias` | `app/Livewire/CategoryMain.php` | `resources/views/livewire/category-main.blade.php` |
| **Marcas (y logos)** | `/marcas` | `app/Livewire/BrandMain.php` | `resources/views/livewire/brand-main.blade.php` |
| **Banners (carrusel inicio)** | `/banners` | `app/Livewire/BannerMain.php` | `resources/views/livewire/banner-main.blade.php` |
| **Contacto de la tienda** | `/contacto-admin` | `app/Livewire/ContactConfigMain.php` | `resources/views/livewire/contact-config-main.blade.php` |
| **Ventas y comprobantes** | `/ventas` | `app/Livewire/OrderMain.php` | `resources/views/livewire/order-main.blade.php` |
| **Menú lateral del panel** | — | — | `resources/views/layouts/app/sidebar.blade.php` |

---

## 3. Dónde modificar los estilos CSS

Todos los estilos de la tienda pública están en `public/css/` divididos por sección (no necesitas compilar nada para editar `public/css/*.css`, solo guarda y recarga el navegador):

- `public/css/base.css` → Colores principales (`:root`), tipografía, barra superior, header, botones, tarjetas `.product-card`, carrusel compartido y footer.
- `public/css/inicio.css` → Banner principal, secciones de destacados/novedades, banner promocional y franja de beneficios.
- `public/css/categorias.css` → Tarjetas y carrusel de **"Hechas para moverse"**.
- `public/css/marcas.css` → Tarjetas de marcas en Inicio y en `/tienda/marcas`.
- `public/css/catalogo.css` → Filtros de `/tienda` y vista de detalle `/tienda/{id}` (selector de tallas, stock y botón agotado).
- `public/css/ofertas.css` → Caja destacada de descuentos y etiquetas de ahorro en `/ofertas`.
- `public/css/contacto.css` → Formulario, tarjetas de atención y preguntas frecuentes en `/contacto`.
- `public/css/carrito.css` → Carrito, checkout Boleta/Factura, Mis pedidos y comprobante web.
- `public/css/store-auth.css` → Pantalla de inicio de sesión.
- `public/css/ticket-pos.css`, `ticket-80mm.css`, `ticket-58mm.css` → Impresión térmica de tickets POS.
- `resources/css/panel.css` → Estilos personalizados del panel administrativo (importado en `resources/css/app.css`; tras editarlo ejecuta `npm run build`).

### Ejemplo rápido: cambiar el color acento lima de la tienda

Abre `public/css/base.css` y edita las variables al inicio del archivo:

```css
:root {
    --negro: #141414;
    --lima: #c8f135; /* Cambia este color para actualizar botones y etiquetas */
}
```

---

## 4. Cómo cambiar imágenes y contenido sin tocar código

La mayoría del contenido se edita directamente desde el **Panel Administrativo** (`/dashboard`):

| Qué quieres cambiar | Dónde hacerlo en el panel | Carpeta donde se guarda el archivo |
| --- | --- | --- |
| **Banners del inicio** | Menú **Banners** (`/banners`) | `storage/app/public/banners/` |
| **Fotos y ofertas de zapatillas** | Menú **Zapatillas** (`/productos`) | `storage/app/public/zapatillas/` |
| **Imágenes y orden de categorías** | Menú **Categorías** (`/categorias`) | `storage/app/public/categorias/` |
| **Logos de marcas** | Menú **Marcas** (`/marcas`) | `storage/app/public/marcas/` |
| **WhatsApp, correo, horario y dirección** | Menú **Contacto** (`/contacto-admin`) | `storage/app/tienda_contacto.json` |

> **Nota sobre imágenes estáticas de respaldo:** Si una categoría aún no tiene imagen subida ni productos con foto, se usa `public/images/hero-zapatillas.jpg`. El banner secundario del inicio usa `public/images/banner-calle.jpg`.

---

## 5. Tablas de la base de datos por módulo

| Módulo | Tabla(s) | Modelo(s) | Columnas clave |
| --- | --- | --- | --- |
| **Usuarios y permisos** | `users` | `App\Models\User` | `name`, `email`, `password`, `is_admin` |
| **Categorías** | `categories` | `App\Models\Category` | `nombre`, `descripcion`, `imagen`, `orden`, `activo` |
| **Marcas** | `brands` | `App\Models\Brand` | `nombre`, `logo`, `activo` |
| **Productos y ofertas** | `products` | `App\Models\Product` | `sku`, `nombre`, `brand_id`, `category_id`, `precio`, `precio_anterior`, `imagen`, `destacado`, `activo` |
| **Stock por talla** | `product_sizes` | `App\Models\ProductSize` | `product_id`, `talla`, `stock` |
| **Banners publicitarios** | `banners` | `App\Models\Banner` | `titulo`, `subtitulo`, `texto_boton`, `imagen`, `destino_tipo`, `destino_valor`, `orden`, `duracion_segundos`, `activo`, `fecha_inicio`, `fecha_fin` |
| **Pedidos y comprobantes** | `orders`, `order_items` | `App\Models\Order`, `App\Models\OrderItem` | `codigo`, `tipo_comprobante`, `numero_comprobante`, `documento_tipo`, `documento_numero`, `total`, `estado`, `checkout_token` |

Relaciones principales:
- `Brand` → tiene muchos `Product` (`hasMany`).
- `Category` → tiene muchos `Product` (`hasMany`).
- `Product` → pertenece a `Brand` y `Category`; tiene muchos `ProductSize` (`hasMany`).
- `Order` → pertenece a `User` (opcional para compras invitadas) y tiene muchos `OrderItem` (`hasMany`).

---

## 6. Cómo agregar una nueva página o funcionalidad (ejemplo sencillo)

### Ejemplo 1: agregar una página pública nueva (ej. `/nosotros`)

1. **Agrega la ruta** en `routes/web.php`:
   ```php
   Route::get('nosotros', [StoreController::class, 'nosotros'])->name('nosotros');
   ```
2. **Agrega un método corto** en `app/Http/Controllers/StoreController.php`:
   ```php
   public function nosotros(): View
   {
       return view('nosotros', self::datosNavegacion('nosotros'));
   }
   ```
3. **Crea la vista** `resources/views/nosotros.blade.php` usando el layout compartido:
   ```blade
   <x-store-layout title="Nosotros — Zapatillas" :nav="$nav">
       <section class="page-hero">
           <div class="container">
               <h1 class="page-title">Sobre nuestra tienda</h1>
           </div>
       </section>
   </x-store-layout>
   ```
4. *(Opcional)* Si necesita estilos propios, crea `public/css/nosotros.css` y pásalo en `:styles="['nosotros.css']"`.

### Ejemplo 2: agregar un nuevo apartado al panel administrativo

1. Crea el componente Livewire en `app/Livewire/MiModuloMain.php` y su vista en `resources/views/livewire/mi-modulo-main.blade.php`.
2. Registra la ruta dentro del grupo `Route::middleware(['auth', 'admin'])` en `routes/web.php`.
3. Agrega el enlace en `resources/views/layouts/app/sidebar.blade.php`.

---

## 7. Comandos útiles de desarrollo y pruebas

Ejecutar todas las pruebas automatizadas (usa SQLite en memoria, **no modifica tu MySQL**):

```bash
php artisan test
```

Ejecutar solo una prueba específica:

```bash
php artisan test tests/Feature/CategoryManagementTest.php
```

Compilar estilos del panel administrativo tras editar `resources/css/panel.css` o `resources/css/app.css`:

```bash
npm run build
```

Aplicar migraciones nuevas en la base de datos:

```bash
php artisan migrate
```
