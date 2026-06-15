@extends('layouts.admin')
@section('content')

<div class="row">
    <h1>Editar Material</h1>
</div>

<hr>

<div class="row">
    <div class="col-md-12">

```
    <div class="card card-primary">

        <div class="card-header">
            <h3 class="card-title">Modificar Material</h3>
        </div>

        <div class="card-body">

            <form action="{{ url('admin/materiales/'.$material->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Carrera</label>
                            <b>*</b>

                            <select name="carrera_id"
                                    class="form-control"
                                    required>

                                @foreach($carreras as $carrera)
                                    <option value="{{ $carrera->id }}"
                                        {{ $material->carrera_id == $carrera->id ? 'selected' : '' }}>
                                        {{ $carrera->nombre }}
                                    </option>
                                @endforeach

                            </select>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Título</label>
                            <b>*</b>

                            <input type="text"
                                   name="titulo"
                                   class="form-control"
                                   value="{{ $material->titulo }}"
                                   required>
                        </div>
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Link</label>

                            <input type="text"
                                   name="link"
                                   class="form-control"
                                   value="{{ $material->link }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nuevo PDF (Opcional)</label>

                            <input type="file"
                                   name="pdf"
                                   class="form-control">
                        </div>
                    </div>

                </div>

                @if($material->pdf)
                <div class="row">
                    <div class="col-md-12">
                        <label>PDF Actual:</label>
                        <br>

                        <a href="{{ asset('storage/'.$material->pdf) }}"
                           target="_blank"
                           class="btn btn-danger btn-sm">
                            Ver PDF Actual
                        </a>
                    </div>
                </div>
                @endif

                <br>

                <div class="row">
                    <div class="col-md-12">

                        <a href="{{ url('admin/materiales') }}"
                           class="btn btn-secondary">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="btn btn-success">
                            Actualizar Material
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
