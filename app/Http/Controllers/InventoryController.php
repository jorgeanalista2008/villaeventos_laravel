<?php

namespace App\Http\Controllers;

use App\Models\Ingrediente;
use App\Models\Proveedor;
use App\Models\Compra;
use App\Models\DetalleCompra;
use App\Models\ProcesamientoInventario;
use App\Models\MovimientoInventario;
use App\Models\Plato;
use App\Models\Bitacora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    /**
     * Display current stock list and alerts.
     */
    public function index()
    {
        $ingredientes = Ingrediente::where('estatus', 1)->get();
        
        $bulkInsumos = $ingredientes->where('es_porcion', 0)->where('es_bebida', 0);
        $portionInsumos = $ingredientes->where('es_porcion', 1);
        $beverages = $ingredientes->where('es_bebida', 1);

        $proveedores = Proveedor::where('estatus', 1)->get();

        return view('inventario.index', compact('bulkInsumos', 'portionInsumos', 'beverages', 'proveedores'));
    }

    /**
     * Display purchasing list.
     */
    public function compras()
    {
        $compras = Compra::with(['proveedor', 'usuario'])->orderBy('id', 'desc')->get();
        return view('inventario.compras', compact('compras'));
    }

    /**
     * Store a supplier purchase and recalculate costs.
     */
    public function storeCompra(Request $request)
    {
        $request->validate([
            'idProveedor' => 'required|exists:proveedor,id',
            'nota' => 'nullable|string|max:200',
            'items' => 'required|array|min:1',
        ]);

        return DB::transaction(function() use ($request) {
            $total = 0.00;

            // Calculate total first
            foreach ($request->items as $item) {
                $total += floatval($item['cantidad']) * floatval($item['costo_unitario']);
            }

            // 1. Create Compra
            $compra = Compra::create([
                'idProveedor' => $request->idProveedor,
                'idUsuario' => Auth::id(),
                'total' => $total,
                'nota' => $request->nota,
                'fecha' => now(),
            ]);

            // 2. Create Details & adjust stock/cost
            foreach ($request->items as $item) {
                $ingId = $item['idIngrediente'];
                $qty = floatval($item['cantidad']);
                $newCost = floatval($item['costo_unitario']);
                $subtotal = $qty * $newCost;

                $ing = Ingrediente::findOrFail($ingId);

                // Recalculate average unit cost
                $oldStock = floatval($ing->stock_actual);
                $oldCost = floatval($ing->costo_unitario);
                $totalStock = $oldStock + $qty;

                $computedCost = $oldCost;
                if ($totalStock > 0) {
                    $computedCost = (($oldStock * $oldCost) + ($qty * $newCost)) / $totalStock;
                }

                // Update ingredient stock and cost
                $ing->stock_actual = $totalStock;
                $ing->costo_unitario = round($computedCost, 2);
                $ing->save();

                // Create detail line
                DetalleCompra::create([
                    'idCompra' => $compra->id,
                    'idIngrediente' => $ingId,
                    'cantidad' => $qty,
                    'costo_unitario' => $newCost,
                    'subtotal' => $subtotal,
                ]);

                // Create movement log
                MovimientoInventario::create([
                    'idIngrediente' => $ingId,
                    'tipo' => 'entrada',
                    'cantidad' => $qty,
                    'motivo' => "Compra registrada ID #{$compra->id}",
                    'idPedido' => null,
                    'fecha' => now(),
                ]);
            }

            // 3. Recalculate costs of all plates to match updated ingredient unit costs
            $this->recalculatePlatesCosts();

            // Log
            Bitacora::create([
                'idUsuario' => Auth::id(),
                'nombreUsuario' => Auth::user()->nombreUsuario,
                'userLevel' => Auth::user()->userLevel,
                'accion' => 'CREAR',
                'modulo' => 'Inventario',
                'detalle' => "Registró compra ID #{$compra->id} total: \${$total}",
                'ip' => $request->ip(),
                'fecha' => now(),
            ]);

            return redirect()->route('inventario.index')->with('success', 'Compra guardada e inventarios actualizados correctamente.');
        });
    }

    /**
     * Process fraccionamiento / Mise en place.
     */
    public function processMiseEnPlace(Request $request)
    {
        $request->validate([
            'idIngredienteOrigen' => 'required|exists:ingrediente,id',
            'cantidadOrigen' => 'required|numeric|min:0.001',
            'idIngredienteDestino' => 'required|exists:ingrediente,id',
            'cantidadDestino' => 'required|numeric|min:0.001',
        ]);

        return DB::transaction(function() use ($request) {
            $ingOrig = Ingrediente::findOrFail($request->idIngredienteOrigen);
            $ingDest = Ingrediente::findOrFail($request->idIngredienteDestino);

            $qtyOrig = floatval($request->cantidadOrigen);
            $qtyDest = floatval($request->cantidadDestino);

            if ($ingOrig->stock_actual < $qtyOrig) {
                return back()->with('error', "Stock insuficiente en ingrediente origen. Disponible: {$ingOrig->stock_actual}");
            }

            $costOrig = floatval($ingOrig->costo_unitario);
            // Dest cost calculated as total bulk cost / yielded portions quantity
            $costDest = round(($qtyOrig * $costOrig) / $qtyDest, 2);

            // Deduct origin bulk
            $ingOrig->decrement('stock_actual', $qtyOrig);
            MovimientoInventario::create([
                'idIngrediente' => $ingOrig->id,
                'tipo' => 'salida',
                'cantidad' => $qtyOrig,
                'motivo' => "Mise en place: Fraccionamiento a {$ingDest->nombre}",
                'idPedido' => null,
                'fecha' => now(),
            ]);

            // Add destination portion
            // We use average cost calculations for target portion stock too
            $oldStockDest = floatval($ingDest->stock_actual);
            $oldCostDest = floatval($ingDest->costo_unitario);
            $totalStockDest = $oldStockDest + $qtyDest;

            $computedCostDest = $oldCostDest;
            if ($totalStockDest > 0) {
                $computedCostDest = (($oldStockDest * $oldCostDest) + ($qtyDest * $costDest)) / $totalStockDest;
            }

            $ingDest->stock_actual = $totalStockDest;
            $ingDest->costo_unitario = round($computedCostDest, 2);
            $ingDest->save();

            MovimientoInventario::create([
                'idIngrediente' => $ingDest->id,
                'tipo' => 'entrada',
                'cantidad' => $qtyDest,
                'motivo' => "Mise en place: Fraccionado de {$ingOrig->nombre}",
                'idPedido' => null,
                'fecha' => now(),
            ]);

            // Register processing log
            ProcesamientoInventario::create([
                'idIngredienteOrigen' => $ingOrig->id,
                'cantidadOrigen' => $qtyOrig,
                'idIngredienteDestino' => $ingDest->id,
                'cantidadDestino' => $qtyDest,
                'costoUnitarioOrigen' => $costOrig,
                'costoUnitarioDestino' => $costDest,
                'idUsuario' => Auth::id(),
                'fecha' => now(),
            ]);

            // Recalculate plate costs (in case portion cost changed)
            $this->recalculatePlatesCosts();

            // Log
            Bitacora::create([
                'idUsuario' => Auth::id(),
                'nombreUsuario' => Auth::user()->nombreUsuario,
                'userLevel' => Auth::user()->userLevel,
                'accion' => 'CREAR',
                'modulo' => 'Inventario',
                'detalle' => "Procesó fraccionamiento de {$qtyOrig} {$ingOrig->unidad_medida} de {$ingOrig->nombre} en {$qtyDest} porciones de {$ingDest->nombre}",
                'ip' => $request->ip(),
                'fecha' => now(),
            ]);

            return back()->with('success', 'El fraccionamiento se procesó correctamente y los costos del menú fueron actualizados.');
        });
    }

    /**
     * Recalculates cost of all plates based on current recipe costs.
     */
    private function recalculatePlatesCosts()
    {
        $platos = Plato::with('recetas.ingrediente')->get();
        foreach ($platos as $plato) {
            $cost = 0.00;
            // Sum recipes costs
            foreach ($plato->recetas as $receta) {
                $cost += floatval($receta->cantidad) * floatval($receta->ingrediente->costo_unitario);
            }
            $plato->update(['costo' => $cost]);
        }
    }
}
