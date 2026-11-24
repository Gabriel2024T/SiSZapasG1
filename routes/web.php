<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\StoreController;
use App\Livewire\BannerMain;
use App\Livewire\BrandMain;
use App\Livewire\CategoryMain;
use App\Livewire\ContactConfigMain;
use App\Livewire\OrderMain;
use App\Livewire\ProductMain;
use Illuminate\Support\Facades\Route;

// Tienda pública (HTML + CSS + JS tradicional con controladores Laravel)
Route::get('/', [StoreController::class, 'inicio'])->name('home');
Route::get('tienda', [StoreController::class, 'catalogo'])->name('tienda');
Route::get('tienda/marcas', [StoreController::class, 'marcas'])->name('tienda.marcas');
Route::get('tienda/{product}', [StoreController::class, 'producto'])->name('tienda.producto');
Route::get('ofertas', [StoreController::class, 'ofertas'])->name('ofertas');
Route::get('contacto', [StoreController::class, 'contacto'])->name('contacto');
Route::post('contacto', [StoreController::class, 'enviarContacto'])->name('contacto.enviar');

// Carrito y compras
Route::get('carrito', [CartController::class, 'index'])->name('carrito');
Route::post('carrito/agregar', [CartController::class, 'agregar'])->name('carrito.agregar');
Route::post('carrito/actualizar', [CartController::class, 'cambiar'])->name('carrito.actualizar');
Route::post('carrito/quitar', [CartController::class, 'quitar'])->name('carrito.quitar');
Route::post('carrito/vaciar', [CartController::class, 'vaciar'])->name('carrito.vaciar');
Route::post('carrito/confirmar', [CartController::class, 'confirmar'])->name('carrito.confirmar');

// Comprobantes del cliente (acceso verificado por propietario o administrador)
Route::get('comprobante/{order}', [ReceiptController::class, 'mostrar'])->name('comprobante.mostrar');
Route::get('comprobante/{order}/pdf', [ReceiptController::class, 'descargarPdf'])->name('comprobante.pdf');

// Cuenta del cliente (usuarios autenticados)
Route::middleware('auth')->group(function () {
    Route::get('mis-pedidos', [StoreController::class, 'misPedidos'])->name('mis-pedidos');
});

// Panel administrativo (acceso exclusivo para administradores con is_admin = true)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::get('categorias', CategoryMain::class)->name('categorias');
    Route::get('marcas', BrandMain::class)->name('marcas');
    Route::get('productos', ProductMain::class)->name('productos');
    Route::get('banners', BannerMain::class)->name('banners');
    Route::get('contacto-admin', ContactConfigMain::class)->name('contacto.admin');
    Route::get('ventas', OrderMain::class)->name('ventas');
    Route::get('comprobante/{order}/ticket', [ReceiptController::class, 'ticket'])->name('comprobante.ticket');
    Route::get('comprobante/{order}/a4', [ReceiptController::class, 'imprimirA4'])->name('comprobante.a4');
});

require __DIR__.'/settings.php';
