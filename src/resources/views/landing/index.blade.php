@extends('landing.layouts.landing')

@section('title', 'Home')

@section('header')
    <h1>PadelPro, tu tienda de pádel</h1>
@endsection

@section('content')
    <img class="portada"
         src="{{ asset('assets/images/pista.jpg') }}"
         alt="Pista de pádel con vistas">
@endsection