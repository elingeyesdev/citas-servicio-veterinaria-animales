<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Citaservicio
 *
 * @property $cod_serv
 * @property $cod_ci
 * @property $motivo
 * @property $fecha
 * @property $costo
 * @property $estado
 * @property $creado_en
 * @property $actualizado_en
 *
 * @property Citum $citum
 * @property Servicio $servicio
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Citaservicio extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['cod_serv', 'cod_ci', 'motivo', 'fecha', 'costo', 'estado', 'creado_en', 'actualizado_en'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function citum()
    {
        return $this->belongsTo(\App\Models\Citum::class, 'cod_ci', 'cod_ci');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function servicio()
    {
        return $this->belongsTo(\App\Models\Servicio::class, 'cod_serv', 'cod_serv');
    }
    
}
