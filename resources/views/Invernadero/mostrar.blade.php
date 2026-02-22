@extends('Layout/muestras')

@section('title', 'Mostrar Invernadero | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_invernadero', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Mostrar Invernadero</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Invernaderos</li>
@endsection

@section('regresar')
  href="{{ url('invernadero') }}"
@endsection

@section('mostrar_editar')
  <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
      <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $invernadero->id }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> NOMBRE </label>
      <input class="form-control mb-3" type="text" name="nombre" placeholder="Nombre" value="{{ $invernadero->nombre }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> LONGITUD </label>
      <input class="form-control mb-3" type="text" name="longitud" placeholder="Longitud" value="{{ $invernadero->longitud }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> LATITUD </label>
      <input class="form-control mb-3" type="text" name="latitud" placeholder="Latitud" value="{{ $invernadero->latitud }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ANCHO </label>
      <input class="form-control mb-3" type="text" name="ancho" placeholder="Ancho" value="{{ $invernadero->ancho }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ALTO </label>
      <input class="form-control mb-3" type="text" name="alto" placeholder="Alto" value="{{ $invernadero->alto }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> LARGO </label>
      <input class="form-control mb-3" type="text" name="largo" placeholder="Largo" value="{{ $invernadero->largo }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> DESCRIPCIÓN </label>
      <input class="form-control mb-3" type="text" name="descripcion" placeholder="Descripción" value="{{ $invernadero->descripcion }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;"></div>
  </div>
@endsection

@section('tablas')
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <!-- /.row -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header" style="display: flex !important; flex-direction: row; justify-content:space-between;">
              <h3 class="card-title">Camas pertenecientes al invernadero "{{ $invernadero->nombre }}"</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>NOMBRE</th>
                    <th>LARGO</th>
                    <th>ANCHO</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($invernadero->camas as $cama)
                  <tr>
                    <th style="font-weight: 400 !important;">{{ $cama->nombre }}</th>
                    <th style="font-weight: 400 !important;">{{ $cama->largo }}</th>
                    <th style="font-weight: 400 !important;">{{ $cama->ancho }}</th>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>
  <div class="card" style="display: flex; justify-content: center;">
    <div class="card-header" style="display: flex; justify-content: center;">
      <h3 class="card-title">UBICACIÓN</h3>
    </div>
    <div>
      <div class="card-body table-responsive p-0" style="display: flex; flex-direction: column; align-items: center; margin: 0;">
        <div class="inner" style="width: 100%;">
          <div style="width: 98%; height: 400px; padding: 0; margin: 10px 0px 10px 10px; border: 1px solid black;" id="mapa"></div>
        </div>
      </div>
    </div>
  </div>
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <!-- /.row -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header" style="display: flex !important; flex-direction: row; justify-content:space-between;">
              <h3 class="card-title">CLIMA</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
              <div id="clima"></div>
            </div>
            <!-- /.card-body -->
          </div>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>
@endsection

