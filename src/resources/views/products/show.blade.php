@extends('landing.layouts.landing')

@section('title', 'Detalles del producto')

@section('header')
    <div class="page-header">
        <h1>Detalles del producto</h1>
        <p>Información del producto seleccionado.</p>
    </div>
@endsection

@section('content')

    <section class="product-detail">

        <h2>{{ $product->name }}</h2>

        <p>
            <strong>Referencia:</strong>
            {{ $product->id }}
        </p>

        <p>
            <strong>Descripción:</strong>
            {{ $product->description }}
        </p>

        <p>
            <strong>Precio:</strong>
            {{ number_format($product->price, 2, ',', '.') }} €
        </p>

        <p>
            <strong>Stock disponible:</strong>
            {{ $product->stock }} unidades
        </p>

        <div class="product-actions">

            <a href="{{ route('product.edit', $product->id) }}">
                Editar producto
            </a>

            

            <a href="{{ route('product.index') }}">
                Volver al catálogo
            </a>

        </div>

    </section>

@endsection
