@extends('Layout/vista')

@section('title', 'Historial Dispositivo Inteligente | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_hist_disp_intel', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Tabla Historial Disps. Inteligs.</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Historial Disps. Inteligs.</li>
@endsection

@section('titulo_tabla', 'Historial Disps. Inteligs.')

@section('select_registros')
  action="{{ url('hist_disp_intel') }}"
@endsection

@section('boton_excel')
  href="{{ url('hist-disp-intel-excel') }}" target="_blank"
@endsection

@section('boton_pdf')
  href="{{ url('hist-disp-intel-pdf') }}" target="_blank"
@endsection

@section('boton_registrar')
  href="{{ url('hist_disp_intel/create') }}"
@endsection

@section('columnas')
  <th>ID</th>
  <th>FECHA DE INICIO</th>
  <th>HORA</th>
  <th>VALOR</th>
  <th>DISP. INTELIGENTE</th>
@endsection

@section('cuerpo_tabla')
  @foreach($histos_disps_intels as $hist_disp_intel)
  <tr>
    <th style="font-weight: 400 !important;">{{ $hist_disp_intel->id }}</th>
    <th style="font-weight: 400 !important;">{{ $hist_disp_intel->fecha_inicio }}</th>
    <th style="font-weight: 400 !important;">{{ $hist_disp_intel->hora }}</th>
    <th style="font-weight: 400 !important;">{{ $hist_disp_intel->valor }}</th>
    <th style="font-weight: 400 !important;">{{ $hist_disp_intel->dispintel->nombre }}</th>
    <th style="display: flex; flex-direction: row; justify-content: flex-start;">
      <a href="{{ url('hist_disp_intel/'.$hist_disp_intel->id.'/edit') }}" class="btn btn-info btn-sm" style="margin-right: 5px;">Editar</a>
      <form onsubmit="return preguntar(event, 'formEliminar{{ $hist_disp_intel->id }}');" id="formEliminar{{ $hist_disp_intel->id }}" action="{{ url('hist_disp_intel/'.$hist_disp_intel->id) }}" method="post">
        @method("DELETE")
        @csrf
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirmar()">Eliminar</button>
      </form>
      <a href="{{ url('hist_disp_intel/'.$hist_disp_intel->id) }}" class="btn btn-warning btn-sm" style="margin-left: 5px; color: white;">Mostrar</a>
    </th>
  </tr>
  @endforeach
@endsection