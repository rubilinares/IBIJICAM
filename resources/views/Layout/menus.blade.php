@extends('Layout/template')

@section('estilos')
  <style>
    #rectan-1,
    #rectan-2,
    #rectan-3,
    #rectan-4,
    #rectan-5,
    #rectan-6,
    #rectan-7,
    #rectan-8 {
      width: 60px;
      height: 30px;
      background: rgb(227, 105, 105);
      display: flex;
      border-radius: 5%;
      cursor: pointer;
      align-items: center;
      transition: .2s;
    }
    #rectan-1::after,
    #rectan-2::after,
    #rectan-3::after,
    #rectan-4::after,
    #rectan-5::after,
    #rectan-6::after,
    #rectan-7::after,
    #rectan-8::after {
      content: 'OFF';
      font-family: sans-serif ;
      font-size: 12px;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #414542;
      width: 25px;
      height: 25px;
      background: white;
      border-radius: 5%;
      margin: 0 3px;
      transition: .2s;
    }
    #cuadro-1:checked + #rectan-1,
    #cuadro-2:checked + #rectan-2,
    #cuadro-3:checked + #rectan-3,
    #cuadro-4:checked + #rectan-4,
    #cuadro-5:checked + #rectan-5,
    #cuadro-6:checked + #rectan-6,
    #cuadro-7:checked + #rectan-7,
    #cuadro-8:checked + #rectan-8 {
      justify-content: flex-end;
      background: rgb(111, 197, 111);
    }
    #cuadro-1:checked + #rectan-1::after,
    #cuadro-2:checked + #rectan-2::after,
    #cuadro-3:checked + #rectan-3::after,
    #cuadro-4:checked + #rectan-4::after,
    #cuadro-5:checked + #rectan-5::after,
    #cuadro-6:checked + #rectan-6::after,
    #cuadro-7:checked + #rectan-7::after,
    #cuadro-8:checked + #rectan-8::after {
      content: 'ON';
    }
    .cuadro {
      display: none;
    }
  </style>
@endsection

@section('abrir_menu_iot', 'menu-open')
@section('activar_menu_iot', 'active')