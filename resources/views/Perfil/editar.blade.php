@extends('Layout/edicion')

@section('title', 'Editar Perfil | BD_INVERNADERO')

@section('estilos')
  <style>
    summary, details {
      transition-duration: 0.4s;
    }
    details:hover summary {
      border: 1px solid black !important;
      transform: translateY(2px);
    }
    details[open]:hover {
      transform: translateY(4px);
    }
    details[open] summary:focus, details[open] summary {
      border: 1px solid black !important;
      box-shadow: 0 3px #666;
      transform: translateY(2px);
    }
    .archivos:hover {
      background-color: #0dfe4632;
    }
    .archivos:hover > div {
      background-color: transparent; 
    }
    .cont-pe {
      height: auto;
      width: 100%;
      align-items: center;
      display: flex;
      flex-direction: row;
      justify-content: flex-start;
      background-color: #b5b5b54d;
      border-radius: 10px;
      border: 1px solid black;
      transition-duration: 0.4s;
      margin-bottom: 10px;
      position: relative;
      z-index: 5;
    }
    .sep {
      margin-left: 10px;
      margin-bottom: 0;
    }
    .cont-pe:hover {
      box-shadow: 0 3px #292929b9;
      transform: translateY(2px);
    }
    .nada {
      border: none;
      background: none;
      border-radius: 50%;
      padding: 0 6px;
      margin-right: 10px;
      transition-duration: 0.4s;
      position: relative;
      z-index: 5;
    }
    .nada:hover {
      background-color: #dc3545;
    }
    .mandar-der {
      display: flex;
      flex-grow: 1;
      justify-content: flex-end;
    }
  </style>
@endsection

@section('titulo_pagina')
  <h1 class="m-0">Editar Perfil</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Perfil</li>
@endsection

