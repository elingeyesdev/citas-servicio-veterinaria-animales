<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2 mb20">
            <label for="cod_ci" class="form-label">{{ __('Cod Ci') }}</label>
            <input type="text" name="cod_ci" class="form-control @error('cod_ci') is-invalid @enderror" value="{{ old('cod_ci', $citum?->cod_ci) }}" id="cod_ci" placeholder="Cod Ci">
            {!! $errors->first('cod_ci', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="motivo" class="form-label">{{ __('Motivo') }}</label>
            <input type="text" name="motivo" class="form-control @error('motivo') is-invalid @enderror" value="{{ old('motivo', $citum?->motivo) }}" id="motivo" placeholder="Motivo">
            {!! $errors->first('motivo', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="fecha" class="form-label">{{ __('Fecha') }}</label>
            <input type="text" name="fecha" class="form-control @error('fecha') is-invalid @enderror" value="{{ old('fecha', $citum?->fecha) }}" id="fecha" placeholder="Fecha">
            {!! $errors->first('fecha', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="costo" class="form-label">{{ __('Costo') }}</label>
            <input type="text" name="costo" class="form-control @error('costo') is-invalid @enderror" value="{{ old('costo', $citum?->costo) }}" id="costo" placeholder="Costo">
            {!! $errors->first('costo', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="estado" class="form-label">{{ __('Estado') }}</label>
            <input type="text" name="estado" class="form-control @error('estado') is-invalid @enderror" value="{{ old('estado', $citum?->estado) }}" id="estado" placeholder="Estado">
            {!! $errors->first('estado', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="cod_vet" class="form-label">{{ __('Cod Vet') }}</label>
            <input type="text" name="cod_vet" class="form-control @error('cod_vet') is-invalid @enderror" value="{{ old('cod_vet', $citum?->cod_vet) }}" id="cod_vet" placeholder="Cod Vet">
            {!! $errors->first('cod_vet', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="cod_mas" class="form-label">{{ __('Cod Mas') }}</label>
            <input type="text" name="cod_mas" class="form-control @error('cod_mas') is-invalid @enderror" value="{{ old('cod_mas', $citum?->cod_mas) }}" id="cod_mas" placeholder="Cod Mas">
            {!! $errors->first('cod_mas', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="creado_en" class="form-label">{{ __('Creado En') }}</label>
            <input type="text" name="creado_en" class="form-control @error('creado_en') is-invalid @enderror" value="{{ old('creado_en', $citum?->creado_en) }}" id="creado_en" placeholder="Creado En">
            {!! $errors->first('creado_en', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="actualizado_en" class="form-label">{{ __('Actualizado En') }}</label>
            <input type="text" name="actualizado_en" class="form-control @error('actualizado_en') is-invalid @enderror" value="{{ old('actualizado_en', $citum?->actualizado_en) }}" id="actualizado_en" placeholder="Actualizado En">
            {!! $errors->first('actualizado_en', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>