@extends('Layout/muestras')

@section('title', 'Mostrar Historial Dispositivo Inteligente | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_hist_disp_intel', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Mostrar Historial Disp. Intelig.</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Historial Disps. Inteligs.</li>
@endsection

@section('regresar')
  href="{{ url('hist_disp_intel') }}"
@endsection

@section('mostrar_editar')
  <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
      <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $hist_disp_intel->id }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> FECHA DE INICIO </label>
      <input class="form-control mb-3" type="date" name="fecha_inicio" placeholder="Fecha de Inicio" value="{{ $hist_disp_intel->fecha_inicio }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> HORA </label>
      <input class="form-control mb-3" type="time" name="hora" placeholder="Hora" value="{{ $hist_disp_intel->hora }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> VALOR </label>
      <input class="form-control mb-3" type="text" name="valor" placeholder="Valor" value="{{ $hist_disp_intel->valor }}" readonly>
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
              <h3 class="card-title">El historial del "{{ $hist_disp_intel->fecha_inicio }}" pertenece al disp. inteligente</h3>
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
                  <tr>
                    <th style="font-weight: 400 !important;">{{ $histos_disps_intels->dispintel->nombre }}</th>
                    <th style="font-weight: 400 !important;">{{ $histos_disps_intels->dispintel->modelo }}</th>
                    <th style="font-weight: 400 !important;">{{ $histos_disps_intels->dispintel->descripcion }}</th>
                    <th style="font-weight: 400 !important;">{{ $histos_disps_intels->dispintel->alcance }}</th>
                    <th style="font-weight: 400 !important;">{{ $histos_disps_intels->dispintel->topic }}</th>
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