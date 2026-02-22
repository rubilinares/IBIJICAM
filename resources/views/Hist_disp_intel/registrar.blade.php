@extends('Layout/registros')

@section('title', 'Registrar Historial Dispositivos Inteligentes | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_hist_disp_intel', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Registrar Historial Disps. Inteligs.</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Historial Disps. Inteligs.</li>
@endsection

@section('form')
  <form action="{{ url('hist_disp_intel') }}" method="post">
    @csrf
    <input class="form-control mb-3" type="date" name="fecha_inicio" placeholder="Fecha de Inicio" value="{{ old('fecha_inicio') }}" required>
    <input class="form-control mb-3" type="time" name="hora" placeholder="Hora" value="{{ old('hora') }}" required>
    <input class="form-control mb-3" type="text" name="valor" placeholder="Valor" value="{{ old('valor') }}" required>
    <select name="disp_intel_id" id="disp_intel_id" class="form-control mb-3" required>
      <option value="">Seleccionar Disp. Inteligente</option>
      @foreach ( $disps_intels as $disp_intel )
        <option value="{{ $disp_intel->id }}">{{ $disp_intel->nombre }}</option>
      @endforeach
    </select>
    <a href="{{ url('hist_disp_intel') }}" class="btn btn-secondary">Regresar</a>
    <button type="submit" class="btn btn-success">Guardar</button>
  </form>
@endsection