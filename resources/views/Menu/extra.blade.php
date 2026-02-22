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
        @auth @if (Auth::user()->rol->rol !== 'Agricultor')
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
      <li class="nav-item">
        <a href="#" class="nav-link">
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
            <a href="{{ url('rol_permiso') }}" class="nav-link">
              <i class="nav-icon fa-solid fa-screwdriver-wrench"></i>
              <p>Roles Permisos</p>
            </a>
          </li>
        </ul>
      </li>
      
    @endif @endauth
    <li class="nav-item">
      <a href="{{ route('logout') }}" class="nav-link" onclick="return cerrar()">
        <i class="nav-icon far fa-circle text-info"></i>
        <p>Cerrar sesión</p>
      </a>
    </li>
  </ul>
</nav>
<!-- /.sidebar-menu -->

<div style="display: flex; justify-content: center;">
    <div class="small-box bg-warning" style="padding: 0 1% 1% 1%; width: 80%;">
      <div style="height: 4vh; display: flex; justify-content: center; color: white;"><p>UBICACIÓN</p></div>
      <div>
        <div>
          <div class="small-box bg-light" style="display: flex; flex-direction: column; align-items: center; margin-bottom: 0px;">
            <div class="inner" style="width: 100%;">
              <div style="width: 100%; height: 400px; padding: 0; margin: 0; border: 1px solid black;" id="mapa"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- API Google Maps -->
<script async src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBdUaRCNxumu4pXK6aawvjmykUdkdNCdb4&callback=generarMapa"></script>
<script>
  const coord = { lat: 20.578438, lng: -90.008136};
  const mapaDiv = document.getElementById("mapa");
  let mapa;
  let marcador;

  function generarMapa() {
    mapa = new google.maps.Map(mapaDiv, {
      center: coord,
      zoom: 15,
    });
    marcador = new google.maps.Marker({
      position: coord,
      map: mapa,
    });
  }
</script>
<script type="text/javascript">
  function confirmar() {
    'use strict'

    var forms = document.querySelectorAll('.formEliminar')
    Array.prototype.slice.call(forms)
      .forEach(function (form) {
        form.addEventListener('submit', function (event) {
          event.preventDefault()
          event.stopPropagation()
          Swal.fire({
            title: '¿Confirma la eliminación del registro?',
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#20c997',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Confirmar'
          }).then((result) => {
            if (result.isConfirmed) {
              this.submit();
              Swal.fire('¡Eliminado!', 'El registro ha sido eliminado exitosamente.', 'success');
            }
          })
        })
      })
  }
</script>