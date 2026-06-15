@extends('layouts.admin')
@section('content')
<div class="row">
    <h1>Panel Usuario</h1>
    </div>
        <hr>
        <div class="row">
            <div class="col-md-10">
                <div class="card card-outline card-primary">
                    <dv class="card-header">
                        <h3 class="card-title">Usuarios</h3>
                        <div class="card-tools">
                            <a href="{{url('admin/usuarios/create')}}" class="btn btn-primary">
                                Registrar
                                </a>
                            </div>
                    </dv>

</dv>
    <div class="card-body">
        <table class="table table-striped table-bordered table-hover table-sm">
    <thead style="background-color: #c0c0c0">
        <tr>
        <th style="text-align:center" scope="col">Nro</th>
        <th style="text-align:center" scope="col">Nombre</th>
        <th style="text-align:center" scope="col">Email</th>
        <th style="text-align:center" scope="col">rol</th>
        <th style="text-align:center" scope="col">Carrera</th>


        <th style="text-align:center">Editar</th>
<th style="text-align:center">Eliminar</th>

        </tr>
    </thead>
    <tbody>
        <?php $contador = 1 ; ?>
    @foreach($usuarios as $usuario)
        <tr>
            <td style="text-align:center">{{$contador++}}</td>
            <td>{{$usuario->name}}</td>
            <td>{{$usuario->email}}</td>
            <td>
        @if($usuario->rol == 'profesor')
            Profesor
        @elseif($usuario->rol == 'alumno')
            Alumno
        @else
            {{$usuario->rol}}
        @endif
    </td>

            <td>
    {{ $usuario->carrera->nombre ?? 'Sin carrera' }}
</td>
            <td style="text-align:center">
    <a href="{{url('admin/usuarios/'.$usuario->id.'/edit')}}"
       class="btn btn-success btn-sm">
        <i class="bi bi-pencil"></i> Editar
    </a>
</td>

<td style="text-align:center">
    <form action="{{url('admin/usuarios/'.$usuario->id)}}"
          method="POST">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn btn-danger btn-sm"
                onclick="return confirm('¿Desea eliminar este usuario?')">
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
