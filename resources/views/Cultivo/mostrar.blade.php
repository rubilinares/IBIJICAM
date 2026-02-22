@extends('Layout/muestras')

@section('title', 'Mostrar Cultivo | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_cultivo', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Mostrar Cultivo</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Cultivos</li>
@endsection

@section('regresar')
  href="{{ url('cultivo') }}"
@endsection

@section('mostrar_editar')
  <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
      <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $cultivo->id }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> NOMBRE </label>
      <input class="form-control mb-3" type="text" name="nombre" placeholder="Nombre" value="{{ $cultivo->nombre }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> DESCRIPCIÓN </label>
      <input class="form-control mb-3" type="text" name="descripcion" placeholder="Descripción" value="{{ $cultivo->descripcion }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> MÍNIMO DE HÚMEDAD </label>
      <input class="form-control mb-3" type="text" name="min_humedad" placeholder="Mínimo de húmedad" value="{{ $cultivo->min_humedad }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> MÁXIMO DE HÚMEDAD </label>
      <input class="form-control mb-3" type="text" name="max_humedad" placeholder="Máximo de húmedad" value="{{ $cultivo->max_humedad }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> MÍNIMO DE LUMINOSIDAD </label>
      <input class="form-control mb-3" type="text" name="min_luminosidad" placeholder="Mínimo de luminosidad" value="{{ $cultivo->min_luminosidad }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> MÁXIMO DE LUMINOSIDAD </label>
      <input class="form-control mb-3" type="text" name="max_luminosidad" placeholder="Máximo de luminosidad" value="{{ $cultivo->max_luminosidad }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> MÍNIMO DE TEMPERATURA </label>
      <input class="form-control mb-3" type="text" name="min_temperatura" placeholder="Mínimo de temperatura" value="{{ $cultivo->min_temperatura }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> MÁXIMO DE TEMPERATURA </label>
      <input class="form-control mb-3" type="text" name="max_temperatura" placeholder="Máximo de temperatura" value="{{ $cultivo->max_temperatura }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> TIEMPO DE CRECIMIENTO </label>
      <input class="form-control mb-3" type="text" name="tiempo_crecimiento" placeholder="Tiempo de crecimiento" value="{{ $cultivo->tiempo_crecimiento }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> TIEMPO DE VIDA </label>
      <input class="form-control mb-3" type="text" name="tiempo_vida" placeholder="Tiempo de vida" value="{{ $cultivo->tiempo_vida }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> TIPO DE SEMBRADO </label>
      <input class="form-control mb-3" type="text" name="tipo_sembrado" placeholder="Tipo de sembrado" value="{{ $cultivo->tipo_sembrado }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> IMAGEN </label>
      <input class="form-control mb-3" type="text" name="imagen" placeholder="Imagen" value="{{ $cultivo->imagen }}" readonly>
    </div>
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
              <h3 class="card-title">El cultivo "{{ $cultivo->nombre }}" pertenece al tipo de cultivo</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>TIPO</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <th style="font-weight: 400 !important;">{{ $cultivos->tipocultivo->tipo }}</th>
                  </tr>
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
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <!-- /.row -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header" style="display: flex !important; flex-direction: row; justify-content:space-between;">
              <h3 class="card-title">Datos pertenecientes al cultivo "{{ $cultivo->nombre }}"</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>FECHA DE SIEMBRA</th>
                    <th>FECHA DE COSECHA</th>
                    <th>UBICACIÓN DE LA CAMA</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($cultivo->cultivoscamas as $cultivo_cama)
                  <tr>
                    <th style="font-weight: 400 !important;">{{ $cultivo_cama->fecha_siembra }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivo_cama->fecha_cosecha }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivo_cama->ubicacion_cama }}</th>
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
@endsection