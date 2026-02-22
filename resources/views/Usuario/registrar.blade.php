@extends('Layout/registros')

@section('title', 'Registrar Usuarios | BD_INVERNADERO')

@section('abrir_seguridad', 'menu-open')
@section('activar_seguridad', 'active')
@section('activar_usuario', 'active')

@section('titulo_pagina')
  <h1 class="m-0">Registrar Usuarios</h1>
@endsection

@section('referencia_pagina')
  <li class="breadcrumb-item"><a href="#">Menu</a></li>
  <li class="breadcrumb-item active">Tabla Usuarios</li>
@endsection

@section('form')
  <form action="{{ url('usuario') }}" method="post" enctype="multipart/form-data">
    @csrf

    {{-- Mostrar errores generales --}}
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <input class="form-control mb-3 @error('user') is-invalid @enderror" type="text" name="user" placeholder="Usuario" value="{{ old('user') }}" required>
    @error('user')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <label class="form-control col-12 mb-3 h-75" style="border: dashed; cursor: pointer; text-align: center;">
      <img src="{{ asset('image/default/usuario.png') }}" id="imagen" style="max-width: 100px; max-height: 100px; border-radius: 20%;">
      <input type="file" name="image" id="input_imagen" placeholder="Imagen" value="{{ old('image') }}" hidden>
      <p style="margin-bottom: 0;">Seleccionar Imagen</p>
      <div class="form-control" style="margin-bottom: 0; display: flex; flex-direction: row; justify-content: space-around;">
        <p id="nombre_imagen">Nombre: </p>
        <p id="peso_imagen">Tamaño: </p>
      </div>
    </label>
    @error('image')
      <div class="text-danger mb-3">{{ $message }}</div>
    @enderror

    <input class="form-control mb-3 @error('email') is-invalid @enderror" type="email" name="email" placeholder="Correo" value="{{ old('email') }}" required>
    @error('email')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <input class="form-control mb-3 @error('password') is-invalid @enderror" type="password" name="password" placeholder="Contraseña" required>
    @error('password')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror

@php
  $user = Auth::user();
@endphp

@if ($user->rol_id == 1)
  {{-- Super admin: campo oculto con rol admin (id=2) y texto deshabilitado --}}
  <input type="hidden" name="rol_id" value="2">
  <input type="text" class="form-control mb-3" value="admin" disabled>
@else
  {{-- Admin y otros: mostrar select con roles permitidos --}}
  <select name="rol_id" id="rol_id" class="form-control mb-3 @error('rol_id') is-invalid @enderror" required>
    <option value="">Seleccionar Rol</option>
    @foreach ($roles as $rol)
      <option value="{{ $rol->id }}" {{ old('rol_id') == $rol->id ? 'selected' : '' }}>{{ $rol->rol }}</option>
    @endforeach
  </select>
  @error('rol_id')
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
@endif

    @error('rol_id')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <a href="{{ url('usuario') }}" class="btn btn-secondary">Regresar</a>
    <button type="submit" class="btn btn-success">Guardar</button>
  </form>
@endsection

@section('mas')
  @include('Layout/Includes/imagen')
@endsection
