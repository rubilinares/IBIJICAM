@extends('Layout/muestras')

@section('title', 'Mostrar Lectura Sensor | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_lectura_sensor', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Mostrar Lectura Sensor</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Lecturas Sensores</li>
@endsection

@section('regresar')
  href="{{ url('lectura_sensor') }}"
@endsection

@section('mostrar_editar')
  <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
      <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $lectura_sensor->id }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> FECHA DE INICIO </label>
      <input class="form-control mb-3" type="date" name="fecha_inicio" placeholder="Fecha de inicio" value="{{ $lectura_sensor->fecha_inicio }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> HORA DE LECTURA </label>
      <input class="form-control mb-3" type="time" name="hora_lectura" placeholder="Hora de lectura" value="{{ $lectura_sensor->hora_lectura }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> VALOR </label>
      <input class="form-control mb-3" type="text" name="valor" placeholder="Valor" value="{{ $lectura_sensor->valor }}" readonly>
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
              <h3 class="card-title">La lectura del "{{ $lectura_sensor->fecha_inicio }}" pertenece al sensor</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>NOMBRE</th>
                    <th>NÚMERO DE SERIE</th>
                    <th>MODELO</th>
                    <th>DESCRIPCIÓN</th>
                    <th>TOPIC</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <th style="font-weight: 400 !important;">{{ $lecturas_sensores->sensor->nombre }}</th>
                    <th style="font-weight: 400 !important;">{{ $lecturas_sensores->sensor->numero_serie }}</th>
                    <th style="font-weight: 400 !important;">{{ $lecturas_sensores->sensor->modelo }}</th>
                    <th style="font-weight: 400 !important;">{{ $lecturas_sensores->sensor->descripcion }}</th>
                    <th style="font-weight: 400 !important;">{{ $lecturas_sensores->sensor->topic }}</th>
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
@endsection