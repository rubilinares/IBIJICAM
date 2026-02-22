@extends('Layout/template')

@section('contenido')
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
                  <a @yield('regresar') class="btn btn-secondary">Regresar</a><br><br>
                  <div class="row card" style="display: flex !important; align-items: center !important;">
                    <div class="col-md-11" style="display:flex; flex-direction: row;">
                      <div class="card-body">
                        @yield('mostrar_editar')
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- /.row -->
            </div><!-- /.container-fluid -->
          </section>

          @yield('tablas')
        </div>
      </div>
      <!-- /.row -->
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
@endsection