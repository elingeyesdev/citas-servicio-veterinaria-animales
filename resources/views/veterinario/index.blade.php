@extends('layouts.app')

@section('template_title')
    Veterinarios
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Veterinarios') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('veterinarios.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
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
                                        
									<th >Cod Vet</th>
									<th >Nombre</th>
									<th >Direccion</th>
									<th >Apellidos</th>
									<th >Correo</th>
									<th >Telefono</th>
									<th >Creado En</th>
									<th >Actualizado En</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($veterinarios as $veterinario)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
										<td >{{ $veterinario->cod_vet }}</td>
										<td >{{ $veterinario->nombre }}</td>
										<td >{{ $veterinario->direccion }}</td>
										<td >{{ $veterinario->apellidos }}</td>
										<td >{{ $veterinario->correo }}</td>
										<td >{{ $veterinario->telefono }}</td>
										<td >{{ $veterinario->creado_en }}</td>
										<td >{{ $veterinario->actualizado_en }}</td>

                                            <td>
                                                <form action="{{ route('veterinarios.destroy', $veterinario->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('veterinarios.show', $veterinario->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('veterinarios.edit', $veterinario->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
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
                {!! $veterinarios->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection
