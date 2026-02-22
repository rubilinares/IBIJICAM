@extends('Layout/edicion')

@section('title', 'Editar Extras | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_extra', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Editar Extras</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Extras</li>
@endsection

@section('form')
  <form onsubmit="return preguntar(event, 'formEditar{{ $extra->id }}');" id="formEditar{{ $extra->id }}" action="{{ url('extra/'.$extra->id) }}" method="post">
    @method("PUT")
    @csrf
    <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
        <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $extra->id }}" readonly>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> EXTRA </label>
        <input class="form-control mb-3" type="text" name="extra" placeholder="Extra" value="{{ $extra->extra }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;"></div>
    </div>
    <a href="{{ url('extra') }}" class="btn btn-secondary">Regresar</a>
    <input type="submit" value="Actualizar" class="btn btn-info">
  </form>
@endsection