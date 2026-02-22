@extends('Layout/edicion')

@section('title', 'Editar Tipos Dispositivos Inteligentes | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('abrir_tipos', 'menu-open')
@section('activar_tipos', 'active')
@section('activar_tipo_disp_intel', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Editar Tipos Disps. Inteligs.</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Tipos Disps. Inteligs.</li>
@endsection

@section('form')
  <form onsubmit="return preguntar(event, 'formEditar{{ $tipo_disp_intel->id }}');" id="formEditar{{ $tipo_disp_intel->id }}" action="{{ url('tipo_disp_intel/'.$tipo_disp_intel->id) }}" method="post">
    @method("PUT")
    @csrf
    <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
        <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $tipo_disp_intel->id }}" readonly>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> TIPO </label>
        <input class="form-control mb-3" type="text" name="tipo" placeholder="Tipo" value="{{ $tipo_disp_intel->tipo }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;"></div>
    </div>
    <a href="{{ url('tipo_disp_intel') }}" class="btn btn-secondary">Regresar</a>
    <input type="submit" value="Actualizar" class="btn btn-info">
  </form>
@endsection