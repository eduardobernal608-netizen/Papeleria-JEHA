<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Producto extends Model {
    protected $table = 'productos';
    protected $primaryKey = 'id_producto';
    public $timestamps = false;
    protected $guarded = [];

    public function marca() { return $this->belongsTo(Marca::class, 'id_marca', 'id_marca'); }

    public function categoria() { return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria'); }

}
