<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Veterinario
 *
 * @property $cod_vet
 * @property $nombre
 * @property $direccion
 * @property $apellidos
 * @property $correo
 * @property $telefono
 * @property $creado_en
 * @property $actualizado_en
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Veterinario extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['cod_vet', 'nombre', 'direccion', 'apellidos', 'correo', 'telefono', 'creado_en', 'actualizado_en'];


}
