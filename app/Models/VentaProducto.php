<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class VentaProducto extends Model {
    protected $table = 'venta_productos';
    protected $primaryKey = 'id_venta_producto';
    public $timestamps = false;
    protected $guarded = [];

    public function ticket() { return $this->belongsTo(Ticket::class, 'id_ticket', 'id_ticket'); }

    public function producto() { return $this->belongsTo(Producto::class, 'id_producto', 'id_producto'); }

}
