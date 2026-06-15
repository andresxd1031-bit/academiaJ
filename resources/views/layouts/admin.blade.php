<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AcademyJS</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="{{asset('https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback')}}">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('dist/css/adminlte.min.css')}}">
  <link rel="stylesheet" href="{{asset('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css')}}">
  <style>
/* Sidebar */
.main-sidebar{
    background-color: #00BCD4 !important;
}

/* Cabecera del logo */
.brand-link{
    background-color: #0097A7 !important;
}

/* Menú activo */
.nav-sidebar .nav-link.active{
    background-color: #00838F !important;
    color: #fff !important;
}

/* Texto */
.nav-sidebar .nav-link,
.brand-text,
.user-panel .info a{
    color: #ffffff !important;
}
</style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">AcademyJS</a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Navbar Search -->
      <li class="nav-item">
        <a class="nav-link" data-widget="navbar-search" href="#" role="button">
          <i class="fas fa-search"></i>
        </a>
        <div class="navbar-search-block">
          <form class="form-inline">
            <div class="input-group input-group-sm">
              <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
              <div class="input-group-append">
                <button class="btn btn-navbar" type="submit">
                  <i class="fas fa-search"></i>
                </button>
                <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </li>

      <!-- Messages Dropdown Menu -->

      <!-- Notifications Dropdown Menu -->


      <li class="nav-item">
        <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
          <i class="fas fa-th-large"></i>
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{asset('admin/usuarios')}}" class="brand-link">
      <img src="{{asset('dist/img/logoa.png')}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">AcademyJS</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">

        <div class="info">
          <a href="#" class="d-block"> {{ Auth::user()->name }}</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
     <nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column"
        data-widget="treeview"
        role="menu"
        data-accordion="false">


    <!-- USUARIOS -->
    <li class="nav-item">
        <a href="#" class="nav-link">
            <i class="nav-icon bi bi-people-fill"></i>
            <p>
                Usuarios
                <i class="right fas fa-angle-left"></i>
            </p>
        </a>

        <ul class="nav nav-treeview">
            <li class="nav-item">
                <a href="{{url('admin/usuarios/create')}}" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Registrar Usuario</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{url('admin/usuarios')}}" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Listado de Usuarios</p>
                </a>
            </li>
        </ul>
    </li>

    <!-- CARRERAS -->
    <li class="nav-item">
        <a href="#" class="nav-link">
            <i class="nav-icon bi bi-mortarboard-fill"></i>
            <p>
                Carreras
                <i class="right fas fa-angle-left"></i>
            </p>
        </a>

        <ul class="nav nav-treeview">
            <li class="nav-item">
                <a href="{{url('admin/carreras/create')}}" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Registrar Carrera</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{url('admin/carreras')}}" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Listado de Carreras</p>
                </a>
            </li>
        </ul>
    </li>

    <!-- MATERIALES -->
    <li class="nav-item">
        <a href="#" class="nav-link">
            <i class="nav-icon bi bi-file-earmark-pdf-fill"></i>
            <p>
                Materiales
                <i class="right fas fa-angle-left"></i>
            </p>
        </a>

        <ul class="nav nav-treeview">
            <li class="nav-item">
                <a href="{{url('admin/materiales/create')}}" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Registrar Material</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{url('admin/materiales')}}" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Listado de Materiales</p>
                </a>
            </li>
        </ul>
    </li>

    <!-- CERRAR SESIÓN -->
    <li class="nav-item">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <a href="#"
               class="nav-link text-white bg-danger"
               style="border-radius:5px;"
               onclick="this.closest('form').submit(); return false;">

                <i class="nav-icon bi bi-box-arrow-right"></i>

                <p>
                    Cerrar Sesión
                </p>
            </a>
        </form>
    </li>

</ul>


</nav>



              </p>
            </a>
          </li>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
  <div class="content-wrapper">
  <br>
  <div class="container">
     @yield('content')
</div>
</div>
  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
    <div class="p-3">
      <h5>Title</h5>
      <p>Sidebar content</p>
    </div>
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
  <footer class="main-footer">
    <!-- To the right -->
    <div class="float-right d-none d-sm-inline">

    </div>
    <!-- Default to the left -->
    <strong></a></strong>
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->

<!-- jQuery -->
<script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
<!-- Bootstrap 4 -->
<script src="{{asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{asset('dist/js/adminlte.min.js')}}"></script>
</body>
</html>
