@extends('Layout/muestras')

@section('title', 'Mostrar Cultivo Cama | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_cultivo_cama', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Mostrar Cultivo Cama</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Cultivos Camas</li>
@endsection

@section('regresar')
  href="{{ url('cultivo_cama') }}"
@endsection

@section('mostrar_editar')
  <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
      <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $cultivo_cama->id }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> FECHA DE SIEMBRA </label>
      <input class="form-control mb-3" type="text" name="fecha_siembra" placeholder="Fecha de Siembra" value="{{ $cultivo_cama->fecha_siembra }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> FECHA DE COSECHA </label>
      <input class="form-control mb-3" type="text" name="fecha_cosecha" placeholder="Fecha de Cosecha" value="{{ $cultivo_cama->fecha_cosecha }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> UBICACIÓN DE LA CAMA </label>
      <input class="form-control mb-3" type="text" name="ubicacion_cama" placeholder="Ubicación de la Cama" value="{{ $cultivo_cama->ubicacion_cama }}" readonly>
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
              <h3 class="card-title">La fecha de siembra "{{ $cultivo_cama->fecha_siembra }}" pertenece al cultivo</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>NOMBRE</th>
                    <th>DESCRIPCIÓN</th>
                    <th>MÍNIMO DE HÚMEDAD</th>
                    <th>MÁXIMO DE HÚMEDAD</th>
                    <th>MÍNIMO DE LUMINOSIDAD</th>
                    <th>MÁXIMO DE LUMINOSIDAD</th>
                    <th>MÍNIMO DE TEMPERATURA</th>
                    <th>MÁXIMO DE TEMPERATURA</th>
                    <th>TIEMPO DE CRECIMIENTO</th>
                    <th>TIEMPO DE VIDA</th>
                    <th>TIPO DE SEMBRADO</th>
                    <th>IMAGEN</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <th style="font-weight: 400 !important;">{{ $cultivos_camas->cultivo->nombre }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivos_camas->cultivo->descripcion }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivos_camas->cultivo->min_humedad }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivos_camas->cultivo->max_humedad }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivos_camas->cultivo->min_luminosidad }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivos_camas->cultivo->max_luminosidad }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivos_camas->cultivo->min_temperatura }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivos_camas->cultivo->max_temperatura }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivos_camas->cultivo->tiempo_crecimiento }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivos_camas->cultivo->tiempo_vida }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivos_camas->cultivo->tipo_sembrado }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivos_camas->cultivo->imagen }}</th>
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
              <h3 class="card-title">La fecha de siembra "{{ $cultivo_cama->fecha_siembra }}" pertenece a la cama</h3>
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
                    <th style="font-weight: 400 !important;">{{ $cultivos_camas->cama->nombre }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivos_camas->cama->largo }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivos_camas->cama->ancho }}</th>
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