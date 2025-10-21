<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto_RD;

class Producto_RD_Controller extends Controller
{
    public function index()
    {
        $productos = Producto_RD::all();
        return view('productos.index', compact('productos'));
    }

    public function show($id)
    {
        $producto = Producto_RD::findOrFail($id);
        return view('productos.show', compact('producto'));
    }
}
