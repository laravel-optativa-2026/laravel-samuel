@extends('landing.layouts.layout')

@section('title', 'Contacto')

@section('header')
    <h1 class="text-4xl font-bold text-center my-8">
        Contacto
    </h1>
@endsection

@section('content')
    <div class="max-w-4xl mx-auto p-6">

        <h2 class="text-2xl font-bold mb-4">
            Antotop At S.L.
        </h2>

        <div class="space-y-3">
            <p>
                <strong>Teléfono:</strong>
                <a href="tel:+34676767676" class="text-blue-600">
                    676767676
                </a>
            </p>

            <p>
                <strong>Email:</strong>
                <a href="mailto:contacto@antotop.example" class="text-blue-600">
                    contacto@antotop.es
                </a>
            </p>

            <p>
                <strong>Dirección:</strong> Calle Ave del Paraíso, 7, Elche, Alicante
            </p>
        </div>

        <img src="{{ asset('images/mapa.jpg') }}"
             alt="Mapa de ubicación de la agencia"
             class="w-full rounded-lg shadow-md mt-6">

    </div>
@endsection