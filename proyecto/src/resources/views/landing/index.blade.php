@extends('landing.layouts.landing')
@section('title', 'Inicio')
@section('header')
    <h1>Bienvenido a nuestra web</h1>
@endsection
@section('content')
    <x-alert type="success" title="¡Listo!" class="mb-4">
    Los cambios se guardaron correctamente.

    <x-slot:actions>
        <a href="{{ route('home') }}" class="underline">Volver</a>
    </x-slot:actions>
</x-alert>

  <p>Esta es la página de inicio.</p>
@endsection