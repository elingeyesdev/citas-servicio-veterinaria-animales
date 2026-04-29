<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Citum
 *
 * @property $cod_ci
 * @property $motivo
 * @property $fecha
 * @property $costo
 * @property $estado
 * @property $cod_vet
 * @property $cod_mas
 * @property $creado_en
 * @property $actualizado_en
 *
 * @property Mascotum $mascotum
 * @property Veterinario $veterinario
 * @property Citaservicio[] $citaservicios
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Citum extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['cod_ci', 'motivo', 'fecha', 'costo', 'estado', 'cod_vet', 'cod_mas', 'creado_en', 'actualizado_en'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function mascotum()
    {
        return $this->belongsTo(\App\Models\Mascotum::class, 'cod_mas', 'cod_mas');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function veterinario()
    {
        return $this->belongsTo(\App\Models\Veterinario::class, 'cod_vet', 'cod_vet');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function citaservicios()
    {
        return $this->hasMany(\App\Models\Citaservicio::class, 'cod_ci', 'cod_ci');
    }
    
}
