@extends('Layout/registros')

@section('title', 'Registrar Lecturas Sensores | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_lectura_sensor', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Registrar Lecturas Sensores</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Lecturas Sensores</li>
@endsection

@section('form')
  <form action="{{ url('lectura_sensor') }}" method="post">
    @csrf
    <input class="form-control mb-3" type="date" name="fecha_inicio" placeholder="Fecha de inicio" value="{{ old('fecha_inicio') }}" required>
    <input class="form-control mb-3" type="time" name="hora_lectura" placeholder="Hora de lectura" value="{{ old('hora_lectura') }}" required>
    <input class="form-control mb-3" type="text" name="valor" placeholder="Valor" value="{{ old('valor') }}" required>
    <select name="sensor_id" id="sensor_id" class="form-control mb-3" required>
      <option value="">Seleccionar Sensor</option>
      @foreach ( $sensores as $sensor )
        <option value="{{ $sensor->id }}">{{ $sensor->nombre }}</option>
      @endforeach
    </select>
    <a href="{{ url('lectura_sensor') }}" class="btn btn-secondary">Regresar</a>
    <button type="submit" class="btn btn-success">Guardar</button>
  </form>
@endsection