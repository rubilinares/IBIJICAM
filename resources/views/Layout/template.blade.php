<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>

<!-- Google Font: Source Sans Pro -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
<!-- Font Awesome CDN (opcional) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<!-- Ionicons -->
<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">

<!-- Local CSS (corregido con asset) -->
<link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
<link rel="stylesheet" href="{{ asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('plugins/jqvmap/jqvmap.min.css') }}">
<link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
<link rel="stylesheet" href="{{ asset('plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
<link rel="stylesheet" href="{{ asset('plugins/daterangepicker/daterangepicker.css') }}">
<link rel="stylesheet" href="{{ asset('plugins/summernote/summernote-bs4.min.css') }}">
<link rel="shortcut icon" href="{{ asset('dist/img/injo.png') }}" type="image/x-icon">


    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Conexión MQTT -->
    <script type="text/javascript" src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
    
    @yield('links')
    @yield('estilos')
    @yield('funciones')
    <script>
      function cerrar() {
        const swalWithBootstrapButtons = Swal.mixin({
          customClass: {
            confirmButton: "btn btn-success ml-3",
            cancelButton: "btn btn-danger"
          },
          buttonsStyling: false
        });
        swalWithBootstrapButtons.fire({
          title: "¿Estás seguro?",
          text: "Se cerrará la sesión actual!",
          icon: "warning",
          showCancelButton: true,
          confirmButtonText: "Si, Cerrar Sesión!",
          cancelButtonText: "No, Cancelar!",
          reverseButtons: true
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.href = "{{ route('logout') }}";
          } else if (
            /* Read more about handling dismissals below */
            result.dismiss === Swal.DismissReason.cancel
          ) {
            swalWithBootstrapButtons.fire({
              title: "Cancelado",
              text: "La sesión sigue abierta :)",
              icon: "error"
            });
          }
        });
        // Retornar false para evitar la acción predeterminada del enlace
        return false;
      }
    </script>
  </head>
  <body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

      @php /* @yield('preloader') */ @endphp

    <!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-light" style="background-color: #606C38 !important;">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
    <i class="fas fa-bars" style="color: white !important;"></i>
</a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
    <a href="{{ url('menu') }}" class="nav-link" style="color: white !important;">Menu</a>
</li>
<li class="nav-item d-none d-sm-inline-block">
    <a href="{{ url('perfil') }}" class="nav-link" style="color: white !important;">Perfil</a>
</li>

    </ul>
</nav>


        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto">
          <!-- Navbar Search -->
          <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
              <i class="fas fa-expand-arrows-alt"></i>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.navbar -->

      <!-- Main Sidebar Container -->
      <aside class="main-sidebar sidebar-dark-primary elevation-4" 
       style="background-color:rgba(96, 108, 56, 1) !important;">

   
  <!-- Brand Logo -->
<a href="{{ url('menu') }}" class="brand-link"
   style="display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; padding:15px 0;">

    <img src="{{ asset('dist/img/iso.png') }}"
         alt="Logo"
         style="width:100px; height:auto; object-fit:contain; margin-bottom:8px;">

    <span class="brand-text font-weight-light"
          style="font-size:18px; color:white;">
        Invernadero <span style="color:white;"> Bioclimático</span>
    </span>
