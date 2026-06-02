<?php

namespace App\Http\Controllers;

use App\Models\CuentaPorCobrar;
use App\Models\PagoCuentaCobrar;
use App\Models\Bitacora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CreditoController extends Controller
{
    /**
     * Display accounts receivable KPIs, debtors, and recent payments.
     */
    public function index()
    {
        $creditos = CuentaPorCobrar::with('factura.pedido.mesa')
            ->orderBy('estatus', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $totalCreditos = CuentaPorCobrar::sum(DB::raw('monto_total - monto_pagado'));
        $totalPendientes = CuentaPorCobrar::where('estatus', 1)->count();
        $totalPagados = CuentaPorCobrar::where('estatus', 2)->count();

        $pagosRecientes = PagoCuentaCobrar::with('cuenta.factura')
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();

        return view('credito.index', compact('creditos', 'totalCreditos', 'totalPendientes', 'totalPagados', 'pagosRecientes'));
    }

    /**
     * Register payment for a credit account.
     */
    public function addPayment(Request $request, $id)
    {
        $request->validate([
            'monto' => 'required|numeric|min:0.01',
            'metodo_pago' => 'required|string|max:50',
            'referencia' => 'nullable|string|max:100',
            'nota' => 'nullable|string',
        ]);

        return DB::transaction(function() use ($request, $id) {
            $cuenta = CuentaPorCobrar::findOrFail($id);

            if ($cuenta->estatus == 2) {
                return back()->with('error', 'Esta cuenta ya está totalmente pagada.');
            }

            $montoAbono = floatval($request->monto);
            $balancePendiente = $cuenta->monto_total - $cuenta->monto_pagado;

            if ($montoAbono > $balancePendiente) {
                return back()->with('error', "El monto abonado (\${$montoAbono}) supera el saldo pendiente (\${$balancePendiente}).");
            }

            // 1. Create payment log
            PagoCuentaCobrar::create([
                'idCuenta' => $cuenta->id,
                'monto' => $montoAbono,
                'metodo_pago' => $request->metodo_pago,
                'referencia' => $request->referencia,
                'fecha' => now(),
                'nota' => $request->nota,
            ]);

            // 2. Increment paid amount
            $cuenta->increment('monto_pagado', $montoAbono);

            // 3. Mark as paid if balance is zero
            if (round($cuenta->monto_pagado, 2) >= round($cuenta->monto_total, 2)) {
                $cuenta->update([
                    'estatus' => 2, // Pagado
                    'fecha_pago' => now(),
                ]);
            }

            // Log
            Bitacora::create([
                'idUsuario' => Auth::id(),
                'nombreUsuario' => Auth::user()->nombreUsuario,
                'userLevel' => Auth::user()->userLevel,
                'accion' => 'CREAR',
                'modulo' => 'Cuentas Por Cobrar',
                'detalle' => "Registró abono de \${$montoAbono} a cuenta de crédito ID #{$cuenta->id} método: '{$request->metodo_pago}'",
                'ip' => $request->ip(),
                'fecha' => now(),
            ]);

            return back()->with('success', 'El abono se ha registrado correctamente.');
        });
    }
}
