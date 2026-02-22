@extends('Layout/edicion')

@section('title', 'Editar Usuarios | BD_INVERNADERO')

@section('abrir_seguridad', 'menu-open')
@section('activar_seguridad', 'active')
@section('activar_usuario', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Editar Usuarios</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Usuarios</li>
@endsection

@section('form')
  <form onsubmit="return preguntar(event, 'formEditar{{ $usuario->id }}');" id="formEditar{{ $usuario->id }}" action="{{ url('usuario/'.$usuario->id) }}" method="post" enctype="multipart/form-data">
    @method("PUT")
    @csrf
    <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
        <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $usuario->id }}" readonly>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 350px !important; margin-bottom: 10px;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> IMAGEN </label>
        <label class="form-control" style="border: dashed; cursor: pointer; text-align: center; height: 170px;">
          <img src="../../image/{{ $usuario->image }}" id="imagen" style="max-width: 80px; max-height: 80px; border-radius: 20%;">
          <input type="file" name="image" id="input_imagen" placeholder="Imagen" accept="image/*" value="{{ $usuario->image }}" hidden>
          <p style="margin-bottom: 0;">Cambiar Imagen</p>
          <div class="form-control" style="margin-bottom: 0; display: flex; flex-direction: row; justify-content: space-around;">
            <p id="nombre_imagen">Nombre: </p>
            <p id="peso_imagen">Tamaño: </p>
          </div>
        </label>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> USUARIO </label>
        <input class="form-control mb-3" type="text" name="user" placeholder="Usuario" value="{{ $usuario->user }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> CORREO </label>
        <input class="form-control mb-3" type="text" name="email" placeholder="Correo" value="{{ $usuario->email }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ROL </label>
        <select name="rol_id" id="rol_id" class="form-control mb-3" required>
          <option value="">Seleccionar Rol</option>
          @foreach ( $roles as $rol )
            <option value="{{ $rol->id }}" @if ($rol->id == $usuario->rol_id) {{ 'selected' }} @endif>{{ $rol->rol }}</option>
          @endforeach
        </select>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;"></div>
    </div>
    <a href="{{ url('usuario') }}" class="btn btn-secondary">Regresar</a>
    <input type="submit" value="Actualizar" class="btn btn-info">
  </form>
@endsection

@section('mas')
  <script>
    var link = `<?php echo "../../image/$usuario->image"; ?>`;
  </script>
  @include('Layout/Includes/imagen')
@endsection