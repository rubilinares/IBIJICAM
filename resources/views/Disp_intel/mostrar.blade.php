@extends('Layout/muestras')

@section('title', 'Mostrar Dispositivo Inteligente | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_disp_intel', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Mostrar Disp. Inteligente</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Disps. Inteligentes</li>
@endsection

@section('regresar')
  href="{{ url('disp_intel') }}"
@endsection

@section('mostrar_editar')
  <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
      <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $disp_intel->id }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> NOMBRE </label>
      <input class="form-control mb-3" type="text" name="nombre" placeholder="Nombre" value="{{ $disp_intel->nombre }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> MODELO </label>
      <input class="form-control mb-3" type="text" name="modelo" placeholder="Modelo" value="{{ $disp_intel->modelo }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> DESCRIPCIÓN </label>
      <input class="form-control mb-3" type="text" name="descripcion" placeholder="Descripción" value="{{ $disp_intel->descripcion }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ALCANCE </label>
      <input class="form-control mb-3" type="text" name="alcance" placeholder="Alcance" value="{{ $disp_intel->alcance }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> TOPIC </label>
      <input class="form-control mb-3" type="text" name="topic" placeholder="Topic" value="{{ $disp_intel->topic }}" readonly>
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
              <h3 class="card-title">El disp. inteligente "{{ $disp_intel->nombre }}" pertenece al tipo de dispositivo</h3>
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
                    <th style="font-weight: 400 !important;">{{ $disps_intels->tipodispintel->tipo }}</th>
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
              <h3 class="card-title">El disp. inteligente "{{ $disp_intel->nombre }}" pertenece a la cama</h3>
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
                  <tr>
                    <th style="font-weight: 400 !important;">{{ $disps_intels->cama->nombre }}</th>
                    <th style="font-weight: 400 !important;">{{ $disps_intels->cama->largo }}</th>
                    <th style="font-weight: 400 !important;">{{ $disps_intels->cama->ancho }}</th>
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
              <h3 class="card-title">El disp. inteligente "{{ $disp_intel->nombre }}" pertenece al estado</h3>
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
                    <th style="font-weight: 400 !important;">{{ $disps_intels->estado->estado }}</th>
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
              <h3 class="card-title">Historial perteneciente al disp. inteligente "{{ $disp_intel->nombre }}"</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>FECHA DE INICIO</th>
                    <th>HORA</th>
                    <th>VALOR</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($disp_intel->histosdispsintels as $hist_disp_intel)
                  <tr>
                    <th style="font-weight: 400 !important;">{{ $hist_disp_intel->fecha_inicio }}</th>
                    <th style="font-weight: 400 !important;">{{ $hist_disp_intel->hora }}</th>
                    <th style="font-weight: 400 !important;">{{ $hist_disp_intel->valor }}</th>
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