@extends('Layout/edicion')

@section('title', 'Editar Cultivos Camas | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_cultivo_cama', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Editar Cultivos Camas</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Cultivos Camas</li>
@endsection

@section('form')
  <form onsubmit="return preguntar(event, 'formEditar{{ $cultivo_cama->id }}');" id="formEditar{{ $cultivo_cama->id }}" action="{{ url('cultivo_cama/'.$cultivo_cama->id) }}" method="post">
    @method("PUT")
    @csrf
    <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
        <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $cultivo_cama->id }}" readonly>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> FECHA DE SIEMBRA </label>
        <input class="form-control mb-3" type="text" name="fecha_siembra" placeholder="Fecha de Siembra" value="{{ $cultivo_cama->fecha_siembra }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> FECHA DE COSECHA </label>
        <input class="form-control mb-3" type="text" name="fecha_cosecha" placeholder="Fecha de Cosecha" value="{{ $cultivo_cama->fecha_cosecha }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> UBICACIÓN DE LA CAMA </label>
        <input class="form-control mb-3" type="text" name="ubicacion_cama" placeholder="Ubicación de la Cama" value="{{ $cultivo_cama->ubicacion_cama }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> CULTIVO </label>
        <select name="cultivo_id" id="cultivo_id" class="form-control mb-3" required>
          <option value="">Seleccionar Cultivo</option>
          @foreach ( $cultivos as $cultivo )
            <option value="{{ $cultivo->id }}" @if ($cultivo->id == $cultivo_cama->cultivo_id) {{ 'selected' }} @endif>{{ $cultivo->nombre }}</option>
          @endforeach
        </select>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> CAMA </label>
        <select name="cama_id" id="cama_id" class="form-control mb-3" required>
          <option value="">Seleccionar Cama</option>
          @foreach ( $camas as $cama )
            <option value="{{ $cama->id }}" @if ($cama->id == $cultivo_cama->cama_id) {{ 'selected' }} @endif>{{ $cama->nombre }}</option>
          @endforeach
        </select>
        <!-- @php /* <input class="form-control mb-3" type="text" name="tipo_cultivo_id" placeholder="tipo_cultivo" value="{{ $cultivo_cama->tipo_cultivo_id }}" required> */ @endphp -->
      </div>
    </div>
    <a href="{{ url('cultivo_cama') }}" class="btn btn-secondary">Regresar</a>
    <input type="submit" value="Actualizar" class="btn btn-info">
  </form>
@endsection