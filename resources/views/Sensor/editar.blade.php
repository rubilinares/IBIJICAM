@extends('Layout/edicion')

@section('title', 'Editar Sensores | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_sensor', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Editar Sensores</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Sensores</li>
@endsection

@section('form')
  <form onsubmit="return preguntar(event, 'formEditar{{ $sensor->id }}');" id="formEditar{{ $sensor->id }}" action="{{ url('sensor/'.$sensor->id) }}" method="post">
    @method("PUT")
    @csrf
    <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
        <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $sensor->id }}" readonly>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> NOMBRE </label>
        <input class="form-control mb-3" type="text" name="nombre" placeholder="Nombre" value="{{ $sensor->nombre }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> NÚMERO DE SERIE </label>
        <input class="form-control mb-3" type="text" name="numero_serie" placeholder="Número de serie" value="{{ $sensor->numero_serie }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> MODELO </label>
        <input class="form-control mb-3" type="text" name="modelo" placeholder="Modelo" value="{{ $sensor->modelo }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> DESCRIPCIÓN </label>
        <input class="form-control mb-3" type="text" name="descripcion" placeholder="Descripción" value="{{ $sensor->descripcion }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> TOPIC </label>
        <input class="form-control mb-3" type="text" name="topic" placeholder="Topic" value="{{ $sensor->topic }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> TIPO DE SENSOR </label>
        <select name="tipo_sensor_id" id="tipo_sensor_id" class="form-control mb-3" required>
          <option value="">Seleccionar Tipo Sensor</option>
          @foreach ( $tipos_sensores as $tipo_sensor )
            <option value="{{ $tipo_sensor->id }}" @if ($tipo_sensor->id == $sensor->tipo_sensor_id) {{ 'selected' }} @endif>{{ $tipo_sensor->tipo }}</option>
          @endforeach
        </select>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ESTADO </label>
        <select name="estado_id" id="estado_id" class="form-control mb-3" required>
          <option value="">Seleccionar Estado</option>
          @foreach ( $estados as $estado )
            <option value="{{ $estado->id }}" @if ($estado->id == $sensor->estado_id) {{ 'selected' }} @endif>{{ $estado->estado }}</option>
          @endforeach
        </select>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;"></div>
    </div>
    <a href="{{ url('sensor') }}" class="btn btn-secondary">Regresar</a>
    <input type="submit" value="Actualizar" class="btn btn-info">
  </form>
@endsection