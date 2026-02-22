@extends('Layout/vista')

@section('title', 'Permiso | BD_INVERNADERO')

@section('abrir_seguridad', 'menu-open')
@section('activar_seguridad', 'active')
@section('activar_permiso', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Tabla Permisos</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Permisos</li>
@endsection

@section('titulo_tabla', 'Permisos')

@section('select_registros')
  action="{{ url('permiso') }}"
@endsection

@section('boton_excel')
  href="{{ url('permiso-excel') }}" target="_blank"
@endsection

@section('boton_pdf')
  href="{{ url('permiso-pdf') }}" target="_blank"
@endsection

@section('boton_registrar')
  href="{{ url('permiso/create') }}"
@endsection

@section('columnas')
  <th>ID</th>
  <th>PERMISO</th>
  <th>DESCRIPCIÓN</th>
  <th>CATEGORÍA</th>
  <th>MODULO</th>
@endsection

@section('cuerpo_tabla')
  @foreach($permisos as $permiso)
  <tr>
    <th style="font-weight: 400 !important;">{{ $permiso->id }}</th>
    <th style="font-weight: 400 !important;">{{ $permiso->permiso }}</th>
    <th style="font-weight: 400 !important;">{{ $permiso->descripcion }}</th>
    <th style="font-weight: 400 !important;">{{ $permiso->categoria->categoria }}</th>
    <th style="font-weight: 400 !important;">{{ $permiso->modulo->modulo }}</th>
    <th style="display: flex; flex-direction: row; justify-content: flex-start;">
      <a href="{{ url('permiso/'.$permiso->id.'/edit') }}" class="btn btn-info btn-sm" style="margin-right: 5px;">Editar</a>
      <form onsubmit="return preguntar(event, 'formEliminar{{ $permiso->id }}');" id="formEliminar{{ $permiso->id }}" action="{{ url('permiso/'.$permiso->id) }}" method="post">
        @method("DELETE")
        @csrf
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirmar()">Eliminar</button>
      </form>
      <a href="{{ url('permiso/'.$permiso->id) }}" class="btn btn-warning btn-sm" style="margin-left: 5px; color: white;">Mostrar</a>
    </th>
  </tr>
  @endforeach
@endsection