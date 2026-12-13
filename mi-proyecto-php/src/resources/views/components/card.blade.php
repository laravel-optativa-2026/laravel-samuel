@props(['city', 'image', 'price', 'days', 'description', 'url'])

<article class="border rounded-lg overflow-hidden shadow-md">
    <img src="{{ asset($image) }}"
         alt="{{ $city }}"
         class="w-full h-48 object-cover">

    <div class="p-4">
        <h2 class="text-xl font-bold">{{ $city }}</h2>

        <p>Precio: {{ $price }} €</p>
        <p>Duración: {{ $days }} días</p>

        <p class="my-4">{{ $description }}</p>

        <a href="{{ $url }}"
           class="bg-slate-900 text-[#D4AF37] px-4 py-2 rounded inline-block hover:bg-slate-700">
            Más información
        </a>
    </div>
</article>
