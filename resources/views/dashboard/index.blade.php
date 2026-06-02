@extends('layouts.app')

@section('title', 'Dashboard')

@section('header_title', 'DASHBOARD')
@section('header_subtitle', 'Resumen general de operaciones de Villa Evento')

@section('content')
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 24px; margin-bottom: 30px;">
    <!-- Sales KPI -->
    <div class="glass-card" style="margin-bottom: 0; display: flex; align-items: center; justify-content: space-between;">
        <div>
            <p style="color: var(--text-muted); font-size: 13px; font-weight: 500; text-transform: uppercase;">Ventas de Hoy</p>
            <h3 style="font-family: 'Cinzel', serif; font-size: 28px; color: var(--accent-gold); margin-top: 8px;">${{ number_format($salesToday, 2) }}</h3>
        </div>
        <div style="width: 48px; height: 48px; background-color: rgba(212, 175, 55, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--accent-gold); font-size: 20px;">
            <i class="fa-solid fa-dollar-sign"></i>
        </div>
    </div>

    <!-- Active Orders KPI -->
    <div class="glass-card" style="margin-bottom: 0; display: flex; align-items: center; justify-content: space-between;">
        <div>
            <p style="color: var(--text-muted); font-size: 13px; font-weight: 500; text-transform: uppercase;">Mesas Ocupadas / Activas</p>
            <h3 style="font-family: 'Cinzel', serif; font-size: 28px; color: var(--accent-gold); margin-top: 8px;">{{ $activeOrders }}</h3>
        </div>
        <div style="width: 48px; height: 48px; background-color: rgba(212, 175, 55, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--accent-gold); font-size: 20px;">
            <i class="fa-solid fa-utensils"></i>
        </div>
    </div>

    <!-- Prepared Plates KPI -->
    <div class="glass-card" style="margin-bottom: 0; display: flex; align-items: center; justify-content: space-between;">
        <div>
            <p style="color: var(--text-muted); font-size: 13px; font-weight: 500; text-transform: uppercase;">Platos Listos Hoy</p>
            <h3 style="font-family: 'Cinzel', serif; font-size: 28px; color: var(--accent-gold); margin-top: 8px;">{{ $preparedPlates }}</h3>
        </div>
        <div style="width: 48px; height: 48px; background-color: rgba(212, 175, 55, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--accent-gold); font-size: 20px;">
            <i class="fa-solid fa-fire-burner"></i>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
    <!-- Left Column: Sales Chart & Recent Orders -->
    <div>
        <div class="glass-card">
            <h3 class="card-title"><i class="fa-solid fa-chart-bar"></i> Distribución de Ventas por Método</h3>
            <div id="paymentChart" style="min-height: 250px;"></div>
        </div>

        <div class="glass-card">
            <h3 class="card-title"><i class="fa-solid fa-clock-rotate-left"></i> Comandas Recientes</h3>
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border-color); color: var(--text-muted);">
                        <th style="padding: 12px 8px;">Mesa</th>
                        <th style="padding: 12px 8px;">Mesero</th>
                        <th style="padding: 12px 8px;">Monto Total</th>
                        <th style="padding: 12px 8px;">Estatus</th>
                        <th style="padding: 12px 8px;">Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $pedido)
                        <tr style="border-bottom: 1px solid rgba(46, 46, 56, 0.5);">
                            <td style="padding: 12px 8px; font-weight: 600; color: var(--accent-gold);">{{ $pedido->mesa->numero }}</td>
                            <td style="padding: 12px 8px;">{{ $pedido->mesero->nombre }}</td>
                            <td style="padding: 12px 8px; font-weight: 600;">${{ number_format($pedido->total, 2) }}</td>
                            <td style="padding: 12px 8px;">
                                @if($pedido->estatus == 1)
                                    <span style="color: var(--warning); background-color: rgba(245, 158, 11, 0.1); padding: 4px 8px; border-radius: 4px; font-size: 11px;">Pendiente</span>
                                @elseif($pedido->estatus == 2)
                                    <span style="color: #60a5fa; background-color: rgba(96, 165, 250, 0.1); padding: 4px 8px; border-radius: 4px; font-size: 11px;">En Cocina</span>
                                @elseif($pedido->estatus == 3)
                                    <span style="color: var(--success); background-color: rgba(16, 185, 129, 0.1); padding: 4px 8px; border-radius: 4px; font-size: 11px;">Listo</span>
                                @elseif($pedido->estatus == 5)
                                    <span style="color: #c084fc; background-color: rgba(192, 132, 252, 0.1); padding: 4px 8px; border-radius: 4px; font-size: 11px;">Pagado</span>
                                @else
                                    <span style="color: var(--danger); background-color: rgba(239, 68, 68, 0.1); padding: 4px 8px; border-radius: 4px; font-size: 11px;">Cancelado</span>
                                @endif
                            </td>
                            <td style="padding: 12px 8px; color: var(--text-muted);">{{ $pedido->fecha->format('H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 20px 8px; text-align: center; color: var(--text-muted);">No hay comandas registradas hoy.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right Column: Stock Warning -->
    <div>
        <div class="glass-card" style="border: 1px solid rgba(239, 68, 68, 0.3);">
            <h3 class="card-title" style="color: var(--danger);"><i class="fa-solid fa-circle-exclamation"></i> Stock Crítico</h3>
            <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 20px;">Los siguientes insumos están por debajo de su límite mínimo establecido:</p>
            
            <div style="display: flex; flex-direction: column; gap: 12px;">
                @forelse($criticalStock as $ingrediente)
                    <div style="background-color: rgba(239, 68, 68, 0.05); border: 1px solid rgba(239, 68, 68, 0.2); padding: 12px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h4 style="font-size: 14px; font-weight: 600;">{{ $ingrediente->nombre }}</h4>
                            <p style="font-size: 11px; color: var(--text-muted);">Medida: {{ $ingrediente->unidad_medida }} | Mínimo: {{ number_format($ingrediente->stock_minimo, 1) }}</p>
                        </div>
                        <div style="text-align: right;">
                            <span style="color: var(--danger); font-weight: 700; font-size: 16px;">{{ number_format($ingrediente->stock_actual, 1) }}</span>
                        </div>
                    </div>
                @empty
                    <div style="text-align: center; color: var(--success); padding: 20px 0; font-size: 14px;">
                        <i class="fa-solid fa-circle-check" style="font-size: 24px; margin-bottom: 10px; display: block;"></i>
                        ¡Todo en orden! No hay alertas críticas.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const methodsData = {!! json_encode($paymentMethods) !!};
        
        const labels = methodsData.map(m => m.metodo_pago.toUpperCase().replace('_', ' '));
        const series = methodsData.map(m => parseFloat(m.total));

        const options = {
            chart: {
                type: 'donut',
                height: 280,
                foreColor: '#9ca3af'
            },
            series: series.length > 0 ? series : [0],
            labels: labels.length > 0 ? labels : ['SIN VENTAS'],
            colors: ['#d4af37', '#10b981', '#60a5fa', '#c084fc', '#f59e0b'],
            theme: {
                mode: 'dark'
            },
            legend: {
                position: 'bottom'
            },
            stroke: {
                show: false
            },
            dataLabels: {
                enabled: true,
                formatter: function (val, opts) {
                    return opts.w.globals.series[opts.seriesIndex].toFixed(2) + " $"
                }
            }
        };

        const chart = new ApexCharts(document.querySelector("#paymentChart"), options);
        chart.render();
    });
</script>
@endsection
