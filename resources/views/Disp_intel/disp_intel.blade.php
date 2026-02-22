@extends('Layout/vista')

@section('title', 'Dispositivo Inteligente | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_disp_intel', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Tabla Disps. Inteligentes</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Disps. Inteligentes</li>
@endsection

@section('titulo_tabla', 'Disps. Inteligentes')

@section('select_registros')
  action="{{ url('disp_intel') }}"
@endsection

@section('boton_excel')
  href="{{ url('disp-intel-excel') }}" target="_blank"
@endsection

@section('boton_pdf')
  href="{{ url('disp-intel-pdf') }}" target="_blank"
@endsection

@section('boton_registrar')
  href="{{ url('disp_intel/create') }}"
@endsection

@section('columnas')
  <th>ID</th>
  <th>NOMBRE</th>
  <th>MODELO</th>
  <th>DESCRIPCIÓN</th>
  <th>ALCANCE</th>
  <th>TOPIC</th>
  <th>TIPO DISP. INTELIGENTE</th>
  <th>CAMA</th>
  <th>ESTADO</th>
@endsection

@section('cuerpo_tabla')
  @foreach($disps_intels as $disp_intel)
  <tr>
    <th style="font-weight: 400 !important;">{{ $disp_intel->id }}</th>
    <th style="font-weight: 400 !important;">{{ $disp_intel->nombre }}</th>
    <th style="font-weight: 400 !important;">{{ $disp_intel->modelo }}</th>
    <th style="font-weight: 400 !important;">{{ $disp_intel->descripcion }}</th>
    <th style="font-weight: 400 !important;">{{ $disp_intel->alcance }}</th>
    <th style="font-weight: 400 !important;">{{ $disp_intel->topic }}</th>
    <th style="font-weight: 400 !important;">{{ $disp_intel->tipodispintel->tipo }}</th>
    <th style="font-weight: 400 !important;">{{ $disp_intel->cama->nombre }}</th>
    <th style="font-weight: 400 !important;">{{ $disp_intel->estado->estado }}</th>
    <th style="display: flex; flex-direction: row; justify-content: flex-start;">
      <a href="{{ url('disp_intel/'.$disp_intel->id.'/edit') }}" class="btn btn-info btn-sm" style="margin-right: 5px;">Editar</a>
      <form onsubmit="return preguntar(event, 'formEliminar{{ $disp_intel->id }}');" id="formEliminar{{ $disp_intel->id }}" action="{{ url('disp_intel/'.$disp_intel->id) }}" method="post">
        @method("DELETE")
        @csrf
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirmar()">Eliminar</button>
      </form>
      <a href="{{ url('disp_intel/'.$disp_intel->id) }}" class="btn btn-warning btn-sm" style="margin-left: 5px; color: white;">Mostrar</a>
    </th>
  </tr>
  @endforeach
@endsection