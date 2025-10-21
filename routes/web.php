<?php

use App\Http\Controllers\Producto_RD_Controller;

Route::get('/productos', [Producto_RD_Controller::class, 'index'])->name('productos.index');
Route::get('/productos/{id}', [Producto_RD_Controller::class, 'show'])->name('productos.show');

