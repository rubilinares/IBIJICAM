@extends('Layout/edicion')

@section('title', 'Editar Tipos Sensores | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('abrir_tipos', 'menu-open')
@section('activar_tipos', 'active')
@section('activar_tipo_sensor', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Editar Tipos Sensores</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Tipos Sensores</li>
@endsection

@section('form')
  <form onsubmit="return preguntar(event, 'formEditar{{ $tipo_sensor->id }}');" id="formEditar{{ $tipo_sensor->id }}" action="{{ url('tipo_sensor/'.$tipo_sensor->id) }}" method="post">
    @method("PUT")
    @csrf
    <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
        <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $tipo_sensor->id }}" readonly>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> TIPO </label>
        <input class="form-control mb-3" type="text" name="tipo" placeholder="Tipo" value="{{ $tipo_sensor->tipo }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;"></div>
    </div>
    <a href="{{ url('tipo_sensor') }}" class="btn btn-secondary">Regresar</a>
    <input type="submit" value="Actualizar" class="btn btn-info">
  </form>
@endsection