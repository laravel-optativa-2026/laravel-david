# Tema 02: Blade

| | |
|---|---|
| **Fecha de inicio** | 10/12/2026 |
| **Fecha de fin** | 10/12/2026 |
| **Tiempo dedicado** | 2 horas |
| **Rama de Git** | `tema02` |

---

## 1. 🎯 Objetivo del tema

El objetivo de este tema ha sido aprender a utilizar Blade, el motor de plantillas de Laravel, para organizar mejor las vistas de una aplicación.

He aprendido a crear layouts, reutilizar partes de las vistas mediante partials y componentes, y añadir recursos estáticos como imágenes y archivos CSS.


---

## 2. 🛠️ Desarrollo paso a paso

<!-- Un apartado por cada paso importante. Para cada uno:
     - Qué haces y POR QUÉ.
     - El comando o el código, en un bloque de código (nunca como captura).
     - Una captura solo si aporta algo visual (navegador, resultado, estructura...). -->

### 2.1 Creación de las vistas y rutas

Primero he creado cuatro vistas dentro de `resources/views/landing/`:

- `index.blade.php`
- `about.blade.php`
- `services.blade.php`
- `contact.blade.php`

Después he configurado las rutas en `routes/web.php` utilizando `Route::view()` para mostrar cada vista directamente.

**Archivo: `routes/web.php`**

```php
<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'landing.index')->name('home');
Route::view('/about', 'landing.about')->name('about');
Route::view('/services', 'landing.services')->name('services');
Route::view('/contact', 'landing.contact')->name('contact');
```

He utilizado `name()` para asignar nombres a las rutas y poder utilizarlas posteriormente mediante `route()`.

![Vistas y rutas](img/tema02/rutas.png)

### 2.2 Creación de un layout

Para no repetir la misma estructura HTML en todas las páginas, he creado un layout principal.

He creado la carpeta `layouts` dentro de `resources/views/landing/` y el archivo `landing.blade.php`.

**Archivo: `resources/views/landing/layouts/landing.blade.php`**

```php
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>
        @yield('title')
    </title>
</head>
<body>
    <header>
        @yield('header')
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>Pie de página &copy; 2025</p>
    </footer>
</body>
</html>
```

He utilizado `@yield()` para definir los espacios que rellenarán las diferentes vistas.

Después, en cada vista he utilizado `@extends()` para heredar el layout y `@section()` para añadir su contenido.

**Ejemplo de una vista:**

```php
@extends('landing.layouts.landing')

@section('title', 'Inicio')

@section('header')
    <h1>Inicio</h1>
@endsection

@section('content')
    <p>Bienvenido a nuestra página web.</p>
@endsection
```



![Layout principal](img/tema02/layout.png)



### 2.3. Creación del menú de navegación

He añadido un menú de navegación con enlaces a las cuatro páginas de la aplicación.

Para generar los enlaces he utilizado `route()`, de manera que no es necesario escribir manualmente las direcciones.

**Código del menú:**

```php
<nav>
    <ul>
        <li><a href="{{ route('home') }}">Inicio</a></li>
        <li><a href="{{ route('about') }}">Sobre nosotros</a></li>
        <li><a href="{{ route('services') }}">Servicios</a></li>
        <li><a href="{{ route('contact') }}">Contacto</a></li>
    </ul>
</nav>
```

![Menú de navegación](img/tema02/menu.png)



### 2.4. Creación de partials

He creado una carpeta llamada `_partials` dentro de `resources/views/`.

Dentro he creado el archivo `nav.blade.php`, donde he colocado el menú de navegación.

**Ruta:** `resources/views/_partials/nav.blade.php`

Para incluir el menú en el layout he utilizado `@include()`.

**Código en `landing.blade.php`:**

```php
<header>
    @include('_partials.nav')
    @yield('header')
</header>
```

De esta forma puedo reutilizar el menú sin tener que escribirlo en todas las páginas.

![Partial del menú](img/tema02/partials.png)

![Partial en layout](img/tema02/partials2.png)



### 2.5. Creación de componentes Blade

He creado componentes para reutilizar elementos de la interfaz.

Los componentes se guardan dentro de `resources/views/components/`.

#### Componente alert

He creado `alert.blade.php` para mostrar mensajes de información, éxito, advertencia y error.

He utilizado `@props()` para definir sus propiedades, `$slot` para recibir el contenido y `@isset()` para comprobar si se han enviado datos opcionales.

**Ejemplo de utilización:**

```php
<x-alert type="success" title="¡Listo!" class="mb-4">
    Los cambios se guardaron correctamente.

    <x-slot:actions>
        <a href="{{ route('home') }}" class="underline">Volver</a>
    </x-slot:actions>
</x-alert>
```

#### Componente card

También he creado `card.blade.php` para mostrar tarjetas de servicios.

Primero he utilizado `@component` y `@slot`, y posteriormente he cambiado a la sintaxis de etiquetas `<x-card>`.

**Archivo: `resources/views/components/card.blade.php`**

