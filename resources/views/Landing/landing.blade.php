@extends('Layout/vista')

@section('title', 'Landing | BD_INVERNADERO')

@section('abrir_menu_iot', 'menu-open')
@section('activar_menu_iot', 'active')
@section('activar_landing_page', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Tabla Landing Page</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Landing Page</li>
@endsection

@section('titulo_tabla', 'Landing Page')

@section('select_registros')
  action="{{ url('landing') }}"
@endsection

@section('boton_excel')
  href="{{ url('landing-excel') }}" target="_blank"
@endsection

@section('boton_pdf')
  href="{{ url('landing-pdf') }}" target="_blank"
@endsection

@section('boton_registrar')
  href="{{ url('landing/create') }}"
@endsection

@section('columnas')
  <th>ID</th>
  <th>IMAGEN</th>
  <th>TÍTULO</th>
  <th>DESCRIPCIÓN</th>
  <th>BOTÓN</th>
@endsection

@section('cuerpo_tabla')
  @foreach($landings as $landing)
  <tr>
    <th style="font-weight: 400 !important;">{{ $landing->id }}</th>
    <th style="font-weight: 400 !important;"><img src="image/{{ $landing->imagen }}" alt="{{ $landing->imagen }}" style="max-width: 60px; max-height: 50px; border-radius: 20%;"></th>
    <th style="font-weight: 400 !important;">{{ $landing->titulo }}</th>
    <th style="font-weight: 400 !important;">{{ $landing->descripcion }}</th>
    <th style="font-weight: 400 !important;">{{ $landing->boton }}</th>
    <th style="display: flex; flex-direction: row; justify-content: flex-start;">
      <a href="{{ url('landing/'.$landing->id.'/edit') }}" class="btn btn-info btn-sm" style="margin-right: 5px;">Editar</a>
      <form onsubmit="return preguntar(event, 'formEliminar{{ $landing->id }}');" id="formEliminar{{ $landing->id }}" action="{{ url('landing/'.$landing->id) }}" method="post">
        @method("DELETE")
        @csrf
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirmar()">Eliminar</button>
      </form>
      <a href="{{ url('landing/'.$landing->id) }}" class="btn btn-warning btn-sm" style="margin-left: 5px; color: white;">Mostrar</a>
    </th>
  </tr>
  @endforeach
@endsection