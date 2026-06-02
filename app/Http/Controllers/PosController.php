<?php

namespace App\Http\Controllers;

use App\Models\Salon;
use App\Models\Mesa;
use App\Models\CategoriaMenu;
use App\Models\Plato;
use App\Models\Contorno;
use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\MovimientoInventario;
use App\Models\Ingrediente;
use App\Models\Bitacora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    /**
     * Display salons and tables map.
     */
    public function index()
    {
        $salones = Salon::where('estatus', 1)->with('mesas')->get();
        return view('pos.index', compact('salones'));
    }

    /**
     * Display salon tables.
     */
    public function salonMesas($id)
    {
        $salon = Salon::findOrFail($id);
        $mesas = Mesa::where('idSalon', $id)->where('estatus', 1)->get();
        return response()->json([
            'salon' => $salon,
            'mesas' => $mesas
        ]);
    }

    /**
     * Serve active comanda or catalog page for a mesa.
     */
    public function mesaPedido($idMesa)
    {
        $mesa = Mesa::with('salon')->findOrFail($idMesa);
        $pedidoActivo = Pedido::where('idMesa', $idMesa)
            ->whereIn('estatus', [1, 2, 3, 4]) // active statuses
            ->with(['detalles.plato', 'detalles.contornos'])
            ->first();

        $categorias = CategoriaMenu::where('estatus', 1)->orderBy('orden')->get();
        
        // Load plates and filter out if ingredients are depleted (stock <= 0)
        $platos = Plato::where('estatus', 1)
            ->with(['recetas.ingrediente', 'contornos'])
            ->get()
            ->filter(function($plato) {
                // If direct drink, check stock
                if ($plato->idIngrediente) {
                    return optional($plato->ingrediente)->stock_actual > 0;
                }
                // Check all recipe ingredients
                foreach ($plato->recetas as $receta) {
                    if ($receta->ingrediente->stock_actual < $receta->cantidad) {
                        return false;
                    }
                }
                return true;
            })->values();

        $contornos = Contorno::where('estatus', 1)->get();

        return view('pos.pedido', compact('mesa', 'pedidoActivo', 'categorias', 'platos', 'contornos'));
    }

    /**
     * Create a new comanda order and deduct inventory.
     */
    public function savePedido(Request $request)
    {
        $request->validate([
            'idMesa' => 'required|exists:mesa,id',
            'items' => 'required|array|min:1',
            'nota' => 'nullable|string|max:200',
        ]);

        return DB::transaction(function() use ($request) {
            $mesa = Mesa::findOrFail($request->idMesa);
            
            // 1. Create Pedido
            $pedido = Pedido::create([
                'idMesa' => $mesa->id,
                'idMesero' => Auth::id(),
                'idCliente' => null,
                'estatus' => 1, // Pendiente
                'total' => 0.00,
                'nota' => $request->nota,
                'fecha' => now(),
                'fecha_edicion' => now(),
            ]);

            $total = 0.00;

            // 2. Add items & deduct inventory
            foreach ($request->items as $item) {
                $plato = Plato::findOrFail($item['idPlato']);
                $qty = intval($item['cantidad']);
                $price = floatval($plato->precio);
                $itemNota = $item['nota'] ?? null;

                $total += $price * $qty;

                // Create Detail
                $detalle = DetallePedido::create([
                    'idPedido' => $pedido->id,
                    'idPlato' => $plato->id,
                    'cantidad' => $qty,
                    'precio_unitario' => $price,
                    'nota' => $itemNota,
                    'estatus' => 1, // Por cocinar
                ]);

                // Attach Contornos if selected
                if (!empty($item['contornos'])) {
                    foreach ($item['contornos'] as $contId) {
                        $contorno = Contorno::findOrFail($contId);
                        $contPrice = floatval($contorno->precio);
                        $total += $contPrice * $qty;

                        $detalle->contornos()->attach($contorno->id, [
                            'cantidad' => 1,
                            'precio_unitario' => $contPrice,
                        ]);

                        // Deduct contorno recipe stock
                        foreach ($contorno->recetas as $recetaCont) {
                            $deductCont = floatval($recetaCont->cantidad) * $qty;
                            $ing = $recetaCont->ingrediente;
                            $ing->decrement('stock_actual', $deductCont);

                            // Log movement
                            MovimientoInventario::create([
                                'idIngrediente' => $ing->id,
                                'tipo' => 'salida',
                                'cantidad' => $deductCont,
                                'motivo' => "Venta Pedido #{$pedido->id} (Contorno: {$contorno->nombre})",
                                'idPedido' => $pedido->id,
                                'fecha' => now(),
                            ]);
                        }
                    }
                }

                // Deduct plate recipe stock
                if ($plato->idIngrediente) {
                    // Direct beverage deduction
                    $deductBebida = $qty;
                    $ing = $plato->ingrediente;
                    $ing->decrement('stock_actual', $deductBebida);

                    MovimientoInventario::create([
                        'idIngrediente' => $ing->id,
                        'tipo' => 'salida',
                        'cantidad' => $deductBebida,
                        'motivo' => "Venta Pedido #{$pedido->id} (Bebida: {$plato->nombre})",
                        'idPedido' => $pedido->id,
                        'fecha' => now(),
                    ]);
                } else {
                    // Recipe deduction
                    foreach ($plato->recetas as $receta) {
                        $deductReceta = floatval($receta->cantidad) * $qty;
                        $ing = $receta->ingrediente;
                        $ing->decrement('stock_actual', $deductReceta);

                        MovimientoInventario::create([
                            'idIngrediente' => $ing->id,
                            'tipo' => 'salida',
                            'cantidad' => $deductReceta,
                            'motivo' => "Venta Pedido #{$pedido->id} (Ingrediente: {$ing->nombre})",
                            'idPedido' => $pedido->id,
                            'fecha' => now(),
                        ]);
                    }
                }
            }

            // Update Pedido Total and Mesa Status
            $pedido->update(['total' => $total]);
            $mesa->update(['estado' => 2]); // Ocupada

            // Log action in Bitacora
            Bitacora::create([
                'idUsuario' => Auth::id(),
                'nombreUsuario' => Auth::user()->nombreUsuario,
                'userLevel' => Auth::user()->userLevel,
                'accion' => 'CREAR',
                'modulo' => 'Pedidos',
                'detalle' => "Creó pedido comanda #{$pedido->id} para Mesa '{$mesa->numero}' total: \${$total}",
                'ip' => $request->ip(),
                'fecha' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Comanda guardada correctamente',
                'pedido_id' => $pedido->id
            ]);
        });
    }

    /**
     * Add more items to an existing active comanda order.
     */
    public function addItems(Request $request)
    {
        $request->validate([
            'idPedido' => 'required|exists:pedido,id',
            'items' => 'required|array|min:1',
        ]);

        return DB::transaction(function() use ($request) {
            $pedido = Pedido::with('mesa')->findOrFail($request->idPedido);
            $totalAdicional = 0.00;

            foreach ($request->items as $item) {
                $plato = Plato::findOrFail($item['idPlato']);
                $qty = intval($item['cantidad']);
                $price = floatval($plato->precio);
                $itemNota = $item['nota'] ?? null;

                $totalAdicional += $price * $qty;

                // Create Detail
                $detalle = DetallePedido::create([
                    'idPedido' => $pedido->id,
                    'idPlato' => $plato->id,
                    'cantidad' => $qty,
                    'precio_unitario' => $price,
                    'nota' => $itemNota,
                    'estatus' => 1,
                ]);

                // Attach Contornos if selected
                if (!empty($item['contornos'])) {
                    foreach ($item['contornos'] as $contId) {
                        $contorno = Contorno::findOrFail($contId);
                        $contPrice = floatval($contorno->precio);
                        $totalAdicional += $contPrice * $qty;

                        $detalle->contornos()->attach($contorno->id, [
                            'cantidad' => 1,
                            'precio_unitario' => $contPrice,
                        ]);

                        // Deduct contorno recipe stock
                        foreach ($contorno->recetas as $recetaCont) {
                            $deductCont = floatval($recetaCont->cantidad) * $qty;
                            $ing = $recetaCont->ingrediente;
                            $ing->decrement('stock_actual', $deductCont);

                            MovimientoInventario::create([
                                'idIngrediente' => $ing->id,
                                'tipo' => 'salida',
                                'cantidad' => $deductCont,
                                'motivo' => "Venta Pedido #{$pedido->id} (Contorno: {$contorno->nombre})",
                                'idPedido' => $pedido->id,
                                'fecha' => now(),
                            ]);
                        }
                    }
                }

                // Deduct plate recipe stock
                if ($plato->idIngrediente) {
                    $deductBebida = $qty;
                    $ing = $plato->ingrediente;
                    $ing->decrement('stock_actual', $deductBebida);

                    MovimientoInventario::create([
                        'idIngrediente' => $ing->id,
                        'tipo' => 'salida',
                        'cantidad' => $deductBebida,
                        'motivo' => "Venta Pedido #{$pedido->id} (Bebida: {$plato->nombre})",
                        'idPedido' => $pedido->id,
                        'fecha' => now(),
                    ]);
                } else {
                    foreach ($plato->recetas as $receta) {
                        $deductReceta = floatval($receta->cantidad) * $qty;
                        $ing = $receta->ingrediente;
                        $ing->decrement('stock_actual', $deductReceta);

                        MovimientoInventario::create([
                            'idIngrediente' => $ing->id,
                            'tipo' => 'salida',
                            'cantidad' => $deductReceta,
                            'motivo' => "Venta Pedido #{$pedido->id} (Ingrediente: {$ing->nombre})",
                            'idPedido' => $pedido->id,
                            'fecha' => now(),
                        ]);
                    }
                }
            }

            // Update Pedido Total and edit timestamp
            $pedido->total += $totalAdicional;
            $pedido->fecha_edicion = now();
            $pedido->save();

            // Log
            Bitacora::create([
                'idUsuario' => Auth::id(),
                'nombreUsuario' => Auth::user()->nombreUsuario,
                'userLevel' => Auth::user()->userLevel,
                'accion' => 'EDITAR',
                'modulo' => 'Pedidos',
                'detalle' => "Adicionó platos a comanda #{$pedido->id} total adicional: \${$totalAdicional}",
                'ip' => $request->ip(),
                'fecha' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Platos adicionados correctamente',
                'pedido_id' => $pedido->id
            ]);
        });
    }

    /**
     * Cancel comanda order and restore inventory.
     */
    public function cancelPedido(Request $request)
    {
        $request->validate([
            'idPedido' => 'required|exists:pedido,id',
            'motivo_cancelacion' => 'required|string|max:255',
        ]);

        return DB::transaction(function() use ($request) {
            $pedido = Pedido::with(['detalles.plato', 'detalles.contornos', 'mesa'])->findOrFail($request->idPedido);
            
            if ($pedido->estatus == 5 || $pedido->estatus == 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede cancelar un pedido ya pagado o cancelado'
                ]);
            }

            // Reintegrate inventory for all details
            foreach ($pedido->detalles as $detalle) {
                $plato = $detalle->plato;
                $qty = $detalle->cantidad;

                // Reintegrate contornos
                foreach ($detalle->contornos as $contorno) {
                    foreach ($contorno->recetas as $recetaCont) {
                        $reintegrateCont = floatval($recetaCont->cantidad) * $qty;
                        $ing = $recetaCont->ingrediente;
                        $ing->increment('stock_actual', $reintegrateCont);

                        MovimientoInventario::create([
                            'idIngrediente' => $ing->id,
                            'tipo' => 'entrada',
                            'cantidad' => $reintegrateCont,
                            'motivo' => "Cancelacion Pedido #{$pedido->id} (Reintegro Contorno: {$contorno->nombre})",
                            'idPedido' => $pedido->id,
                            'fecha' => now(),
                        ]);
                    }
                }

                // Reintegrate plate ingredients
                if ($plato->idIngrediente) {
                    $reintegrateBebida = $qty;
                    $ing = $plato->ingrediente;
                    $ing->increment('stock_actual', $reintegrateBebida);

                    MovimientoInventario::create([
                        'idIngrediente' => $ing->id,
                        'tipo' => 'entrada',
                        'cantidad' => $reintegrateBebida,
                        'motivo' => "Cancelacion Pedido #{$pedido->id} (Reintegro Bebida: {$plato->nombre})",
                        'idPedido' => $pedido->id,
                        'fecha' => now(),
                    ]);
                } else {
                    foreach ($plato->recetas as $receta) {
                        $reintegrateReceta = floatval($receta->cantidad) * $qty;
                        $ing = $receta->ingrediente;
                        $ing->increment('stock_actual', $reintegrateReceta);

                        MovimientoInventario::create([
                            'idIngrediente' => $ing->id,
                            'tipo' => 'entrada',
                            'cantidad' => $reintegrateReceta,
                            'motivo' => "Cancelacion Pedido #{$pedido->id} (Reintegro Ingrediente: {$ing->nombre})",
                            'idPedido' => $pedido->id,
                            'fecha' => now(),
                        ]);
                    }
                }
            }

            // Update Pedido and Mesa status
            $pedido->update([
                'estatus' => 0, // Cancelado
                'motivo_cancelacion' => $request->motivo_cancelacion,
            ]);
            $pedido->mesa->update(['estado' => 1]); // Libre

            // Log
            Bitacora::create([
                'idUsuario' => Auth::id(),
                'nombreUsuario' => Auth::user()->nombreUsuario,
                'userLevel' => Auth::user()->userLevel,
                'accion' => 'ELIMINAR',
                'modulo' => 'Pedidos',
                'detalle' => "Canceló comanda #{$pedido->id} por motivo: '{$request->motivo_cancelacion}'",
                'ip' => $request->ip(),
                'fecha' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Comanda cancelada y stock reintegrado correctamente'
            ]);
        });
    }
}
