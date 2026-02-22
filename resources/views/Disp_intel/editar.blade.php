@extends('Layout/edicion')

@section('title', 'Editar Dispositivos Inteligentes | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_disp_intel', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Editar Disps. Inteligentes</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Disps. Inteligentes</li>
@endsection

@section('form')
  <form onsubmit="return preguntar(event, 'formEditar{{ $disp_intel->id }}');" id="formEditar{{ $disp_intel->id }}" action="{{ url('disp_intel/'.$disp_intel->id) }}" method="post">
    @method("PUT")
    @csrf
    <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
        <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $disp_intel->id }}" readonly>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> NOMBRE </label>
        <input class="form-control mb-3" type="text" name="nombre" placeholder="Nombre" value="{{ $disp_intel->nombre }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> MODELO </label>
        <input class="form-control mb-3" type="text" name="modelo" placeholder="Modelo" value="{{ $disp_intel->modelo }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> DESCRIPCIÓN </label>
        <input class="form-control mb-3" type="text" name="descripcion" placeholder="Descripción" value="{{ $disp_intel->descripcion }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ALCANCE </label>
        <input class="form-control mb-3" type="text" name="alcance" placeholder="Alcance" value="{{ $disp_intel->alcance }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> TOPIC </label>
        <input class="form-control mb-3" type="text" name="topic" placeholder="Topic" value="{{ $disp_intel->topic }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> TIPO DISP. INTELIGENTE </label>
        <select name="tipo_disp_intel_id" id="tipo_disp_intel_id" class="form-control mb-3" required>
          <option value="">Seleccionar Tipo Disp. Inteligente</option>
          @foreach ( $tipos_disps_intels as $tipo_disp_intel )
            <option value="{{ $tipo_disp_intel->id }}" @if ($tipo_disp_intel->id == $disp_intel->tipo_disp_intel_id) {{ 'selected' }} @endif>{{ $tipo_disp_intel->tipo }}</option>
          @endforeach
        </select>
        <!-- @php /* <input class="form-control mb-3" type="text" name="invernadero_id" placeholder="Invernadero" value="{{ $cama->invernadero_id }}" required> */ @endphp -->
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> CAMA </label>
        <select name="cama_id" id="cama_id" class="form-control mb-3" required>
          <option value="">Seleccionar Cama</option>
          @foreach ( $camas as $cama )
            <option value="{{ $cama->id }}" @if ($cama->id == $disp_intel->cama_id) {{ 'selected' }} @endif>{{ $cama->nombre }}</option>
          @endforeach
        </select>
        <!-- @php /* <input class="form-control mb-3" type="text" name="invernadero_id" placeholder="Invernadero" value="{{ $cama->invernadero_id }}" required> */ @endphp -->
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ESTADO </label>
        <select name="estado_id" id="estado_id" class="form-control mb-3" required>
          <option value="">Seleccionar Estado</option>
          @foreach ( $estados as $estado )
            <option value="{{ $estado->id }}" @if ($estado->id == $disp_intel->estado_id) {{ 'selected' }} @endif>{{ $estado->estado }}</option>
          @endforeach
        </select>
        <!-- @php /* <input class="form-control mb-3" type="text" name="invernadero_id" placeholder="Invernadero" value="{{ $cama->invernadero_id }}" required> */ @endphp -->
      </div>
    </div>
    <a href="{{ url('disp_intel') }}" class="btn btn-secondary">Regresar</a>
    <input type="submit" value="Actualizar" class="btn btn-info">
  </form>
@endsection