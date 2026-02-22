@extends('Layout/edicion')

@section('title', 'Editar Historial Dispositivos Inteligentes | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_hist_disp_intel', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Editar Historial Disps. Inteligs.</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Historial Disps. Inteligs.</li>
@endsection

@section('form')
  <form onsubmit="return preguntar(event, 'formEditar{{ $hist_disp_intel->id }}');" id="formEditar{{ $hist_disp_intel->id }}" action="{{ url('hist_disp_intel/'.$hist_disp_intel->id) }}" method="post">
    @method("PUT")
    @csrf
    <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
        <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $hist_disp_intel->id }}" readonly>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> FECHA DE INICIO </label>
        <input class="form-control mb-3" type="date" name="fecha_inicio" placeholder="Fecha de Inicio" value="{{ $hist_disp_intel->fecha_inicio }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> HORA </label>
        <input class="form-control mb-3" type="time" name="hora" placeholder="Hora" value="{{ $hist_disp_intel->hora }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> VALOR </label>
        <input class="form-control mb-3" type="text" name="valor" placeholder="Valor" value="{{ $hist_disp_intel->valor }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> DISP.INTELIGENTE </label>
        <select name="disp_intel_id" id="disp_intel_id" class="form-control mb-3" required>
          <option value="">Seleccionar Disp. Inteligente</option>
          @foreach ( $disps_intels as $disp_intel )
          <option value="{{ $disp_intel->id }}" @if ($disp_intel->id == $hist_disp_intel->disp_intel_id) {{ 'selected' }} @endif>{{ $disp_intel->nombre }}</option>
          @endforeach
        </select>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;"></div>
    </div>
    <a href="{{ url('hist_disp_intel') }}" class="btn btn-secondary">Regresar</a>
    <input type="submit" value="Actualizar" class="btn btn-info">
  </form>
@endsection