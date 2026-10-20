<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Entrada extends Model {
    protected $table = 'entradas';
    protected $primaryKey = 'id_entrada';
    public $timestamps = false;
    protected $guarded = [];

    public function producto() { return $this->belongsTo(Producto::class, 'id_producto', 'id_producto'); }

}
