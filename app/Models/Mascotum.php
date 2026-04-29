<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Mascotum
 *
 * @property $cod_mas
 * @property $nombre
 * @property $especie
 * @property $fecha_nac
 * @property $peso
 * @property $cod_cli
 * @property $creado_en
 * @property $actualizado_en
 *
 * @property Cliente $cliente
 * @property Citum[] $citas
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Mascotum extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['cod_mas', 'nombre', 'especie', 'fecha_nac', 'peso', 'cod_cli', 'creado_en', 'actualizado_en'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function cliente()
    {
        return $this->belongsTo(\App\Models\Cliente::class, 'cod_cli', 'cod_cli');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function citas()
    {
        return $this->hasMany(\App\Models\Citum::class, 'cod_mas', 'cod_mas');
    }
    
}
