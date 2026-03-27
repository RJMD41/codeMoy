<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ config('app.name', 'Laravel') }}</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" type="text/css" href="{{ asset('../resources/css/app.css') }}">
<link rel="stylesheet" href="{{ asset('../resources/css/pagina.css') }}">

@stack('css')

</head>

<body>

<div id="app">

<nav>
    <a href="{{ url('/') }}">
        <i class="fas fa-home"></i> Inicio
    </a>

    <a href="{{ url('/') }}#nosotros">
        <i class="fas fa-users"></i> Nosotros
    </a>

    <a href="{{ url('/') }}#servicios">
       <i class="fas fa-dumbbell"></i> Servicios
    </a>

    <a href="{{ url('/') }}#contacto">
       <i class="fas fa-phone-volume"></i> Contacto
    </a>
    @if(!Auth::user())
    <a href="{{ route('login') }}">
        <i class="fas fa-user"></i> Entrar
    </a>
   
    <a href="{{ url('/registrar') }}" class="registrar">
        <i class="fas fa-clipboard-list"></i> Registrarse 
    </a>
    @endif
    @if(Auth::user())
    <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal">
     <i class="fas fa-clipboard-list"></i> Registrar
    </a>

    <a href="" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="position: absolute;right:0;">
       <i class="fas fa-sign-out-alt"></i></a>
    <form id="logout-form" action="{{route('logout')}}" method="POST" class="d-none">
        @csrf
    </form>
    @endif
</nav>

<main class="py-4">
    @yield('content')
</main>

</div>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</html>