</a>


        <!-- Sidebar -->
        <div class="sidebar">
          <!-- Sidebar user panel (optional) -->
          <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
             <img src="{{ asset('image/' . Auth::user()->image) }}" class="img-circle elevation-2" alt="User Image" style="height: 2.1rem; object-fit: cover;">
            </div>
            <div class="info">
              @php $nombre_usuario = Auth::user()->user; @endphp
              <a href="{{ url('perfil') }}" class="d-block"> @yield('usuario_nombre', $nombre_usuario) </a>
            </div>
          </div>

         

          <!-- Sidebar Menu -->
          <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
              <!-- Add icons to the links using the .nav-icon class with font-awesome or any other icon font library -->
              <li class="nav-item @yield('abrir_menu_iot')">
                <a class="nav-link @yield('activar_menu_iot')">
                  <i class="nav-icon fa-solid fa-bars"></i>
                  <p>
                    Menu IoT
                    <i class="fas fa-angle-left right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{ url('ventilacion') }}" class="nav-link @yield('activar_ventilacion')">
                      <i class="nav-icon fa-solid fa-fan"></i>
                      <p>Ventilación</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('iluminacion') }}" class="nav-link @yield('activar_iluminacion')">
                      <i class="nav-icon fa-solid fa-lightbulb"></i>
                      <p>Iluminación</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('sistema_riego') }}" class="nav-link @yield('activar_sistema_riego')">
                      <i class="nav-icon fa-solid fa-droplet"></i>
                      <p>Sistema de Riego</p>
                    </a>
                  </li>
                  
                  <li class="nav-item">
                    <a href="{{ url('landing') }}" class="nav-link @yield('activar_landing_page')">
                      <i class="nav-icon fa-solid fa-desktop"></i>
                      <p>Landing Page</p>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="nav-item @yield('abrir_tablas')">
                <a class="nav-link @yield('activar_tablas')">
                  <i class="nav-icon fa-solid fa-table"></i>
                  <p>
                    Tablas
                    <i class="fas fa-angle-left right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-header">TABLAS PRINCIPALES</li>
                  <li class="nav-item">
                    <a href="{{ url('invernadero') }}" class="nav-link @yield('activar_invernadero')">
                      <i class="nav-icon fa-solid fa-tree"></i>
                      <p>Invernadero</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('cultivo') }}" class="nav-link @yield('activar_cultivo')">
                      <i class="nav-icon fa-solid fa-leaf"></i>
                      <p>Cultivos</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('cama') }}" class="nav-link @yield('activar_cama')">
                      <i class="nav-icon fa-solid fa-land-mine-on"></i>
                      <p>Camas</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('sensor') }}" class="nav-link @yield('activar_sensor')">
                      <i class="nav-icon fa-solid fa-microchip"></i>
                      <p>Sensores</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('disp_intel') }}" class="nav-link @yield('activar_disp_intel')">
                      <i class="nav-icon fa-solid fa-mobile"></i>
                      <p>Dispositivos Inteligentes</p>
                    </a>
                  </li>
                  <li class="nav-header">TABLAS SECUNDARIAS</li>
                  <li class="nav-item">
                    <a href="{{ url('cama_sensor') }}" class="nav-link @yield('activar_cama_sensor')">
                      <i class="nav-icon fa-solid fa-crosshairs"></i>
                      <p>Cama Sensor</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('cultivo_cama') }}" class="nav-link @yield('activar_cultivo_cama')">
                      <i class="nav-icon fa-solid fa-layer-group"></i>
                      <p>Cultivo Cama</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('lectura_sensor') }}" class="nav-link @yield('activar_lectura_sensor')">
                      <i class="nav-icon fa-solid fa-scroll"></i>
                      <p>Lectura sensor</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('hist_disp_intel') }}" class="nav-link @yield('activar_hist_disp_intel')">
                      <i class="nav-icon fa-solid fa-clipboard"></i>
                      <p>Historial Dispositivo Inteligente</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('estado') }}" class="nav-link @yield('activar_estado')">
                      <i class="nav-icon fa-solid fa-signal"></i>
                      <p>Estado</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('extra') }}" class="nav-link @yield('activar_extra')">
                      <i class="nav-icon fa-solid fa-exclamation-circle"></i>
                      <p>Extra</p>
                    </a>
                  </li>
                  <li class="nav-item @yield('abrir_tipos')">
                    <a class="nav-link @yield('activar_tipos')">
                      <i class="nav-icon fa-solid fa-caret-down"></i>
                      <p>
                        Tipos
                        <i class="fas fa-angle-left right"></i>
                      </p>
                    </a>
                    <ul class="nav nav-treeview">
                      <li class="nav-item">
                        <a href="{{ url('tipo_cultivo') }}" class="nav-link @yield('activar_tipo_cultivo')">
                          <i class="nav-icon fa-solid fa-leaf"></i>
                          <p>Tipo Cultivos</p>
                        </a>
                      </li>
                      <li class="nav-item">
                        <a href="{{ url('tipo_sensor') }}" class="nav-link @yield('activar_tipo_sensor')">
                          <i class="nav-icon fa-solid fa-microchip"></i>
                          <p>Tipo Sensores</p>
                        </a>
                      </li>
                      <li class="nav-item">
                        <a href="{{ url('tipo_disp_intel') }}" class="nav-link @yield('activar_tipo_disp_intel')">
                          <i class="nav-icon fa-solid fa-mobile"></i>
                          <p>Tipo Dispositivos Inteligentes</p>
                        </a>
                      </li>
                    </ul>
                  </li>
                </ul>
              </li>
 @if(auth()->check() && !in_array(auth()->user()->rol_id, [3,4]))
