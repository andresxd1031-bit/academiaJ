@extends('layouts.admin')
@section('content')
<div class="row">
    <h1>Registrar usuario</h1>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-10">
    <div class="card card-primary">
<div class="card-header">
<h3 class="card-title">llene los datos</h3>
</div>
<div class="card-body">
    <Form action="{{url('admin/usuarios/create')}}" method="POST">
        @csrf
<div class="row">
    <div class="col-md-6">
        <div class="form group">
            <label for="">Nombre de usuario</label> <b>*</b>
                <input type="text" name="name" class="form-control" require>
        </div>
</div>
</div>
<br>
<div class="row">
    <div class="col-md-6">
        <div class="form group">
            <label for="">Correo</label> <b>*</b>
                <input type="email" name="email"class="form-control" require>
        </div>
</div>
</div>
<br>
<div class="row">
    <div class="col-md-6">
        <div class="form group">
            <label for="">Contraseña</label> <b>*</b>
                <input type="password" name="password" class="form-control" require>
        </div>
</div>
</div>
<br>
<div class="row">
    <div class="col-md-6">
        <div class="form group">
            <label for="">verificacion contraseña</label> <b>*</b>
                <input type="password" name="password_confirmation" class="form-control" require>
        </div>
</div>
</div>
<br>
<div class="row">
    <div class="col-md-12">
        <div class="form group">
            <a href="{{url('admin/usuarios')}}" class="btn btn-secondary">cancelar</a>
            <button type="submit" class="btn btn-primary">Registrar usuario</button>

        </div>
</div>
</div>
</form>
<br>




</div>
@endsection
