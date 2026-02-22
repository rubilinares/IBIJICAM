@extends('Layout/vista')

@section('title', 'Sensor | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_sensor', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Tabla Sensores</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Sensores</li>
@endsection

@section('titulo_tabla', 'Sensores')

@section('select_registros')
  action="{{ url('sensor') }}"
@endsection

@section('boton_excel')
  href="{{ url('sensor-excel') }}" target="_blank"
@endsection

@section('boton_pdf')
  href="{{ url('sensor-pdf') }}" target="_blank"
@endsection

@section('boton_registrar')
  href="{{ url('sensor/create') }}"
@endsection

@section('columnas')
  <th>ID</th>
  <th>NOMBRE</th>
  <th>NÚMERO DE SERIE</th>
  <th>MODELO</th>
  <th>DESCRIPCIÓN</th>
  <th>TOPIC</th>
  <th>TIPO DE SENSOR</th>
  <th>ESTADO</th>
@endsection

@section('cuerpo_tabla')
  @foreach($sensores as $sensor)
  <tr>
    <th style="font-weight: 400 !important;">{{ $sensor->id }}</th>
    <th style="font-weight: 400 !important;">{{ $sensor->nombre }}</th>
    <th style="font-weight: 400 !important;">{{ $sensor->numero_serie }}</th>
    <th style="font-weight: 400 !important;">{{ $sensor->modelo }}</th>
    <th style="font-weight: 400 !important;">{{ $sensor->descripcion }}</th>
    <th style="font-weight: 400 !important;">{{ $sensor->topic }}</th>
    <th style="font-weight: 400 !important;">{{ $sensor->tiposensor->tipo }}</th>
    <th style="font-weight: 400 !important;">{{ $sensor->estado->estado }}</th>
    <th style="display: flex; flex-direction: row; justify-content: flex-start;">
      <a href="{{ url('sensor/'.$sensor->id.'/edit') }}" class="btn btn-info btn-sm" style="margin-right: 5px;">Editar</a>
      <form onsubmit="return preguntar(event, 'formEliminar{{ $sensor->id }}');" id="formEliminar{{ $sensor->id }}" action="{{ url('sensor/'.$sensor->id) }}" method="post">
        @method("DELETE")
        @csrf
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirmar()">Eliminar</button>
      </form>
      <a href="{{ url('sensor/'.$sensor->id) }}" class="btn btn-warning btn-sm" style="margin-left: 5px; color: white;">Mostrar</a>
    </th>
  </tr>
  @endforeach
@endsection