<li class="nav-item @yield('abrir_seguridad')">
    <a class="nav-link @yield('activar_seguridad')">
      <i class="nav-icon fa-solid fa-lock"></i>
      <p>
        Seguridad
        <i class="fas fa-angle-left right"></i>
      </p>
    </a>
    <ul class="nav nav-treeview">
      <li class="nav-item">
        <a href="{{ url('usuario') }}" class="nav-link @yield('activar_usuario')">
          <i class="nav-icon fa-solid fa-users"></i>
          <p>Usuarios</p>
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ url('rol') }}" class="nav-link @yield('activar_rol')">
          <i class="nav-icon fa-solid fa-helmet-safety"></i>
          <p>Roles</p>
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ url('permiso') }}" class="nav-link @yield('activar_permiso')">
          <i class="nav-icon fa-solid fa-address-book"></i>
          <p>Permisos</p>
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ url('contraseña') }}" class="nav-link @yield('activar_Contraseña')">
          <i class="nav-icon fa-solid fa-shield-alt"></i>
          <p>Contraseña</p>
        </a>
      </li>
      @php /*
      <li class="nav-item">
        <a href="{{ url('rol_permiso') }}" class="nav-link @yield('activar_rol_permiso')">
          <i class="nav-icon fa-solid fa-screwdriver-wrench"></i>
          <p>Roles Permisos</p>
        </a>
      </li>
      */ @endphp
    </ul>
</li>
@endif

              <li class="nav-item">
                <a href="{{ route('logout') }}" class="nav-link" onclick="return cerrar()">
                  <i class="nav-icon far fa-circle text-info"></i>
                  <p>Cerrar sesión</p>
                </a>
              </li>
            </ul>
          </nav>
          <!-- /.sidebar-menu -->
        </div>
        <!-- /.sidebar -->
      </aside>

      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-sm-6">
                @yield('titulo_pagina')
              </div><!-- /.col -->
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  @yield('referencia_pagina')
                </ol>
              </div><!-- /.col -->
            </div><!-- /.row -->
          </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        @yield('contenido')
        <!-- /.content -->
      </div>
      <!-- /.content-wrapper -->
      <footer class="main-footer">
        <strong>Copyright &copy; 2016-2024 <a href="#">INVERNADERO</a>.</strong>
        Todos los derechos reservados.
        <div class="float-right d-none d-sm-inline-block">
          <b>Version</b> 3.2.0
        </div>
      </footer>

      <!-- Control Sidebar -->
      <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
      </aside>
      <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->

    @yield('apis')
    @yield('scripts')
    @yield('alertas')
    @yield('mas')

<script src="{{ asset('js/index.js') }}"></script>

<!-- Librerías -->
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/jquery-ui/jquery-ui.min.js') }}"></script>
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('plugins/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('plugins/sparklines/sparkline.js') }}"></script>
<script src="{{ asset('plugins/jqvmap/jquery.vmap.min.js') }}"></script>
<script src="{{ asset('plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
<script src="{{ asset('plugins/jquery-knob/jquery.knob.min.js') }}"></script>
<script src="{{ asset('plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('plugins/daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<script src="{{ asset('plugins/summernote/summernote-bs4.min.js') }}"></script>
<script src="{{ asset('plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<script src="{{ asset('dist/js/adminlte.js') }}"></script>

  </body>
</html>