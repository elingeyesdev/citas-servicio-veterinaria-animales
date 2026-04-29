<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Servicio
 *
 * @property $cod_serv
 * @property $nombre
 * @property $descripcion
 * @property $costo
 * @property $creado_en
 * @property $actualizado_en
 *
 * @property Citaservicio[] $citaservicios
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Servicio extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['cod_serv', 'nombre', 'descripcion', 'costo', 'creado_en', 'actualizado_en'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function citaservicios()
    {
        return $this->hasMany(\App\Models\Citaservicio::class, 'cod_serv', 'cod_serv');
    }
    
}
