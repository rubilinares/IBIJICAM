@extends('Layout/vista')

@section('title', 'Invernadero | BD_INVERNADERO')

@section('abrir_tablas', 'menu-open')
@section('activar_tablas', 'active')
@section('activar_invernadero', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Tabla Invernaderos</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Invernaderos</li>
@endsection

@section('titulo_tabla', 'Invernaderos')

@section('select_registros')
  action="{{ url('invernadero') }}"
@endsection

@section('boton_excel')
  href="{{ url('invernadero-excel') }}" target="_blank"
@endsection

@section('boton_pdf')
  href="{{ url('invernadero-pdf') }}" target="_blank"
@endsection

@section('boton_registrar')
  href="{{ url('invernadero/create') }}"
@endsection

@section('buscador')
  <div class="input-group input-group-sm" style="width: 150px;">
    <input type="text" name="table_search" class="form-control float-right" placeholder="Search">

    <div class="input-group-append">
      <button type="submit" class="btn btn-default">
        <i class="fas fa-search"></i>
      </button>
    </div>
  </div>
@endsection

@section('columnas')
  <th>ID</th>
  <th>NOMBRE</th>
  <th>LONGITUD</th>
  <th>LATITUD</th>
  <th>ANCHO</th>
  <th>ALTO</th>
  <th>LARGO</th>
  <th>DESCRIPCIÓN</th>
@endsection

@section('cuerpo_tabla')
  @foreach($invernaderos as $invernadero)
  <tr>
    <th style="font-weight: 400 !important;">{{ $invernadero->id }}</th>
    <th style="font-weight: 400 !important;">{{ $invernadero->nombre }}</th>
    <th style="font-weight: 400 !important;">{{ $invernadero->longitud }}</th>
    <th style="font-weight: 400 !important;">{{ $invernadero->latitud }}</th>
    <th style="font-weight: 400 !important;">{{ $invernadero->ancho }}</th>
    <th style="font-weight: 400 !important;">{{ $invernadero->alto }}</th>
    <th style="font-weight: 400 !important;">{{ $invernadero->largo }}</th>
    <th style="font-weight: 400 !important;">{{ $invernadero->descripcion }}</th>
    <th style="display: flex; flex-direction: row; justify-content: flex-start;">
      <a href="{{ url('invernadero/'.$invernadero->id.'/edit') }}" class="btn btn-info btn-sm" style="margin-right: 5px;">Editar</a>
      <form onsubmit="return preguntar(event, 'formEliminar{{ $invernadero->id }}');" id="formEliminar{{ $invernadero->id }}" action="{{ url('invernadero/'.$invernadero->id) }}" method="post">
        @method("DELETE")
        @csrf
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirmar()">Eliminar</button>
      </form>
      <a href="{{ url('invernadero/'.$invernadero->id) }}" class="btn btn-warning btn-sm" style="margin-left: 5px; color: white;">Mostrar</a>
    </th>
  </tr>
  @endforeach
@endsection

@section('mas')
  <!-- Script de la gráfica -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const ctx = document.getElementById('tabla_grafica');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: @json($invernaderos->pluck('nombre')),
        datasets: [
          {
            label: 'Ancho',
            data: @json($invernaderos->pluck('ancho')),
            backgroundColor: '#47c81832',
            borderColor: '#47c818',
            borderWidth: 1
          },
          {
            label: 'Alto',
            data: @json($invernaderos->pluck('alto')),
            backgroundColor: '#18c4e232',
            borderColor: '#18c4e2',
            borderWidth: 1
          },
          {
            label: 'Largo',
            data: @json($invernaderos->pluck('largo')),
            backgroundColor: '#e2ca1832',
            borderColor: '#e2ca18',
            borderWidth: 1
          },
        ]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
  </script>
@endsection