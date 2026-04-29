<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Cliente
 *
 * @property $cod_cli
 * @property $nombre
 * @property $apellidos
 * @property $direccion
 * @property $correo
 * @property $telefono
 * @property $estado
 * @property $creado_en
 * @property $actualizado_en
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Cliente extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['cod_cli', 'nombre', 'apellidos', 'direccion', 'correo', 'telefono', 'estado', 'creado_en', 'actualizado_en'];


}
