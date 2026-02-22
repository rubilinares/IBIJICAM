@extends('Layout/vista')

@section('title', 'Tipo Dispositivo Inteligente | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('abrir_tipos', 'menu-open')
@section('activar_tipos', 'active')
@section('activar_tipo_disp_intel', 'active bg-success')

@section('titulo_pagina')
  <h1 class="m-0">Tabla Tipos Disps. Inteligs.</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Tipos Disps. Inteligs.</li>
@endsection

@section('titulo_tabla', 'Tipos Disps. Inteligs.')

@section('select_registros')
  action="{{ url('tipo_disp_intel') }}"
@endsection

@section('boton_excel')
  href="{{ url('tipo-disp-intel-excel') }}" target="_blank"
@endsection

@section('boton_pdf')
  href="{{ url('tipo-disp-intel-pdf') }}" target="_blank"
@endsection

@section('boton_registrar')
  href="{{ url('tipo_disp_intel/create') }}"
@endsection

@section('columnas')
  <th>ID</th>
  <th>TIPO</th>
@endsection

@section('cuerpo_tabla')
  @foreach($tipos_disps_intels as $tipo_disp_intel)
  <tr>
    <th style="font-weight: 400 !important;">{{ $tipo_disp_intel->id }}</th>
    <th style="font-weight: 400 !important;">{{ $tipo_disp_intel->tipo }}</th>
    <th style="display: flex; flex-direction: row; justify-content: flex-start;">
      <a href="{{ url('tipo_disp_intel/'.$tipo_disp_intel->id.'/edit') }}" class="btn btn-info btn-sm" style="margin-right: 5px;">Editar</a>
      <form onsubmit="return preguntar(event, 'formEliminar{{ $tipo_disp_intel->id }}');" id="formEliminar{{ $tipo_disp_intel->id }}" action="{{ url('tipo_disp_intel/'.$tipo_disp_intel->id) }}" method="post">
        @method("DELETE")
        @csrf
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirmar()">Eliminar</button>
      </form>
      <a href="{{ url('tipo_disp_intel/'.$tipo_disp_intel->id) }}" class="btn btn-warning btn-sm" style="margin-left: 5px; color: white;">Mostrar</a>
    </th>
  </tr>
  @endforeach
@endsection