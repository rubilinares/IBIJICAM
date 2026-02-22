@extends('Layout/registros')

@section('title', 'Registrar Cultivos Camas | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_cultivo_cama', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Registrar Cultivos Camas</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Cultivos Camas</li>
@endsection

@section('form')
  <form action="{{ url('cultivo_cama') }}" method="post">
    @csrf
    <input class="form-control mb-3" type="date" name="fecha_siembra" placeholder="Fecha de Siembra" value="{{ old('fecha_siembra') }}" required>
    <input class="form-control mb-3" type="date" name="fecha_cosecha" placeholder="Fecha de Cosecha" value="{{ old('fecha_cosecha') }}" required>
    <input class="form-control mb-3" type="text" name="ubicacion_cama" placeholder="Ubicación de la Cama" value="{{ old('ubicacion_cama') }}" required>
    <select name="cultivo_id" id="cultivo_id" class="form-control mb-3" required>  
      <option value="">Seleccionar Cultivo</option>
      @foreach ( $cultivos as $cultivo )
        <option value="{{ $cultivo->id }}">{{ $cultivo->nombre }}</option>
      @endforeach
    </select>
    <select name="cama_id" id="cama_id" class="form-control mb-3" required>  
      <option value="">Seleccionar Cama</option>
      @foreach ( $camas as $cama )
        <option value="{{ $cama->id }}">{{ $cama->nombre }}</option>
      @endforeach
    </select>
    <a href="{{ url('cultivo_cama') }}" class="btn btn-secondary">Regresar</a>
    <button type="submit" class="btn btn-success">Guardar</button>
  </form>
@endsection