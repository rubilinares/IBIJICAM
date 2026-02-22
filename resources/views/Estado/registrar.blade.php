@extends('Layout/registros')

@section('title', 'Registrar Estados | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_estado', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Registrar Estados</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Estados</li>
@endsection

@section('form')
  <form action="{{ url('estado') }}" method="post">
    @csrf
    <input class="form-control mb-3" type="text" name="estado" placeholder="Estado" value="{{ old('estado') }}" required>
    <a href="{{ url('estado') }}" class="btn btn-secondary">Regresar</a>
    <button type="submit" class="btn btn-success">Guardar</button>
  </form>
@endsection