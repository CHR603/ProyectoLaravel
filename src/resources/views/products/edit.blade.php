@extends('landing.layouts.landing')

@section('title', 'Editar producto')

@section('header')
    <div class="page-header">
        <h1>Editar producto</h1>
        <p>Modifica la información del producto seleccionado.</p>
    </div>
@endsection

@section('content')

    <section class="product-form">

        <h2>Modificar producto</h2>

        <form action="{{ route('product.update', $product->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nombre del producto:</label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $product->name) }}"
                       required>
            </div>

            <div class="form-group">
                <label for="description">Descripción:</label>
                <textarea id="description"
                          name="description"
                          required>{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="price">Precio (€):</label>
                <input type="number"
                       id="price"
                       name="price"
                       value="{{ old('price', $product->price) }}"
                       step="0.01"
                       min="0"
                       required>
            </div>

            <div class="form-group">
                <label for="stock">Stock:</label>
                <input type="number"
                       id="stock"
                       name="stock"
                       value="{{ old('stock', $product->stock) }}"
                       min="0"
                       required>
            </div>

            <button type="submit">Actualizar producto</button>

            <a href="{{ route('product.index') }}">Cancelar</a>

        </form>

    </section>

@endsection
