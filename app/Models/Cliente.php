<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'usuarios';

    protected $primaryKey = 'id_usuario';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'correo',
        'password',
        'id_rol',
        'id_empleado'
    ];

    protected $hidden = [
        'password'
    ];

    public function scopeSoloClientes($query)
    {
        return $query->where(
            'id_rol',
            4
        );
    }
}