@extends('Layout/registros')

@section('title', 'Registrar Extras | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_extra', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Registrar Extras</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Extras</li>
@endsection

@section('form')
  <form action="{{ url('extra') }}" method="post">
    @csrf
    <input class="form-control mb-3" type="text" name="extra" placeholder="Extra" value="{{ old('extra') }}" required>
    <a href="{{ url('extra') }}" class="btn btn-secondary">Regresar</a>
    <button type="submit" class="btn btn-success">Guardar</button>
  </form>
@endsection