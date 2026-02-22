@extends('Layout/muestras')

@section('title', 'Mostrar Rol | BD_INVERNADERO')

@section('abrir_seguridad', 'menu-open')
@section('activar_seguridad', 'active')
@section('activar_rol', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Mostrar Rol</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Roles</li>
@endsection

@section('regresar')
  href="{{ url('rol') }}"
@endsection

@section('mostrar_editar')
  <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
      <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $rol->id }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ROL </label>
      <input class="form-control mb-3" type="text" name="rol" placeholder="Rol" value="{{ $rol->rol }}" readonly>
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
              <h3 class="card-title">Usuarios pertenecientes al rol "{{ $rol->rol }}"</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>IMAGEN</th>
                    <th>USUARIO</th>
                    <th>CORREO</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($rol->usuarios as $usuario)
                  <tr>
                    <th style="font-weight: 400 !important;"><img src="../image/{{ $usuario->image }}" alt="{{ $usuario->image }}" style="max-width: 60px; max-height: 50px; border-radius: 20%;"></th>
                    <th style="font-weight: 400 !important;">{{ $usuario->user }}</th>
                    <th style="font-weight: 400 !important;">{{ $usuario->email }}</th>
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