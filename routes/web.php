<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomOrderController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// --- TIENDA Y CATÁLOGO PÚBLICO ---
Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/catalogo', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/producto/{slug}', [CatalogController::class, 'show'])->name('catalog.show');

// --- CARRITO DE LA COMPRA ---
Route::prefix('carrito')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/agregar', [CartController::class, 'add'])->name('add');
    Route::post('/actualizar', [CartController::class, 'update'])->name('update');
    Route::post('/eliminar', [CartController::class, 'remove'])->name('remove');
    Route::post('/vaciar', [CartController::class, 'clear'])->name('clear');
});

// --- CHECKOUT Y CONFIRMACIÓN DE PEDIDO ---
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/procesar', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/pedido/{orderNumber}', [CheckoutController::class, 'show'])->name('order.show');

// --- ENCARGOS A MEDIDA (3D CUSTOM PRINTS) ---
Route::get('/encargo-a-medida', [CustomOrderController::class, 'create'])->name('custom_order.create');
Route::post('/encargo-a-medida', [CustomOrderController::class, 'store'])->name('custom_order.store');
Route::get('/encargo/{referenceCode}', [CustomOrderController::class, 'show'])->name('custom_order.show');
Route::get('/encargo/{referenceCode}/pagar', [CustomOrderController::class, 'showPayment'])->name('custom_order.pay.form');
Route::post('/encargo/{referenceCode}/pagar', [CustomOrderController::class, 'processPayment'])->name('custom_order.pay.process');

// --- PÁGINAS LEGALES Y RGPD ---
Route::get('/politica-privacidad', [LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('/terminos-servicio', [LegalController::class, 'terms'])->name('legal.terms');
Route::get('/aviso-legal', [LegalController::class, 'notice'])->name('legal.notice');

// --- AUTENTICACIÓN ---
Route::middleware('guest')->group(function () {
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/recuperar-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/recuperar-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/restablecer-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/restablecer-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// --- PERFIL DE USUARIO Y GESTIÓN DE CUENTA ---
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/perfil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/perfil/datos', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/perfil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/perfil/eliminar', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- PANEL DE ADMINISTRACIÓN ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Gestión de Productos
    Route::prefix('productos')->name('products.')->group(function () {
        Route::get('/', [AdminController::class, 'products'])->name('index');
        Route::get('/crear', [AdminController::class, 'createProduct'])->name('create');
        Route::post('/', [AdminController::class, 'storeProduct'])->name('store');
        Route::get('/{id}/editar', [AdminController::class, 'editProduct'])->name('edit');
        Route::put('/{id}', [AdminController::class, 'updateProduct'])->name('update');
        Route::delete('/{id}', [AdminController::class, 'deleteProduct'])->name('destroy');
        Route::post('/{id}/stock', [AdminController::class, 'updateStock'])->name('stock');
    });

    // Gestión de Categorías
    Route::prefix('categorias')->name('categories.')->group(function () {
        Route::get('/', [AdminController::class, 'categories'])->name('index');
        Route::post('/', [AdminController::class, 'storeCategory'])->name('store');
        Route::put('/{id}', [AdminController::class, 'updateCategory'])->name('update');
        Route::delete('/{id}', [AdminController::class, 'deleteCategory'])->name('destroy');
    });

    // Gestión de Encargos a Medida
    Route::prefix('encargos')->name('custom_orders.')->group(function () {
        Route::get('/', [AdminController::class, 'customOrders'])->name('index');
        Route::get('/{id}', [AdminController::class, 'showCustomOrder'])->name('show');
        Route::put('/{id}', [AdminController::class, 'updateCustomOrder'])->name('update');
    });

    // Gestión de Pedidos de Tienda
    Route::prefix('pedidos')->name('orders.')->group(function () {
        Route::get('/', [AdminController::class, 'orders'])->name('index');
        Route::get('/{id}', [AdminController::class, 'showOrder'])->name('show');
        Route::put('/{id}', [AdminController::class, 'updateOrderStatus'])->name('update');
    });

    // Gestión de Usuarios
    Route::prefix('usuarios')->name('users.')->group(function () {
        Route::get('/', [AdminController::class, 'users'])->name('index');
        Route::post('/{id}/admin', [AdminController::class, 'toggleAdmin'])->name('toggle_admin');
        Route::delete('/{id}', [AdminController::class, 'deleteUser'])->name('destroy');
    });
});
