@extends('layouts.app')

@section('content')
 @push('css')
<link rel="stylesheet" type="text/css" href="{{asset('../resources/css/suscripcion.css')}}">

 @endpush

<div class="container suscripcion-container">
    <h1 class="titulo" ><b> Bienvenido a la zona de suscripción </b></h1>
    <form action="{{ url('suscripcion.store') }}" method="POST" autocomplete="off">
        @csrf
        <div class="grid-form">
            {{-- DATOS PERSONALES --}}
            <div class="card-form">
                <h2> <b> Datos personales</b></h2>
                <div class="campo">
                    <label for="nombre">Nombre</label>
                    <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" placeholder="Nombres"required>
                </div>
                <div class="campo">
                    <label for="apellido">Apellidos</label>
                    <input type="text" name="apellido" id="apellido" value="{{ old('apellido') }}" placeholder="Apellidos" required>
                </div>
                <div class="campo">
                    <label for="telefono">Número telefónico</label>
                    <input type="tel" name="telefono" id="telefono" value="{{ old('telefono') }}"  placeholder="123 456 7890" required>
                </div>
                <div class="campo">
                    <label for="email">Correo electrónico</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder=" Correo123@gmail.com" required>
                </div>
            </div>
            {{-- FORMA DE PAGO --}}
            <div class="card-form">
                <h2> <b>Forma de pago <h3>$380.00 Mensueles</h3></b> </h2>
                <div class="campo">
                    <label for="tarjeta">Número de tarjeta</label>
                    <input type="text" name="tarjeta" id="tarjeta" maxlength="19" required>
                </div>
                <div class="fila">
                    <div class="campo">
                        <label for="vencimiento">Fecha de vencimiento</label>
                        <input type="text" name="vencimiento" id="vencimiento" placeholder="MM/AA" maxlength="5" required>
                    </div>
                    <div class="campo">
                        <label for="cvv">Código de seguridad</label>
                        <input type="password" name="cvv" id="cvv" maxlength="4" required>
                    </div>
             </div>
                <h3><b>Dirección de facturación</b></h3>
                <div class="campo">
                    <label for="pais">País o región</label>
                    <select name="pais" id="pais" required>
                        <option value="">Selecciona un país</option>
                        <option value="MX">México</option>
                        <option value="US">Estados Unidos</option>
                    </select>
                </div>
                <div class="campo">
                    <label for="direccion">Dirección</label>
                    <input type="text" name="direccion" id="direccion" required>
                </div>
            </div>
        </div> <br>
        <div class="text-center mt-4">
            <button type="submit" class="btn-pagar"  > <a href="{{url('/')}}"> Cancelar</a></button>
            <button type="submit" class="btn-pagar">Pagar</button>            
        </div>
    </form>
</div>

@endsection
