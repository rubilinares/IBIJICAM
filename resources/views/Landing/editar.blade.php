@extends('Layout/edicion')

@section('title', 'Editar Landing | BD_INVERNADERO')

@section('abrir_menu_iot', 'menu-open')
@section('activar_menu_iot', 'active')
@section('activar_landing_page', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Editar Landing</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Landing</li>
@endsection

@section('form')
  <form onsubmit="return preguntar(event, 'formEditar{{ $landing->id }}');" id="formEditar{{ $landing->id }}" action="{{ url('landing/'.$landing->id) }}" method="post" enctype="multipart/form-data">
    @method("PUT")
    @csrf
    <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
        <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $landing->id }}" readonly>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 350px !important; margin-bottom: 10px;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> IMAGEN </label>
        <label class="form-control" style="border: dashed; cursor: pointer; text-align: center; height: 170px;">
          <img src="../../image/{{ $landing->imagen }}" id="imagen" style="max-width: 80px; max-height: 80px; border-radius: 20%;">
          <input type="file" name="imagen" id="input_imagen" placeholder="Imagen" accept="image/*" value="{{ $landing->imagen }}" hidden>
          <p style="margin-bottom: 0;">Cambiar Imagen</p>
          <div class="form-control" style="margin-bottom: 0; display: flex; flex-direction: row; justify-content: space-around;">
            <p id="nombre_imagen">Nombre: </p>
            <p id="peso_imagen">Tamaño: </p>
          </div>
        </label>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> TÍTULO </label>
        <input class="form-control mb-3" type="text" name="titulo" placeholder="Título" value="{{ $landing->titulo }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> DESCRIPCIÓN </label>
        <input class="form-control mb-3" type="text" name="descripcion" placeholder="Descripción" value="{{ $landing->descripcion }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> BOTÓN </label>
        <input class="form-control mb-3" type="text" name="boton" placeholder="Botón" value="{{ $landing->boton }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;"></div>
    </div>
    <a href="{{ url('landing') }}" class="btn btn-secondary">Regresar</a>
    <input type="submit" value="Actualizar" class="btn btn-info">
  </form>
@endsection

@section('mas')
  <script>
    var link = `<?php echo "../../image/$landing->imagen"; ?>`;
  </script>
  @include('Layout/Includes/imagen')
@endsection