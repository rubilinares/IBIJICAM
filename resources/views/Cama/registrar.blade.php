@extends('Layout/registros')

@section('title', 'Registrar Camas | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_cama', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Registrar Camas</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Camas</li>
@endsection

@section('form')
  <form action="{{ url('cama') }}" method="post">
    @csrf
    <input class="form-control mb-3" type="text" name="nombre" placeholder="Nombre" value="{{ old('nombre') }}" required>
    <input class="form-control mb-3" type="text" name="largo" placeholder="Largo" value="{{ old('largo') }}" required>
    <input class="form-control mb-3" type="text" name="ancho" placeholder="Ancho" value="{{ old('ancho') }}" required>
    <select name="invernadero_id" id="invernadero_id" class="form-control mb-3" required>
      <option value="">Seleccionar Invernadero</option>
      @foreach ( $invernaderos as $invernadero )
        <option value="{{ $invernadero->id }}">{{ $invernadero->nombre }}</option>
      @endforeach
    </select>
    <a href="{{ url('cama') }}" class="btn btn-secondary">Regresar</a>
    <button type="submit" class="btn btn-success">Guardar</button>
  </form>
@endsection