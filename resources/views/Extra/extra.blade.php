@extends('Layout/vista')

@section('title', 'Extra | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_extra', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Tabla Extras</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Extras</li>
@endsection

@section('titulo_tabla', 'Extras')

@section('select_registros')
  action="{{ url('extra') }}"
@endsection

@section('boton_excel')
  href="{{ url('extra-excel') }}" target="_blank"
@endsection

@section('boton_pdf')
  href="{{ url('extra-pdf') }}" target="_blank"
@endsection

@section('boton_registrar')
  href="{{ url('extra/create') }}"
@endsection

@section('columnas')
  <th>ID</th>
  <th>EXTRA</th>
@endsection

@section('cuerpo_tabla')
  @foreach($extras as $extra)
  <tr>
    <th style="font-weight: 400 !important;">{{ $extra->id }}</th>
    <th style="font-weight: 400 !important;">{{ $extra->extra }}</th>
    <th style="display: flex; flex-direction: row; justify-content: flex-start;">
      <a href="{{ url('extra/'.$extra->id.'/edit') }}" class="btn btn-info btn-sm" style="margin-right: 5px;">Editar</a>
      <form onsubmit="return preguntar(event, 'formEliminar{{ $extra->id }}');" id="formEliminar{{ $extra->id }}" action="{{ url('extra/'.$extra->id) }}" method="post">
        @method("DELETE")
        @csrf
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirmar()">Eliminar</button>
      </form>
      <a href="{{ url('extra/'.$extra->id) }}" class="btn btn-warning btn-sm" style="margin-left: 5px; color: white;">Mostrar</a>
    </th>
  </tr>
  @endforeach
@endsection