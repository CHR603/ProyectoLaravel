@extends('landing.layouts.landing')

@section('title', 'Services')

@section('header')
    <h1>Nuestras palas</h1>
@endsection

@section('content')
    <section class="grid">
        <x-card title="Bullpadel Vertex"
                image="pala.jpg"
                price="249"
                feature="Diamante"
                duration="12 meses"
                url="https://www.bullpadel.com">
            Pala de potencia para jugadores avanzados que buscan rematar fuerte.
        </x-card>

        <x-card title="Babolat Technical Viper"
                image="pala2.jpg"
                price="289"
                feature="Diamante"
                duration="18 meses"
                url="https://www.babolat.com">
            Pala de control y salida de bola muy precisa.
        </x-card>

        <x-card title="Head Alpha Pro"
                image="pala3.jpg"
                price="199"
                feature="Redonda"
                duration="24 meses"
                url="https://www.head.com">
            Pala cómoda y equilibrada, ideal para mejorar el nivel de juego.
        </x-card>
    </section>
@endsection