<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
</head>
<body>
    <h1>Listado de Usuarios</h1>

    @if ($usuarios->isEmpty())
        <p>No hay usuarios disponibles.</p>
    @else
        <ul>
            @foreach ($usuarios as $usuario)
                <li>
                    {{ $loop->iteration }}.
                    {{ $usuario->name }}
                    ({{ $usuario->age }} años)
                </li>
            @endforeach
        </ul>
    @endif

    <h2>Clasificación por edad</h2>

    @foreach ($usuarios as $usuario)
        @switch(true)
            @case($usuario->age < 18)
                <p>{{ $usuario->name }} es menor de edad.</p>
                @break

            @case($usuario->age >= 18 && $usuario->age <= 65)
                <p>{{ $usuario->name }} es adulto.</p>
                @break

            @default
                <p>{{ $usuario->name }} es jubilado.</p>
        @endswitch
    @endforeach
</body>
</html>