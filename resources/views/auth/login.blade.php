<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AcademiaJS</title>

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- AdminLTE -->
  <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">

  <style>

  *{
    margin:0;
    padding:0;
    box-sizing:border-box;
  }

  body{
    height:100vh;
    font-family:'Source Sans Pro', sans-serif;
    overflow:hidden;

    /* FONDO TURQUESA */
    background: linear-gradient(135deg, #ffffff, #ffffff);
  }

  /* CONTENEDOR */
  .container-login{
    width:100%;
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 80px;
  }

  /* LOGIN */
  .login-section{
    width:400px;
  }

  .card{
    border:none;
    border-radius:20px;
    background:#0097a7;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
  }

  .login-card-body{
    padding:35px;
    border-radius:20px;
  }

  .login-title{
    text-align:center;
    font-size:30px;
    font-weight:bold;
    margin-bottom:20px;
    color:#0097a7;
  }

  .form-control{
    height:45px;
    border-radius:10px;
  }

  .btn-primary{
    width:100%;
    height:45px;
    border:none;
    border-radius:10px;
    background:#0097a7;
    font-size:17px;
    font-weight:bold;
    transition:0.3s;
  }

  .btn-primary:hover{
    background:#0097a7;
    transform:scale(1.02);
  }

  label{
    font-weight:bold;
    color:#444;
    margin-bottom:5px;
  }

  /* LOGO */
  .logo-section{
    width:50%;
    text-align:center;
  }

  .logo-section img{
    width:420px;
    max-width:100%;
  }

  .logo-text{
    color:#0097a7;
    font-size:55px;
    font-weight:bold;
    margin-top:20px;
  }

  /* RESPONSIVE */
  @media(max-width:900px){

    .container-login{
      flex-direction:column;
      justify-content:center;
      padding:20px;
    }

    .logo-section{
      margin-top:30px;
    }

    .logo-section img{
      width:250px;
    }

    .logo-text{
      font-size:35px;
    }

    .login-section{
      width:100%;
      max-width:400px;
    }

  }
</style>
</head>

<body>

<div class="container-login">

  <!-- LOGIN -->
  <div class="login-section">

    <div class="card">
      <div class="card-body login-card-body">

        <div class="login-title">
          AcademiaJS
        </div>

        <form method="POST" action="{{ route('login') }}">
          @csrf

          <!-- EMAIL -->
          <div class="form-group mb-3">
            <label>CORREO</label>

            <input id="email"
                   type="email"
                   class="form-control @error('email') is-invalid @enderror"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autocomplete="email"
                   autofocus>

            @error('email')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
            @enderror
          </div>

          <!-- PASSWORD -->
          <div class="form-group mb-3">
            <label>CONTRASEÑA</label>

            <input id="password"
                   type="password"
                   class="form-control @error('password') is-invalid @enderror"
                   name="password"
                   required
                   autocomplete="current-password">

            @error('password')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
            @enderror
          </div>

          <!-- BOTON -->
          <button type="submit" class="btn btn-primary">
            LOGIN
          </button>

        </form>

      </div>
    </div>

  </div>

  <!-- LOGO -->
  <div class="logo-section">

    <img src="{{ asset('dist/img/img1.jpeg') }}" alt="Logo">

    <div class="logo-text">
      AcademiaJS
    </div>

  </div>

</div>

<!-- jQuery -->
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- AdminLTE -->
<script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

</body>
</html>
