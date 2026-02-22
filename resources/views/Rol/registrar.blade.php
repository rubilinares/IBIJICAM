@extends('Layout/registros')

@section('title', 'Registrar Roles | BD_INVERNADERO')

@section('abrir_seguridad', 'menu-open')
@section('activar_seguridad', 'active')
@section('activar_rol', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Registrar Roles</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Roles</li>
@endsection

@section('form')
  <form action="{{ url('rol') }}" method="post">
    @csrf
    <input class="form-control mb-3" type="text" name="rol" placeholder="Rol" value="{{ old('rol') }}" required>
    <a href="{{ url('rol') }}" class="btn btn-secondary">Regresar</a>
    <button type="submit" class="btn btn-success">Guardar</button>
  </form>
@endsection