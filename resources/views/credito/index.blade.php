@extends('layouts.app')

@section('title', 'Cuentas por Cobrar')

@section('header_title')
    <i class="fa-solid fa-file-invoice-dollar"></i> CUENTAS POR COBRAR (CRÉDITOS)
@endsection
@section('header_subtitle', 'Gestione saldos pendientes de clientes y controle abonos')

@section('styles')
<style>
    .kpis-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 24px;
        margin-bottom: 30px;
    }

    .kpi-mini {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        padding: 20px;
        border-radius: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .credito-table-panel {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .badge-pending {
        background-color: rgba(245, 158, 11, 0.1);
        color: var(--warning);
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
    }

    .badge-paid {
        background-color: rgba(16, 185, 129, 0.1);
        color: var(--success);
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
    }

    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0,0,0,0.6);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }

    .modal-content {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        width: 100%;
        max-width: 450px;
        padding: 30px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.5);
    }
</style>
@endsection

@section('content')
<!-- Credit KPIs -->
<div class="kpis-grid">
    <div class="kpi-mini">
        <div>
            <span style="font-size:12px; color:var(--text-muted); font-weight:600; text-transform:uppercase;">Total por Cobrar</span>
            <h3 style="font-family:'Cinzel', serif; font-size:26px; color:var(--accent-gold); margin-top:6px;">${{ number_format($totalCreditos, 2) }}</h3>
        </div>
        <div style="font-size:24px; color:var(--accent-gold);"><i class="fa-solid fa-hand-holding-dollar"></i></div>
    </div>

    <div class="kpi-mini">
        <div>
            <span style="font-size:12px; color:var(--text-muted); font-weight:600; text-transform:uppercase;">Clientes Pendientes</span>
            <h3 style="font-family:'Cinzel', serif; font-size:26px; color:var(--warning); margin-top:6px;">{{ $totalPendientes }}</h3>
        </div>
        <div style="font-size:24px; color:var(--warning);"><i class="fa-solid fa-hourglass-half"></i></div>
    </div>

    <div class="kpi-mini">
        <div>
            <span style="font-size:12px; color:var(--text-muted); font-weight:600; text-transform:uppercase;">Créditos Solventados</span>
            <h3 style="font-family:'Cinzel', serif; font-size:26px; color:var(--success); margin-top:6px;">{{ $totalPagados }}</h3>
        </div>
        <div style="font-size:24px; color:var(--success);"><i class="fa-solid fa-circle-check"></i></div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
    <!-- Left Column: Credits list -->
    <div class="credito-table-panel">
        <h3 class="card-title"><i class="fa-solid fa-users"></i> Balance de Deudores</h3>
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border-color); color:var(--text-muted);">
                    <th style="padding: 12px 8px;">Factura</th>
                    <th style="padding: 12px 8px;">Cliente</th>
                    <th style="padding: 12px 8px;">Deuda Inicial</th>
                    <th style="padding: 12px 8px;">Deuda Pendiente</th>
                    <th style="padding: 12px 8px;">Estatus</th>
                    <th style="padding: 12px 8px; text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($creditos as $c)
                    @php
                        $pendiente = $c->monto_total - $c->monto_pagado;
                    @endphp
                    <tr style="border-bottom: 1px solid rgba(46, 46, 56, 0.4);">
                        <td style="padding: 12px 8px;">#{{ $c->factura->id }}</td>
                        <td style="padding: 12px 8px;">
                            <div style="font-weight:600;">{{ $c->factura->nombre_cliente ?? 'Cliente Innominado' }}</div>
                            <div style="font-size:11px; color:var(--text-muted);">Doc: {{ $c->factura->documento_cliente ?? 'N/A' }}</div>
                        </td>
                        <td style="padding: 12px 8px;">${{ number_format($c->monto_total, 2) }}</td>
                        <td style="padding: 12px 8px; font-weight:700; color: {{ $pendiente > 0 ? 'var(--warning)' : 'var(--success)' }}">${{ number_format($pendiente, 2) }}</td>
                        <td style="padding: 12px 8px;">
                            @if($c->estatus == 1)
                                <span class="badge-pending">Pendiente</span>
                            @else
                                <span class="badge-paid">Pagado</span>
                            @endif
                        </td>
                        <td style="padding: 12px 8px; text-align: center;">
                            @if($c->estatus == 1)
                                <button class="btn-gold" style="padding: 6px 12px; font-size:11px;" onclick="openAbonoModal({{ $c->id }}, '{{ addslashes($c->factura->nombre_cliente) }}', {{ $pendiente }})">
                                    <i class="fa-solid fa-plus"></i> Abonar
                                </button>
                            @else
                                <span style="color:var(--text-muted); font-size:12px;">Solvente</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:20px; text-align:center; color:var(--text-muted);">No hay facturas registradas a crédito.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Right Column: Recent Payments -->
    <div class="glass-card">
        <h3 class="card-title"><i class="fa-solid fa-history"></i> Historial de Abonos</h3>
        <div style="display:flex; flex-direction:column; gap:12px; max-height: 400px; overflow-y:auto;">
            @forelse($pagosRecientes as $pago)
                <div style="background-color: var(--bg-primary); border: 1px solid var(--border-color); padding: 12px; border-radius: 8px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 6px;">
                        <span style="font-weight:600; font-size:13px; color:var(--accent-gold);">Factura #{{ $pago->cuenta->factura->id }}</span>
                        <span style="font-weight:700; font-size:14px; color:var(--success);">+${{ number_format($pago->monto, 2) }}</span>
                    </div>
                    <div style="font-size:11px; color:var(--text-muted);">
                        <span>Vía: {{ strtoupper($pago->metodo_pago) }}</span> | <span>Ref: {{ $pago->referencia ?? 'N/A' }}</span>
                    </div>
                    @if($pago->nota)
                        <p style="font-size:11px; color:var(--text-muted); font-style:italic; margin-top:4px; border-top:1px solid rgba(46,46,56,0.3); padding-top:4px;">{{ $pago->nota }}</p>
                    @endif
                    <div style="font-size:10px; color:var(--text-muted); text-align:right; margin-top:4px;">{{ $pago->fecha->format('d/m/Y H:i') }}</div>
                </div>
            @empty
                <p style="text-align:center; color:var(--text-muted); font-size:12px; padding:20px 0;">No se han registrado abonos recientes.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Abono Modal -->
