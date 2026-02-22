@extends('Layout/edicion')

@section('title', 'Editar Lecturas Sensores | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_lectura_sensor', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Editar Lecturas Sensores</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Lecturas Sensores</li>
@endsection

@section('form')
  <form onsubmit="return preguntar(event, 'formEditar{{ $lectura_sensor->id }}');" id="formEditar{{ $lectura_sensor->id }}" action="{{ url('lectura_sensor/'.$lectura_sensor->id) }}" method="post">
    @method("PUT")
    @csrf
    <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
        <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $lectura_sensor->id }}" readonly>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> FECHA DE INICIO </label>
        <input class="form-control mb-3" type="date" name="fecha_inicio" placeholder="Fecha de inicio" value="{{ $lectura_sensor->fecha_inicio }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> HORA DE LECTURA </label>
        <input class="form-control mb-3" type="time" name="hora_lectura" placeholder="Hora de lectura" value="{{ $lectura_sensor->hora_lectura }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> VALOR </label>
        <input class="form-control mb-3" type="text" name="valor" placeholder="Valor" value="{{ $lectura_sensor->valor }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> SENSOR </label>
        <select name="sensor_id" id="sensor_id" class="form-control mb-3" required>
          <option value="">Seleccionar Sensor</option>
          @foreach ( $sensores as $sensor )
            <option value="{{ $sensor->id }}" @if ($sensor->id == $lectura_sensor->sensor_id) {{ 'selected' }} @endif>{{ $sensor->nombre }}</option>
          @endforeach
        </select>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;"></div>
    </div>
    <a href="{{ url('lectura_sensor') }}" class="btn btn-secondary">Regresar</a>
    <input type="submit" value="Actualizar" class="btn btn-info">
  </form>
@endsection