@extends('layouts.app')

@section('title', 'Reporte de Ventas')

@section('header_title')
    <i class="fa-solid fa-chart-line"></i> REPORTES DE VENTAS
@endsection
@section('header_subtitle', 'Analice facturación, cierres de caja y balances de operaciones')

@section('styles')
<style>
    .report-filter-bar {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
    }

    .report-filter-bar form {
        display: flex;
        gap: 16px;
        align-items: flex-end;
    }

    .kpis-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 24px;
        margin-bottom: 30px;
    }

    .kpi-box {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        padding: 24px;
        border-radius: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .report-tabs {
        display: flex;
        gap: 12px;
        margin-bottom: 24px;
    }
</style>
@endsection

@section('content')
<!-- Reports Sub-Menu Tabs -->
<div class="report-tabs">
    <a href="{{ route('reportes.index') }}" class="tab-btn active" style="text-decoration: none;">Ventas y Caja</a>
    <a href="{{ route('reportes.mermas') }}" class="tab-btn" style="text-decoration: none;">Mermas e Insumos</a>
</div>

<!-- Filters Bar -->
<div class="report-filter-bar">
    <form action="{{ route('reportes.index') }}" method="GET">
        <div style="flex-grow: 1;">
            <label class="form-label" for="startDate">Desde</label>
            <input type="date" name="start_date" id="startDate" class="form-control" value="{{ $startDate }}">
        </div>
        <div style="flex-grow: 1;">
            <label class="form-label" for="endDate">Hasta</label>
            <input type="date" name="end_date" id="endDate" class="form-control" value="{{ $endDate }}">
        </div>
        <div>
            <button type="submit" class="btn-gold" style="padding: 12px 30px;">
                <i class="fa-solid fa-filter"></i> Filtrar
            </button>
        </div>
    </form>
</div>

<!-- Sales Metrics KPI -->
<div class="kpis-grid">
    <div class="kpi-box">
        <div>
            <span style="font-size:12px; color:var(--text-muted); font-weight:600; text-transform:uppercase;">Facturado en Rango</span>
            <h3 style="font-family:'Cinzel', serif; font-size:28px; color:var(--accent-gold); margin-top:6px;">${{ number_format($salesSum, 2) }}</h3>
        </div>
        <div style="font-size:26px; color:var(--accent-gold);"><i class="fa-solid fa-cash-register"></i></div>
    </div>

    <div class="kpi-box">
        <div>
            <span style="font-size:12px; color:var(--text-muted); font-weight:600; text-transform:uppercase;">Arqueos Cerrados</span>
            <h3 style="font-family:'Cinzel', serif; font-size:28px; color:var(--success); margin-top:6px;">{{ $cierreCajas->count() }}</h3>
        </div>
        <div style="font-size:26px; color:var(--success);"><i class="fa-solid fa-calculator"></i></div>
    </div>

    <div class="kpi-box">
        <div>
            <span style="font-size:12px; color:var(--text-muted); font-weight:600; text-transform:uppercase;">Tickets Consolidados</span>
            <h3 style="font-family:'Cinzel', serif; font-size:28px; color:#60a5fa; margin-top:6px;">{{ $transCount }}</h3>
        </div>
        <div style="font-size:26px; color:#60a5fa;"><i class="fa-solid fa-file-signature"></i></div>
    </div>
</div>

<div class="glass-card">
    <h3 class="card-title"><i class="fa-solid fa-chart-line"></i> Evolución de Facturación Diaria ($)</h3>
    <div id="salesChart" style="min-height: 250px;"></div>
</div>

<div class="glass-card">
    <h3 class="card-title"><i class="fa-solid fa-clock-rotate-left"></i> Historial de Arqueos de Caja</h3>
    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
        <thead>
            <tr style="border-bottom: 1px solid var(--border-color); color:var(--text-muted);">
                <th style="padding: 12px 8px;">Fecha Caja</th>
                <th style="padding: 12px 8px;">Cajero Encargado</th>
                <th style="padding: 12px 8px; text-align: center;">Facturas</th>
                <th style="padding: 12px 8px;">Efectivo</th>
                <th style="padding: 12px 8px;">Tarjeta</th>
                <th style="padding: 12px 8px;">Transf / Pago Movil</th>
                <th style="padding: 12px 8px; text-align: right;">Total General ($)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cierreCajas as $cierre)
                <tr style="border-bottom: 1px solid rgba(46, 46, 56, 0.4);">
                    <td style="padding: 12px 8px; font-weight:700; color:var(--accent-gold);">{{ date('d/m/Y', strtotime($cierre->fecha)) }}</td>
                    <td style="padding: 12px 8px;">{{ $cierre->usuario->nombre }}</td>
                    <td style="padding: 12px 8px; text-align: center; font-weight: 600;">{{ $cierre->total_facturas }}</td>
                    <td style="padding: 12px 8px; color: var(--text-muted);">${{ number_format($cierre->total_efectivo, 2) }}</td>
                    <td style="padding: 12px 8px; color: var(--text-muted);">${{ number_format($cierre->total_tarjeta, 2) }}</td>
                    <td style="padding: 12px 8px; color: var(--text-muted);">${{ number_format($cierre->total_transferencia, 2) }}</td>
                    <td style="padding: 12px 8px; text-align: right; font-weight:700; font-size: 14px;">${{ number_format($cierre->total_general, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="padding: 20px 8px; text-align: center; color:var(--text-muted);">No se encontraron arqueos en este rango de fechas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const historyData = {!! json_encode($salesHistory) !!};

        const dates = historyData.map(h => {
            const dateStr = h.fecha;
            // Format dates
            const parts = dateStr.split('-');
            return `${parts[2]}/${parts[1]}`;
        });
        const totals = historyData.map(h => parseFloat(h.total_general));

        const options = {
            chart: {
                type: 'line',
                height: 280,
                foreColor: '#9ca3af',
                toolbar: { show: false }
            },
            series: [{
                name: 'Facturación ($)',
                data: totals.length > 0 ? totals : [0]
            }],
            xaxis: {
                categories: dates.length > 0 ? dates : ['N/A'],
            },
            colors: ['#d4af37'],
            stroke: {
                curve: 'smooth',
                width: 3
            },
            markers: {
                size: 4,
                colors: ['#000'],
                strokeColors: '#d4af37',
                strokeWidth: 2
            },
            theme: {
                mode: 'dark'
            },
            grid: {
                borderColor: '#2e2e38'
            }
        };

        const chart = new ApexCharts(document.querySelector("#salesChart"), options);
        chart.render();
    });
</script>
@endsection
