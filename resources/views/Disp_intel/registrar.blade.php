@extends('Layout/registros')

@section('title', 'Registrar Dispositivos Inteligentes | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_disp_intel', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Registrar Disps. Inteligentes</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Disps. Inteligentes</li>
@endsection

@section('form')
  <form action="{{ url('disp_intel') }}" method="post">
    @csrf
    <input class="form-control mb-3" type="text" name="nombre" placeholder="Nombre" value="{{ old('nombre') }}" required>
    <input class="form-control mb-3" type="text" name="modelo" placeholder="Modelo" value="{{ old('modelo') }}" required>
    <input class="form-control mb-3" type="text" name="descripcion" placeholder="Descripción" value="{{ old('descripcion') }}" required>
    <input class="form-control mb-3" type="text" name="alcance" placeholder="Alcance" value="{{ old('alcance') }}" required>
    <input class="form-control mb-3" type="text" name="topic" placeholder="Topic" value="{{ old('topic') }}" required>
    <select name="tipo_disp_intel_id" id="tipo_disp_intel_id" class="form-control mb-3" required>
      <option value="">Seleccionar Tipo Disp. Inteligente</option>
      @foreach ( $tipos_disps_intels as $tipo_disp_intel )
        <option value="{{ $tipo_disp_intel->id }}">{{ $tipo_disp_intel->tipo }}</option>
      @endforeach
    </select>
    <select name="cama_id" id="cama_id" class="form-control mb-3" required>
      <option value="">Seleccionar Cama</option>
      @foreach ( $camas as $cama )
        <option value="{{ $cama->id }}">{{ $cama->nombre }}</option>
      @endforeach
    </select>
    <select name="estado_id" id="estado_id" class="form-control mb-3" required>
      <option value="">Seleccionar Estado</option>
      @foreach ( $estados as $estado )
        <option value="{{ $estado->id }}">{{ $estado->estado }}</option>
      @endforeach
    </select>
    <!-- @php /* <input class="form-control mb-3" type="text" name="invernadero_id" placeholder="Invernadero" value="{{ old('invernadero_id') }}" required> */ @endphp -->
    <a href="{{ url('disp_intel') }}" class="btn btn-secondary">Regresar</a>
    <button type="submit" class="btn btn-success">Guardar</button>
  </form>
@endsection