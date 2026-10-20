<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TicketDetalleController extends Controller {
 public function show(int $id) {
  $ticket = DB::table('ticket')->where('id_ticket',$id)->first();
  abort_unless($ticket,404);
  $productos = DB::table('productos')->orderBy('nombre_producto')->get();
  $servicios = DB::table('servicios')->join('tipo_servicios','servicios.id_tipo','=','tipo_servicios.id_tipo')->select('servicios.*','tipo_servicios.nombre')->orderBy('tipo_servicios.nombre')->get();
  $lineasProductos = DB::table('venta_productos as v')->join('productos as p','p.id_producto','=','v.id_producto')->where('v.id_ticket',$id)->select('v.*','p.nombre_producto','p.precio_venta')->get();
  $lineasServicios = DB::table('venta_servicios as v')->join('servicios as s','s.id_servicio','=','v.id_servicio')->join('tipo_servicios as t','t.id_tipo','=','s.id_tipo')->where('v.id_ticket',$id)->select('v.*','s.precio','t.nombre')->get();
  return view('tickets.show',compact('ticket','productos','servicios','lineasProductos','lineasServicios'));
 }
 private function recalculate(int $id): void {
  $a = DB::table('venta_productos as v')->join('productos as p','p.id_producto','=','v.id_producto')->where('v.id_ticket',$id)->selectRaw('COALESCE(SUM(v.cantidad * p.precio_venta),0) as total')->value('total');
  $b = DB::table('venta_servicios as v')->join('servicios as s','s.id_servicio','=','v.id_servicio')->where('v.id_ticket',$id)->selectRaw('COALESCE(SUM(v.cantidad * s.precio),0) as total')->value('total');
  DB::table('ticket')->where('id_ticket',$id)->update(['total'=>round((float)$a+(float)$b,2)]);
 }
 public function add(Request $request,int $id) {
  $data=$request->validate(['tipo'=>['required',Rule::in(['producto','servicio'])],'referencia'=>['required','integer'],'cantidad'=>['required','integer','min:1']]);
  DB::transaction(function() use($id,$data) {
   abort_unless(DB::table('ticket')->where('id_ticket',$id)->lockForUpdate()->exists(),404);
   $producto=$data['tipo']==='producto';
   $tabla=$producto?'venta_productos':'venta_servicios'; $col=$producto?'id_producto':'id_servicio';
   $catalogo=$producto?'productos':'servicios';
   abort_unless(DB::table($catalogo)->where($col,$data['referencia'])->exists(),422);
   if($producto) {
    $entradas=(int)DB::table('entradas')->where('id_producto',$data['referencia'])->sum('cantidad');
    $salidas=(int)DB::table('venta_productos')->where('id_producto',$data['referencia'])->sum('cantidad');
    if($data['cantidad']>$entradas-$salidas) throw \Illuminate\Validation\ValidationException::withMessages(['cantidad'=>'No hay existencias suficientes. Disponibles: '.max(0,$entradas-$salidas)]);
   }
   DB::table($tabla)->insert(['id_ticket'=>$id,$col=>$data['referencia'],'cantidad'=>$data['cantidad']]);
   $this->recalculate($id);
  });
  return back()->with('ok','Concepto agregado.');
 }
 public function remove(int $id,string $tipo,int $detalle) {
  abort_unless(in_array($tipo,['producto','servicio']),404);
  $tabla=$tipo==='producto'?'venta_productos':'venta_servicios';
  $pk=$tipo==='producto'?'id_venta_producto':'id_venta_servicio';
  DB::transaction(function()use($id,$tabla,$pk,$detalle){
   abort_unless(DB::table('ticket')->where('id_ticket',$id)->lockForUpdate()->exists(),404);
   DB::table($tabla)->where('id_ticket',$id)->where($pk,$detalle)->delete();
   $this->recalculate($id);
  });
  return back()->with('ok','Concepto eliminado.');
 }
}
