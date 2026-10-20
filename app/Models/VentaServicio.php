<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class VentaServicio extends Model {
    protected $table = 'venta_servicios';
    protected $primaryKey = 'id_venta_servicio';
    public $timestamps = false;
    protected $guarded = [];

    public function ticket() { return $this->belongsTo(Ticket::class, 'id_ticket', 'id_ticket'); }

    public function servicio() { return $this->belongsTo(Servicio::class, 'id_servicio', 'id_servicio'); }

}
