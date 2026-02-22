<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Mostrar Rol Permiso | BD_INVERNADERO</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="../plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="../plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="../plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="../plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="../plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="../plugins/summernote/summernote-bs4.min.css">
  <script type="text/javascript">
    function cerrar() {
      return confirm("¿Estás seguro que quieres cerrar la sesión?");
    }
	</script>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="../menu" class="nav-link">Menu</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Contacto</a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Navbar Search -->
      <li class="nav-item">
        <a class="nav-link" data-widget="navbar-search" href="#" role="button">
          <i class="fas fa-search"></i>
        </a>
        <div class="navbar-search-block">
          <form class="form-inline">
            <div class="input-group input-group-sm">
              <input class="form-control form-control-navbar" type="search" placeholder="Buscar" aria-label="Search">
              <div class="input-group-append">
                <button class="btn btn-navbar" type="submit">
                  <i class="fas fa-search"></i>
                </button>
                <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </li>

      <!-- Messages Dropdown Menu -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-comments"></i>
          <span class="badge badge-danger navbar-badge">3</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <a href="#" class="dropdown-item">
            <!-- Message Start -->
            <div class="media">
              <img src="../dist/img/user1-128x128.jpg" alt="User Avatar" class="img-size-50 mr-3 img-circle">
              <div class="media-body">
                <h3 class="dropdown-item-title">
                  Bruno Dominguez
                  <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span>
                </h3>
                <p class="text-sm">Llámame cuando puedas...</p>
                <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> Hace 4 horas</p>
              </div>
            </div>
            <!-- Message End -->
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <!-- Message Start -->
            <div class="media">
              <img src="../dist/img/user8-128x128.jpg" alt="User Avatar" class="img-size-50 img-circle mr-3">
              <div class="media-body">
                <h3 class="dropdown-item-title">
                  José Perez
                  <span class="float-right text-sm text-muted"><i class="fas fa-star"></i></span>
                </h3>
                <p class="text-sm">Recibí tu mensaje bro</p>
                <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> Hace 4 horas</p>
              </div>
            </div>
            <!-- Message End -->
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <!-- Message Start -->
            <div class="media">
              <img src="../dist/img/user3-128x128.jpg" alt="User Avatar" class="img-size-50 img-circle mr-3">
              <div class="media-body">
                <h3 class="dropdown-item-title">
                  Sara Negron
                  <span class="float-right text-sm text-warning"><i class="fas fa-star"></i></span>
                </h3>
                <p class="text-sm">La persona ya está aquí</p>
                <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> Hace 5 horas</p>
              </div>
            </div>
            <!-- Message End -->
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item dropdown-footer">Ver todos los mensajes</a>
        </div>
      </li>
      <!-- Notifications Dropdown Menu -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-bell"></i>
          <span class="badge badge-warning navbar-badge">15</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item dropdown-header">15 Notificaciones</span>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-envelope mr-2"></i> 4 nuevos mensajes
            <span class="float-right text-muted text-sm">3 minutos</span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-users mr-2"></i> 8 solicitudes de amistad
            <span class="float-right text-muted text-sm">12 horas</span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-file mr-2"></i> 3 nuevos reportes
            <span class="float-right text-muted text-sm">2 días</span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item dropdown-footer">Ver todas las notificaciones</a>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="../menu" class="brand-link">
      <img src="../dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light" style="display: flex; flex: grow;">Smart<span style="color: rgba(69, 211, 69, 0.7);">Green</span></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="../dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">@auth {{ Auth::user()->name }} @endauth</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>
  
      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fa-solid fa-bars"></i>
              <p>
                Menu IoT
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ url('ventilacion') }}" class="nav-link">
                  <i class="nav-icon fa-solid fa-fan"></i>
                  <p>Ventilación</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('iluminacion') }}" class="nav-link">
                  <i class="nav-icon fa-solid fa-lightbulb"></i>
                  <p>Iluminación</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('sistema_riego') }}" class="nav-link">
                  <i class="nav-icon fa-solid fa-droplet"></i>
                  <p>Sistema de Riego</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fa-solid fa-table"></i>
              <p>
                Tablas
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-header">TABLAS PRINCIPALES</li>
              <li class="nav-item">
                <a href="{{ url('invernadero') }}" class="nav-link">
                  <i class="nav-icon fa-solid fa-tree"></i>
                  <p>Invernadero</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('cultivo') }}" class="nav-link">
                  <i class="nav-icon fa-solid fa-leaf"></i>
                  <p>Cultivos</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('cama') }}" class="nav-link">
                  <i class="nav-icon fa-solid fa-bucket"></i>
                  <p>Camas</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('sensor') }}" class="nav-link">
                  <i class="nav-icon fa-solid fa-microchip"></i>
                  <p>Sensores</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('disp_intel') }}" class="nav-link">
                  <i class="nav-icon fa-solid fa-mobile"></i>
                  <p>Dispositivos Inteligentes</p>
                </a>
              </li>
              <li class="nav-header">TABLAS SECUNDARIAS</li>
              <li class="nav-item">
                <a href="{{ url('cama_sensor') }}" class="nav-link">
                  <i class="nav-icon fa-solid fa-crosshairs"></i>
                  <p>Cama Sensor</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('cultivo_cama') }}" class="nav-link">
                  <i class="nav-icon fa-solid fa-layer-group"></i>
                  <p>Cultivo Cama</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('lectura_sensor') }}" class="nav-link">
                  <i class="nav-icon fa-solid fa-scroll"></i>
                  <p>Lectura sensor</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('hist_disp_intel') }}" class="nav-link">
                  <i class="nav-icon fa-solid fa-clipboard"></i>
                  <p>Historial Dispositivo Inteligente</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('estado') }}" class="nav-link">
                  <i class="nav-icon fa-solid fa-signal"></i>
                  <p>Estado</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon fa-solid fa-caret-down"></i>
                  <p>
                    Tipos
                    <i class="fas fa-angle-left right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{ url('tipo_cultivo') }}" class="nav-link">
                      <i class="nav-icon fa-solid fa-leaf"></i>
                      <p>Tipo Cultivos</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('tipo_sensor') }}" class="nav-link">
                      <i class="nav-icon fa-solid fa-microchip"></i>
                      <p>Tipo Sensores</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ url('tipo_disp_intel') }}" class="nav-link">
                      <i class="nav-icon fa-solid fa-mobile"></i>
                      <p>Tipo Dispositivos Inteligentes</p>
                    </a>
                  </li>
                </ul>
              </li>
            </ul>
          </li>
          <li class="nav-item menu-open">
            <a href="#" class="nav-link active">
              <i class="nav-icon fa-solid fa-lock"></i>
              <p>
                Seguridad
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ url('usuario') }}" class="nav-link">
                  <i class="nav-icon fa-solid fa-users"></i>
                  <p>Usuarios</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('rol') }}" class="nav-link">
                  <i class="nav-icon fa-solid fa-helmet-safety"></i>
                  <p>Roles</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('permiso') }}" class="nav-link">
                  <i class="nav-icon fa-solid fa-address-book"></i>
                  <p>Permisos</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('rol_permiso') }}" class="nav-link active">
                  <i class="nav-icon fa-solid fa-screwdriver-wrench"></i>
                  <p>Roles Permisos</p>
                </a>
              </li>
            </ul>
          </li>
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
            <h1 class="m-0">Mostrar Rol Permiso</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Menu</a></li>
              <li class="breadcrumb-item active">Tabla Rol Permiso</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="container">

            <!-- Main content -->
            <section class="content">
              <div class="container-fluid">
                <!-- Small boxes (Stat box) -->
                <div class="row">
                  <div class="container">
                    <a href="{{ url('rol_permiso') }}" class="btn btn-secondary">Regresar</a><br><br>
                    <div class="row card" style="display: flex !important; align-items: center !important;">
                      <div class="col-md-11">
                        <div class="card-body">
                          <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important;">
                            <div style="display: flex !important; flex-direction: column !important; width: 250px !important;">
                              <label style="font-weight: 400 !important; color: cornflowerblue;"> ID </label>
                              <input class="form-control mb-3" type="text" name="id" placeholder="Id" value="{{ $rol_permiso->id }}" readonly>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /.row -->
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
                        <h3 class="card-title">Esta relación pertenece al rol</h3>
                        <div style="display: flex; flex-direction: row; flex-grow: 1; justify-content: end;">
                          <div class="card-tools">
                            <div class="input-group input-group-sm" style="width: 150px;">
                              <input type="text" name="table_search" class="form-control float-right" placeholder="Search">

                              <div class="input-group-append">
                                <button type="submit" class="btn btn-default">
                                  <i class="fas fa-search"></i>
                                </button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- /.card-header -->
                      <div class="card-body table-responsive p-0">
                        <table class="table table-hover">
                          <thead>
                            <tr>
                              <th>NOMBRE</th>
                              <th>LONGITUD</th>
                              <th>LATITUD</th>
                              <th>ANCHO</th>
                              <th>ALTO</th>
                              <th>LARGO</th>
                              <th>DESCRIPCIÓN</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <th style="font-weight: 400 !important;">{{ $camas->invernadero->nombre }}</th>
                              <th style="font-weight: 400 !important;">{{ $camas->invernadero->longitud }}</th>
                              <th style="font-weight: 400 !important;">{{ $camas->invernadero->latitud }}</th>
                              <th style="font-weight: 400 !important;">{{ $camas->invernadero->ancho }}</th>
                              <th style="font-weight: 400 !important;">{{ $camas->invernadero->alto }}</th>
                              <th style="font-weight: 400 !important;">{{ $camas->invernadero->largo }}</th>
                              <th style="font-weight: 400 !important;">{{ $camas->invernadero->descripcion }}</th>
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
          </div>
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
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

<!-- jQuery -->
<script src="../plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="../plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="../plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="../plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="../plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="../plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="../plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="../plugins/moment/moment.min.js"></script>
<script src="../plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="../plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="../plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="../plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="../dist/js/adminlte.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="../dist/js/demo.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="../dist/js/pages/dashboard.js"></script>
</body>
</html>
