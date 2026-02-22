@extends('Layout/vista')

@section('title', 'Rol | BD_INVERNADERO')

@section('abrir_seguridad', 'menu-open')
@section('activar_seguridad', 'active')
@section('activar_rol', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Tabla Roles</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Roles</li>
@endsection

@section('titulo_tabla', 'Roles')

@section('select_registros')
  action="{{ url('rol') }}"
@endsection

@section('boton_excel')
  href="{{ url('rol-excel') }}" target="_blank"
@endsection

@section('boton_pdf')
  href="{{ url('rol-pdf') }}" target="_blank"
@endsection

@section('boton_registrar')
  href="{{ url('rol/create') }}"
@endsection

@section('columnas')
  <th>ID</th>
  <th>ROL</th>
@endsection

@section('cuerpo_tabla')
  @foreach($roles as $rol)
  <tr>
    <th style="font-weight: 400 !important;">{{ $rol->id }}</th>
    <th style="font-weight: 400 !important;">{{ $rol->rol }}</th>
    <th style="display: flex; flex-direction: row; justify-content: flex-start;">
      <a href="{{ url('rol/'.$rol->id.'/edit') }}" class="btn btn-info btn-sm" style="margin-right: 5px;">Editar</a>
      <form onsubmit="return preguntar(event, 'formEliminar{{ $rol->id }}');" id="formEliminar{{ $rol->id }}" action="{{ url('rol/'.$rol->id) }}" method="post">
        @method("DELETE")
        @csrf
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirmar()">Eliminar</button>
      </form>
      <a href="{{ url('rol/'.$rol->id) }}" class="btn btn-warning btn-sm" style="margin-left: 5px; color: white;">Mostrar</a>
    </th>
  </tr>
  @endforeach
@endsection