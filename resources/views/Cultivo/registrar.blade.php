@extends('Layout/registros')

@section('title', 'Registrar Cultivos | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_cultivo', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Registrar Cultivos</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Cultivos</li>
@endsection

@section('form')
  <form action="{{ url('cultivo') }}" method="post">
    @csrf
    <input class="form-control mb-3" type="text" name="nombre" placeholder="Nombre" value="{{ old('nombre') }}" required>
    <input class="form-control mb-3" type="text" name="descripcion" placeholder="Descripción" value="{{ old('descripcion') }}" required>
    <input class="form-control mb-3" type="text" name="min_humedad" placeholder="Mínimo de húmedad" value="{{ old('min_humedad') }}" required>
    <input class="form-control mb-3" type="text" name="max_humedad" placeholder="Máximo de húmedad" value="{{ old('max_humedad') }}" required>
    <input class="form-control mb-3" type="text" name="min_luminosidad" placeholder="Mínimo de luminosidad" value="{{ old('min_luminosidad') }}" required>
    <input class="form-control mb-3" type="text" name="max_luminosidad" placeholder="Máximo de luminosidad" value="{{ old('max_luminosidad') }}" required>
    <input class="form-control mb-3" type="text" name="min_temperatura" placeholder="Mínimo de temperatura" value="{{ old('min_temperatura') }}" required>
    <input class="form-control mb-3" type="text" name="max_temperatura" placeholder="Máximo de temperatura" value="{{ old('max_temperatura') }}" required>
    <input class="form-control mb-3" type="text" name="tiempo_crecimiento" placeholder="Tiempo de crecimiento" value="{{ old('tiempo_crecimiento') }}" required>
    <input class="form-control mb-3" type="text" name="tiempo_vida" placeholder="Tiempo de vida" value="{{ old('tiempo_vida') }}" required>
    <input class="form-control mb-3" type="text" name="tipo_sembrado" placeholder="Tipo de sembrado" value="{{ old('tipo_sembrado') }}" required>
    <input class="form-control mb-3" type="text" name="imagen" placeholder="Imagen" value="{{ old('imagen') }}" required>
    <select name="tipo_cultivo_id" id="tipo_cultivo_id" class="form-control mb-3" required>
      <option value="">Seleccionar Tipo Cultivo</option>
      @foreach ( $tipos_cultivos as $tipo_cultivo )
        <option value="{{ $tipo_cultivo->id }}">{{ $tipo_cultivo->tipo }}</option>
      @endforeach
    </select>
    <!-- @php /* <input class="form-control mb-3" type="text" name="tipo_cultivo_id" placeholder="tipo_cultivo" value="{{ old('tipo_cultivo_id') }}" required> */ @endphp -->
    <a href="{{ url('cultivo') }}" class="btn btn-secondary">Regresar</a>
    <button type="submit" class="btn btn-success">Guardar</button>
  </form>
@endsection