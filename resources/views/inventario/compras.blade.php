@extends('layouts.app')

@section('title', 'Historial de Compras')

@section('header_title')
    <i class="fa-solid fa-receipt"></i> HISTORIAL DE COMPRAS
@endsection
@section('header_subtitle', 'Registro histórico de abastecimiento y reposición de stock')

@section('header_actions')
<a href="{{ route('inventario.index') }}" class="btn-logout" style="border: 1px solid var(--text-muted); color: var(--text-muted); text-decoration: none; display: flex; align-items: center; justify-content: center; padding: 10px 20px;">
    <i class="fa-solid fa-arrow-left"></i> Volver al Almacén
</a>
@endsection

@section('content')
<div class="glass-card">
    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
        <thead>
            <tr style="border-bottom: 1px solid var(--border-color); color:var(--text-muted);">
                <th style="padding: 12px 8px;">ID Compra</th>
                <th style="padding: 12px 8px;">Proveedor</th>
                <th style="padding: 12px 8px;">Fecha de Ingreso</th>
                <th style="padding: 12px 8px;">Registrado Por</th>
                <th style="padding: 12px 8px;">Nota / Factura</th>
                <th style="padding: 12px 8px; text-align: right;">Total Adquisición</th>
            </tr>
        </thead>
        <tbody>
            @forelse($compras as $compra)
                <tr style="border-bottom: 1px solid rgba(46, 46, 56, 0.4);">
                    <td style="padding: 12px 8px; font-weight:700; color:var(--accent-gold);">#{{ $compra->id }}</td>
                    <td style="padding: 12px 8px; font-weight:600;">{{ $compra->proveedor->nombre }}</td>
                    <td style="padding: 12px 8px;">{{ $compra->fecha->format('d/m/Y H:i') }}</td>
                    <td style="padding: 12px 8px;">{{ $compra->usuario->nombre }}</td>
                    <td style="padding: 12px 8px; font-style:italic; color:var(--text-muted);">{{ $compra->nota ?? 'Sin observación' }}</td>
                    <td style="padding: 12px 8px; text-align: right; font-weight:700; font-size:14px;">${{ number_format($compra->total, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding:20px; text-align:center; color:var(--text-muted);">No se han registrado compras.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
