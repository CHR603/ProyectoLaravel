<?php

namespace App\Http\Controllers;

use App\Models\Product;

use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\StoreProductRequest;

class ProductController extends Controller
{
    // Listar todos los productos
    public function index(): View
    {
        $products = Product::all();

        return view('products.index', compact('products'));
    }

    // Mostrar formulario para crear un producto
    public function create(): View
    {
        return view('products.create');
    }

    // Guardar un nuevo producto
    public function store(StoreProductRequest $request): RedirectResponse
    {
        Product::create($request->validated());

        return redirect()->route('product.index')
            ->with('success', 'Producto creado correctamente.');
    }

    // Mostrar los detalles de un producto
    public function show(Product $product): View
    {
        return view('products.show', compact('product'));
    }

    // Mostrar formulario para editar un producto
    public function edit(Product $product): View
    {
        return view('products.edit', compact('product'));
    }

    // Actualizar un producto
    public function update(StoreProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return redirect()->route('product.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    // Eliminar un producto
    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('product.index')
            ->with('danger', 'Producto eliminado correctamente.');
    }
}