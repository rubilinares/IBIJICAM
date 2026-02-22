@extends('Layout/vista')

@section('title', 'Cultivo Cama | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_cultivo_cama', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Tabla Cultivos Camas</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Cultivos Camas</li>
@endsection

@section('titulo_tabla', 'Cultivos Camas')

@section('select_registros')
  action="{{ url('cultivo_cama') }}"
@endsection

@section('boton_excel')
  href="{{ url('cultivo-cama-excel') }}" target="_blank"
@endsection

@section('boton_pdf')
  href="{{ url('cultivo-cama-pdf') }}" target="_blank"
@endsection

@section('boton_registrar')
  href="{{ url('cultivo_cama/create') }}"
@endsection

@section('columnas')
  <th>ID</th>
  <th>FECHA DE SIEMBRA</th>
  <th>FECHA DE COSECHA</th>
  <th>UBICACIÓN DE LA CAMA</th>
  <th>CULTIVO</th>
  <th>CAMA</th>
@endsection

@section('cuerpo_tabla')
  @foreach($cultivos_camas as $cultivo_cama)
  <tr>
    <th style="font-weight: 400 !important;">{{ $cultivo_cama->id }}</th>
    <th style="font-weight: 400 !important;">{{ $cultivo_cama->fecha_siembra }}</th>
    <th style="font-weight: 400 !important;">{{ $cultivo_cama->fecha_cosecha }}</th>
    <th style="font-weight: 400 !important;">{{ $cultivo_cama->ubicacion_cama }}</th>
    <th style="font-weight: 400 !important;">{{ $cultivo_cama->cultivo->nombre }}</th>
    <th style="font-weight: 400 !important;">{{ $cultivo_cama->cama->nombre }}</th>
    <th style="display: flex; flex-direction: row; justify-content: flex-start;">
      <a href="{{ url('cultivo_cama/'.$cultivo_cama->id.'/edit') }}" class="btn btn-info btn-sm" style="margin-right: 5px;">Editar</a>
      <form onsubmit="return preguntar(event, 'formEliminar{{ $cultivo_cama->id }}');" id="formEliminar{{ $cultivo_cama->id }}" action="{{ url('cultivo_cama/'.$cultivo_cama->id) }}" method="post">
        @method("DELETE")
        @csrf
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirmar()">Eliminar</button>
      </form>
      <a href="{{ url('cultivo_cama/'.$cultivo_cama->id) }}" class="btn btn-warning btn-sm" style="margin-left: 5px; color: white;">Mostrar</a>
    </th>
  </tr>
  @endforeach
@endsection