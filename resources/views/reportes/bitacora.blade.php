@extends('layouts.app')

@section('title', 'Bitácora de Auditoría')

@section('header_title')
    <i class="fa-solid fa-history"></i> BITÁCORA DE SISTEMA
@endsection
@section('header_subtitle', 'Registro de auditoría interna de transacciones y operaciones administrativas')

@section('styles')
<style>
    .search-filter-bar {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
    }

    .log-badge-crear {
        background-color: rgba(16, 185, 129, 0.1);
        color: var(--success);
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: bold;
    }

    .log-badge-editar {
        background-color: rgba(245, 158, 11, 0.1);
        color: var(--warning);
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: bold;
    }

    .log-badge-eliminar {
        background-color: rgba(239, 68, 68, 0.1);
        color: var(--danger);
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: bold;
    }

    /* Laravel standard pagination overrides styling */
    .pagination-wrapper {
        margin-top: 25px;
        display: flex;
        justify-content: center;
    }
</style>
@endsection

@section('content')
<!-- Search bar -->
<div class="search-filter-bar">
    <form action="{{ route('reportes.bitacora') }}" method="GET" style="display:flex; gap:16px;">
        <div style="flex-grow:1; position:relative;">
            <i class="fa-solid fa-magnifying-glass" style="position:absolute; left:16px; top:50%; transform:translateY(-50%); color:var(--accent-gold);"></i>
            <input type="text" name="search" class="form-control" style="padding-left:44px;" placeholder="Buscar en la bitácora por usuario, módulo o detalle..." value="{{ $search }}">
        </div>
        <button type="submit" class="btn-gold" style="padding: 12px 30px;">
            Buscar
        </button>
    </form>
</div>

<div class="glass-card">
    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
        <thead>
            <tr style="border-bottom: 1px solid var(--border-color); color:var(--text-muted);">
                <th style="padding: 12px 8px;">Fecha / Hora</th>
                <th style="padding: 12px 8px;">Usuario</th>
                <th style="padding: 12px 8px;">Acción</th>
                <th style="padding: 12px 8px;">Módulo</th>
                <th style="padding: 12px 8px;">IP Operador</th>
                <th style="padding: 12px 8px;">Detalle de Operación</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr style="border-bottom: 1px solid rgba(46, 46, 56, 0.4);">
                    <td style="padding: 12px 8px;">{{ $log->fecha->format('d/m/Y H:i:s') }}</td>
                    <td style="padding: 12px 8px; font-weight:600;">{{ $log->nombreUsuario }}</td>
                    <td style="padding: 12px 8px;">
                        @if($log->accion == 'CREAR')
                            <span class="log-badge-crear">CREAR</span>
                        @elseif($log->accion == 'EDITAR')
                            <span class="log-badge-editar">EDITAR</span>
                        @else
                            <span class="log-badge-eliminar">{{ $log->accion }}</span>
                        @endif
                    </td>
                    <td style="padding: 12px 8px; font-weight:600; color:var(--accent-gold);">{{ $log->modulo }}</td>
                    <td style="padding: 12px 8px; color:var(--text-muted);">{{ $log->ip }}</td>
                    <td style="padding: 12px 8px;">{{ $log->detalle }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding:20px; text-align:center; color:var(--text-muted);">No se encontraron logs de auditoría.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination-wrapper">
        {{ $logs->appends(request()->query())->links() }}
    </div>
</div>
@endsection
