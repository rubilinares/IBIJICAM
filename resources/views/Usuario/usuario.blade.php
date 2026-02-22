@extends('Layout/vista')

@section('title', 'Usuario | BD_INVERNADERO')

@section('abrir_seguridad', 'menu-open')
@section('activar_seguridad', 'active')
@section('activar_usuario', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Tabla Usuarios</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Usuarios</li>
@endsection

@section('titulo_tabla', 'Usuarios')

@section('select_registros')
  action="{{ url('usuario') }}"
@endsection

@section('boton_excel')
  href="{{ url('usuario-excel') }}" target="_blank"
@endsection

@section('boton_pdf')
  href="{{ url('usuario-pdf') }}" target="_blank"
@endsection

@section('boton_registrar')
  href="{{ url('usuario/create') }}"
@endsection

@section('columnas')
  <th>ID</th>
  <th>IMAGEN</th>
  <th>USUARIO</th>
  <th>CORREO</th>
  <th>ROL</th>
  <th>ACCIONES</th>
@endsection

@section('cuerpo_tabla')
  @foreach($usuarios as $usuario)
  <tr>
    <td>{{ $usuario->id }}</td>
    <td>
      <img src="{{ asset('image/' . ($usuario->image ?? 'default/usuario.png')) }}" alt="{{ $usuario->user }}" style="max-width: 60px; max-height: 50px; border-radius: 20%;">
    </td>
    <td>{{ $usuario->user }}</td>
    <td>{{ $usuario->email }}</td>
    <td>{{ $usuario->rol->rol ?? 'Sin rol' }}</td>
    <td style="display: flex; gap: 5px;">
      <a href="{{ url('usuario/'.$usuario->id.'/edit') }}" class="btn btn-info btn-sm">Editar</a>
      <form onsubmit="return preguntar(event, 'formEliminar{{ $usuario->id }}');" id="formEliminar{{ $usuario->id }}" action="{{ url('usuario/'.$usuario->id) }}" method="post" style="display:inline;">
        @method('DELETE')
        @csrf
        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
      </form>
      <a href="{{ url('usuario/'.$usuario->id) }}" class="btn btn-warning btn-sm text-white">Mostrar</a>
    </td>
  </tr>
  @endforeach
@endsection
