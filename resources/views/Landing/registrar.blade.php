@extends('Layout/registros')

@section('title', 'Registrar Landing | BD_INVERNADERO')

@section('abrir_menu_iot', 'menu-open')
@section('activar_menu_iot', 'active')
@section('activar_landing_page', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Registrar Landing Page</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Page</li>
@endsection

@section('form')
  <form action="{{ url('landing') }}" method="post" enctype="multipart/form-data">
    @csrf
    <label class="form-control col-12 mb-3 h-75" style="border: dashed; cursor: pointer; text-align: center;">
      <img src="../image/default/usuario.png" id="imagen" style="max-width: 100px; max-height: 100px; border-radius: 20%;">
      <input type="file" name="imagen" id="input_imagen" placeholder="Imagen" value="{{ old('imagen') }}" hidden>
      <p style="margin-bottom: 0;">Seleccionar Imagen</p>
      <div class="form-control" style="margin-bottom: 0; display: flex; flex-direction: row; justify-content: space-around;">
        <p id="nombre_imagen">Nombre: </p>
        <p id="peso_imagen">Tamaño: </p>
      </div>
    </label>
    <input class="form-control mb-3" type="text" name="titulo" placeholder="Título" value="{{ old('titulo') }}" required>
    <input class="form-control mb-3" type="text" name="descripcion" placeholder="Descripción" value="{{ old('descripcion') }}" required>
    <input class="form-control mb-3" type="text" name="boton" placeholder="Botón" value="{{ old('boton') }}" required>
    <a href="{{ url('landing') }}" class="btn btn-secondary">Regresar</a>
    <button type="submit" class="btn btn-success">Guardar</button>
  </form>
@endsection

@section('mas')
  @include('Layout/Includes/imagen')
@endsection