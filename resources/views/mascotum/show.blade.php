@extends('layouts.app')

@section('template_title')
    {{ $mascotum->name ?? __('Show') . " " . __('Mascotum') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Mascotum</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('mascota.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Cod Mas:</strong>
                                    {{ $mascotum->cod_mas }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Nombre:</strong>
                                    {{ $mascotum->nombre }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Especie:</strong>
                                    {{ $mascotum->especie }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Fecha Nac:</strong>
                                    {{ $mascotum->fecha_nac }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Peso:</strong>
                                    {{ $mascotum->peso }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Cod Cli:</strong>
                                    {{ $mascotum->cod_cli }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Creado En:</strong>
                                    {{ $mascotum->creado_en }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Actualizado En:</strong>
                                    {{ $mascotum->actualizado_en }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
