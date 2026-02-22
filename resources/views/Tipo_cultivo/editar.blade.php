@extends('Layout/edicion')

@section('title', 'Editar Tipos Cultivos | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('abrir_tipos', 'menu-open')
@section('activar_tipos', 'active')
@section('activar_tipo_cultivo', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Editar Tipos Cultivos</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Tipos Cultivos</li>
@endsection

@section('form')
  <form onsubmit="return preguntar(event, 'formEditar{{ $tipo_cultivo->id }}');" id="formEditar{{ $tipo_cultivo->id }}" action="{{ url('tipo_cultivo/'.$tipo_cultivo->id) }}" method="post">
    @method("PUT")
    @csrf
    <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
        <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $tipo_cultivo->id }}" readonly>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> TIPO </label>
        <input class="form-control mb-3" type="text" name="tipo" placeholder="Tipo" value="{{ $tipo_cultivo->tipo }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;"></div>
    </div>
    <a href="{{ url('tipo_cultivo') }}" class="btn btn-secondary">Regresar</a>
    <input type="submit" value="Actualizar" class="btn btn-info">
  </form>
@endsection