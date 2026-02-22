@extends('Layout/template')

@section('title', 'Perfil | IBI-Jícama')

@section('estilos')
  <style>
    .nav-pills .nav-link.active, .nav-pills .show>.nav-link {
      color: #fff;
      background-color: #28a745;
    }
    .nav-pills .nav-item .nav-link.active:hover {
      color: #fff;
    }
    .nav-pills .nav-item .nav-link:hover {
      color: #156e2a;
    }
    .cont-gr {
      width: 100%;
      margin-bottom: 10px;
    }
    .cont-pe {
      height: auto;
      width: 90%;
      align-items: center;
    }
    .cont-gr, .cont-pe {
      display: flex;
      flex-direction: row;
      justify-content: flex-start;
    }
    .sep, .bot-ex {
      margin-left: 10px;
    }
    .sep {
      margin-bottom: 0;
    }
    .bot-ex {
      padding: 0 10px;
      width: 50px;
      border: none;
      color: black;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .bot-ex:hover {
      color: #292929;
      background-color: #28a745;
    }
    .bot-ex:hover, .cont-pe:hover {
      box-shadow: 0 3px #292929b9;
      transform: translateY(2px);
    }
    .bot-ex:active {
      box-shadow: 0 1px #292929b9;
      transform: translateY(1px);
    }
    .cont-pe, .bot-ex {
      background-color: #b5b5b54d;
      border-radius: 10px;
      border: 1px solid black;
      transition-duration: 0.4s;
    }
    .fa-cloud-download {
      font-size: 24px;
    }
    .nada {
      border: none;
      background: none;
      border-radius: 50%;
      padding: 0 6px;
      margin-right: 10px;
      transition-duration: 0.4s;
    }
    .nada:hover {
      background-color: #dc3545;
    }
    .mandar-der {
      display: flex;
      flex-grow: 1;
      justify-content: flex-end;
    }
  </style>
@endsection

@section('titulo_pagina')
  <h1 class="m-0">Perfil</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Perfil</li>
@endsection

@section('contenido')
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row col-13" style="justify-content: space-evenly;">
        <!-- Profile Image -->
        <div class="card card-success card-outline col-4" style="border-top: 5px solid #28a745">
          <div class="card-body box-profile">
            <div class="text-center">
              <img class="profile-user-img img-circle"
                    src="image/{{ Auth::user()->image }}"
                    alt="User profile picture"
                    style="object-fit: cover;">
            </div>

            <h3 class="profile-username text-center"> @auth @if (Auth::user()->user == NULL) No hay información @else {{ Auth::user()->user }} @endif @endauth</h3>

            <p class="text-muted text-center">@auth @if (Auth::user()->email == NULL) No hay información @else {{ Auth::user()->email }} @endif @endauth</p>

            <ul class="list-group list-group-unbordered mb-3">
              <li class="list-group-item">
                <b>Facebook</b> <a class="float-right">@auth @if (Auth::user()->facebook == NULL) No hay información @else {{ Auth::user()->facebook }} @endif @endauth</a>
              </li>
              <li class="list-group-item">
                <b>GitHub</b> <a class="float-right">@auth @if (Auth::user()->github == NULL) No hay información @else {{ Auth::user()->github }} @endif @endauth</a>
              </li>
              <li class="list-group-item">
                <b>LinkedIn</b> <a class="float-right">@auth @if (Auth::user()->linkedin == NULL) No hay información @else {{ Auth::user()->linkedin }} @endif @endauth</a>
              </li>
            </ul>

            <a href="{{ url('perfil/'.Auth::user()->id.'/edit') }}" class="btn btn-success btn-block"><b>Editar</b></a>
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->

        <!-- About Me Box -->
        <div class="card card-success" style="width: 60%;">
          <div class="card-header">
            <h3 class="card-title">Información Personal</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body" style="padding-bottom: 0;">
            <strong><i class="fas fa-user mr-1"></i> Nombre </strong>

            <p class="text-muted">
              @auth @if (Auth::user()->name == NULL) No hay información @else {{ Auth::user()->name }} @endif @endauth
            </p>

            <hr>

            <strong><i class="fa fa-file mr-1"></i> Descripción</strong>

            <p class="text-muted">@auth @if (Auth::user()->description == NULL) No hay información @else {{ Auth::user()->description }} @endif @endauth</p>

            <hr>

            <strong><i class="fas fa-phone mr-1"></i> Teléfono</strong>

            <p class="text-muted">@auth @if (Auth::user()->telephone == NULL) No hay información @else {{ Auth::user()->telephone }} @endif @endauth</p>

            <hr>

            <strong><i class="fa fa-briefcase mr-1"></i> Ocupación</strong>

            <p class="text-muted">@auth @if (Auth::user()->profession == NULL) No hay información @else {{ Auth::user()->profession }} @endif @endauth</p>

            <hr>

            <strong><i class="fas fa-map-marker-alt mr-1"></i> Ubicación</strong>

            <p class="text-muted">@auth @if (Auth::user()->street == NULL && Auth::user()->number == NULL && Auth::user()->intersection == NULL && Auth::user()->suburb == NULL && Auth::user()->town == NULL && Auth::user()->postal_code == NULL) No hay información @else {{ Auth::user()->street. ", # ". Auth::user()->number. ", ". Auth::user()->intersection. ", ". Auth::user()->suburb. ", ". Auth::user()->town. ", ". Auth::user()->postal_code }} @endif @endauth</p>
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->
      </div>
      <!-- /.row -->
      <div class="col-md-12">
        <div class="card">
          <div class="card-header bg-success">
            <h3 class="card-title">Archivos</h3>
          </div>
          <div class="card-header p-2">
            <ul class="nav nav-pills">
              <li class="nav-item"><a class="nav-link active" href="#todos" data-toggle="tab">Todos</a></li>
              <li class="nav-item"><a class="nav-link" href="#word" data-toggle="tab">Word</a></li>
              <li class="nav-item"><a class="nav-link" href="#pdf" data-toggle="tab">PDF</a></li>
              <li class="nav-item"><a class="nav-link" href="#excel" data-toggle="tab">Excel</a></li>
              @php $encontrar1 = false; $encontrar2 = false; $encontrar3 = false; @endphp
            </ul>
          </div>
          <div class="card-body">
            <div class="tab-content">
              <div class="active tab-pane" id="todos">
                @if ($archivos->isEmpty())
                  <div style="width: 100%; text-align: center; padding: 12px 0;"> -- No hay archivos guardados -- </div>
                @else
                  @foreach ($archivos as $archivo)
                    @if (Auth::user()->id == $archivo->user_id)
                      @php $extension = pathinfo($archivo->nombre, PATHINFO_EXTENSION); @endphp
                      <div class="cont-gr">
                        <div class="cont-pe">
                          @if ($extension == 'doc' || $extension == 'docx')
                            <i class="sep fa-solid fa-file-word"></i>
                          @elseif ($extension == 'xls' || $extension == 'xlsx')
                            <i class="sep fa-solid fa-file-excel"></i>
                          @elseif ($extension == 'pdf')
                            <i class="sep fa-solid fa-file-pdf"></i>
                          @endif
                          <div class="columns">
                            <p class="sep">{{ $archivo->nombre }}</p>
                            <p class="sep">{{ $archivo->peso }}</p>
                          </div>
                          <div class="mandar-der">
                            <form onsubmit="return preguntar(event, 'formEliminar{{ $archivo->id }}');" id="formEliminar{{ $archivo->id }}" action="{{ url('perfil/'.$archivo->id) }}" method="post">
                              @method("DELETE")
                              @csrf
                              <button type="submit" class="nada" onclick="return confirmar()"><i class="fa-solid fa-xmark"></i></button>
                            </form>
                          </div>
                        </div>
                        <a href="{{ asset($archivo->ruta) }}" target="_blank" class="bot-ex"><i class="fa-solid fa-cloud-download"></i></a>
                      </div>
                    @endif
                  @endforeach
                @endif
              </div>
              <div class="tab-pane" id="word">
                @foreach ($archivos as $archivo)
                  @if (Auth::user()->id == $archivo->user_id)
                    @php $extension = pathinfo($archivo->nombre, PATHINFO_EXTENSION); @endphp
                    @if ($extension == 'doc' || $extension == 'docx')
                      @php $encontrar1 = true; @endphp
                      <div class="cont-gr">
                        <div class="cont-pe">
                          <i class="sep fa-solid fa-file-word"></i>
                          <div class="columns">
                            <p class="sep">{{ $archivo->nombre }}</p>
                            <p class="sep">{{ $archivo->peso }}</p>
                          </div>
                          <div class="mandar-der">
                            <form onsubmit="return preguntar(event, 'formEliminar{{ $archivo->id }}');" id="formEliminar{{ $archivo->id }}" action="{{ url('perfil/'.$archivo->id) }}" method="post">
                              @method("DELETE")
                              @csrf
                              <button type="submit" class="nada" onclick="return confirmar()"><i class="fa-solid fa-xmark"></i></button>
                            </form>
                          </div>
                        </div>
                        <a href="{{ asset($archivo->ruta) }}" target="_blank" class="bot-ex"><i class="fa-solid fa-cloud-download"></i></a>
                      </div>
                    @endif
                  @endif
                @endforeach
                @if ($encontrar1 == false)
                  <div style="width: 100%; text-align: center; padding: 12px 0;"> -- No hay archivos guardados -- </div>
                @endif
              </div>
              <div class="tab-pane" id="pdf">
                @foreach ($archivos as $archivo)
                  @if (Auth::user()->id == $archivo->user_id)
                    @php $extension = pathinfo($archivo->nombre, PATHINFO_EXTENSION); @endphp
                    @if ($extension == 'pdf')
                      @php $encontrar2 = true; @endphp
                      <div class="cont-gr">
                        <div class="cont-pe">
                          <i class="sep fa-solid fa-file-pdf"></i>
                          <div class="columns">
                            <p class="sep">{{ $archivo->nombre }}</p>
                            <p class="sep">{{ $archivo->peso }}</p>
                          </div>
                          <div class="mandar-der">
                            <form onsubmit="return preguntar(event, 'formEliminar{{ $archivo->id }}');" id="formEliminar{{ $archivo->id }}" action="{{ url('perfil/'.$archivo->id) }}" method="post">
                              @method("DELETE")
                              @csrf
                              <button type="submit" class="nada" onclick="return confirmar()"><i class="fa-solid fa-xmark"></i></button>
                            </form>
                          </div>
                        </div>
                        <a href="{{ asset($archivo->ruta) }}" target="_blank" class="bot-ex"><i class="fa-solid fa-cloud-download"></i></a>
                      </div>
                    @endif
                  @endif
                @endforeach
                @if ($encontrar2 == false)
                  <div style="width: 100%; text-align: center; padding: 12px 0;"> -- No hay archivos guardados -- </div>
                @endif
              </div>
              <div class="tab-pane" id="excel">
                @foreach ($archivos as $archivo)
                  @if (Auth::user()->id == $archivo->user_id)
                    @php $extension = pathinfo($archivo->nombre, PATHINFO_EXTENSION); @endphp
                    @if ($extension == 'xls' || $extension == 'xlsx')
                      @php $encontrar3 = true; @endphp
                      <div class="cont-gr">
                        <div class="cont-pe">
                          <i class="sep fa-solid fa-file-excel"></i>
                          <div class="columns">
                            <p class="sep">{{ $archivo->nombre }}</p>
                            <p class="sep">{{ $archivo->peso }}</p>
                          </div>
                          <div class="mandar-der">
                            <form onsubmit="return preguntar(event, 'formEliminar{{ $archivo->id }}');" id="formEliminar{{ $archivo->id }}" action="{{ url('perfil/'.$archivo->id) }}" method="post">
                              @method("DELETE")
                              @csrf
                              <button type="submit" class="nada" onclick="return confirmar()"><i class="fa-solid fa-xmark"></i></button>
                            </form>
                          </div>
                        </div>
                        <a href="{{ asset($archivo->ruta) }}" target="_blank" class="bot-ex"><i class="fa-solid fa-cloud-download"></i></a>
                      </div>
                    @endif
                  @endif
                @endforeach
                @if ($encontrar3 == false)
                  <div style="width: 100%; text-align: center; padding: 12px 0;"> -- No hay archivos guardados -- </div>
                @endif
              </div>
            </div>
            <!-- /.tab-content -->
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->
      </div>
      <!-- /.col -->
    </div>
    <!-- /.container-fluid -->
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
@endsection