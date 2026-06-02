<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Factura;
use App\Models\CuentaPorCobrar;
use App\Models\CierreCaja;
use App\Models\TasaDia;
use App\Models\Bitacora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CajaController extends Controller
{
    /**
     * Display list of active orders waiting for billing.
     */
    public function index()
    {
        $pedidos = Pedido::whereIn('estatus', [1, 2, 3, 4])
            ->with(['mesa', 'mesero'])
            ->get();
        
        $tasaHoy = TasaDia::where('estatus', 1)->orderBy('fecha', 'desc')->first();
        $tasa = $tasaHoy ? $tasaHoy->tasa : 1.00;

        return view('caja.index', compact('pedidos', 'tasa'));
    }

    /**
     * Show comanda details for invoicing.
     */
    public function viewPedido($id)
    {
        $pedido = Pedido::with(['detalles.plato', 'detalles.contornos', 'mesa'])->findOrFail($id);
        $tasaHoy = TasaDia::where('estatus', 1)->orderBy('fecha', 'desc')->first();
        $tasa = $tasaHoy ? $tasaHoy->tasa : 1.00;

        return response()->json([
            'pedido' => $pedido,
            'tasa' => $tasa
        ]);
    }

    /**
     * Invoice and finalize an order.
     */
    public function invoicePedido(Request $request, $id)
    {
        $request->validate([
            'nombre_cliente' => 'nullable|string|max:150',
            'documento_cliente' => 'nullable|string|max:50',
            'direccion_cliente' => 'nullable|string|max:255',
            'telefono_cliente' => 'nullable|string|max:50',
            'email_cliente' => 'nullable|email|max:150',
            'metodo_pago' => 'required|in:efectivo,tarjeta,pago_movil,mixto,credito',
            'descuento' => 'required|numeric|min:0',
            'tasa' => 'required|numeric|min:1',
        ]);

        return DB::transaction(function() use ($request, $id) {
            $pedido = Pedido::with('mesa')->findOrFail($id);

            if ($pedido->estatus == 5) {
                return response()->json(['success' => false, 'message' => 'Este pedido ya está facturado.']);
            }

            $subtotal = $pedido->total;
            $descuento = floatval($request->descuento);
            $total = max(0.00, $subtotal - $descuento);

            // 1. Create Factura
            $factura = Factura::create([
                'idPedido' => $pedido->id,
                'idCajero' => Auth::id(),
                'subtotal' => $subtotal,
                'impuesto' => 0.00,
                'total' => $total,
                'descuento' => $descuento,
                'metodo_pago' => $request->metodo_pago,
                'fecha' => now(),
                'nombre_cliente' => $request->nombre_cliente,
                'documento_cliente' => $request->documento_cliente,
                'direccion_cliente' => $request->direccion_cliente,
                'telefono_cliente' => $request->telefono_cliente,
                'tasa' => $request->tasa,
                'email_cliente' => $request->email_cliente,
            ]);

            // 2. Handle payment method 'credito'
            if ($request->metodo_pago === 'credito') {
                CuentaPorCobrar::create([
                    'idFactura' => $factura->id,
                    'monto_total' => $total,
                    'monto_pagado' => 0.00,
                    'estatus' => 1, // Pendiente
                    'fecha_creacion' => now(),
                ]);
            }

            // 3. Mark Pedido as Pagado and Mesa as Libre
            $pedido->update(['estatus' => 5]);
            $pedido->mesa->update(['estado' => 1]); // Libre

            // Log
            Bitacora::create([
                'idUsuario' => Auth::id(),
                'nombreUsuario' => Auth::user()->nombreUsuario,
                'userLevel' => Auth::user()->userLevel,
                'accion' => 'CREAR',
                'modulo' => 'Facturas',
                'detalle' => "Facturó pedido #{$pedido->id} con factura ID #{$factura->id} total: \${$total} método: '{$request->metodo_pago}'",
                'ip' => $request->ip(),
                'fecha' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pedido facturado correctamente',
                'factura_id' => $factura->id
            ]);
        });
    }

    /**
     * Submit daily cash closure.
     */
    public function closeCash(Request $request)
    {
        $today = now()->toDateString();

        // Check if already closed
        $exists = CierreCaja::where('fecha', $today)->first();
        if ($exists) {
            return back()->with('error', 'La caja para el día de hoy ya está cerrada.');
        }

        // Calculate totals from facturas today
        $facturasToday = Factura::whereDate('fecha', $today)->get();

        $totalEfectivo = $facturasToday->where('metodo_pago', 'efectivo')->sum('total');
        $totalTarjeta = $facturasToday->where('metodo_pago', 'tarjeta')->sum('total');
        $totalTransferencia = $facturasToday->where('metodo_pago', 'pago_movil')->sum('total');
        $totalMixto = $facturasToday->where('metodo_pago', 'mixto')->sum('total');
        $totalGeneral = $facturasToday->sum('total');
        $totalFacturas = $facturasToday->count();

        // Create closure
        CierreCaja::create([
            'idUsuario' => Auth::id(),
            'fecha' => $today,
            'total_efectivo' => $totalEfectivo,
            'total_tarjeta' => $totalTarjeta,
            'total_transferencia' => $totalTransferencia,
            'total_mixto' => $totalMixto,
            'total_general' => $totalGeneral,
            'total_facturas' => $totalFacturas,
            'cerrado' => 1,
            'fecha_cierre' => now()
        ]);

        // Log
        Bitacora::create([
            'idUsuario' => Auth::id(),
            'nombreUsuario' => Auth::user()->nombreUsuario,
            'userLevel' => Auth::user()->userLevel,
            'accion' => 'CREAR',
            'modulo' => 'Caja',
            'detalle' => "Realizó el arqueo y cierre general de caja para el día {$today} total recaudado: \${$totalGeneral}",
            'ip' => $request->ip(),
            'fecha' => now(),
        ]);

        return back()->with('success', 'El cierre de caja diario se guardó correctamente con balance general compilado.');
    }
}
