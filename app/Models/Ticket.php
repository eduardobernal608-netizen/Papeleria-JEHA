<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Ticket extends Model {
    protected $table = 'ticket';
    protected $primaryKey = 'id_ticket';
    public $timestamps = false;
    protected $guarded = [];

    public function empleado() { return $this->belongsTo(Empleado::class, 'id_empleado', 'id_empleado'); }

}
