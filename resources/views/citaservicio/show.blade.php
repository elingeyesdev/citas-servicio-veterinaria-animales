@extends('layouts.app')

@section('template_title')
    {{ $citaservicio->name ?? __('Show') . " " . __('Citaservicio') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Citaservicio</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('citaservicios.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Cod Serv:</strong>
                                    {{ $citaservicio->cod_serv }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Cod Ci:</strong>
                                    {{ $citaservicio->cod_ci }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Motivo:</strong>
                                    {{ $citaservicio->motivo }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Fecha:</strong>
                                    {{ $citaservicio->fecha }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Costo:</strong>
                                    {{ $citaservicio->costo }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Estado:</strong>
                                    {{ $citaservicio->estado }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Creado En:</strong>
                                    {{ $citaservicio->creado_en }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Actualizado En:</strong>
                                    {{ $citaservicio->actualizado_en }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
