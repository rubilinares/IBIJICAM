@extends('Layout/muestras')

@section('title', 'Mostrar Cama | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_cama', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Mostrar Cama</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Camas</li>
@endsection

@section('regresar')
  href="{{ url('cama') }}"
@endsection

@section('mostrar_editar')
  <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
      <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $cama->id }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> NOMBRE </label>
      <input class="form-control mb-3" type="text" name="nombre" placeholder="Nombre" value="{{ $cama->nombre }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> LARGO </label>
      <input class="form-control mb-3" type="text" name="largo" placeholder="Largo" value="{{ $cama->largo }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ANCHO </label>
      <input class="form-control mb-3" type="text" name="ancho" placeholder="Ancho" value="{{ $cama->ancho }}" readonly>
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
              <h3 class="card-title">La cama "{{ $cama->nombre }}" pertenece al invernadero</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>NOMBRE</th>
                    <th>LONGITUD</th>
                    <th>LATITUD</th>
                    <th>ANCHO</th>
                    <th>ALTO</th>
                    <th>LARGO</th>
                    <th>DESCRIPCIÓN</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <th style="font-weight: 400 !important;">{{ $camas->invernadero->nombre }}</th>
                    <th style="font-weight: 400 !important;">{{ $camas->invernadero->longitud }}</th>
                    <th style="font-weight: 400 !important;">{{ $camas->invernadero->latitud }}</th>
                    <th style="font-weight: 400 !important;">{{ $camas->invernadero->ancho }}</th>
                    <th style="font-weight: 400 !important;">{{ $camas->invernadero->alto }}</th>
                    <th style="font-weight: 400 !important;">{{ $camas->invernadero->largo }}</th>
                    <th style="font-weight: 400 !important;">{{ $camas->invernadero->descripcion }}</th>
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
              <h3 class="card-title">Disps. inteligentes pertenecientes a la cama "{{ $cama->nombre }}"</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>NOMBRE</th>
                    <th>MODELO</th>
                    <th>DESCRIPCIÓN</th>
                    <th>ALCANCE</th>
                    <th>TOPIC</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($cama->dispsintels as $disp_intel)
                  <tr>
                    <th style="font-weight: 400 !important;">{{ $disp_intel->nombre }}</th>
                    <th style="font-weight: 400 !important;">{{ $disp_intel->modelo }}</th>
                    <th style="font-weight: 400 !important;">{{ $disp_intel->descripcion }}</th>
                    <th style="font-weight: 400 !important;">{{ $disp_intel->alcance }}</th>
                    <th style="font-weight: 400 !important;">{{ $disp_intel->topic }}</th>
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
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <!-- /.row -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header" style="display: flex !important; flex-direction: row; justify-content:space-between;">
              <h3 class="card-title">Datos pertenecientes a la cama "{{ $cama->nombre }}"</h3>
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
                  @foreach($cama->cultivoscamas as $cultivo_cama)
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
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <!-- /.row -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header" style="display: flex !important; flex-direction: row; justify-content:space-between;">
              <h3 class="card-title">Instalaciones de sensores pertenecientes a la cama "{{ $cama->nombre }}"</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>FECHA DE INSTALACIÓN</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($cama->camassensores as $cama_sensor)
                  <tr>
                    <th style="font-weight: 400 !important;">{{ $cama_sensor->fecha_instalacion }}</th>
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