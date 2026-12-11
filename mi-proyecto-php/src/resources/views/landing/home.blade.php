@extends('landing.layouts.layout')

@section('title', 'Inicio')

@section('header')
  <h1 class="text-4xl font-bold text-center my-8">
    Antotop At S.L.
  </h1>
@endsection

@section('content')
  <div class="flex justify-center p-6">
    <img src="{{ asset('images/portada.jpg') }}"
      alt="Portada de la agencia de viajes"
      class="w-full max-w-4xl rounded-lg shadow-md">
  </div>
@endsection
