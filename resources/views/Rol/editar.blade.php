@extends('Layout/edicion')

@section('title', 'Editar Roles | BD_INVERNADERO')

@section('abrir_seguridad', 'menu-open')
@section('activar_seguridad', 'active')
@section('activar_rol', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Editar Roles</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Roles</li>
@endsection

@section('form')
  <form onsubmit="return preguntar(event, 'formEditar{{ $rol->id }}');" id="formEditar{{ $rol->id }}" action="{{ url('rol/'.$rol->id) }}" method="post" enctype="multipart/form-data">
    @method("PUT")
    @csrf
    <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
        <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $rol->id }}" readonly>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ROL </label>
        <input class="form-control mb-3" type="text" name="rol" placeholder="Rol" value="{{ $rol->rol }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;"></div>
    </div>
    <a href="{{ url('rol') }}" class="btn btn-secondary">Regresar</a>
    <input type="submit" value="Actualizar" class="btn btn-info">
  </form>
@endsection