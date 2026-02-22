@extends('Layout/edicion')

@section('title', 'Editar Camas Sensores | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_cama_sensor', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Editar Camas Sensores</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Camas Sensores</li>
@endsection

@section('form')
  <form onsubmit="return preguntar(event, 'formEditar{{ $cama_sensor->id }}');" id="formEditar{{ $cama_sensor->id }}" action="{{ url('cama_sensor/'.$cama_sensor->id) }}" method="post">
    @method("PUT")
    @csrf
    <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
        <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $cama_sensor->id }}" readonly>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> FECHA DE INSTALACIÓN </label>
        <input class="form-control mb-3" type="text" name="fecha_instalacion" placeholder="Fecha de Instalación" value="{{ $cama_sensor->fecha_instalacion }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> CAMA </label>
        <select name="cama_id" id="cama_id" class="form-control mb-3" required>
          <option value="">Seleccionar Cama</option>
          @foreach ( $camas as $cama )
            <option value="{{ $cama->id }}" @if ($cama->id == $cama_sensor->cama_id) {{ 'selected' }} @endif>{{ $cama->nombre }}</option>
          @endforeach
        </select>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> SENSOR </label>
        <select name="sensor_id" id="sensor_id" class="form-control mb-3" required>
          <option value="">Seleccionar Sensor</option>
          @foreach ( $sensores as $sensor )
            <option value="{{ $sensor->id }}" @if ($sensor->id == $cama_sensor->sensor_id) {{ 'selected' }} @endif>{{ $sensor->nombre }}</option>
          @endforeach
        </select>
        <!-- @php /* <input class="form-control mb-3" type="text" name="tipo_cultivo_id" placeholder="tipo_cultivo" value="{{ $cultivo_cama->tipo_cultivo_id }}" required> */ @endphp -->
      </div>
    </div>
    <a href="{{ url('cama_sensor') }}" class="btn btn-secondary">Regresar</a>
    <input type="submit" value="Actualizar" class="btn btn-info">
  </form>
@endsection