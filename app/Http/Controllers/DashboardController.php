<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Factura;
use App\Models\Ingrediente;
use App\Models\DetallePedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $today = now()->toDateString();

        // 1. Total Sales Today
        $salesToday = Factura::whereDate('fecha', $today)->sum('total');

        // 2. Active Orders in Salon
        $activeOrders = Pedido::whereIn('estatus', [1, 2, 3, 4])->count();

        // 3. Prepared Plates Today
        $preparedPlates = DetallePedido::whereDate('fecha_listo', $today)
            ->where('estatus', 3)
            ->sum('cantidad');

        // 4. Critical Stock Alert
        $criticalStock = Ingrediente::where('estatus', 1)
            ->whereColumn('stock_actual', '<=', 'stock_minimo')
            ->get();

        // 5. Payment Methods Chart Data
        $paymentMethods = Factura::whereDate('fecha', $today)
            ->select('metodo_pago', DB::raw('SUM(total) as total'))
            ->groupBy('metodo_pago')
            ->get();

        // 6. Recent Orders
        $recentOrders = Pedido::with(['mesa', 'mesero'])
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'salesToday',
            'activeOrders',
            'preparedPlates',
            'criticalStock',
            'paymentMethods',
            'recentOrders'
        ));
    }
}
