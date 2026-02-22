@extends('Layout/muestras')

@section('title', 'Mostrar Tipo Dispositivo Inteligente | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('abrir_tipos', 'menu-open')
@section('activar_tipos', 'active')
@section('activar_tipo_disp_intel', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Mostrar Tipo Disp. Intelig.</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Tipos Disps. Inteligs.</li>
@endsection

@section('regresar')
  href="{{ url('tipo_disp_intel') }}"
@endsection

@section('mostrar_editar')
  <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
      <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $tipo_disp_intel->id }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> TIPO </label>
      <input class="form-control mb-3" type="text" name="tipo" placeholder="Tipo" value="{{ $tipo_disp_intel->tipo }}" readonly>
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
              <h3 class="card-title">Disps. inteligentes pertenecientes al tipo de dispositivo "{{ $tipo_disp_intel->tipo }}"</h3>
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
                  @foreach($tipo_disp_intel->dispsintels as $disp_intel)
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