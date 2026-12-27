@extends('landing.layouts.landing')

@section('title', 'Productos')

@section('header')
    <div class="page-header">
        <h1>Nuestros productos</h1>
        <p>Descubre nuestra selección de palas y productos de pádel.</p>
    </div>
@endsection

@section('content')

    <section class="products-section">

        <h2>Catálogo de PadelPro</h2>

        <p>
            <a href="{{ route('product.create') }}">
                + Añadir nuevo producto
            </a>
        </p>

        @forelse ($products as $product)

            <div class="product-item">

                <h3>
                    <a href="{{ route('product.show', $product->id) }}">
                        {{ $product->name }}
                    </a>
                </h3>

                <p>{{ $product->description }}</p>

                <p>
                    <strong>Precio:</strong>
                    {{ number_format($product->price, 2, ',', '.') }} €
                </p>

                <p>
                    <strong>Stock:</strong>
                    {{ $product->stock }} unidades
                </p>

                <div class="product-actions">

                    <a href="{{ route('product.show', $product->id) }}">
                        Ver detalles
                    </a>

                    

                    <a href="{{ route('product.edit', $product->id) }}">
                        Editar
                    </a>

                    

                    <form action="{{ route('product.destroy', $product->id) }}"
                          method="POST"
                          style="display:inline"
                          onsubmit="return confirm('¿Estás seguro de eliminar este producto?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit">Eliminar</button>

                    </form>

                </div>

            </div>

            <hr>

        @empty

            <p>No hay productos disponibles en la tienda.</p>

        @endforelse

    </section>

@endsection
