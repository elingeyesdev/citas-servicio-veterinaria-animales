<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2 mb20">
            <label for="cod_mas" class="form-label">{{ __('Cod Mas') }}</label>
            <input type="text" name="cod_mas" class="form-control @error('cod_mas') is-invalid @enderror" value="{{ old('cod_mas', $mascotum?->cod_mas) }}" id="cod_mas" placeholder="Cod Mas">
            {!! $errors->first('cod_mas', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="nombre" class="form-label">{{ __('Nombre') }}</label>
            <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $mascotum?->nombre) }}" id="nombre" placeholder="Nombre">
            {!! $errors->first('nombre', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="especie" class="form-label">{{ __('Especie') }}</label>
            <input type="text" name="especie" class="form-control @error('especie') is-invalid @enderror" value="{{ old('especie', $mascotum?->especie) }}" id="especie" placeholder="Especie">
            {!! $errors->first('especie', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="fecha_nac" class="form-label">{{ __('Fecha Nac') }}</label>
            <input type="text" name="fecha_nac" class="form-control @error('fecha_nac') is-invalid @enderror" value="{{ old('fecha_nac', $mascotum?->fecha_nac) }}" id="fecha_nac" placeholder="Fecha Nac">
            {!! $errors->first('fecha_nac', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="peso" class="form-label">{{ __('Peso') }}</label>
            <input type="text" name="peso" class="form-control @error('peso') is-invalid @enderror" value="{{ old('peso', $mascotum?->peso) }}" id="peso" placeholder="Peso">
            {!! $errors->first('peso', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="cod_cli" class="form-label">{{ __('Cod Cli') }}</label>
            <input type="text" name="cod_cli" class="form-control @error('cod_cli') is-invalid @enderror" value="{{ old('cod_cli', $mascotum?->cod_cli) }}" id="cod_cli" placeholder="Cod Cli">
            {!! $errors->first('cod_cli', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="creado_en" class="form-label">{{ __('Creado En') }}</label>
            <input type="text" name="creado_en" class="form-control @error('creado_en') is-invalid @enderror" value="{{ old('creado_en', $mascotum?->creado_en) }}" id="creado_en" placeholder="Creado En">
            {!! $errors->first('creado_en', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="actualizado_en" class="form-label">{{ __('Actualizado En') }}</label>
            <input type="text" name="actualizado_en" class="form-control @error('actualizado_en') is-invalid @enderror" value="{{ old('actualizado_en', $mascotum?->actualizado_en) }}" id="actualizado_en" placeholder="Actualizado En">
            {!! $errors->first('actualizado_en', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>