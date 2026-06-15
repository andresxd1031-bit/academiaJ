@extends('layouts.admin')
@section('content')

<div class="row">
    <h1>Editar Carrera</h1>
</div>

<hr>

<div class="row">
    <div class="col-md-12">

```
    <div class="card card-primary">

        <div class="card-header">
            <h3 class="card-title">Modificar Carrera</h3>
        </div>

        <div class="card-body">

            <form action="{{ url('admin/carreras/'.$carrera->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nombre de la Carrera</label>
                            <b>*</b>

                            <input type="text"
                                   name="nombre"
                                   class="form-control"
                                   value="{{ $carrera->nombre }}"
                                   required>
                        </div>
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Descripción</label>

                            <textarea name="descripcion"
                                      class="form-control"
                                      rows="4">{{ $carrera->descripcion }}</textarea>
                        </div>
                    </div>

                </div>

                <br>

                <div class="row">
                    <div class="col-md-12">

                        <a href="{{ url('admin/carreras') }}"
                           class="btn btn-secondary">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="btn btn-success">
                            Actualizar Carrera
                        </button>

                    </div>
                </div>

            </form>

        </div>

    </div>

</div>
```

</div>

@endsection

