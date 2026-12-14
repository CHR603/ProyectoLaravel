@extends('landing.layouts.landing')

@section('title', 'Contact')

@section('header')
    <h1>Contacto</h1>
@endsection

@section('content')
    <img class="mapa"
         src="{{ asset('assets/images/mapa_pistas_padel_maps.png') }}"
         alt="Mapa con la ubicación de la tienda PadelPro">

    <ul class="contact-list">
        <li>Teléfono: <a href="tel:+34600123456">600 12 34 56</a></li>
        <li>Email: <a href="mailto:info@padelpro.es">info@padelpro.es</a></li>
        <li>Dirección: Calle del Deporte, 12, 46000 Madrid</li>
        <li>Horario: lunes a sábado, 10:00 a 20:00</li>
    </ul>
@endsection