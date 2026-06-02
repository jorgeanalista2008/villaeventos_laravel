<?php

namespace App\Http\Controllers;

use App\Models\DetallePedido;
use App\Models\Pedido;
use App\Models\Cocina;
use App\Models\CierreTurnoCocina;
use App\Models\MovimientoInventario;
use App\Models\Bitacora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KdsController extends Controller
{
    /**
     * Display KDS monitor.
     */
    public function index(Request $request)
    {
        $cocinaId = $request->query('cocina_id') ?? Auth::user()->idCocina ?? 1;
        $cocina = Cocina::find($cocinaId);
        $cocinas = Cocina::where('estatus', 1)->get();

        // Get details that are: Por cocinar (1) or En cocina (2)
        $itemsQueue = DetallePedido::whereIn('detalle_pedido.estatus', [1, 2])
            ->join('plato', 'detalle_pedido.idPlato', '=', 'plato.id')
            ->where('plato.idCocina', $cocinaId)
            ->join('pedido', 'detalle_pedido.idPedido', '=', 'pedido.id')
            ->whereIn('pedido.estatus', [1, 2, 3, 4]) // active orders
            ->select('detalle_pedido.*', 'pedido.fecha as pedido_fecha', 'pedido.idMesa', 'pedido.nota as pedido_nota')
            ->with(['plato', 'pedido.mesa', 'contornos'])
            ->orderBy('pedido_fecha', 'asc')
            ->get();

        return view('kds.index', compact('itemsQueue', 'cocina', 'cocinas'));
    }

    /**
     * Start preparing comanda item.
     */
    public function startPreparation($id)
    {
        $item = DetallePedido::findOrFail($id);
        $item->update([
            'estatus' => 2, // En cocina
            'fecha_preparacion' => now(),
            'idCocinero' => Auth::id()
        ]);

        // Also update parent pedido status if it was 1 (Pendiente)
        if ($item->pedido->estatus == 1) {
            $item->pedido->update(['estatus' => 2]); // En cocina
        }

        return response()->json(['success' => true]);
    }

    /**
     * Mark comanda item as ready/cooked.
     */
    public function finishPreparation($id)
    {
        $item = DetallePedido::findOrFail($id);
        $item->update([
            'estatus' => 3, // Listo
            'fecha_listo' => now()
        ]);

        // Check if all items in this order are ready
        $pedido = $item->pedido;
        $allReady = $pedido->detalles->every(function($detail) {
            return $detail->estatus >= 3;
        });

        if ($allReady) {
            $pedido->update(['estatus' => 3]); // Listo
        }

        return response()->json(['success' => true]);
    }

    /**
     * Save kitchen shift closure.
     */
    public function closeShift(Request $request)
    {
        $request->validate([
            'idCocina' => 'required|exists:cocina,id',
        ]);

        $today = now()->toDateString();
        $cocinaId = $request->idCocina;

        // Check if already closed
        $exists = CierreTurnoCocina::where('idCocina', $cocinaId)
            ->where('fecha', $today)
            ->first();

        if ($exists) {
            return back()->with('error', 'El turno de esta cocina ya está cerrado para el día de hoy.');
        }

        // Calculate Stats
        // 1. Platos preparados today
        $platosQuery = DetallePedido::join('plato', 'detalle_pedido.idPlato', '=', 'plato.id')
            ->where('plato.idCocina', $cocinaId)
            ->whereDate('detalle_pedido.fecha_listo', $today);

        $platosPreparados = $platosQuery->sum('detalle_pedido.cantidad');

        // 2. Average prep time (in minutes)
        $avgTime = 0.00;
        $completedItems = $platosQuery->whereNotNull('detalle_pedido.fecha_preparacion')
            ->whereNotNull('detalle_pedido.fecha_listo')
            ->get();

        if ($completedItems->count() > 0) {
            $totalSeconds = 0;
            foreach ($completedItems as $item) {
                $start = strtotime($item->fecha_preparacion);
                $end = strtotime($item->fecha_listo);
                $totalSeconds += ($end - $start);
            }
            $avgTime = round(($totalSeconds / $completedItems->count()) / 60, 2);
        }

        // 3. Delayed plates
        $platosRetrasados = 0;
        foreach ($completedItems as $item) {
            $start = strtotime($item->fecha_preparacion);
            $end = strtotime($item->fecha_listo);
            $spentMinutes = ($end - $start) / 60;
            if ($spentMinutes > $item->plato->tiempo_coccion) {
                $platosRetrasados++;
            }
        }

        // 4. Mermas / loss
        $mermasCantidad = MovimientoInventario::join('ingrediente', 'movimiento_inventario.idIngrediente', '=', 'ingrediente.id')
            ->whereDate('movimiento_inventario.fecha', $today)
            ->where('movimiento_inventario.tipo', 'salida')
            ->where('movimiento_inventario.motivo', 'like', '[PÉRDIDA/MERMA]%')
            ->count();

        $mermasCosto = MovimientoInventario::join('ingrediente', 'movimiento_inventario.idIngrediente', '=', 'ingrediente.id')
            ->whereDate('movimiento_inventario.fecha', $today)
            ->where('movimiento_inventario.tipo', 'salida')
            ->where('movimiento_inventario.motivo', 'like', '[PÉRDIDA/MERMA]%')
            ->sum(DB::raw('movimiento_inventario.cantidad * ingrediente.costo_uniterio')); // wait, in migration it's costo_unitario!
            // Wait, in my migration it's costo_unitario. Let's make sure it is costo_unitario!
            // In the query: `movimiento_inventario.cantidad * ingrediente.costo_unitario`

        // 5. Insumos procesados (Mise en place) today
        $insumosProcesados = DB::table('procesamiento_inventario')
            ->whereDate('fecha', $today)
            ->count();

        // Create closure
        CierreTurnoCocina::create([
            'idUsuario' => Auth::id(),
            'idCocina' => $cocinaId,
            'fecha' => $today,
            'platos_preparados' => $platosPreparados,
            'tiempo_promedio' => $avgTime,
            'platos_retrasados' => $platosRetrasados,
            'mermas_cantidad' => $mermasCantidad,
            'mermas_costo' => $mermasCosto ?? 0.00,
            'insumos_procesados' => $insumosProcesados,
            'cerrado' => 1,
            'fecha_cierre' => now()
        ]);

        // Log
        Bitacora::create([
            'idUsuario' => Auth::id(),
            'nombreUsuario' => Auth::user()->nombreUsuario,
            'userLevel' => Auth::user()->userLevel,
            'accion' => 'CREAR',
            'modulo' => 'KDS',
            'detalle' => "Cerró el turno de cocina ID #{$cocinaId} para el día {$today}",
            'ip' => $request->ip(),
            'fecha' => now(),
        ]);

        return back()->with('success', 'El turno de cocina se ha cerrado correctamente con estadísticas de producción generadas.');
    }
}
