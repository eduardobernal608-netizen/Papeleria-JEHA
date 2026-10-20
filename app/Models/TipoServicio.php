<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TipoServicio extends Model {
    protected $table = 'tipo_servicios';
    protected $primaryKey = 'id_tipo';
    public $timestamps = false;
    protected $guarded = [];

}
