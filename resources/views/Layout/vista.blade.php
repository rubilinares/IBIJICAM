@extends('Layout/template')

@section('estilos')
  <style>
    #paginadoForm {
      width: 100%;
      height: 100%;
    }
    #paginado {
      width: 60%;
      height: 100%;
    }
  </style>
@endsection

@section('contenido')
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <!-- /.row -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header" style="display: flex !important; flex-direction: row; justify-content:space-between;">
              <h3 class="card-title" style="height: 100%; align-self: center;"> @yield('titulo_tabla') </h3>
              <div style="display: flex; flex-direction: row; flex-grow: 1; justify-content: end;">
                <div style="width: 130px; top: 8px; padding-right: 10px;">
                  <form id="paginadoForm" method="GET" @yield('select_registros')>
                    <select id="paginado" name="paginado" onchange="this.form.submit()">
                        <option value="5" {{ $paginado == 5 ? 'selected' : '' }}>5</option>
                        <option value="10" {{ $paginado == 10 ? 'selected' : '' }}>10</option>
                        <option value="15" {{ $paginado == 15 ? 'selected' : '' }}>15</option>
                        <option value="20" {{ $paginado == 15 ? 'selected' : '' }}>20</option>
                        <option value="25" {{ $paginado == 15 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ $paginado == 15 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ $paginado == 15 ? 'selected' : '' }}>100</option>
                    </select>
                  </form>
                </div>
                <div style="width: 130px; top: 8px; padding-right: 10px;">
                  <a @yield('boton_excel') class="btn btn-success btn-block btn-sm">Exportar Excel</a>
                </div>
                <div style="width: 130px; top: 8px; padding-right: 10px;">
                  <a @yield('boton_pdf') class="btn btn-danger btn-block btn-sm">Exportar PDF</a>
                </div>
                <div style="width: 130px; top: 8px; padding-right: 10px;">
                  <a @yield('boton_registrar') class="btn btn-success btn-block btn-sm">Registrar nuevo</a>
                </div>
                @yield('buscador')
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
              <table class="table table-hover" id="tablas_vista">
                <thead id="enc_tabla">
                  <tr>
                    @yield('columnas')
                    <th>ACCIONES</th>
                  </tr>
                </thead>
                <tbody>
                                    @if(isset($usuarios) && $usuarios->isEmpty())

                  <tr>
                    <td colspan="" id="vacio" style="text-align: center;"> -- No hay registros disponibles -- </td>
                  </tr>
                  @else
                    @yield('cuerpo_tabla')
                  @endif
                </tbody>
              </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
          <div class="text-center mt-3 mb-3">@if(isset($usuarios) && method_exists($usuarios, 'links'))
    {{ $usuarios->appends(['paginado' => $paginado])->links() }}
@endif</div>
      </div>
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header" style="display: flex !important; flex-direction: row; justify-content:space-between;">
              <h3 class="card-title"> Gráficas </h3>
            </div>
            <div class="card-body table-responsive p-0">
                               @if(isset($usuarios) && $usuarios->isEmpty())

                <div style="width: 100%; text-align: center; padding: 12px 0;"> -- No hay registros disponibles -- </div>
              @else
                <div><canvas id="tabla_grafica" style="max-height: 300px;"></canvas></div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
@endsection

@section('alertas')
  <script>
    function preguntar(event, formId) {
      event.preventDefault();

      const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
          confirmButton: "btn btn-success ml-3",
          cancelButton: "btn btn-danger"
        },
        buttonsStyling: false
      });
      swalWithBootstrapButtons.fire({
        title: "¿Estás seguro?",
        text: "El registro se eliminará permanentemente!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Si, Eliminar!",
        cancelButtonText: "No, Cancelar!",
        reverseButtons: true
      }).then((result) => {
        if (result.isConfirmed) {
          document.getElementById(formId).submit();
        } else if (
          /* Read more about handling dismissals below */
          result.dismiss === Swal.DismissReason.cancel
        ) {
          swalWithBootstrapButtons.fire({
            title: "Cancelado",
            text: "El registro está a salvo :)",
            icon: "error"
          });
        }
      });
    }
  </script>
  @if (Session::has('si_eliminar'))
    <script>
      Swal.fire({
        icon: "success",
        title: "Eliminado",
        text: "El registro se ha eliminado correctamente",
        showConfirmButton: false,
        timer: 2000
      });
    </script>
  @endif

  @if (Session::has('si_editar'))
    <script>
      Swal.fire({
        icon: "success",
        title: "Editado",
        text: "El registro se ha editado correctamente",
        showConfirmButton: false,
        timer: 2000
      });
    </script>
  @endif

  @if (Session::has('si_registrar'))
    <script>
      Swal.fire({
        icon: "success",
        title: "Registrado",
        text: "Un nuevo registro se ha creado correctamente",
        showConfirmButton: false,
        timer: 2000
      });
    </script>
  @endif

  <script>
    var colspan = document.getElementById('enc_tabla');
    var elVacio = document.getElementById('vacio');
    if (colspan && elVacio) {
      colspan.getElementsByTagName('tr')[0].getElementsByTagName('th').length;
      elVacio.setAttribute('colspan', colspan);
    }
  </script>
@endsection