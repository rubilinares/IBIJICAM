@extends('Layout/muestras')

@section('title', 'Mostrar Estado | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_estado', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Mostrar Estado</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Estados</li>
@endsection

@section('regresar')
  href="{{ url('estado') }}"
@endsection

@section('mostrar_editar')
  <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
      <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $estado->id }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ESTADO </label>
      <input class="form-control mb-3" type="text" name="estado" placeholder="Estado" value="{{ $estado->estado }}" readonly>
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
              <h3 class="card-title">Sensores pertenecientes al estado "{{ $estado->estado }}"</h3>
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
                  @foreach($estado->sensores as $sensor)
                  <tr>
                    <th style="font-weight: 400 !important;">{{ $sensor->nombre }}</th>
                    <th style="font-weight: 400 !important;">{{ $sensor->numero_serie }}</th>
                    <th style="font-weight: 400 !important;">{{ $sensor->modelo }}</th>
                    <th style="font-weight: 400 !important;">{{ $sensor->descripcion }}</th>
                    <th style="font-weight: 400 !important;">{{ $sensor->topic }}</th>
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
              <h3 class="card-title">Disps. Inteligentes pertenecientes al estado "{{ $estado->estado }}"</h3>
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
                  @foreach($estado->dispsintels as $disp_intel)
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
@endsection