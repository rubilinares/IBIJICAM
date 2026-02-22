@extends('Layout/registros')

@section('title', 'Registrar Invernaderos | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_invernadero', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Registrar Invernaderos</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Invernaderos</li>
@endsection

@section('form')
  <form action="{{ url('invernadero') }}" method="post">
    @csrf
    <input class="form-control mb-3" type="text" name="nombre" placeholder="Nombre" value="{{ old('nombre') }}" required>
    <input class="form-control mb-3" type="text" name="longitud" placeholder="Longitud" value="{{ old('longitud') }}" required>
    <input class="form-control mb-3" type="text" name="latitud" placeholder="Latitud" value="{{ old('latitud') }}" required>
    <input class="form-control mb-3" type="text" name="ancho" placeholder="Ancho" value="{{ old('ancho') }}" required>
    <input class="form-control mb-3" type="text" name="alto" placeholder="Alto" value="{{ old('alto') }}" required>
    <input class="form-control mb-3" type="text" name="largo" placeholder="Largo" value="{{ old('largo') }}" required>
    <input class="form-control mb-3" type="text" name="descripcion" placeholder="Descripción" value="{{ old('descripcion') }}" required>
    <a href="{{ url('invernadero') }}" class="btn btn-secondary">Regresar</a>
    <button type="submit" class="btn btn-success">Guardar</button>
  </form>
@endsection