<div class="modal" id="abonoModal" onclick="checkBackdropClick(event)">
    <div class="modal-content">
        <h3 class="card-title"><i class="fa-solid fa-cash-register"></i> Registrar Abono</h3>
        
        <form id="abonoForm" action="" method="POST">
            @csrf
            
            <div style="background-color: var(--bg-primary); padding:12px; border-radius:8px; border:1px solid var(--border-color); margin-bottom:20px;">
                <div style="font-size:12px; color:var(--text-muted);">Deudor:</div>
                <div id="abonoClienteLabel" style="font-weight:700; font-size:14px; color:var(--accent-gold); margin-bottom:6px;">Cliente</div>
                <div style="font-size:12px; color:var(--text-muted);">Saldo Pendiente:</div>
                <div id="abonoSaldoLabel" style="font-weight:700; font-size:16px;">$0.00</div>
            </div>

            <div class="form-group">
                <label class="form-label" for="abonoMonto">Monto a Cancelar ($)</label>
                <input type="number" name="monto" id="abonoMonto" class="form-control" step="0.01" min="0.01" placeholder="0.00" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="abonoMetodo">Método de Pago</label>
                <select name="metodo_pago" id="abonoMetodo" class="form-control">
                    <option value="efectivo">Efectivo ($)</option>
                    <option value="pago_movil">Pago Móvil</option>
                    <option value="tarjeta">Tarjeta (Punto de Venta)</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="abonoRef">Referencia / Observación (opcional)</label>
                <input type="text" name="referencia" id="abonoRef" class="form-control" placeholder="Número de confirmación...">
            </div>

            <div class="form-group">
                <label class="form-label" for="abonoNota">Nota Interna (opcional)</label>
                <input type="text" name="nota" id="abonoNota" class="form-control" placeholder="Abono a capital...">
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 25px;">
                <button type="button" class="btn-logout" style="border: 1px solid var(--text-muted); color: var(--text-muted); width: auto; padding: 10px 20px;" onclick="closeAbonoModal()">
                    Cancelar
                </button>
                <button type="submit" class="btn-gold" style="width: auto; padding: 10px 20px;">
                    Aplicar Abono
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Backdrop dismiss guard
    function checkBackdropClick(event) {
        event.stopPropagation();
    }

    // Modal controls
    function openAbonoModal(cuentaId, clienteNombre, saldo) {
        document.getElementById('abonoForm').action = `/credito/${cuentaId}/abonar`;
        document.getElementById('abonoClienteLabel').innerText = clienteNombre;
        document.getElementById('abonoSaldoLabel').innerText = `$${saldo.toFixed(2)}`;
        
        const input = document.getElementById('abonoMonto');
        input.max = saldo;
        input.value = saldo.toFixed(2);

        document.getElementById('abonoModal').style.display = 'flex';
    }

    function closeAbonoModal() {
        document.getElementById('abonoModal').style.display = 'none';
    }
</script>
@endsection
