@extends('Layout/menus')

@section('title', 'Iluminación | BD_INVERNADERO')

@section('activar_iluminacion', 'active')

@section('titulo_pagina')
  <h1 class="m-0" style="display: flex; flex-grow: 1;">Iluminación</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><p style="position: absolute; left: 0; color: #7d8a7f;">F1 = Foco 1</p><a href="#">Menu</a></li>
  <li class="breadcrumb-item active" style="display: flex; flex-grow: 1;">Iluminación</li>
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
            $contenedores = $elementos->whereBetween('id', [9, 16])->chunk(2);
          @endphp
          @foreach ($contenedores as $index => $grupo)
            @php $color = $colores[$index % count($colores)]; @endphp
            <div class="small-box {{ $color }}" style="display: flex; flex-direction: column; text-align: center; padding: 0 0.5% 0.5% 0.5%; width: 48%;">
              <div style="height: 4vh; color: white;">
                <p>CAMA {{ $index + 1 }}</p>
              </div>
              <div style="display: flex; flex-direction: row; justify-content: space-around;">
                @foreach ($grupo as $elemento)
                  <div style="width: 48%;">
                    <!-- small box -->
                    <div class="small-box bg-light" style="margin-bottom: 0.82vh;">
                      <div class="inner">
                        <div><img id="foco-{{ $elemento->numero }}" style="width: 100%; aspect-ratio: 9/11;" src="{{ $elemento->estado == 1 ? 'img/foco-prendido.avif' : 'img/foco-apagado.avif' }}"></div>
                      </div>
                      <div style="display: flex; flex-direction: row; justify-content: space-around;">
                        <p style="color: #7d8a7f;">F{{ $elemento->numero }}</p>
                        <div class="contenedor">
                          <input type="checkbox" {{ $elemento->estado == 1 ? 'checked' : '' }} id="cuadro-{{ $elemento->numero }}" class="cuadro" onchange="cambiarEstadoFoco({{ $elemento->numero }}, this)">
                          <label for="cuadro-{{ $elemento->numero }}" id="rectan-{{ $elemento->numero }}"></label>
                        </div>
                        <p style="visibility: hidden;">F0</p>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </main>
@endsection