@section('form')
  <form onsubmit="return preguntar(event, 'formEditar{{ $usuario->id }}');" id="formEditar{{ $usuario->id }}" action="{{ url('perfil/'.$usuario->id) }}" method="post" enctype="multipart/form-data">
    @method("PUT")
    @csrf
    <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
      <details style="width: 100%; margin-bottom: 0;">
        <summary class="form-control" style="margin-bottom: 1rem; background-color: #0def41; color: white;"> DATOS DE USUARIO </summary>
        <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
          <div style="display: flex !important; flex-direction: column !important; width: 350px !important; margin-bottom: 10px;">
            <label style="font-weight: 400 !important; color: cornflowerblue;"> IMAGEN </label>
            <label class="form-control archivos" style="border: dashed; cursor: pointer; text-align: center; height: 170px;">
              <img src="../../image/{{ $usuario->image }}" id="imagen" style="max-width: 80px; max-height: 80px; border-radius: 20%;">
              <input type="file" name="image" id="input_imagen" placeholder="Imagen" accept="image/*" value="{{ $usuario->image }}" hidden>
              <p style="margin-bottom: 0;">Cambiar Imagen</p>
              <div class="form-control" style="margin-bottom: 0; display: flex; flex-direction: row; justify-content: space-around;">
                <p id="nombre_imagen">Nombre: </p>
                <p id="peso_imagen">Tamaño: </p>
              </div>
            </label>
          </div>
          <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
            <label style="font-weight: 400 !important; color: cornflowerblue;"> USUARIO </label>
            <input class="form-control mb-3" type="text" name="user" placeholder="Usuario" value="{{ $usuario->user }}" required>
          </div>
          <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
            <label style="font-weight: 400 !important; color: cornflowerblue;"> CORREO </label>
            <input class="form-control mb-3" type="text" name="email" placeholder="Correo" value="{{ $usuario->email }}" required>
          </div>
        </div>
      </details>
      <details style="width: 100%; margin-bottom: 0;">
        <summary class="form-control" style="margin-bottom: 1rem; background-color: #15e044; color: white;"> REDES SOCIALES </summary>
        <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
          <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
            <label style="font-weight: 400 !important; color: cornflowerblue;"> FACEBOOK </label>
            <input class="form-control mb-3" type="text" name="facebook" placeholder="Facebook" value="{{ $usuario->facebook }}">
          </div>
          <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
            <label style="font-weight: 400 !important; color: cornflowerblue;"> GITHUB </label>
            <input class="form-control mb-3" type="text" name="github" placeholder="GitHub" value="{{ $usuario->github }}">
          </div>
          <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
            <label style="font-weight: 400 !important; color: cornflowerblue;"> LINKEDIN </label>
            <input class="form-control mb-3" type="text" name="linkedin" placeholder="LinkedIn" value="{{ $usuario->linkedin }}">
          </div>
        </div>
      </details>
      <details style="width: 100%; margin-bottom: 0;">
        <summary class="form-control" style="margin-bottom: 1rem; background-color: #1ad045; color: white;"> INFORMACIÓN PERSONAL </summary>
        <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
          <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
            <label style="font-weight: 400 !important; color: cornflowerblue;"> NOMBRE </label>
            <input class="form-control mb-3" type="text" name="name" placeholder="Nombre" value="{{ $usuario->name }}">
          </div>
          <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
            <label style="font-weight: 400 !important; color: cornflowerblue;"> DESCRIPCIÓN </label>
            <input class="form-control mb-3" type="text" name="description" placeholder="Descripción" value="{{ $usuario->description }}">
          </div>
          <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
            <label style="font-weight: 400 !important; color: cornflowerblue;"> TELÉFONO </label>
            <input class="form-control mb-3" type="text" name="telephone" placeholder="Teléfono" value="{{ $usuario->telephone }}">
          </div>
          <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
            <label style="font-weight: 400 !important; color: cornflowerblue;"> OCUPACIÓN </label>
            <input class="form-control mb-3" type="text" name="profession" placeholder="Ocupación" value="{{ $usuario->profession }}">
          </div>
        </div>
      </details>
      <details style="width: 100%; margin-bottom: 0;">
        <summary class="form-control" style="margin-bottom: 1rem; background-color: #23be47; color: white;"> UBICACIÓN </summary>
        <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
          <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
            <label style="font-weight: 400 !important; color: cornflowerblue;"> CALLE </label>
            <input class="form-control mb-3" type="text" name="street" placeholder="Calle" value="{{ $usuario->street }}">
          </div>
          <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
            <label style="font-weight: 400 !important; color: cornflowerblue;"> NÚMERO </label>
            <input class="form-control mb-3" type="text" name="number" placeholder="Número" value="{{ $usuario->number }}">
          </div>
          <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
            <label style="font-weight: 400 !important; color: cornflowerblue;"> INTERSECCIÓN </label>
            <input class="form-control mb-3" type="text" name="intersection" placeholder="Intersección" value="{{ $usuario->intersection }}">
          </div>
          <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
            <label style="font-weight: 400 !important; color: cornflowerblue;"> COLONIA </label>
            <input class="form-control mb-3" type="text" name="suburb" placeholder="Colonia" value="{{ $usuario->suburb }}">
          </div>
          <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
            <label style="font-weight: 400 !important; color: cornflowerblue;"> CIUDAD </label>
            <input class="form-control mb-3" type="text" name="town" placeholder="Ciudad" value="{{ $usuario->town }}">
          </div>
          <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
            <label style="font-weight: 400 !important; color: cornflowerblue;"> CÓDIGO POSTAL </label>
            <input class="form-control mb-3" type="text" name="postal_code" placeholder="Código Postal" value="{{ $usuario->postal_code }}">
          </div>
        </div>
        <div style="width: 98%; height: 400px; padding: 0; margin: 10px 0px 10px 10px; border: 1px solid black;" id="mapa"></div>
      </details>
      <details style="width: 100%; margin-bottom: 0;">
        <summary class="form-control" style="margin-bottom: 1rem; background-color: #29a546; color: white;"> ARCHIVOS </summary>
        <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
          <div style="display: flex !important; flex-direction: column !important; width: 100% !important; margin-bottom: 10px;">
            <label style="font-weight: 400 !important; color: cornflowerblue;"> ARCHIVOS </label>
            <label class="form-control archivos" style="border: dashed; cursor: pointer; display: flex; justify-content: center; align-items: center; flex-direction: column; min-height: 150px; height: auto; z-index: 2;">
              <i class="fa-solid fa-cloud-upload" style="font-size: 50px; margin-top: 20px;"></i>
              <input type="file" id="archivos" name="archivos[]" placeholder="Archivos" value="" multiple accept=".doc,.docx,.xls,.xlsx,.pdf" hidden>
              <p style="margin-bottom: 0;">Subir Archivo</p>
              <div style="display: flex !important; flex-direction: column !important; width: 100% !important; margin-top: 10px;">
                <div id="lista-archivos" style="height: auto; min-height: 40px; border-radius: 10px;">
                </div>
              </div>
            </label>
          </div>
        </div>
      </details>
    </div>
    <a href="{{ url('perfil') }}" class="btn btn-secondary">Regresar</a>
    <input type="submit" value="Actualizar" class="btn btn-success">
  </form>
@endsection
@php /* {{-- @ if ($usuario->street == NULL || $usuario->number == NULL || $usuario->intersection == NULL || $usuario->suburb == NULL || $usuario->town == NULL || $usuario->postal_code == NULL) 
  {{-- $latitud = 20.4387 --}}
  {{-- $longitud = -90.234 --}}
@ else
  {{-- $latitud = 20.9873 --}}
  {{-- $longitud = -90.652 --}}
@ endif --}} */ @endphp

@section('apis')
  <!-- API Google Maps -->
  <script async src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBdUaRCNxumu4pXK6aawvjmykUdkdNCdb4&callback=generarMapa"></script>
  <script>
    var lati = @ json($latitud);
    var long = @ json($longitud);

    var la = parseFloat(lati);
    var lo = parseFloat(long);

    const coord = { lat: la, lng: lo};
    const mapaDiv = document.getElementById("mapa");
    let mapa;
    let marcador;

    function generarMapa() {
      mapa = new google.maps.Map(mapaDiv, {
        center: coord,
        zoom: 15,
      });
      marcador = new google.maps.Marker({
        position: coord,
        map: mapa,
      });
    }
  </script>
@endsection

@section('mas')
  <script>
    var link = `<?php echo "../../image/$usuario->image"; ?>`;
  </script>
  @include('Layout/Includes/imagen')

  @include('Layout/Includes/eliminar')
@endsection