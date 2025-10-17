<?php

use App\Http\Controllers\Admin\CajaController;
use App\Http\Controllers\Admin\ItemInventarioController;
use App\Http\Controllers\Admin\PedidoController;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\Admin\RegistroController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PantallaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CocinaController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// 🏠 Página principal
Route::get('/', [HomeController::class, 'index'])->name('home');

// 🍸 Otras páginas públicas
Route::get('/tragos', [HomeController::class, 'tragos'])->name('tragos.index');
Route::get('/nosotros', [HomeController::class, 'nosotros'])->name('nosotros.index');
Route::get('/pantalla', [PantallaController::class, 'index'])->name('pantalla.index');

// 📊 Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// 👤 Perfil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ⚙️ Panel Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified'])->group(function () {

    // 👥 Usuarios
    Route::resource('usuarios', UserController::class)->names('usuarios');

    // 📦 Inventario
    Route::resource('inventario', ItemInventarioController::class);

    // ➕➖ Cantidad (mover dentro del grupo admin)
    Route::patch('inventario/{id}/increment', [ItemInventarioController::class, 'increment'])
        ->name('inventario.increment');
    Route::patch('inventario/{id}/decrement', [ItemInventarioController::class, 'decrement'])
        ->name('inventario.decrement');

    // 🍹 Productos
    Route::resource('productos', ProductoController::class);
    Route::patch('productos/{producto}/toggle-disponibilidad', [ProductoController::class, 'toggleDisponibilidad'])
        ->name('productos.toggleDisponibilidad');

    // 🧾 Pedidos
    Route::resource('pedidos', PedidoController::class);
    Route::patch('pedidos/{pedido}/listo', [PedidoController::class, 'marcarComoListo'])
        ->name('pedidos.listo');
    Route::patch('pedidos/{pedido}/entregado', [PedidoController::class, 'marcarComoEntregado'])
        ->name('pedidos.entregado');

    // 👨‍🍳 Cocina
    Route::get('cocina', [CocinaController::class, 'index'])->name('cocina.index');

    // 💰 Caja
    Route::post('caja', [CajaController::class, 'store'])->name('caja.store');
    Route::patch('caja/{caja}', [CajaController::class, 'update'])->name('caja.update');

    // 📜 Registros
    Route::get('registros', [RegistroController::class, 'index'])->name('registros.index');
    Route::get('registros/{caja}', [RegistroController::class, 'show'])->name('registros.show');
});

require __DIR__ . '/auth.php';
