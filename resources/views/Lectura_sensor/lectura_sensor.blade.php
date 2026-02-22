@extends('Layout/vista')

@section('title', 'Lectura Sensor | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_lectura_sensor', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Tabla Lecturas Sensores</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Lecturas Sensores</li>
@endsection

@section('titulo_tabla', 'Lecturas Sensores')

@section('select_registros')
  action="{{ url('lectura_sensor') }}"
@endsection

@section('boton_excel')
  href="{{ url('lectura-sensor-excel') }}" target="_blank"
@endsection

@section('boton_pdf')
  href="{{ url('lectura-sensor-pdf') }}" target="_blank"
@endsection

@section('boton_registrar')
  href="{{ url('lectura_sensor/create') }}"
@endsection

@section('columnas')
  <th>ID</th>
  <th>FECHA DE INICIO</th>
  <th>HORA DE LECTURA</th>
  <th>VALOR</th>
  <th>SENSOR</th>
@endsection

@section('cuerpo_tabla')
  @foreach($lecturas_sensores as $lectura_sensor)
  <tr>
    <th style="font-weight: 400 !important;">{{ $lectura_sensor->id }}</th>
    <th style="font-weight: 400 !important;">{{ $lectura_sensor->fecha_inicio }}</th>
    <th style="font-weight: 400 !important;">{{ $lectura_sensor->hora_lectura }}</th>
    <th style="font-weight: 400 !important;">{{ $lectura_sensor->valor }}</th>
    <th style="font-weight: 400 !important;">{{ $lectura_sensor->sensor->nombre }}</th>
    <th style="display: flex; flex-direction: row; justify-content: flex-start;">
      <a href="{{ url('lectura_sensor/'.$lectura_sensor->id.'/edit') }}" class="btn btn-info btn-sm" style="margin-right: 5px;">Editar</a>
      <form onsubmit="return preguntar(event, 'formEliminar{{ $lectura_sensor->id }}');" id="formEliminar{{ $lectura_sensor->id }}" action="{{ url('lectura_sensor/'.$lectura_sensor->id) }}" method="post">
        @method("DELETE")
        @csrf
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirmar()">Eliminar</button>
      </form>
      <a href="{{ url('lectura_sensor/'.$lectura_sensor->id) }}" class="btn btn-warning btn-sm" style="margin-left: 5px; color: white;">Mostrar</a>
    </th>
  </tr>
  @endforeach
@endsection