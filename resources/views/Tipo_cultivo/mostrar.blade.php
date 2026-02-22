@extends('Layout/muestras')

@section('title', 'Mostrar Tipo Cultivo | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('abrir_tipos', 'menu-open')
@section('activar_tipos', 'active')
@section('activar_tipo_cultivo', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Mostrar Tipo Cultivo</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Tipos Cultivos</li>
@endsection

@section('regresar')
  href="{{ url('tipo_cultivo') }}"
@endsection

@section('mostrar_editar')
  <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
      <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $tipo_cultivo->id }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> TIPO </label>
      <input class="form-control mb-3" type="text" name="tipo" placeholder="Tipo" value="{{ $tipo_cultivo->tipo }}" readonly>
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
              <h3 class="card-title">Cultivos pertenecientes al tipo de cultivo "{{ $tipo_cultivo->tipo }}"</h3>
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
                  @foreach($tipo_cultivo->cultivos as $cultivo)
                  <tr>
                    <th style="font-weight: 400 !important;">{{ $cultivo->nombre }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivo->descripcion }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivo->min_humedad }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivo->max_humedad }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivo->min_luminosidad }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivo->max_luminosidad }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivo->min_temperatura }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivo->max_temperatura }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivo->tiempo_crecimiento }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivo->tiempo_vida }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivo->tipo_sembrado }}</th>
                    <th style="font-weight: 400 !important;">{{ $cultivo->imagen }}</th>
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