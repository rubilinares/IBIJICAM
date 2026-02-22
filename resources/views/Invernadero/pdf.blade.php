<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Tabla de Invernaderos</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
      body {
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: Helvetica, sans-serif;
        background-color: #d4d4d4;
        min-height: 100vh;
        margin: 0;
        border-radius: 5%;
      }
      .container {
        max-width: 800px;
        padding: 20px;
      }
      p {
        margin-bottom: 20px;
        font-size: 40px;
      }
      table {
        border-collapse: collapse;
        border-radius: 3%;
        overflow: hidden;
      }
      .container, table {
        width: 100%;
      }
      .container, th, td {
        text-align: center;
      }
      th, td {
        padding: 12px;
        border: 1px solid #d4d4d4;
      }
      td {
        background-color: #ffffff;
      }
      th {
        background-color: #242222;
        color: #ffffff;
      }
    </style>
  </head>
  <body>
    <div class="container">
      <p>Tabla de Invernaderos</p>
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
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
          @foreach($invernaderos as $invernadero)
            <tr>
              <td>{{ $invernadero->id }}</td>
              <td>{{ $invernadero->nombre }}</td>
              <td>{{ $invernadero->longitud }}</td>
              <td>{{ $invernadero->latitud }}</td>
              <td>{{ $invernadero->ancho }}</td>
              <td>{{ $invernadero->alto }}</td>
              <td>{{ $invernadero->largo }}</td>
              <td>{{ $invernadero->descripcion }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </body>
</html>