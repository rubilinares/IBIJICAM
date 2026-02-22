<!DOCTYPE html>
<html lang="es">
<head>
    
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | Invernadero</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:400,600,700&display=swap">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <script src="https://www.google.com/recaptcha/enterprise.js?render=6LfDuBApAAAAAHsLyQbgWqmym1utUcsUYiZJ75Am" async defer></script>
  <style>
    :root {
     
    }
    
    body {
      background-color: #f1f8e9 !important;
      font-family: 'Nunito', sans-serif;
      display: flex;
      align-items: center;
      min-height: 100vh;
      margin: 0;
     background-image: url('{{ asset('image/fi.png') }}');

      background-size: cover;
    }
    
    .greenhouse-container {
      display: flex;
      max-width: 800px; /* Reducido de 1000px */
      width: 90%;
      margin: 0 auto;
      background: white;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(46, 125, 50, 0.2);
      overflow: hidden;
      min-height: 500px; /* Reducido de 650px */
    }
    
    .greenhouse-container::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px; /* Más delgado */
      background: linear-gradient(90deg, var(--amarillo-primario), var(--verde-primario));
    }
    
    .logo-side {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 30px; /* Reducido de 40px */
      background-color: #5C652D;
      text-align: center;
      color: white;
    }
    
    .logo-side img {
      max-width: 135%; /* Reducido de 70% */
      margin-bottom: 0px; /* Reducido de 30px */
      transition: transform 0.3s;
      margin: 0;
    }
    
    .logo-side h2 {
      font-size: 1.8rem; /* Reducido de 2.2rem */
      margin-bottom: 10px; /* Reducido de 15px */
      color: var(--texto-oscuro);
      text-shadow: 0 1px 2px rgba(255,255,255,0.5);
    }
    
    .logo-side p {
      font-size: 1rem; /* Reducido de 1.1rem */
      max-width: 90%;
      color: var(--texto-oscuro);
      text-shadow: 0 1px 2px rgba(255,255,255,0.5);
    }
    
    .form-side {
      flex: 1;
      padding: 40px 30px; /* Reducido de 60px 50px */
      display: flex;
      flex-direction: column;
      justify-content: center;
      background: white;
    }
    
    .welcome-title {
      font-size: 1.6rem; /* Reducido de 2rem */
      margin-bottom: 8px; /* Reducido de 10px */
    }
    
    .welcome-title::after {
      height: 3px; /* Reducido de 4px */
    }
    
    .welcome-subtitle {
      margin-bottom: 20px; /* Reducido de 30px */
    }
    
    .form-side .form-control {
      height: 45px; /* Reducido de 50px */
      border-radius: 8px; /* Reducido de 10px */
    }
    
    .form-side .input-group {
      margin-bottom: 20px; /* Reducido de 25px */
    }
    
    .btn-signin {
      height: 45px; /* Reducido de 50px */
      font-size: 1rem; /* Reducido de 1.1rem */
      margin-top: 10px; /* Reducido de 15px */
      background-color: #5C652D;
      border-color: #5C652D;
    }
    
    .btn-signin:hover {
      background-color: #DAA437 ;
      border-color:#DAA437 ;
    }
    
    .divider {
      margin: 20px 0; /* Reducido de 30px 0 */
    }
    
    /* Estilos para el checkbox verde */
    .icheck-primary input[type="checkbox"]:checked+label::before {
      background-color: #5C652D;
      border-color: #5C652D;
    }
    
    .icheck-primary input[type="checkbox"]:checked+label::after {
      color: #fff;
    }
    
    .remember-me {
      color: var(--texto-oscuro);
    }
    
    @media (max-width: 768px) {
      .greenhouse-container {
        min-height: auto;
      }
      
      .logo-side {
        padding: 20px 15px; /* Más compacto en móvil */
      }
      
      .form-side {
        padding: 30px 20px; /* Más compacto en móvil */
      }
      
      .logo-side img {
        max-width: 50%;
      }
    }
    
    
    
    
    
  </style>
</head>
<body>
        

<div class="greenhouse-container">
        @if($errors->any())
  <div 
    id="error-toast" 
    class="toast align-items-center text-bg-danger border-0 shadow position-fixed top-0 start-50 translate-middle-x mt-3" 
    role="alert" 
    aria-live="assertive" 
    aria-atomic="true" 
    style="z-index: 1100; min-width: 300px;"
  >
    <div class="d-flex">
      <div class="toast-body fw-bold">
        <strong>⚠️ Corrige los siguientes errores:</strong>
        <ul class="mb-0 mt-1" style="padding-left: 1rem;">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Cerrar"></button>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var toastEl = document.getElementById('error-toast');
      var toast = new bootstrap.Toast(toastEl, { delay: 8000 });
      toast.show();
    });
  </script>
@endif
  <div class="logo-side">
   <img src="image/Logologin.png" alt="Logo Invernadero ">
    <p style="color: white; font-size: 36px; margin-top: 0;"></p>
  </div>

  
  <div class="form-side">
      
  <center>  <h1 class="welcome-title">   BIENVENIDO  </h1></center>
    <p class="welcome-subtitle">Inicia sesión para continuar</p>

    <form action="{{ route('inicia-sesion') }}" method="post">
      @csrf
      <div class="input-group mb-3">
        <input type="email" class="form-control" id="emailInput" name="email" placeholder="Correo" required>
        <div class="input-group-append">
          <div class="input-group-text">
            <span class="fas fa-envelope" style="color: var(--verde-primario);"></span>
          </div>
        </div>
      </div>
      <div class="input-group mb-3">
        <input type="password" class="form-control" id="passwordInput" name="password" placeholder="Contraseña" required>
        <div class="input-group-append">
          <div class="input-group-text">
            <span class="fas fa-lock" style="color: var(--verde-primario);"></span>
          </div>
        </div>
      </div>
      <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="remember" name="remember">
              <label for="remember">
                Recuerdamelo
              </label>
            </div>
          </div>
      </div>
      <button type="submit" class="btn btn-primary btn-block btn-signin">Ingresar</button>
    </form>

    
  </div>
</div>

<!-- API de Facebook -->
<script>
  window.fbAsyncInit = function() {
    FB.init({
      appId      : '1034811190893901',
      cookie     : true,
      xfbml      : true,
      version    : 'v13.0'
    });
      
    FB.AppEvents.logPageView();
  };

  (function(d, s, id){
    var js, fjs = d.getElementsByTagName(s)[0];
    if (d.getElementById(id)) {return;}
    js = d.createElement(s); js.id = id;
    js.src = "https://connect.facebook.net/en_US/sdk.js";
    fjs.parentNode.insertBefore(js, fjs);
  }(document, 'script', 'facebook-jssdk'));
</script>

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>