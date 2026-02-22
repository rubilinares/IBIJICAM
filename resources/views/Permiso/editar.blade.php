@extends('Layout/edicion')

@section('title', 'Editar Permisos | BD_INVERNADERO')

@section('abrir_seguridad', 'menu-open')
@section('activar_seguridad', 'active')
@section('activar_permiso', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Editar Permisos</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Permisos</li>
@endsection

@section('form')
  <form onsubmit="return preguntar(event, 'formEditar{{ $permiso->id }}');" id="formEditar{{ $permiso->id }}" action="{{ url('permiso/'.$permiso->id) }}" method="post">
    @method("PUT")
    @csrf
    <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
        <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $permiso->id }}" readonly>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> PERMISO </label>
        <input class="form-control mb-3" type="text" name="permiso" placeholder="Permiso" value="{{ $permiso->permiso }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> DESCRIPCIÓN </label>
        <input class="form-control mb-3" type="text" name="descripcion" placeholder="Descripción" value="{{ $permiso->descripcion }}" required>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> CATEGORÍA </label>
        <select name="categoria_id" id="categoria_id" class="form-control mb-3" onchange="cargarModulos(this);" required>
          <option value="">Seleccionar Categoría</option>
          @foreach ( $categorias as $categoria )
            <option value="{{ $categoria->id }}" @if ($categoria->id == $permiso->categoria_id) {{ 'selected' }} @endif>{{ $categoria->categoria }}</option>
          @endforeach
        </select>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
        <label style="font-weight: 400 !important; color: cornflowerblue;"> MODULO </label>
        <select name="modulo_id" id="modulo_id" class="form-control mb-3" required>
          <option value="">Seleccionar Modulo</option>
          @foreach ( $modulos as $modulo )
            @if ($modulo->categoria_id == $permiso->categoria_id)
              <option value="{{ $modulo->id }}" @if ($modulo->id == $permiso->modulo_id) {{ 'selected' }} @endif>{{ $modulo->modulo }}</option>
            @endif
          @endforeach
        </select>
      </div>
      <div style="display: flex !important; flex-direction: column !important; width: 250px !important;"></div>
    </div>
    <a href="{{ url('permiso') }}" class="btn btn-secondary">Regresar</a>
    <input type="submit" value="Actualizar" class="btn btn-info">
  </form>
@endsection

@section('mas')
  <script>
    function cargarModulos(selectCategorias) {
      let moduloId = selectCategorias.value;
      fetch(`categorias/${moduloId}/modulos`)
        .then(respuesta => respuesta.json())
        .then(datosJson => modulosEnSelect(datosJson))
    }

    function modulosEnSelect(modulosJson) {
      let selectModulo = document.getElementById('modulo_id');
      limpiarSelect(selectModulo);
      modulosJson.forEach(modul => {
        let opcionTag = document.createElement('option');
        opcionTag.value = modul.id;
        opcionTag.innerHTML = modul.modulo;
        selectModulo.append(opcionTag);
      });
    }

    function limpiarSelect(select) {
      while (select.options.length > 1) {
        select.remove(1);
      }
    }
  </script>
@endsection