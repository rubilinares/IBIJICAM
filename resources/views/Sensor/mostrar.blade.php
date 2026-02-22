@extends('Layout/muestras')

@section('title', 'Mostrar Sensor | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_sensor', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Mostrar Sensor</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Sensores</li>
@endsection

@section('regresar')
  href="{{ url('sensor') }}"
@endsection

@section('mostrar_editar')
  <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
      <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $sensor->id }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> NOMBRE </label>
      <input class="form-control mb-3" type="text" name="nombre" placeholder="Nombre" value="{{ $sensor->nombre }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> NÚMERO DE SERIE </label>
      <input class="form-control mb-3" type="text" name="numero_serie" placeholder="Número de serie" value="{{ $sensor->numero_serie }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> MODELO </label>
      <input class="form-control mb-3" type="text" name="modelo" placeholder="Modelo" value="{{ $sensor->modelo }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> DESCRIPCIÓN </label>
      <input class="form-control mb-3" type="text" name="descripcion" placeholder="Descripción" value="{{ $sensor->descripcion }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> TOPIC </label>
      <input class="form-control mb-3" type="text" name="topic" placeholder="Topic" value="{{ $sensor->topic }}" readonly>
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
              <h3 class="card-title">El sensor "{{ $sensor->nombre }}" pertenece al tipo de sensor</h3>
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
                    <th style="font-weight: 400 !important;">{{ $sensores->tiposensor->tipo }}</th>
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
              <h3 class="card-title">El sensor "{{ $sensor->nombre }}" pertenece al estado</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>ESTADO</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <th style="font-weight: 400 !important;">{{ $sensores->estado->estado }}</th>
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
              <h3 class="card-title">Lecturas pertenecientes al sensor "{{ $sensor->nombre }}"</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>FECHA DE INICIO</th>
                    <th>HORA DE LECTURA</th>
                    <th>VALOR</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($sensor->lecturassensores as $lectura_sensor)
                  <tr>
                    <th style="font-weight: 400 !important;">{{ $lectura_sensor->fecha_inicio }}</th>
                    <th style="font-weight: 400 !important;">{{ $lectura_sensor->hora_lectura }}</th>
                    <th style="font-weight: 400 !important;">{{ $lectura_sensor->valor }}</th>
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
              <h3 class="card-title">Instalaciones pertenecientes al sensor "{{ $sensor->nombre }}"</h3>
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
                  @foreach($sensor->camassensores as $cama_sensor)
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