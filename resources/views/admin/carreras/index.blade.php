@extends('layouts.admin')
@section('content')

@if(session('mensaje'))

<div class="alert alert-success">
    {{ session('mensaje') }}
</div>
@endif

<div class="row">
    <div class="col-md-10">
        <div class="card card-outline card-primary">


        <div class="card-header">
            <h3 class="card-title">Carreras</h3>

            <div class="card-tools">
                <a href="{{ url('admin/carreras/create') }}" class="btn btn-primary">
                    Registrar Carrera
                </a>
            </div>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped table-sm">
                <thead>
                    <tr>
                        <th style="text-align:center">Nro</th>
                        <th style="text-align:center">Nombre</th>
                        <th style="text-align:center">Descripción</th>
                        <th style="text-align:center">Editar</th>
                        <th style="text-align:center">Eliminar</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $contador = 1; ?>

                    @foreach($carreras as $carrera)
                    <tr>
                        <td style="text-align:center">
                            {{ $contador++ }}
                        </td>

                        <td style="text-align:center">
                            {{ $carrera->nombre }}
                        </td>

                        <td style="text-align:center">
                            {{ $carrera->descripcion }}
                        </td>
                        <td style="text-align:center">
    <a href="{{url('admin/carreras/'.$carrera->id.'/edit')}}"
       class="btn btn-success btn-sm">
        Editar
    </a>
</td>

<td style="text-align:center">
    <form action="{{url('admin/carreras/'.$carrera->id)}}"
          method="POST">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn btn-danger btn-sm"
                onclick="return confirm('¿Desea eliminar esta carrera?')">
            Eliminar
        </button>
    </form>
</td>
                    </tr>
                    @endforeach

                </tbody>

            </table>

        </div>
    </div>
</div>


</div>

@endsection
