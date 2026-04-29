@extends('layouts.app')

@section('template_title')
    {{ $citum->name ?? __('Show') . " " . __('Citum') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Citum</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('cita.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Cod Ci:</strong>
                                    {{ $citum->cod_ci }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Motivo:</strong>
                                    {{ $citum->motivo }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Fecha:</strong>
                                    {{ $citum->fecha }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Costo:</strong>
                                    {{ $citum->costo }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Estado:</strong>
                                    {{ $citum->estado }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Cod Vet:</strong>
                                    {{ $citum->cod_vet }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Cod Mas:</strong>
                                    {{ $citum->cod_mas }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Creado En:</strong>
                                    {{ $citum->creado_en }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Actualizado En:</strong>
                                    {{ $citum->actualizado_en }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
