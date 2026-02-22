@extends('Layout/muestras')

@section('title', 'Mostrar Landing | BD_INVERNADERO')

@section('abrir_menu_iot', 'menu-open')
@section('activar_menu_iot', 'active')
@section('activar_landing_page', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Mostrar Landing Page</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Landing Page</li>
@endsection

@section('regresar')
  href="{{ url('landing') }}"
@endsection

@section('mostrar_editar')
  <div style="display: flex !important; flex-direction: column !important; width: 250px !important; align-items: center;">
    <label style="font-weight: 400 !important; color: cornflowerblue;"> IMAGEN </label>
    <img src="../image/{{ $landing->imagen }}" alt="{{ $landing->imagen }}" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid grey;">
  </div>
</div>
<div class="card-body">
  <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
      <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $landing->id }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> TÍTULO </label>
      <input class="form-control mb-3" type="text" name="titulo" placeholder="Título" value="{{ $landing->titulo }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> DESCRIPCIÓN </label>
      <input class="form-control mb-3" type="text" name="descripcion" placeholder="Descripción" value="{{ $landing->descripcion }}" readonly>
    </div>
    <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
      <label style="font-weight: 400 !important; color: cornflowerblue;"> BOTÓN </label>
      <input class="form-control mb-3" type="text" name="boton" placeholder="Botón" value="{{ $landing->boton }}" readonly>
    </div>
  </div>
</div>
@endsection