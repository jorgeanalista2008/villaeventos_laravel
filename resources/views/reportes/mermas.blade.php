@extends('layouts.app')

@section('title', 'Reporte de Mermas')

@section('header_title')
    <i class="fa-solid fa-dumpster"></i> REPORTE DE MERMAS
@endsection
@section('header_subtitle', 'Audite pérdidas, desperdicios alimenticios y desvíos de stock')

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

    .kpi-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
        margin-bottom: 30px;
    }

    .kpi-red {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-left: 4px solid var(--danger);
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
<!-- Reports tabs -->
<div class="report-tabs">
    <a href="{{ route('reportes.index') }}" class="tab-btn" style="text-decoration: none;">Ventas y Caja</a>
    <a href="{{ route('reportes.mermas') }}" class="tab-btn active" style="text-decoration: none;">Mermas e Insumos</a>
</div>

<!-- Filters -->
<div class="report-filter-bar">
    <form action="{{ route('reportes.mermas') }}" method="GET">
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

<!-- Total Loss KPI -->
<div class="kpi-container">
    <div class="kpi-red">
        <div>
            <span style="font-size:12px; color:var(--text-muted); font-weight:600; text-transform:uppercase;">Costo Total en Mermas</span>
            <h3 style="font-family:'Cinzel', serif; font-size:28px; color:var(--danger); margin-top:6px;">${{ number_format($totalLoss, 2) }}</h3>
        </div>
        <div style="font-size:32px; color:var(--danger);"><i class="fa-solid fa-circle-minus"></i></div>
    </div>
</div>

<div class="glass-card">
    <h3 class="card-title" style="color: var(--danger);"><i class="fa-solid fa-trash-can"></i> Insumos Desechados</h3>
    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
        <thead>
            <tr style="border-bottom: 1px solid var(--border-color); color:var(--text-muted);">
                <th style="padding: 12px 8px;">Fecha / Hora</th>
                <th style="padding: 12px 8px;">Insumo</th>
                <th style="padding: 12px 8px;">Cantidad Perdida</th>
                <th style="padding: 12px 8px;">Costo Unitario ($)</th>
                <th style="padding: 12px 8px;">Motivo / Procedencia</th>
                <th style="padding: 12px 8px; text-align: right;">Costo Pérdida ($)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mermas as $merma)
                @php
                    $costoUnit = floatval($merma->ingrediente->costo_unitario);
                    $qty = floatval($merma->cantidad);
                    $subtotal = $qty * $costoUnit;
                @endphp
                <tr style="border-bottom: 1px solid rgba(46, 46, 56, 0.4);">
                    <td style="padding: 12px 8px;">{{ $merma->fecha->format('d/m/Y H:i') }}</td>
                    <td style="padding: 12px 8px; font-weight:600;">{{ $merma->ingrediente->nombre }}</td>
                    <td style="padding: 12px 8px;">{{ number_format($qty, 3) }} {{ $merma->ingrediente->unidad_medida }}</td>
                    <td style="padding: 12px 8px;">${{ number_format($costoUnit, 2) }}</td>
                    <td style="padding: 12px 8px; color: var(--text-muted);">{{ str_replace('[PÉRDIDA/MERMA] ', '', $merma->motivo) }}</td>
                    <td style="padding: 12px 8px; text-align: right; font-weight:700; color: var(--danger); font-size: 14px;">${{ number_format($subtotal, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding:20px; text-align:center; color:var(--text-muted);">No se encontraron mermas registradas en este rango de fechas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
