<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TiendaController;

Route::get('/', [TiendaController::class, 'index'])->name('tienda.index');
Route::get('/cotizar', [TiendaController::class, 'vistaCotizar'])->name('tienda.cotizar');
Route::post('/cotizar', [TiendaController::class, 'guardarCotizacion'])->name('tienda.cotizar.guardar');

// Operaciones de Venta y Compra en BD
Route::post('/carrito/agregar', [TiendaController::class, 'agregarCarrito'])->name('carrito.agregar');
Route::post('/checkout', [TiendaController::class, 'checkout'])->name('tienda.checkout');
Route::post('/compras/insumo', [TiendaController::class, 'registrarCompraInsumo'])->name('tienda.compra.insumo');
Route::post('/productos/nuevo', [TiendaController::class, 'guardarProducto'])->name('tienda.producto.guardar');

// Reportes
Route::get('/reportes', [TiendaController::class, 'reportes'])->name('tienda.reportes');
Route::get('/reportes/exportar/{tipo}', [TiendaController::class, 'exportarCsv'])->name('tienda.exportar');