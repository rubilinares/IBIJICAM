@extends('Layout/registros')

@section('title', 'Registrar Sensores | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_sensor', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Registrar Sensores</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Sensores</li>
@endsection

@section('form')
  <form action="{{ url('sensor') }}" method="post">
    @csrf
    <input class="form-control mb-3" type="text" name="nombre" placeholder="Nombre" value="{{ old('nombre') }}" required>
    <input class="form-control mb-3" type="text" name="numero_serie" placeholder="Número de serie" value="{{ old('numero_serie') }}" required>
    <input class="form-control mb-3" type="text" name="modelo" placeholder="Modelo" value="{{ old('modelo') }}" required>
    <input class="form-control mb-3" type="text" name="descripcion" placeholder="Descripción" value="{{ old('descripcion') }}" required>
    <input class="form-control mb-3" type="text" name="topic" placeholder="Topic" value="{{ old('topic') }}" required>
    <select name="tipo_sensor_id" id="tipo_sensor_id" class="form-control mb-3" required>
      <option value="">Seleccionar Tipo Sensor</option>
      @foreach ( $tipos_sensores as $tipo_sensor )
        <option value="{{ $tipo_sensor->id }}">{{ $tipo_sensor->tipo }}</option>
      @endforeach
    </select>
    <select name="estado_id" id="estado_id" class="form-control mb-3" required>
      <option value="">Seleccionar Estado</option>
      @foreach ( $estados as $estado )
        <option value="{{ $estado->id }}">{{ $estado->estado }}</option>
      @endforeach
    </select>
    <a href="{{ url('sensor') }}" class="btn btn-secondary">Regresar</a>
    <button type="submit" class="btn btn-success">Guardar</button>
  </form>
@endsection