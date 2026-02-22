@extends('Layout/menus')

@section('title', 'Ventilación | BD_INVERNADERO')

@section('activar_ventilacion', 'active')

@section('estilos')
  <style>
  /* ========================================
   CSS PARA VENTILACIÓN - PALETA IBI-JÍCAMA
   ======================================== */

:root {
  --dark-moss: #606C38;
  --pakistan-green: #283618;
  --cornsilk: #FEFAE0;
  --earth-yellow: #DDA15E;
  --tigers-eye: #BC6C25;
}

/* Fondo general */
.content-wrapper {
  background: linear-gradient(135deg, var(--cornsilk) 0%, #f5f1e3 100%) !important;
}

/* ========================================
   HEADERS DE CAMAS (CAMA 1, CAMA 2, etc.)
   ======================================== */

/* CAMA 1 - Azul verdoso */
.small-box.bg-info {
  background: linear-gradient(135deg, #2d9687 0%, #1f6b5e 100%) !important;
  border-radius: 20px !important;
  overflow: hidden !important;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1) !important;
  transition: transform 0.3s ease, box-shadow 0.3s ease !important;
}

.small-box.bg-info:hover {
  transform: translateY(-5px) !important;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15) !important;
}

/* CAMA 2 - Dark Moss Green */
.small-box.bg-success {
  background: linear-gradient(135deg, var(--dark-moss) 0%, #4a5d2a 100%) !important;
  border-radius: 20px !important;
  overflow: hidden !important;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1) !important;
  transition: transform 0.3s ease, box-shadow 0.3s ease !important;
}

.small-box.bg-success:hover {
  transform: translateY(-5px) !important;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15) !important;
}

/* CAMA 3 - Earth Yellow */
.small-box.bg-warning {
  background: linear-gradient(135deg, var(--earth-yellow) 0%, #c98d4f 100%) !important;
  border-radius: 20px !important;
  overflow: hidden !important;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1) !important;
  transition: transform 0.3s ease, box-shadow 0.3s ease !important;
}

.small-box.bg-warning:hover {
  transform: translateY(-5px) !important;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15) !important;
}

/* CAMA 4 - Tiger's Eye */
.small-box.bg-danger {
  background: linear-gradient(135deg, var(--tigers-eye) 0%, #9d5a1f 100%) !important;
  border-radius: 20px !important;
  overflow: hidden !important;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1) !important;
  transition: transform 0.3s ease, box-shadow 0.3s ease !important;
}

.small-box.bg-danger:hover {
  transform: translateY(-5px) !important;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15) !important;
}

/* Texto "CAMA X" en los headers */
.small-box.bg-info > div:first-child p,
.small-box.bg-success > div:first-child p,
.small-box.bg-warning > div:first-child p,
.small-box.bg-danger > div:first-child p {
  color: white !important;
  font-weight: bold !important;
  font-size: 18px !important;
}

/* ========================================
   TARJETAS DE VENTILADORES
   ======================================== */
.small-box.bg-light {
  background: white !important;
  border-radius: 16px !important;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08) !important;
  transition: all 0.3s ease !important;
  border: 2px solid transparent !important;
}

.small-box.bg-light:hover {
  border-color: var(--earth-yellow) !important;
  box-shadow: 0 6px 20px rgba(221, 161, 94, 0.3) !important;
  transform: translateY(-3px) !important;
}

/* Texto de las etiquetas V1, V2, etc - SOBRESCRIBE el estilo inline */
.small-box.bg-light p[style*="color"] {
  color: var(--pakistan-green) !important;
  font-weight: 600 !important;
}

/* ========================================
   TOGGLE SWITCH (Interruptor)
   ======================================== */
.contenedor {
  position: relative;
}

.cuadro {
  display: none;
}

.cuadro + label {
  width: 50px;
  height: 26px;
  background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
  border-radius: 13px;
  position: relative;
  cursor: pointer;
  display: block;
  transition: all 0.3s ease;
  box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
}

.cuadro + label::after {
  content: '';
  width: 22px;
  height: 22px;
  background: white;
  border-radius: 50%;
  position: absolute;
  top: 2px;
  left: 2px;
  transition: all 0.3s ease;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
}

/* Estado ON */
.cuadro:checked + label {
  background: linear-gradient(135deg, var(--dark-moss) 0%, #4a5d2a 100%) !important;
  box-shadow: 0 2px 8px rgba(96, 108, 56, 0.4) !important;
}

.cuadro:checked + label::after {
  left: 26px;
}

.cuadro + label:hover {
  transform: scale(1.05);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
}

/* ========================================
   BREADCRUMB Y TÍTULO
   ======================================== */

/* Texto del breadcrumb - SOBRESCRIBE estilo inline */
.breadcrumb-item p[style*="color"] {
  color: var(--pakistan-green) !important;
}

.breadcrumb-item a {
  color: var(--tigers-eye) !important;
}

.breadcrumb-item a:hover {
  color: var(--pakistan-green) !important;
}

.breadcrumb-item.active {
  color: var(--pakistan-green) !important;
}

/* Título de la página - SOBRESCRIBE estilo inline */
h1.m-0[style] {
  color: var(--pakistan-green) !important;
}

/* ========================================
   RESPONSIVE
   ======================================== */
@media (max-width: 768px) {
  .small-box.bg-info,
  .small-box.bg-success,
  .small-box.bg-warning,
  .small-box.bg-danger {
    width: 100% !important;
    margin-bottom: 20px !important;
  }
}
      
  </style>
@endsection

@section('titulo_pagina')
  <h1 class="m-0" style="display: flex; flex-grow: 1;">Ventilación</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><p style="position: absolute; left: 0; color: #7d8a7f;">V1 = Ventilador 1</p><a href="#">Menu</a></li>
  <li class="breadcrumb-item active" style="display: flex; flex-grow: 1;">Ventilación</li>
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
            $contenedores = $elementos->whereBetween('id', [1, 8])->chunk(2);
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
                        <div><img id="ventilador-{{ $elemento->numero }}" style="width: 100%;" src="{{ $elemento->estado == 1 ? 'img/ventilador-prendido.gif' : 'img/ventilador-apagado.avif' }}"></div>
                      </div>
                      <div style="display: flex; flex-direction: row; justify-content: space-around;">
                        <p style="color: #7d8a7f;">V{{ $elemento->numero }}</p>
                        <div class="contenedor">
                          <input type="checkbox" {{ $elemento->estado == 1 ? 'checked' : '' }} id="cuadro-{{ $elemento->numero }}" class="cuadro" onchange="cambiarEstadoVentilador({{ $elemento->numero }}, this)">
                          <label for="cuadro-{{ $elemento->numero }}" id="rectan-{{ $elemento->numero }}"></label>
                        </div>
                        <p style="visibility: hidden;">V0</p>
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