@extends('layouts.admin')
@section('content')

<div class="row">
    <h1>Registrar Material</h1>
</div>

<hr>

<div class="row">
    <div class="col-md-12">
        <div class="card card-primary">

            <div class="card-header">
                <h3 class="card-title">Llene los datos</h3>
            </div>

            <div class="card-body">

                <form action="{{url('admin/materiales/create')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Carrera</label>
                                <b>*</b>
                                <select name="carrera_id" class="form-control" required>
                                    <option value="">Seleccione una carrera</option>

                                    @foreach($carreras as $carrera)
                                        <option value="{{ $carrera->id }}">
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
                                       required>
                            </div>
                        </div>

                    </div>

                    <div class="row mt-3">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>PDF</label>
                                <input type="file"
                                       name="pdf"
                                       class="form-control">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Link</label>
                                <input type="url"
                                       name="link"
                                       class="form-control"
                                       placeholder="https://">
                            </div>
                        </div>

                    </div>

                    <br>

                    <div class="row">
                        <div class="col-md-12">
                            <a href="{{url('admin/materiales')}}"
                               class="btn btn-secondary">
                                Cancelar
                            </a>

                            <button type="submit"
                                    class="btn btn-primary">
                                Registrar Material
                            </button>
                        </div>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

@endsection
