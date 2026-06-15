@extends('layouts.admin')
@section('content')

@if(session('mensaje'))

<div class="alert alert-success">
    {{ session('mensaje') }}
</div>
@endif

<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">


        <div class="card-header">
            <h3 class="card-title">Materiales</h3>

            <div class="card-tools">
                <a href="{{url('admin/materiales/create')}}" class="btn btn-primary">
                    Registrar Material
                </a>
            </div>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped table-sm">
                <thead>
                    <tr>
                        <th style="text-align:center">Nro</th>
                        <th>Carrera</th>
                        <th>Título</th>
                        <th>PDF</th>
                        <th>Link</th>
                        <th style="text-align:center">Editar</th>
<th style="text-align:center">Eliminar</th>
                    </tr>

                </thead>

                <tbody>
                    <?php $contador = 1; ?>

                    @foreach($materiales as $material)
                    <tr>
                        <td style="text-align:center">
                            {{ $contador++ }}
                        </td>

                        <td>
                            {{ $material->carrera->nombre }}
                        </td>

                        <td>
                            {{ $material->titulo }}
                        </td>

                        <td>
                            @if($material->pdf)
                                <a href="{{ asset('storage/'.$material->pdf) }}"
                                   target="_blank"
                                   class="btn btn-danger btn-sm">
                                    Ver PDF
                                </a>
                            @endif
                        </td>

                        <td>
                            @if($material->link)
                                <a href="{{ $material->link }}"
                                   target="_blank"
                                   class="btn btn-primary btn-sm">
                                    Abrir Link
                                </a>
                            @endif
                        </td>
                        <td style="text-align:center">
    <a href="{{url('admin/materiales/'.$material->id.'/edit')}}"
       class="btn btn-success btn-sm">
        <i class="bi bi-pencil"></i> Editar
    </a>
</td>

<td style="text-align:center">
    <form action="{{url('admin/materiales/'.$material->id)}}"
          method="POST">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn btn-danger btn-sm"
                onclick="return confirm('¿Desea eliminar este material?')">
            <i class="bi bi-trash"></i> Eliminar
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
