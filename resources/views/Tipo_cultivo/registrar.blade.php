@extends('Layout/registros')

@section('title', 'Registrar Tipos Cultivos | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('abrir_tipos', 'menu-open')
@section('activar_tipos', 'active')
@section('activar_tipo_cultivo', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Registrar Tipos Cultivos</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Tipos Cultivos</li>
@endsection

@section('form')
  <form action="{{ url('tipo_cultivo') }}" method="post">
    @csrf
    <input class="form-control mb-3" type="text" name="tipo" placeholder="Tipo" value="{{ old('tipo') }}" required>
    <a href="{{ url('tipo_cultivo') }}" class="btn btn-secondary">Regresar</a>
    <button type="submit" class="btn btn-success">Guardar</button>
  </form>
@endsection