@extends('layouts.app')

@section('content')

{{-- ALERTS con tu estilo --}}
@if(session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show p-4 mb-4 rounded-lg" 
         style="background: linear-gradient(135deg, var(--color-verde), var(--color-verde-hover)); color: #000; border: none; box-shadow: 0 4px 20px rgba(0,255,136,0.3);">
        <i class="fas fa-check-circle me-2"></i>{{session('success')}}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session()->has('error'))
    <div class="alert alert-danger alert-dismissible fade show p-4 mb-4 rounded-lg" 
         style="background: linear-gradient(135deg, #ff416c, #ff4b2b); color: white; border: none; box-shadow: 0 4px 20px rgba(255,65,108,0.3);">
        <i class="fas fa-exclamation-triangle me-2"></i>{{session('error')}}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
@endif

<section>
    {{-- BUSCADOR con tu estilo --}}
    <div style="display: flex; justify-content: center; margin-bottom: 30px;">
        <form class="buscador" action="{{url('/buscarClientes')}}" method="GET">
            <input 
                type="text" 
                name="buscador" 
                class="input-buscador" 
                placeholder="🔍 Buscar cliente..." 
                value="{{ request('buscador') }}"
            >
        </form>
    </div>
    
    <div class="container">
        {{-- TABLA PRINCIPAL con tu estilo --}}
        <div style="background: var(--color-card); padding: 30px; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.3); border: 1px solid #333;">
            <h3 style="color: var(--color-verde); margin-bottom: 25px; font-size: 28px; border-bottom: 2px solid var(--color-verde); padding-bottom: 10px; display: inline-block;">
                 Lista de Asistencia / EnerGym
            </h3>
            
            <div class="table-responsive" style="border-radius: 8px; overflow: hidden;">
                <table class="tabla">
                    <thead>
                        <tr>
                            <th>Nº Cliente</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Estado</th>
                            <th>Tipo Pago</th>
                            <th>Fecha Registro</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clientes as $r)
                            <tr>
                                <td><strong style="color: var(--color-verde);">#{{$r->id}}</strong></td>
                                <td>{{$r->nombre}}</td>
                                <td>{{$r->apellido}}</td>
                                <td><i class="fas fa-phone" style="color: var(--color-secundario); margin-right: 8px;"></i>{{$r->telefono}}</td>
                                <td><i class="fas fa-envelope" style="color: var(--color-secundario); margin-right: 8px;"></i>{{$r->email}}</td>
                                <td>
                                    <button type="button" 
                                            style="background: var(--color-verde); color: #000; border: none; padding: 10px 18px; border-radius: 25px; font-weight: bold; cursor: pointer; transition: 0.3s; box-shadow: 0 4px 15px rgba(0,255,136,0.3);"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#staticBackdrop">
                                        <i class="fas fa-check-circle me-1"></i>Activo
                                    </button>
                                </td>
                                <td>
                                    <span style="background: #333; padding: 6px 14px; border-radius: 20px; color: var(--color-verde); font-weight: bold; border: 1px solid var(--color-verde);">
                                        {{$r->tipo_pago}}
                                    </span>
                                </td>
                                <td style="color: var(--color-secundario);">{{ \Carbon\Carbon::parse($r->created_at)->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 60px; color: var(--color-secundario);">
                                    <i class="fas fa-users fa-4x mb-4" style="opacity: 0.4;"></i><br>
                                    <h4>No se encontraron clientes</h4>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
{{-- MODAL REGISTRO DE ASISTENCIA - VERSIÓN FUNCIONAL --}}
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">
                    <i class="fas fa-list-alt me-2" style="color: var(--color-verde);"></i>
                    Registro de Asistencia Diaria - {{ date('d/m/Y') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="formAsistencias" method="POST" action="{{ route('asistencias.store') }}">
                @csrf
                <div class="modal-body p-0">
                    {{-- TABLA DE ASISTENCIAS --}}
                    <div class="table-responsive" style="max-height: 500px;">
                        <table class="tabla" id="tablaAsistencias">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="selectAll" class="form-check-input"></th>
                                    <th>Nombre Completo</th>
                                    <th>Tipo Membresía</th>
                                    <th>Fecha Vencimiento</th>
                                    <th>Tipo Pago</th>
                                    <th>Fecha Asistencia</th>
                                    <th>Hora Entrada</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($clientes as $cliente)
                                @php
                                    // Cargar asistencia de hoy directamente con query
                                    $asistenciaHoy = \App\Models\Asistencia::where('cliente_id', $cliente->id)
                                        ->whereDate('fecha', today())
                                        ->first();
                                    
                                    $vencimiento = \Carbon\Carbon::parse($cliente->created_at)->addMonth();
                                @endphp
                                    <tr>
                                        <td>
                                            <input type="checkbox" 
                                                   name="clientes[]" value="{{ $cliente->id }}" 
                                                   class="form-check-input cliente-checkbox"
                                                   {{ $asistenciaHoy ? 'checked disabled' : '' }}>
                                        </td>
                                        <td>
                                            <strong>{{ $cliente->nombre }} {{ $cliente->apellido }}</strong>
                                            <br><small>#{{ $cliente->id }}</small>
                                        </td>
                                        <td>
                                            <span style="background: var(--color-verde); color: #000; padding: 4px 12px; border-radius: 15px; font-weight: bold; font-size: 0.85em;">
                                                {{$cliente->tipo_membresia}}
                                            </span>
                                        </td>
                                        <td style="color: {{ $vencimiento->isPast() ? '#ff416c' : 'var(--color-texto)' }};">
                                            {{ $vencimiento->format('d/m/Y') }}
                                            @if($vencimiento->isPast())
                                                <i class="fas fa-exclamation-triangle ms-1" title="Vencido"></i>
                                            @endif
                                        </td>
                                        <td>
                                            <span style="background: #333; padding: 6px 12px; border-radius: 20px; color: var(--color-verde); font-weight: bold; border: 1px solid var(--color-verde);">
                                                {{ $cliente->tipo_pago }}
                                            </span>
                                        </td>
                                        <td>
                                            <input type="date" 
                                                   name="fecha_{{ $cliente->id }}" 
                                                   value="{{ date('Y-m-d') }}" 
                                                   min="{{ date('Y-m-d') }}"
                                                   class="form-control form-control-sm"
                                                   style="width: 120px; background: #000; border: 1px solid #333; color: var(--color-texto);">
                                        </td>
                                        <td>
                                            <input type="time" 
                                                   name="hora_entrada_{{ $cliente->id }}" 
                                                   value="{{ now()->format('H:i') }}"
                                                   class="form-control form-control-sm"
                                                   style="width: 100px; background: #000; border: 1px solid #333; color: var(--color-texto);">
                                        </td>
                                        <td>
                                            @if(!$asistenciaHoy)
                                                <button type="button" 
                                                        class="btn-registrar-asistencia btn btn-success btn-sm"
                                                        data-cliente="{{ $cliente->id }}"
                                                        style="background: var(--color-verde); color: #000; border: none; padding: 8px 12px; border-radius: 20px; font-weight: bold; width: 100%;">
                                                    <i class="fas fa-check-circle me-1"></i>Registrar
                                                </button>
                                            @else
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle me-1"></i>Registrado
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <i class="fas fa-users fa-3x mb-3 opacity-50"></i>
                                            <p>No hay clientes registrados</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary px-4 py-2 mx-2" data-bs-dismiss="modal" style="border-radius: 25px; background: #333; color: white; border: 1px solid #444;">
                        <i class="fas fa-times me-2"></i>Cerrar
                    </button>
                    <button type="submit" class="btn btn-primary px-4 py-2 mx-2" id="btnGuardarTodas" style="background: var(--color-verde); color: #000; border: none; border-radius: 25px; font-weight: bold;">
                        <i class="fas fa-save me-2"></i>Guardar Seleccionados (<span id="contadorSeleccionados">0</span>)
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- MODAL REGISTRO (manteniendo tu estilo original) --}}
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel" style="color: var(--color-verde);">
                    <i class="fas fa-user-plus me-2"></i>Nuevo Cliente
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{url('/suscripcion')}}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="card-form">
                        <h2 style="color: var(--color-verde);">Datos Personales</h2>
                        
                        <div class="row g-3">
                            <div class="col-md-6 campo">
                                <label style="color: var(--color-secundario);">Nombre</label>
                                <input type="text" name="nombre" class="form-control" required>
                            </div>
                            <div class="col-md-6 campo">
                                <label style="color: var(--color-secundario);">Apellido</label>
                                <input type="text" name="apellido" class="form-control" required>
                            </div>
                            <div class="col-md-6 campo">
                                <label style="color: var(--color-secundario);">Teléfono</label>
                                <input type="tel" name="telefono" class="form-control" required>
                            </div>
                            <div class="col-md-6 campo">
                                <label style="color: var(--color-secundario);">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-6 campo">
                                <label style="color: var(--color-secundario);">Tipo Pago</label>
                                <select name="tipo_pago" class="form-control" required>
                                    <option value="efectivo">Efectivo</option>
                                    <option value="terminal">Terminal</option>
                                </select>
                            </div>
                            <div class="col-md-6 campo">
                                <label style="color: var(--color-secundario);">Membresía</label>
                                <select name="tipo_membresia" class="form-control" required>
                                    <option value="" disabled selected>-- Selecciona --</option>
                                    <option value="Dia">Día</option>
                                    <option value="semanal">Semanal</option>
                                    <option value="mensual">Mensual</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cliente</button>
                </div>
            </form>
        </div>
    </div>
</div>
@section('scripts')
<script>
$(document).ready(function() {
    // Contador de seleccionados
    function actualizarContador() {
        let count = $('.cliente-checkbox:checked').not(':disabled').length;
        $('#contadorSeleccionados').text(count);
        $('#btnGuardarTodas').prop('disabled', count === 0);
    }

    // Select all
    $('#selectAll').on('change', function() {
        $('.cliente-checkbox:not(:disabled)').prop('checked', this.checked);
        actualizarContador();
    });

    // Contador individual
    $(document).on('change', '.cliente-checkbox', function() {
        actualizarContador();
    });

    // Registrar asistencia individual
    $('.btn-registrar-asistencia').on('click', function() {
        let clienteId = $(this).data('cliente');
        let fecha = $(`input[name="fecha_${clienteId}"]`).val();
        let hora = $(`input[name="hora_entrada_${clienteId}"]`).val();
        
        $.ajax({
            url: '{{ route("asistencias.store-individual") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                cliente_id: clienteId,
                fecha: fecha,
                hora_entrada: hora
            },
            success: function(response) {
                if(response.success) {
                    location.reload(); // Recarga para mostrar cambios
                }
            }
        });
    });

    actualizarContador();

    

});
</script>
@endsection

@endsection