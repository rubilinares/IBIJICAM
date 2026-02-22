@extends('Layout/vista')

@section('title', 'Cama Sensor | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_cama_sensor', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Tabla Camas Sensores</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Camas Sensores</li>
@endsection

@section('titulo_tabla', 'Camas Sensores')

@section('select_registros')
  action="{{ url('cama_sensor') }}"
@endsection

@section('boton_excel')
  href="{{ url('cama-sensor-excel') }}" target="_blank"
@endsection

@section('boton_pdf')
  href="{{ url('cama-sensor-pdf') }}" target="_blank"
@endsection

@section('boton_registrar')
  href="{{ url('cama_sensor/create') }}"
@endsection

@section('columnas')
  <th>ID</th>
  <th>FECHA DE INSTALACIÓN</th>
  <th>CAMA</th>
  <th>SENSOR</th>
@endsection

@section('cuerpo_tabla')
  @foreach($camas_sensores as $cama_sensor)
  <tr>
    <th style="font-weight: 400 !important;">{{ $cama_sensor->id }}</th>
    <th style="font-weight: 400 !important;">{{ $cama_sensor->fecha_instalacion }}</th>
    <th style="font-weight: 400 !important;">{{ $cama_sensor->cama->nombre }}</th>
    <th style="font-weight: 400 !important;">{{ $cama_sensor->sensor->nombre }}</th>
    <th style="display: flex; flex-direction: row; justify-content: flex-start;">
      <a href="{{ url('cama_sensor/'.$cama_sensor->id.'/edit') }}" class="btn btn-info btn-sm" style="margin-right: 5px;">Editar</a>
      <form onsubmit="return preguntar(event, 'formEliminar{{ $cama_sensor->id }}');" id="formEliminar{{ $cama_sensor->id }}" action="{{ url('cama_sensor/'.$cama_sensor->id) }}" method="post">
        @method("DELETE")
        @csrf
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirmar()">Eliminar</button>
      </form>
      <a href="{{ url('cama_sensor/'.$cama_sensor->id) }}" class="btn btn-warning btn-sm" style="margin-left: 5px; color: white;">Mostrar</a>
    </th>
  </tr>
  @endforeach
@endsection