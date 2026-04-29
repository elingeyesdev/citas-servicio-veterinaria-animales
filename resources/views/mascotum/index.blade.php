@extends('layouts.app')

@section('template_title')
    Mascota
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Mascota') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('mascota.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
                                  {{ __('Create New') }}
                                </a>
                              </div>
                        </div>
                    </div>
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success m-4">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    <div class="card-body bg-white">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead">
                                    <tr>
                                        <th>No</th>
                                        
									<th >Cod Mas</th>
									<th >Nombre</th>
									<th >Especie</th>
									<th >Fecha Nac</th>
									<th >Peso</th>
									<th >Cod Cli</th>
									<th >Creado En</th>
									<th >Actualizado En</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($mascota as $mascotum)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
										<td >{{ $mascotum->cod_mas }}</td>
										<td >{{ $mascotum->nombre }}</td>
										<td >{{ $mascotum->especie }}</td>
										<td >{{ $mascotum->fecha_nac }}</td>
										<td >{{ $mascotum->peso }}</td>
										<td >{{ $mascotum->cod_cli }}</td>
										<td >{{ $mascotum->creado_en }}</td>
										<td >{{ $mascotum->actualizado_en }}</td>

                                            <td>
                                                <form action="{{ route('mascota.destroy', $mascotum->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('mascota.show', $mascotum->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('mascota.edit', $mascotum->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="event.preventDefault(); confirm('Are you sure to delete?') ? this.closest('form').submit() : false;"><i class="fa fa-fw fa-trash"></i> {{ __('Delete') }}</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {!! $mascota->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection
