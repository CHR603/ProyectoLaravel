@props(['title', 'image', 'price', 'feature', 'duration', 'url'])

<article class="card">
    <img src="{{ asset('assets/images/' . $image) }}" alt="Pala de pádel {{ $title }}">
    <h2>{{ $title }}</h2>
    <ul class="card-meta">
        <li><strong>Precio:</strong> {{ $price }} €</li>
        <li><strong>Forma:</strong> {{ $feature }}</li>
        <li><strong>Duración:</strong> {{ $duration }}</li>
    </ul>
    <p>{{ $slot }}</p>
    <a class="btn" href="{{ $url }}" target="_blank" rel="noopener">Ver en la web del fabricante</a>
</article>