# SiSZapasG1 — Tienda de Zapatillas en Laravel

Sistema web de comercio electrónico para la venta de zapatillas urbanas y deportivas, desarrollado con **Laravel 13**, **Livewire 4**, **Flux UI** y **MySQL**. Integra una tienda pública orientada al cliente final y un panel administrativo completo para controlar inventario, tallas, descuentos, banners, contacto, pedidos y comprobantes de pago.

---

## Tecnologías principales

- **Backend:** PHP 8.3+, Laravel 13, Eloquent ORM, Laravel Fortify (autenticación, 2FA y Passkeys).
- **Panel Administrativo:** Livewire 4, Flux UI, Tailwind CSS 4 y Vite Plus.
- **Tienda Pública:** HTML semántico, hojas CSS modulares (`public/css/`) y JavaScript nativo (`public/js/`).
- **Comprobantes:** DomPDF (`dompdf/dompdf`) para boletas y facturas PDF A4, más impresión POS térmica (58 mm y 80 mm) y A4 para administradores.
- **Base de Datos:** MySQL 8.0+ (pruebas automatizadas aisladas con SQLite en memoria).
- **Calidad y Pruebas:** Pest PHP, Laravel Pint y Larastan (PHPStan).

---

## Funcionalidades destacadas

### Tienda Pública
- Portada dinámica con carrusel publicitario administrable, carrusel de marcas con logos y carrusel de categorías (*"Hechas para moverse"*).
- Catálogo con filtros instantáneos por búsqueda, marca, categoría, talla disponible y orden de precio.
- Control real de stock por talla (tallas agotadas en gris deshabilitadas y aviso **PRODUCTO NO DISPONIBLE** cuando no hay stock).
- Página de ofertas automática con porcentaje de descuento, precio tachado y ahorro.
- Carrito de compras con validación de stock, checkout con **Boleta (DNI)** o **Factura (RUC)**, cálculo de IGV (18%) incluido y descarga de comprobante PDF.
- Historial de compras (**Mis pedidos**) para clientes registrados y página de contacto con canales administrables.

### Panel Administrativo (`/dashboard`)
- Resumen de ventas cobradas, ventas del día, pedidos pendientes, pares en stock y alertas de bajo stock.
- Gestión de **Zapatillas** (fotos, tallas, stock y sección de ofertas/descuentos porcentuales).
- Gestión de **Categorías** (imagen, orden de aparición y estado), **Marcas** (logos), **Banners** (vigencia por fechas, orden y duración) e **Información de contacto**.
- Gestión de **Ventas** con cambio de estado, reposición automática de stock al cancelar e impresión de comprobantes (PDF A4, A4 imprimible y tickets POS de 58 mm / 80 mm).

---

## Requisitos

- **PHP** `>= 8.3` (con extensiones `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `gd`, `xml`, `dom`, `curl`, `zip`).
- **Composer** `>= 2.6`
- **Node.js** `>= 20` y **NPM** `>= 10`
- **MySQL** `>= 8.0` (o servidor local como Laragon / XAMPP / MySQL Server)

---

## Instalación desde cero

### 1. Instalar dependencias

```bash
composer install
npm install
```

*(En Windows PowerShell con política de scripts restringida puedes usar `npm.cmd install`.)*

### 2. Configurar el archivo `.env` y la clave de aplicación

```bash
copy .env.example .env
php artisan key:generate
```

*(En Linux/macOS usa `cp .env.example .env`.)*

### 3. Configurar MySQL y el administrador inicial en `.env`

Crea la base de datos en tu servidor MySQL:

```sql
CREATE DATABASE IF NOT EXISTS zapatillasApp
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

Edita `.env` con tus credenciales locales y define una contraseña segura para el usuario administrador inicial **antes de ejecutar los seeders**:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=zapatillasApp
DB_USERNAME=tu_usuario_mysql
DB_PASSWORD=tu_contrasena_local

ADMIN_SEED_EMAIL=admin@zapatillas.com
ADMIN_SEED_PASSWORD=tu_contrasena_admin_segura
```

> **Importante:** si `ADMIN_SEED_PASSWORD` se deja vacío, `DatabaseSeeder` omitirá la creación automática del administrador inicial para evitar contraseñas inseguras en el código fuente.

### 4. Ejecutar migraciones y seeders

```bash
php artisan migrate
php artisan db:seed
```

El seeder `TiendaSeeder` carga las 5 marcas con sus logos, las 4 categorías ordenadas, las 12 zapatillas iniciales con sus tallas, stock y fotografías, y los 2 banners principales.

### 5. Configurar almacenamiento e imágenes

```bash
php artisan storage:link
```

Este comando enlaza `public/storage` con `storage/app/public`, permitiendo visualizar tanto las imágenes iniciales copiadas por `TiendaSeeder` (desde `public/images/`) como las nuevas imágenes subidas desde el panel administrativo.

### 6. Compilar recursos del panel

```bash
npm run build
```

*(En Windows PowerShell puedes usar `npm.cmd run build`.)*

### 7. Ejecutar localmente

```bash
php artisan serve
```

- **Tienda pública:** `http://127.0.0.1:8000`
- **Inicio de sesión / Panel administrativo:** `http://127.0.0.1:8000/login`

---

## Pruebas y verificación de calidad

Las pruebas automatizadas usan SQLite en memoria (`phpunit.xml`) y no modifican tu base de datos MySQL:

```bash
php artisan test
php vendor/bin/pint --test
php vendor/bin/phpstan analyse
```

---

## Documentación del proyecto

Toda la documentación técnica, manuales de usuario, guías de instalación, diccionario de datos, diagrama ER, script SQL e inventario de dependencias se encuentra separada del código fuente en:

- `DOCUMENTACION/INDICE_DOCUMENTACION.pdf` — Índice maestro de toda la documentación.
- `DOCUMENTACION/01_DOCUMENTACION_TECNICA/` — Documentación técnica y arquitectura del sistema.
- `DOCUMENTACION/02_MANUAL_DE_USUARIO/` — Manual del Administrador y Manual del Cliente con capturas reales.
- `DOCUMENTACION/03_INSTALACION/` — Guía de instalación y configuración del entorno.
- `DOCUMENTACION/04_BASE_DE_DATOS/` — Diccionario de datos, Modelo Entidad-Relación y `Script_Base_de_Datos.sql`.
- `DOCUMENTACION/05_DEPENDENCIAS/` — Dependencias Composer, NPM e inventario de paquetes.
- `DOCUMENTACION/06_PROYECTO_COMPLETO/` — Documentación general y resumen ejecutivo.
- `GUIA_DEL_PROYECTO.md` — Referencia rápida de archivos y rutas para desarrollo local.
