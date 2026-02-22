@extends('Layout/template')

@section('contenido')
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="container">
          @if ($errors->any())
          <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <ul>
              @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
              @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          @endif
          <div class="row card" style="display: flex !important; align-items: center !important;">
            <div class="card-header" style="width: 100% !important; text-align: center !important;">
              <h3>Ingresar datos</h3>
            </div>
            <div class="col-md-7" style="display: flex !important; text-align: center !important;">
              <div class="card-body">
                @yield('form')
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- /.row -->
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
@endsection