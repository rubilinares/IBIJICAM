@extends('Layout/registros')

@section('title', 'Registrar Camas Sensores | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_cama_sensor', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Registrar Camas Sensores</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Camas Sensores</li>
@endsection

@section('form')
  <form action="{{ url('cama_sensor') }}" method="post">
    @csrf
    <input class="form-control mb-3" type="date" name="fecha_instalacion" placeholder="Fecha de Instalacion" value="{{ old('fecha_instalacion') }}" required>
    <select name="cama_id" id="cama_id" class="form-control mb-3" required>  
      <option value="">Seleccionar Cama</option>
      @foreach ( $camas as $cama )
        <option value="{{ $cama->id }}">{{ $cama->nombre }}</option>
      @endforeach
    </select>
    <select name="sensor_id" id="sensor_id" class="form-control mb-3" required>  
      <option value="">Seleccionar Sensor</option>
      @foreach ( $sensores as $sensor )
        <option value="{{ $sensor->id }}">{{ $sensor->nombre }}</option>
      @endforeach
    </select>
    <!-- @php /* <input class="form-control mb-3" type="text" name="cultivo_id" placeholder="cultivo" value="{{ old('cultivo_id') }}" required> */ @endphp -->
    <a href="{{ url('cama_sensor') }}" class="btn btn-secondary">Regresar</a>
    <button type="submit" class="btn btn-success">Guardar</button>
  </form>
@endsection