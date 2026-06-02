<?php

namespace App\Http\Controllers;

use App\Models\MovimientoInventario;
use App\Models\CierreCaja;
use App\Models\CierreTurnoCocina;
use App\Models\Bitacora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display sales reports and charts view.
     */
    public function index(Request $request)
    {
        $startDate = $request->query('start_date') ?? now()->subDays(30)->toDateString();
        $endDate = $request->query('end_date') ?? now()->toDateString();

        $cierreCajas = CierreCaja::whereBetween('fecha', [$startDate, $endDate])
            ->orderBy('fecha', 'desc')
            ->get();

        $salesSum = $cierreCajas->sum('total_general');
        $transCount = $cierreCajas->sum('total_facturas');

        // Sales history for line chart
        $salesHistory = CierreCaja::whereBetween('fecha', [$startDate, $endDate])
            ->orderBy('fecha', 'asc')
            ->select('fecha', 'total_general')
            ->get();

        return view('reportes.index', compact('cierreCajas', 'salesSum', 'transCount', 'salesHistory', 'startDate', 'endDate'));
    }

    /**
     * Display mermas / waste report.
     */
    public function mermas(Request $request)
    {
        $startDate = $request->query('start_date') ?? now()->subDays(30)->toDateString();
        $endDate = $request->query('end_date') ?? now()->toDateString();

        $mermas = MovimientoInventario::whereBetween(DB::raw('DATE(fecha)'), [$startDate, $endDate])
            ->where('tipo', 'salida')
            ->where('motivo', 'like', '[PÉRDIDA/MERMA]%')
            ->with('ingrediente')
            ->orderBy('fecha', 'desc')
            ->get();

        // Calculate total loss cost
        $totalLoss = 0.00;
        foreach ($mermas as $merma) {
            $totalLoss += floatval($merma->cantidad) * floatval($merma->ingrediente->costo_unitario);
        }

        return view('reportes.mermas', compact('mermas', 'totalLoss', 'startDate', 'endDate'));
    }

    /**
     * Display bitacora audit logs.
     */
    public function bitacora(Request $request)
    {
        $search = $request->query('search');
        $logs = Bitacora::with('usuario')
            ->when($search, function($query) use ($search) {
                $query->where('nombreUsuario', 'like', "%{$search}%")
                      ->orWhere('modulo', 'like', "%{$search}%")
                      ->orWhere('accion', 'like', "%{$search}%")
                      ->orWhere('detalle', 'like', "%{$search}%");
            })
            ->orderBy('fecha', 'desc')
            ->paginate(30);

        return view('reportes.bitacora', compact('logs', 'search'));
    }
}
