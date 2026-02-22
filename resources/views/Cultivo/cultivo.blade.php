@extends('Layout/vista')

@section('title', 'Cultivo | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_cultivo', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Tabla Cultivos</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Cultivos</li>
@endsection

@section('titulo_tabla', 'Cultivos')

@section('select_registros')
  action="{{ url('cultivo') }}"
@endsection

@section('boton_excel')
  href="{{ url('cultivo-excel') }}" target="_blank"
@endsection

@section('boton_pdf')
  href="{{ url('cultivo-pdf') }}" target="_blank"
@endsection

@section('boton_registrar')
  href="{{ url('cultivo/create') }}"
@endsection

@section('columnas')
  <th>ID</th>
  <th>NOMBRE</th>
  <th>DESCRIPCIÓN</th>
  <th>MÍNIMO DE HÚMEDAD</th>
  <th>MÁXIMO DE HÚMEDAD</th>
  <th>MÍNIMO DE LUMINOSIDAD</th>
  <th>MÁXIMO DE LUMINOSIDAD</th>
  <th>MÍNIMO DE TEMPERATURA</th>
  <th>MÁXIMO DE TEMPERATURA</th>
  <th>TIEMPO DE CRECIMIENTO</th>
  <th>TIEMPO DE VIDA</th>
  <th>TIPO DE SEMBRADO</th>
  <th>IMAGEN</th>
  <th>TIPO DE CULTIVO</th>
@endsection

@section('cuerpo_tabla')
  @foreach($cultivos as $cultivo)
  <tr>
    <th style="font-weight: 400 !important;">{{ $cultivo->id }}</th>
    <th style="font-weight: 400 !important;">{{ $cultivo->nombre }}</th>
    <th style="font-weight: 400 !important;">{{ $cultivo->descripcion }}</th>
    <th style="font-weight: 400 !important;">{{ $cultivo->min_humedad }}</th>
    <th style="font-weight: 400 !important;">{{ $cultivo->max_humedad }}</th>
    <th style="font-weight: 400 !important;">{{ $cultivo->min_luminosidad }}</th>
    <th style="font-weight: 400 !important;">{{ $cultivo->max_luminosidad }}</th>
    <th style="font-weight: 400 !important;">{{ $cultivo->min_temperatura }}</th>
    <th style="font-weight: 400 !important;">{{ $cultivo->max_temperatura }}</th>
    <th style="font-weight: 400 !important;">{{ $cultivo->tiempo_crecimiento }}</th>
    <th style="font-weight: 400 !important;">{{ $cultivo->tiempo_vida }}</th>
    <th style="font-weight: 400 !important;">{{ $cultivo->tipo_sembrado }}</th>
    <th style="font-weight: 400 !important;">{{ $cultivo->imagen }}</th>
    <th style="font-weight: 400 !important;">{{ $cultivo->tipocultivo->tipo }}</th>
    <th style="display: flex; flex-direction: row; justify-content: flex-start;">
      <a href="{{ url('cultivo/'.$cultivo->id.'/edit') }}" class="btn btn-info btn-sm" style="margin-right: 5px;">Editar</a>
      <form onsubmit="return preguntar(event, 'formEliminar{{ $cultivo->id }}');" id="formEliminar{{ $cultivo->id }}" action="{{ url('cultivo/'.$cultivo->id) }}" method="post">
        @method("DELETE")
        @csrf
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirmar()">Eliminar</button>
      </form>
      <a href="{{ url('cultivo/'.$cultivo->id) }}" class="btn btn-warning btn-sm" style="margin-left: 5px; color: white;">Mostrar</a>
    </th>
  </tr>
  @endforeach
@endsection