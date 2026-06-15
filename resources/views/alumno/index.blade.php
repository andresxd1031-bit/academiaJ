@extends('layouts.alumno')

@section('content')

<div class="container-fluid">
    <h2 class="mb-4">Mis Materiales</h2>

    <div class="row">

        @foreach($materiales as $material)

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">

                <div class="card-header text-white"
                     style="background:#00bcd4;">
                    <h5 class="mb-0">
                        {{ $material->titulo }}
                    </h5>
                </div>

                <div class="card-body">

                    @if($material->descripcion)
                        <p>
                            {{ $material->descripcion }}
                        </p>
                    @endif

                </div>

                <div class="card-footer">

                    @if($material->pdf)
                        <a href="{{ asset('storage/'.$material->pdf) }}"
                           target="_blank"
                           class="btn btn-danger btn-sm">
                            <i class="fas fa-file-pdf"></i>
                            Ver PDF
                        </a>
                    @endif

                    @if($material->link)
                        <a href="{{ $material->link }}"
                           target="_blank"
                           class="btn btn-info btn-sm">
                            <i class="fas fa-link"></i>
                            Abrir Link
                        </a>
                    @endif

                </div>

            </div>
        </div>

        @endforeach

    </div>
</div>

@endsection
