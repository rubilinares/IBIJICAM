@extends('Layout/registros')

@section('title', 'Registrar Permisos | BD_INVERNADERO')

@section('abrir_seguridad', 'menu-open')
@section('activar_seguridad', 'active')
@section('activar_permiso', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Registrar Permisos</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Permisos</li>
@endsection

@section('form')
  <form action="{{ url('permiso') }}" method="post">
    @csrf
    <input class="form-control mb-3" type="text" name="permiso" placeholder="Permiso" value="{{ old('permiso') }}" required>
    <input class="form-control mb-3" type="text" name="descripcion" placeholder="Descripción" value="{{ old('descripcion') }}" required>
    <select name="categoria_id" id="categoria_id" class="form-control mb-3" onchange="cargarModulos(this);" required>
      <option value="">Seleccionar Categoría</option>
      @foreach ( $categorias as $categoria )
        <option value="{{ $categoria->id }}">{{ $categoria->categoria }}</option>
      @endforeach
    </select>
    <select name="modulo_id" id="modulo_id" class="form-control mb-3" required>
      <option value="">Seleccionar Modulo</option>
    </select>
    <a href="{{ url('permiso') }}" class="btn btn-secondary">Regresar</a>
    <button type="submit" class="btn btn-success">Guardar</button>
  </form>
@endsection

@section('mas')
  <script>
    function cargarModulos(selectCategorias) {
      let moduloId = selectCategorias.value;
      fetch(`categorias/${moduloId}/modulos`)
        /*
        --- Esto es lo mismo que lo de abajo ---
        .then(function (respuesta) {
          return respuesta.json();
        })
        .then(function (datosJson) {
          modulosEnSelect(datosJson);
        })
        */
        .then(respuesta => respuesta.json())
        .then(datosJson => modulosEnSelect(datosJson))
    }

    function modulosEnSelect(modulosJson) {
      let selectModulo = document.getElementById('modulo_id');
      limpiarSelect(selectModulo);
      /*
      --- Esto es lo mismo que lo de abajo ---
      modulosJson.forEach(function (modul) {
        let opcionTag = document.createElement('opcion');
        opcionTag.value = modul.id;
        opcionTag.innerHTML = modul.name;
        selectModulo.append(opcionTag);
      });
      */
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