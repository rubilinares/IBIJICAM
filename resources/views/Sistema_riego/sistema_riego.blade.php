@extends('Layout/menus')

@section('title', 'Sistema de Riego | BD_INVERNADERO')

@section('activar_sistema_riego', 'active')

@section('titulo_pagina')
  <h1 class="m-0" style="display: flex; flex-grow: 1;">Sistema de Riego</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><p style="position: absolute; left: 0; color: #7d8a7f;">B1 = Bomba 1</p><a href="#">Menu</a></li>
  <li class="breadcrumb-item active" style="display: flex; flex-grow: 1;">Sistema de Riego</li>
@endsection

@section('contenido')
  <main>
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row" style="justify-content: space-around; width: 100%;">
          @php
            $colores = ['bg-info', 'bg-success', 'bg-warning', 'bg-danger'];
            $contenedores = $elementos->whereBetween('id', [17, 20]);
          @endphp
          @foreach ($contenedores as $contenedor)
            @php $color = $colores[$contenedor->numero - 1]; @endphp
            <div class="small-box {{ $color }}" style="display: flex; flex-direction: column; text-align: center; padding: 0 0.5% 0.5% 0.5%; width: 23%;">
              <div style="height: 4vh; color: white;">
                <p>CAMA {{ $contenedor->numero }}</p>
              </div>
              <div style="display: flex; flex-direction: row; justify-content: space-around;">
                <div style="width: 98%;">
                  <!-- small box -->
                  <div class="small-box bg-light" style="margin-bottom: 0.82vh;">
                    <div class="inner">
                      <div><img id="bomba-{{ $contenedor->numero }}" style="width: 100%;" src="{{ $contenedor->estado == 1 ? 'img/bomba-prendido.gif' : 'img/bomba-apagado.avif' }}"></div>
                    </div>
                    <div style="display: flex; flex-direction: row; justify-content: space-around;">
                      <p style="color: #7d8a7f;">B{{ $contenedor->numero }}</p>
                      <div class="contenedor">
                        <input type="checkbox" {{ $contenedor->estado == 1 ? 'checked' : '' }} id="cuadro-{{ $contenedor->numero }}" class="cuadro" onchange="cambiarEstadoBomba({{ $contenedor->numero }}, this)">
                        <label for="cuadro-{{ $contenedor->numero }}" id="rectan-{{ $contenedor->numero }}"></label>
                      </div>
                      <p style="visibility: hidden;">B0</p>
                    </div>
                  </div>
                </div>
                <!-- ./col -->
              </div>
            </div>
          @endforeach
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </main>
@endsection