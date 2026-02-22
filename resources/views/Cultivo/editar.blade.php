@extends('Layout/edicion')

@section('title', 'Editar Cultivos | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_cultivo', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Editar Cultivos</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Cultivos</li>
@endsection

@section('form')
  <form onsubmit="return preguntar(event, 'formEditar{{ $cultivo->id }}');" id="formEditar{{ $cultivo->id }}" action="{{ url('cultivo/'.$cultivo->id) }}" method="post">
    @method("PUT")
    @csrf
    <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
        <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $cultivo->id }}" readonly>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> NOMBRE </label>
        <input class="form-control mb-3" type="text" name="nombre" placeholder="Nombre" value="{{ $cultivo->nombre }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> DESCRIPCIÓN </label>
        <input class="form-control mb-3" type="text" name="descripcion" placeholder="Descripción" value="{{ $cultivo->descripcion }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> MÍNIMO DE HÚMEDAD </label>
        <input class="form-control mb-3" type="text" name="min_humedad" placeholder="Mínimo de húmedad" value="{{ $cultivo->min_humedad }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> MÁXIMO DE HÚMEDAD </label>
        <input class="form-control mb-3" type="text" name="max_humedad" placeholder="Máximo de húmedad" value="{{ $cultivo->max_humedad }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> MÍNIMO DE LUMINOSIDAD </label>
        <input class="form-control mb-3" type="text" name="min_luminosidad" placeholder="Mínimo de luminosidad" value="{{ $cultivo->min_luminosidad }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> MÁXIMO DE LUMINOSIDAD </label>
        <input class="form-control mb-3" type="text" name="max_luminosidad" placeholder="Máximo de luminosidad" value="{{ $cultivo->max_luminosidad }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> MÍNIMO DE TEMPERATURA </label>
        <input class="form-control mb-3" type="text" name="min_temperatura" placeholder="Mínimo de temperatura" value="{{ $cultivo->min_temperatura }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> MÁXIMO DE TEMPERATURA </label>
        <input class="form-control mb-3" type="text" name="max_temperatura" placeholder="Máximo de temperatura" value="{{ $cultivo->max_temperatura }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> TIEMPO DE CRECIMIENTO </label>
        <input class="form-control mb-3" type="text" name="tiempo_crecimiento" placeholder="Tiempo de crecimiento" value="{{ $cultivo->tiempo_crecimiento }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> TIEMPO DE VIDA </label>
        <input class="form-control mb-3" type="text" name="tiempo_vida" placeholder="Tiempo de vida" value="{{ $cultivo->tiempo_vida }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> TIPO DE SEMBRADO </label>
        <input class="form-control mb-3" type="text" name="tipo_sembrado" placeholder="Tipo de sembrado" value="{{ $cultivo->tipo_sembrado }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> IMAGEN </label>
        <input class="form-control mb-3" type="text" name="imagen" placeholder="Imagen" value="{{ $cultivo->imagen }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> TIPO DE CULTIVO </label>
        <select name="tipo_cultivo_id" id="tipo_cultivo_id" class="form-control mb-3" required>
          <option value="">Seleccionar Tipo Cultivo</option>
          @foreach ( $tipos_cultivos as $tipo_cultivo )
            <option value="{{ $tipo_cultivo->id }}" @if ($tipo_cultivo->id == $cultivo->tipo_cultivo_id) {{ 'selected' }} @endif>{{ $tipo_cultivo->tipo }}</option>
          @endforeach
        </select>
        <!-- @php /* <input class="form-control mb-3" type="text" name="tipo_cultivo_id" placeholder="tipo_cultivo" value="{{ $cultivo->tipo_cultivo_id }}" required> */ @endphp -->
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;"></div>
    </div>
    <a href="{{ url('cultivo') }}" class="btn btn-secondary">Regresar</a>
    <input type="submit" value="Actualizar" class="btn btn-info">
  </form>
@endsection