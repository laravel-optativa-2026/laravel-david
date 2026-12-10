@props(['title'])

<div class="card">
    @isset($title)
        <h2>{{ $title }}</h2>
    @endisset

    <img src="{{ asset('assets/images/servicios.png') }}" alt="Servicio" width="128px">

    <div>
        <p>{{ $slot }}</p>
    </div>
</div>