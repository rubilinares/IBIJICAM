@extends('Layout/edicion')

@section('title', 'Editar Camas | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_cama', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Editar Camas</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Camas</li>
@endsection

@section('form')
  <form onsubmit="return preguntar(event, 'formEditar{{ $cama->id }}');" id="formEditar{{ $cama->id }}" action="{{ url('cama/'.$cama->id) }}" method="post">
    @method("PUT")
    @csrf
    <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
        <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $cama->id }}" readonly>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> NOMBRE </label>
        <input class="form-control mb-3" type="text" name="nombre" placeholder="Nombre" value="{{ $cama->nombre }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> LARGO </label>
        <input class="form-control mb-3" type="text" name="largo" placeholder="Largo" value="{{ $cama->largo }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ANCHO </label>
        <input class="form-control mb-3" type="text" name="ancho" placeholder="Ancho" value="{{ $cama->ancho }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> INVERNADERO </label>
        <select name="invernadero_id" id="invernadero_id" class="form-control mb-3" required>
          <option value="">Seleccionar Invernadero</option>
          @foreach ( $invernaderos as $invernadero )
            <option value="{{ $invernadero->id }}" @if ($invernadero->id == $cama->invernadero_id) {{ 'selected' }} @endif>{{ $invernadero->nombre }}</option>
          @endforeach
        </select>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;"></div>
    </div>
    <a href="{{ url('cama') }}" class="btn btn-secondary">Regresar</a>
    <input type="submit" value="Actualizar" class="btn btn-info">
  </form>
@endsection