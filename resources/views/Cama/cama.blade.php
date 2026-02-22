@extends('Layout/vista')

@section('title', 'Cama | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_cama', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Tabla Camas</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Camas</li>
@endsection

@section('titulo_tabla', 'Camas')

@section('select_registros')
  action="{{ url('cama') }}"
@endsection

@section('boton_excel')
  href="{{ url('cama-excel') }}" target="_blank"
@endsection

@section('boton_pdf')
  href="{{ url('cama-pdf') }}" target="_blank"
@endsection

@section('boton_registrar')
  href="{{ url('cama/create') }}"
@endsection

@section('columnas')
  <th>ID</th>
  <th>NOMBRE</th>
  <th>LARGO</th>
  <th>ANCHO</th>
  <th>INVERNADERO</th>
@endsection

@section('cuerpo_tabla')
  @foreach($camas as $cama)
  <tr>
    <th style="font-weight: 400 !important;">{{ $cama->id }}</th>
    <th style="font-weight: 400 !important;">{{ $cama->nombre }}</th>
    <th style="font-weight: 400 !important;">{{ $cama->largo }}</th>
    <th style="font-weight: 400 !important;">{{ $cama->ancho }}</th>
    <th style="font-weight: 400 !important;">{{ $cama->invernadero->nombre }}</th>
    <th style="display: flex; flex-direction: row; justify-content: flex-start;">
      <a href="{{ url('cama/'.$cama->id.'/edit') }}" class="btn btn-info btn-sm" style="margin-right: 5px;">Editar</a>
      <form onsubmit="return preguntar(event, 'formEliminar{{ $cama->id }}');" id="formEliminar{{ $cama->id }}" action="{{ url('cama/'.$cama->id) }}" method="post">
        @method("DELETE")
        @csrf
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirmar()">Eliminar</button>
      </form>
      <a href="{{ url('cama/'.$cama->id) }}" class="btn btn-warning btn-sm" style="margin-left: 5px; color: white;">Mostrar</a>
    </th>
  </tr>
  @endforeach
@endsection