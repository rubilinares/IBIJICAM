@extends('Layout/vista')

@section('title', 'Estado | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_estado', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Tabla Estados</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Estados</li>
@endsection

@section('titulo_tabla', 'Estados')

@section('select_registros')
  action="{{ url('estado') }}"
@endsection

@section('boton_excel')
  href="{{ url('estado-excel') }}" target="_blank"
@endsection

@section('boton_pdf')
  href="{{ url('estado-pdf') }}" target="_blank"
@endsection

@section('boton_registrar')
  href="{{ url('estado/create') }}"
@endsection

@section('columnas')
  <th>ID</th>
  <th>ESTADO</th>
@endsection

@section('cuerpo_tabla')
  @foreach($estados as $estado)
  <tr>
    <th style="font-weight: 400 !important;">{{ $estado->id }}</th>
    <th style="font-weight: 400 !important;">{{ $estado->estado }}</th>
    <th style="display: flex; flex-direction: row; justify-content: flex-start;">
      <a href="{{ url('estado/'.$estado->id.'/edit') }}" class="btn btn-info btn-sm" style="margin-right: 5px;">Editar</a>
      <form onsubmit="return preguntar(event, 'formEliminar{{ $estado->id }}');" id="formEliminar{{ $estado->id }}" action="{{ url('estado/'.$estado->id) }}" method="post">
        @method("DELETE")
        @csrf
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirmar()">Eliminar</button>
      </form>
      <a href="{{ url('estado/'.$estado->id) }}" class="btn btn-warning btn-sm" style="margin-left: 5px; color: white;">Mostrar</a>
    </th>
  </tr>
  @endforeach
@endsection