@extends('Layout/muestras')

@section('title', 'Mostrar Usuario | BD_INVERNADERO')

@section('abrir_seguridad', 'menu-open')
@section('activar_seguridad', 'active')
@section('activar_usuario', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Mostrar Usuario</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Usuarios</li>
@endsection

@section('regresar')
  href="{{ url('usuario') }}"
@endsection

@section('mostrar_editar')
  <div style="display: flex !important; flex-direction: column !important; width: 250px !important; align-items: center;">
    <label style="font-weight: 400 !important; color: cornflowerblue;"> IMAGEN </label>
    <img src="../image/{{ $usuario->image }}" alt="{{ $usuario->image }}" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid grey;">
  </div>
</div>
<div class="card-body">
  <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
      <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $usuario->id }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> USUARIO </label>
      <input class="form-control mb-3" type="text" name="user" placeholder="Nombre" value="{{ $usuario->user }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> CORREO </label>
      <input class="form-control mb-3" type="text" name="email" placeholder="Correo" value="{{ $usuario->email }}" readonly>
    </div>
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
              <h3 class="card-title">El usuario "{{ $usuario->user }}" pertenece al rol</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>ROL</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <th style="font-weight: 400 !important;">{{ $usuarios->rol->rol }}</th>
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