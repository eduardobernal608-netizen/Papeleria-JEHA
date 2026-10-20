<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Servicio extends Model {
    protected $table = 'servicios';
    protected $primaryKey = 'id_servicio';
    public $timestamps = false;
    protected $guarded = [];

    public function tipo() { return $this->belongsTo(TipoServicio::class, 'id_tipo', 'id_tipo'); }

}
