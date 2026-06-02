<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\KdsController;
use App\Http\Controllers\CajaController;
use App\Http\Controllers\CreditoController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ManualController;
use Illuminate\Support\Facades\Auth;

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Redirect root based on user level
    Route::get('/', function () {
        $user = Auth::user();
        if ($user->isAdmin() || $user->isCajero()) {
            return redirect('/dashboard');
        } elseif ($user->isMesero()) {
            return redirect('/pos');
        } elseif ($user->isCocinero()) {
            return redirect('/kds');
        }
        return redirect('/pos');
    });

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // POS (Toma Pedidos)
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::get('/pos/salon/{id}', [PosController::class, 'salonMesas'])->name('pos.salon');
    Route::get('/pos/mesa/{id}', [PosController::class, 'mesaPedido'])->name('pos.pedido');
    Route::post('/pos/pedido/guardar', [PosController::class, 'savePedido'])->name('pos.guardar');
    Route::post('/pos/pedido/adicionar', [PosController::class, 'addItems'])->name('pos.adicionar');
    Route::post('/pos/pedido/cancelar', [PosController::class, 'cancelPedido'])->name('pos.cancelar');

    // KDS (Monitor de cocina y barra)
    Route::get('/kds', [KdsController::class, 'index'])->name('kds.index');
    Route::post('/kds/pedido-item/{id}/preparar', [KdsController::class, 'startPreparation'])->name('kds.preparar');
    Route::post('/kds/pedido-item/{id}/listo', [KdsController::class, 'finishPreparation'])->name('kds.listo');
    Route::post('/kds/turno/cerrar', [KdsController::class, 'closeShift'])->name('kds.cierre');

    // Facturación y Caja
    Route::get('/caja', [CajaController::class, 'index'])->name('caja.index');
    Route::get('/caja/pedido/{id}', [CajaController::class, 'viewPedido'])->name('caja.pedido');
    Route::post('/caja/pedido/{id}/facturar', [CajaController::class, 'invoicePedido'])->name('caja.facturar');
    Route::post('/caja/cierre', [CajaController::class, 'closeCash'])->name('caja.cierre');

    // Cuentas por Cobrar (Créditos)
    Route::get('/credito', [CreditoController::class, 'index'])->name('credito.index');
    Route::post('/credito/{id}/abonar', [CreditoController::class, 'addPayment'])->name('credito.abonar');

    // Inventario y Mise en place
    Route::get('/inventario', [InventoryController::class, 'index'])->name('inventario.index');
    Route::get('/inventario/compras', [InventoryController::class, 'compras'])->name('inventario.compras');
    Route::post('/inventario/compras/registrar', [InventoryController::class, 'storeCompra'])->name('inventario.compras.store');
    Route::post('/inventario/procesar', [InventoryController::class, 'processMiseEnPlace'])->name('inventario.procesar');

    // Reportes y bitácora
    Route::get('/reportes', [ReportController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/mermas', [ReportController::class, 'mermas'])->name('reportes.mermas');
    Route::get('/bitacora', [ReportController::class, 'bitacora'])->name('reportes.bitacora');

    // Manuales de ayuda
    Route::get('/manuales', [ManualController::class, 'index'])->name('manuales.index');
});
