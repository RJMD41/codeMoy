@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>ENERGYM | Entrena con Energía</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{asset('../resources/css/pagina.css')}}">
</head>

<body>

<!-- ===== NAV ===== -->

<!-- ===== HEADER ===== -->
<header id="inicio">
    <video autoplay muted loop playsinline class="video-bg">
        <source src="{{asset('../resources/imgs/videogym.mp4')}}" type="video/mp4">
    </video>

    <div class="contenido-header">
        <h1>ENERGYM</h1>
        <p>Entrena con Energía</p>
    </div>
</header>

<!-- ===== NOSOTROS ===== -->
<section id="nosotros">
    <h2>¿Quiénes Somos?</h2>
    <p>
        En <strong>ENERGYM</strong> entrenamos cuerpo y mente.
        Contamos con equipos modernos, entrenadores certificados
        y un ambiente lleno de energía para ayudarte a alcanzar tus metas.
    </p>

    <div class="contenedor">
        <div class="carrusel">
            <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" ></button>
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
                </div>

                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="{{asset('../resources/imgs/entrenar.avif')}}" class="d-block w-100">
                    </div>
                    <div class="carousel-item">
                        <img src="{{asset('../resources/imgs/sendallidas.jpg')}}" class="d-block w-100">
                    </div>
                    <div class="carousel-item">
                        <img src="{{asset('../resources/imgs/gyms.jpg')}}" class="d-block w-100">
                    </div>
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>

                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- ===== SERVICIOS ===== -->
<section id="servicios">
    <h2>Nuestros Servicios</h2>
    <div class="servicios">
        <div class="card">
            <img src=" {{asset('../resources/imgs/pesas.jfif')}}">
            <h3>Zona de Pesas</h3>
            <p>Equipos profesionales para fuerza y musculación.</p>
        </div>
        <div class="card">
            <img src="{{asset('../resources/imgs/cardio.jfif')}}">
            <h3>Cardio</h3>
            <p>Cintas, bicicletas y elípticas de última generación.</p>
        </div>
        <div class="card">
            <img src="{{asset('../resources/imgs/clases.jpg')}}">
            <h3>Clases Grupales</h3>
            <p>Spinning, funcional, cross training y más.</p>
        </div>
    </di>
</section>

<!-- ===== Horario ===== --->
<div class="info-footer">
    <section class="horarios">
        <h2>Horarios</h2><br>
        <h4><u>LUNES A VIERNES</u></h4>
        <h5>5:00 AM -a- 11:00 PM</h5><br>
        <h4><u>SABADOS</u></h4>
        <h5>6:00 AM -a- 10:00 PM</h5>
    </section>

    <!-- ===== CONTACTO ===== -->
    <section id="contacto">
        <h2>Contacto</h2>
        <p><img src="{{asset('../resources/imgs/punto.png')}}" width="20px"> Dirección: Calle Energía #1</p>
        <p><img src="{{asset('../resources/imgs/whatsapp.png')}}" width="20px"> Teléfono: 951 140 3080</p>
        <p><img src="{{asset('../resources/imgs/gmail.png')}}" width="20px"> Email: contacto@energym.com</p>
    </section>
</div>

<!-- ===== WHATSAPP ===== -->
<a href="https://wa.me/5212219933623?text=Hola%20quiero%20recibir%20más%20información%20sobre%20el%20gym"class="whatsapp-float" target="_blank">
    <img src="{{asset('../resources/imgs/whatsapp.png ')}}" alt="WhatsApp">
</a>

<footer>
    <p>© 2026 ENERGYM - Todos los derechos reservados</p>
</footer>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
@endsection
