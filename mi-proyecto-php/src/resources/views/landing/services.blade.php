@extends('landing.layouts.layout')

@section('title', 'Servicios')

@section('header')
    <h1 class="text-3xl font-bold text-center">
        Nuestros destinos
    </h1>
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6">

        <x-card
            city="Roma"
            image="images/roma.jpg"
            price="350"
            days="4"
            description="Descubre la historia de la capital italiana."
            url="https://www.turismoroma.it/"
        />

        <x-card
            city="París"
            image="images/paris.jpg"
            price="450"
            days="5"
            description="Visita la Torre Eiffel y descubre la ciudad."
            url="https://parisjetaime.com/"
        />

        <x-card
            city="Londres"
            image="images/londres.jpg"
            price="500"
            days="6"
            description="Conoce los monumentos de la capital británica."
            url="https://www.visitlondon.com/"
        />

    </div>
@endsection