@section('apis')
  <!-- API Google Maps -->
  <script async src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBdUaRCNxumu4pXK6aawvjmykUdkdNCdb4&callback=generarMapa"></script>
  <script>
    var lati = @json($invernadero->latitud);
    var long = @json($invernadero->longitud);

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
  <!-- API Weather Unlocked -->
  <script>
    // Ubicación y claves de API
    const ubicacion = `${la},${lo}`;
    const app_id = "eed041ed"; 
    const app_key = "f5aae82e8f0b31450a8c860832b43379"; 

    // URL de la API
    const apiUrl = `http://api.weatherunlocked.com/api/current/${ubicacion}?app_id=${app_id}&app_key=${app_key}`;

    // Obtener el elemento donde se mostrará el clima
    const elementoClima = document.getElementById('clima');

    // Realizar la solicitud a la API
    fetch(apiUrl)
      .then(response => response.json()) // Trae los datos del api y los convierte en datos json
      .then(data => {
        // Mostrar los datos del clima en el div
        elementoClima.innerHTML = `
          <table class="table table-hover">
            <thead>
              <tr>
                <th>TEMPERATURA</th>
                <th>DESCRIPCIÓN</th>
                <th>HÚMEDAD</th>
                <th>VELOCIDAD DEL VIENTO</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <th><img id="temp" src="../img/cara.avif" style="width: 50px; height: 50px;"></th>
                <th><img id="desc" src="../img/cara.avif" style="width: 50px; height: 50px;"></th>
                <th><img id="hume" src="../img/cara.avif" style="width: 50px; height: 50px;"></th>
                <th><img id="velo" src="../img/cara.avif" style="width: 50px; height: 50px;"></th>
              </tr>
              <tr>
                <th style="font-weight: 400 !important;">${data.temp_c} °C</th>
                <th style="font-weight: 400 !important;">${data.wx_desc}</th>
                <th style="font-weight: 400 !important;">${data.humid_pct}%</th>
                <th style="font-weight: 400 !important;">${data.windspd_kts} nudos</th>
              </tr>
            </tbody>
          </table>
        `;

        const temp = document.getElementById("temp");
        const desc = document.getElementById("desc");
        const hume = document.getElementById("hume");
        const velo = document.getElementById("velo");

        if (data.temp_c < 15) {
          temp.src = '../img/low-temperature.avif';
        } else {
          temp.src = '../img/high-temperature.avif';
        }

        switch (data.wx_desc) {
          case 'sun':
            desc.src = '../img/sun.avif';
            break;
          case 'rain':
            desc.src = '../img/rain.avif';
            break;
          case 'snowfall':
            desc.src = '../img/snowfall.avif';
            break;
          case 'rain-wind':
            desc.src = '../img/rain-wind.avif';
            break;
          case 'rain-lightning':
            desc.src = '../img/rain-lightning.avif';
            break;
          case 'lightning':
            desc.src = '../img/lightning.avif';
            break;
          default:
            break;
        }

        if (data.humid_pct >= 0 && data.humid_pct < 20) {
          hume.src = '../img/drop-0.avif';
        }
        else if (data.humid_pct >= 20 && data.humid_pct < 40) {
          hume.src = '../img/drop-1.avif';
        }
        else if (data.humid_pct >= 40 && data.humid_pct < 60) {
          hume.src = '../img/drop-2.avif';
        }
        else if (data.humid_pct >= 60 && data.humid_pct <= 80) {
          hume.src = '../img/drop-3.avif';
        }
        else if (data.humid_pct >= 80 && data.humid_pct <= 100) {
          hume.src = '../img/drop-4.avif';
        }

        if (data.windspd_kts >= 0 && data.windspd_kts <= 6.5) {
          velo.src = '../img/wind-1.avif';
        }
        else if (data.windspd_kts > 6.5 && data.windspd_kts <= 10.5) {
          velo.src = '../img/wind-2.avif';
        }
        else if (data.windspd_kts > 10.5 && data.windspd_kts <= 16.5) {
          velo.src = '../img/wind-3.avif';
        }
        else if (data.windspd_kts > 16.5 && data.windspd_kts <= 21.5) {
          velo.src = '../img/wind-4.avif';
        }
        else if (data.windspd_kts > 21.5) {
          velo.src = '../img/wind-5.avif';
        }
      })
      .catch(error => {
        elementoClima.innerHTML = `
          <table class="table table-hover">
            <thead>
              <tr>
                <th>TEMPERATURA</th>
                <th>DESCRIPCIÓN</th>
                <th>HÚMEDAD</th>
                <th>VELOCIDAD DEL VIENTO</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <th><img src="../img/cara.avif" style="width: 50px; height: 50px;"></th>
                <th><img src="../img/cara.avif" style="width: 50px; height: 50px;"></th>
                <th><img src="../img/cara.avif" style="width: 50px; height: 50px;"></th>
                <th><img src="../img/cara.avif" style="width: 50px; height: 50px;"></th>
              </tr>
              <tr>
                <th style="font-weight: 400 !important;">Error al obtener los datos</th>
                <th style="font-weight: 400 !important;">Error al obtener los datos</th>
                <th style="font-weight: 400 !important;">Error al obtener los datos</th>
                <th style="font-weight: 400 !important;">Error al obtener los datos</th>
              </tr>
            </tbody>
          </table>
        `;
        console.error('Error al obtener los datos del clima:', error);
      });
  </script>
@endsection