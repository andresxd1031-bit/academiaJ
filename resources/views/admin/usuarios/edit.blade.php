@extends('layouts.admin')
@section('content')

<div class="row">
    <h1>Editar Usuario</h1>
</div>

<hr>

<div class="card card-primary">

```
<div class="card-header">
    <h3 class="card-title">Modificar Usuario</h3>
</div>

<div class="card-body">

    <form action="{{ url('admin/usuarios/'.$usuario->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6">
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ $usuario->name }}"
                           required>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Correo</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ $usuario->email }}"
                           required>
                </div>
            </div>

        </div>

        <div class="row">

            <div class="col-md-6">
                <div class="form-group">
                    <label>Rol</label>

                    <select name="rol" class="form-control">

                        <option value="profesor"
                            {{ $usuario->rol == 'profesor' ? 'selected' : '' }}>
                            Profesor
                        </option>

                        <option value="alumno"
                            {{ $usuario->rol == 'alumno' ? 'selected' : '' }}>
                            Alumno
                        </option>

                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Carrera</label>

                    <select name="carrera_id" class="form-control">

                        <option value="">Seleccione</option>

                        @foreach($carreras as $carrera)
                            <option value="{{ $carrera->id }}"
                                {{ $usuario->carrera_id == $carrera->id ? 'selected' : '' }}>
                                {{ $carrera->nombre }}
                            </option>
                        @endforeach

                    </select>
                </div>
            </div>

        </div>

        <div class="row">

            <div class="col-md-6">
                <div class="form-group">
                    <label>Nueva Contraseña (Opcional)</label>

                    <input type="password"
                           name="password"
                           class="form-control">
                </div>
            </div>

        </div>

        <br>

        <a href="{{ url('admin/usuarios') }}"
           class="btn btn-secondary">
            Cancelar
        </a>

        <button type="submit"
                class="btn btn-success">
            Actualizar Usuario
        </button>

    </form>

</div>
```

</div>

@endsection