```php
@props(['title'])

<div class="card">
    @isset($title)
        <h2>{{ $title }}</h2>
    @endisset

    <div>
        <p>{{ $slot }}</p>
    </div>
</div>
```

**Utilización en `services.blade.php`:**

```php
@extends('landing.layouts.landing')

@section('title', 'Servicios')

@section('header')
    <h1>Servicios</h1>
@endsection

@section('content')
    <x-card title="Servicio 1">
        <p>Descripción breve del servicio 1.</p>
    </x-card>

    <x-card title="Servicio 2">
        <p>Descripción breve del servicio 2.</p>
    </x-card>

    <x-card title="Servicio 3">
        <p>Descripción breve del servicio 3.</p>
    </x-card>
@endsection
```

Así puedo utilizar el mismo componente varias veces cambiando únicamente el título y el contenido.

![Componentes y tarjetas](img/tema02/componentes.png)



### 2.6. Incluir imágenes (assets)

He creado una carpeta `assets/images/` dentro de `public/` para guardar las imágenes de la aplicación.

He añadido una imagen llamada `servicios.png`.

**Estructura:**

```text
public/
└── assets/
    └── images/
        └── servicios.png
```

Después he modificado el componente `card.blade.php` para mostrar la imagen.

**Código en `resources/views/components/card.blade.php`:**

```php
<img src="{{ asset('assets/images/servicios.png') }}" alt="Servicio" width="128px">
```

He utilizado `asset()` para generar la URL correcta de la imagen.

Como las tarjetas utilizan el mismo componente, todas muestran la imagen automáticamente.



### 2.7. Incluir archivos CSS

También he aprendido a incluir archivos CSS en Laravel.

He creado la carpeta `css` dentro de `public/assets/` y el archivo `styles.css`.

**Estructura:**

```text
public/
└── assets/
    ├── images/
    │   └── servicios.png
    └── css/
        └── styles.css
```

Dentro de `styles.css` he añadido una regla para cambiar el color de los títulos `h1`.

**Archivo: `public/assets/css/styles.css`**

```css
h1 {
    color: darkblue;
}
```

Después he enlazado el archivo CSS en el `<head>` del layout principal.

**Código en `landing.blade.php`:**

```php
<link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
```

He utilizado nuevamente `asset()` para generar la ruta del recurso estático.

![CSS aplicado](img/tema02/css.png)



---

## 3. 📋 Resumen de comandos utilizados

| Comando | Para qué sirve |
|---------|----------------|
| `php artisan ...` | ... |
| `composer ...` | ... |
| `git ...` | ... |

---



## 3. 📋 Resumen de comandos utilizados

Durante este tema no ha sido necesario utilizar comandos de Artisan para crear las vistas y componentes, ya que los he creado directamente desde el proyecto.

| Comando | Para qué sirve |
|---------|----------------|
| `git switch main` | Cambiar a la rama principal. |
| `git pull origin main` | Actualizar la rama principal. |
| `git switch -c tema02` | Crear y cambiar a la rama del tema. |
| `git add .` | Añadir los cambios a Git. |
| `git commit -m "Tema 02: Blade"` | Guardar los cambios en un commit. |
| `git push -u origin tema02` | Subir la rama al repositorio remoto. |

---

## 4. 🐞 Problemas encontrados y soluciones

### Problema 1: El archivo CSS no se cargaba

**Qué estaba haciendo:**

Estaba intentando enlazar el archivo CSS desde el layout principal para cambiar el color de los títulos.

**Error:**

El archivo CSS no se aplicaba correctamente en la página.

**Causa:**

El nombre del archivo no coincidía con el que había indicado en la ruta del enlace. Había utilizado `styles.css` en lugar de `style.css` inicialmente.

**Solución:**

He comprobado el nombre del archivo y he corregido la ruta para que coincidiera con el nombre real.

```php
<link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
```

También he comprobado que el archivo estuviera dentro de `public/assets/css/`.

**Fuente:** Material de clase sobre inclusión de recursos estáticos en Laravel.

---

## 5. ✅ Resultado final

Al terminar el tema he conseguido crear una aplicación con diferentes vistas que comparten un mismo layout.

También he añadido un menú de navegación reutilizable, componentes para mostrar alertas y tarjetas, imágenes y estilos CSS.

La aplicación permite navegar entre las páginas y muestra las tarjetas de servicios con sus imágenes y estilos.

![Resultado final del tema](img/tema02/resultado.png)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** He aprendido a utilizar Blade para organizar las vistas de Laravel, crear layouts, partials y componentes reutilizables. También he aprendido a incluir imágenes y archivos CSS mediante `asset()`.

- **Qué me ha costado más:** Lo que más me ha costado ha sido organizar correctamente los archivos y las rutas de los recursos estáticos, especialmente al enlazar el CSS.

- **Qué haría diferente / dudas pendientes:** Intentaría organizar desde el principio las carpetas y los archivos para evitar errores con las rutas y los nombres.
