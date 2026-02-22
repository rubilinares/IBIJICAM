@extends('Layout/edicion')

@section('title', 'Editar Invernaderos | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_invernadero', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Editar Invernaderos</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Invernaderos</li>
@endsection

@section('form')
  <form onsubmit="return preguntar(event, 'formEditar{{ $invernadero->id }}');" id="formEditar{{ $invernadero->id }}" action="{{ url('invernadero/'.$invernadero->id) }}" method="post">
    @method("PUT")
    @csrf
    <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
        <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $invernadero->id }}" readonly>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> NOMBRE </label>
        <input class="form-control mb-3" type="text" name="nombre" placeholder="Nombre" value="{{ $invernadero->nombre }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> LONGITUD </label>
        <input class="form-control mb-3" type="text" name="longitud" placeholder="Longitud" value="{{ $invernadero->longitud }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> LATITUD </label>
        <input class="form-control mb-3" type="text" name="latitud" placeholder="Latitud" value="{{ $invernadero->latitud }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ANCHO </label>
        <input class="form-control mb-3" type="text" name="ancho" placeholder="Ancho" value="{{ $invernadero->ancho }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ALTO </label>
        <input class="form-control mb-3" type="text" name="alto" placeholder="Alto" value="{{ $invernadero->alto }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> LARGO </label>
        <input class="form-control mb-3" type="text" name="largo" placeholder="Largo" value="{{ $invernadero->largo }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> DESCRIPCIÓN </label>
        <input class="form-control mb-3" type="text" name="descripcion" placeholder="Descripción" value="{{ $invernadero->descripcion }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;"></div>
    </div>
    <a href="{{ url('invernadero') }}" class="btn btn-secondary">Regresar</a>
    <input type="submit" value="Actualizar" class="btn btn-info">
  </form>
@endsection