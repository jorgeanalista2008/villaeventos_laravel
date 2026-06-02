@extends('layouts.app')

@section('title', 'Cocina KDS')

@section('header_title')
    <i class="fa-solid fa-kitchen-set"></i> MONITOR KDS - {{ $cocina->nombre }}
@endsection
@section('header_subtitle', 'Cola de preparación comanda y control de despachos en tiempo real')

@section('header_actions')
<!-- Shift Closure Button -->
<button class="btn-gold" style="background-color: var(--danger); color: white;" onclick="openClosureModal()">
    <i class="fa-solid fa-hourglass-end"></i> Cerrar Turno Cocina
</button>
@endsection

@section('styles')
<style>
    .station-bar {
        display: flex;
        gap: 12px;
        margin-bottom: 24px;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 12px;
    }

    .kds-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 24px;
        align-items: start;
    }

    .kds-ticket {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }

    .ticket-header {
        padding: 14px 20px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: var(--bg-card);
    }

    .ticket-mesa {
        font-family: 'Cinzel', serif;
        font-size: 18px;
        font-weight: 700;
        color: var(--accent-gold);
    }

    .ticket-timer {
        font-size: 13px;
        font-weight: 700;
        padding: 4px 8px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .timer-fresh {
        background-color: rgba(16, 185, 129, 0.1);
        color: var(--success);
    }

    .timer-warning {
        background-color: rgba(245, 158, 11, 0.1);
        color: var(--warning);
    }

    .timer-danger {
        background-color: rgba(239, 68, 68, 0.15);
        color: var(--danger);
        animation: pulse-danger 1.5s infinite;
    }

    @keyframes pulse-danger {
        0% { opacity: 1; }
        50% { opacity: 0.6; }
        100% { opacity: 1; }
    }

    .ticket-body {
        padding: 20px;
        max-height: 350px;
        overflow-y: auto;
    }

    .ticket-item {
        padding-bottom: 12px;
        margin-bottom: 12px;
        border-bottom: 1px solid rgba(46, 46, 56, 0.5);
    }

    .ticket-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .item-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 6px;
    }

    .item-title {
        font-size: 15px;
        font-weight: 600;
    }

    .item-qty {
        font-weight: 700;
        color: var(--accent-gold);
        font-size: 16px;
        margin-right: 6px;
    }

    .item-note {
        font-size: 12px;
        color: var(--text-muted);
        font-style: italic;
        margin-top: 4px;
        background-color: var(--bg-primary);
        padding: 4px 8px;
        border-radius: 4px;
    }

    .item-contornos {
        font-size: 12px;
        color: var(--accent-gold);
        margin-top: 2px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .item-actions {
        display: flex;
        gap: 10px;
        margin-top: 10px;
    }

    .btn-action {
        flex-grow: 1;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        border: none;
        transition: all 0.2s ease;
    }

    .btn-prepare {
        background-color: rgba(96, 165, 250, 0.15);
        color: #60a5fa;
        border: 1px solid rgba(96, 165, 250, 0.3);
    }

    .btn-prepare:hover {
        background-color: #60a5fa;
        color: #000;
    }

    .btn-ready {
        background-color: rgba(16, 185, 129, 0.15);
        color: var(--success);
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .btn-ready:hover {
        background-color: var(--success);
        color: #000;
    }

    .ticket-footer {
        padding: 12px 20px;
        background-color: var(--bg-card);
        border-top: 1px solid var(--border-color);
        font-size: 12px;
        color: var(--text-muted);
        display: flex;
        justify-content: space-between;
    }

    /* Modal styling */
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
        max-width: 480px;
        padding: 30px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.5);
    }
</style>
@endsection

@section('content')
<!-- Kitchen Stations Tabs -->
<div class="station-bar">
    @foreach($cocinas as $c)
        <a href="?cocina_id={{ $c->id }}" class="tab-btn {{ $c->id == $cocina->id ? 'active' : '' }}" style="text-decoration: none; text-align: center;">
            {{ $c->nombre }}
        </a>
    @endforeach
</div>

<!-- KDS Active Queue Grid -->
<div class="kds-grid">
    @php
        // Group items by pedido_id
        $tickets = $itemsQueue->groupBy('idPedido');
    @endphp

    @forelse($tickets as $pedidoId => $items)
        @php
            $firstItem = $items->first();
            $createdTime = strtotime($firstItem->pedido_fecha);
        @endphp
        <div class="kds-ticket" id="ticket_{{ $pedidoId }}">
            <div class="ticket-header">
                <div class="ticket-mesa">{{ $firstItem->pedido->mesa->numero }}</div>
                <!-- Interactive Count-up Timer -->
                <div class="ticket-timer timer-fresh" data-start="{{ $createdTime }}">
                    <i class="fa-regular fa-clock"></i> <span class="timer-display">00:00</span>
                </div>
            </div>

            <div class="ticket-body">
                @if($firstItem->pedido_nota)
                    <div style="font-size: 11px; background-color: rgba(212,175,55,0.05); border: 1px solid rgba(212,175,55,0.15); padding: 8px; border-radius: 6px; margin-bottom: 15px; color: var(--accent-gold);">
                        <strong>Pedido Nota:</strong> {{ $firstItem->pedido_nota }}
                    </div>
                @endif

                @foreach($items as $item)
                    <div class="ticket-item" id="item_{{ $item->id }}">
                        <div class="item-header">
                            <div>
                                <span class="item-qty">{{ $item->cantidad }}x</span>
                                <span class="item-title">{{ $item->plato->nombre }}</span>
                            </div>
                            <div>
                                @if($item->estatus == 1)
                                    <span style="font-size: 10px; color: var(--warning); font-weight: bold; text-transform: uppercase;">Por Cocinar</span>
                                @else
                                    <span style="font-size: 10px; color: #60a5fa; font-weight: bold; text-transform: uppercase;">Preparando</span>
                                @endif
                            </div>
                        </div>

                        @if($item->nota)
                            <div class="item-note">Observaciones: {{ $item->nota }}</div>
                        @endif

                        @if($item->contornos->count() > 0)
                            <div class="item-contornos">
                                <i class="fa-solid fa-circle-chevron-right" style="font-size: 10px;"></i>
                                <span>Contorno: {{ $item->contornos->pluck('nombre')->join(', ') }}</span>
                            </div>
                        @endif

                        <div class="item-actions">
                            @if($item->estatus == 1)
                                <button class="btn-action btn-prepare" onclick="prepareItem({{ $item->id }})">
                                    <i class="fa-solid fa-fire"></i> Cocinar
                                </button>
                            @else
                                <button class="btn-action btn-ready" onclick="readyItem({{ $item->id }})">
                                    <i class="fa-solid fa-circle-check"></i> Terminado
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="ticket-footer">
                <span>Orden: #{{ $pedidoId }}</span>
                <span>Hora: {{ date('H:i', $createdTime) }}</span>
            </div>
        </div>
    @empty
        <div style="grid-column: 1/-1; text-align: center; color: var(--text-muted); padding: 50px;" class="glass-card">
            <i class="fa-solid fa-circle-check" style="font-size: 48px; color: var(--success); margin-bottom: 16px;"></i>
            <h3>Cola vacía</h3>
            <p style="margin-top: 8px;">No hay comandas pendientes de preparación en la estación de {{ $cocina->nombre }}.</p>
        </div>
    @endforelse
</div>

<!-- Shift Closure Modal -->
<div class="modal" id="closureModal" onclick="checkBackdropClick(event)">
    <div class="modal-content">
        <h3 class="card-title" style="color: var(--danger);"><i class="fa-solid fa-hourglass-end"></i> Arqueo de Cierre Cocina</h3>
        
        <form action="{{ route('kds.cierre') }}" method="POST">
            @csrf
            <input type="hidden" name="idCocina" value="{{ $cocina->id }}">
            
            <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 20px;">
                ¿Desea cerrar el turno diario para <strong>{{ $cocina->nombre }}</strong>? Esta acción consolidará los platos cocinados y el tiempo promedio de servicio de hoy.
            </p>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 25px;">
                <button type="button" class="btn-logout" style="border: 1px solid var(--text-muted); color: var(--text-muted); width: auto; padding: 10px 20px;" onclick="closeClosureModal()">
                    Cancelar
                </button>
                <button type="submit" class="btn-gold" style="background-color: var(--danger); color: white; width: auto; padding: 10px 20px;">
                    Cerrar Turno de Hoy
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Start timers loop
        updateTimers();
        setInterval(updateTimers, 1000);
    });

    // Count-up active comanda timers
    function updateTimers() {
        document.querySelectorAll('.ticket-timer').forEach(timer => {
            const startTimestamp = parseInt(timer.getAttribute('data-start'));
            const now = Math.floor(Date.now() / 1000);
            const diffSeconds = now - startTimestamp;

            // Formats to mm:ss
            const minutes = Math.floor(diffSeconds / 60);
            const seconds = diffSeconds % 60;
            const formatted = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;

            timer.querySelector('.timer-display').innerText = formatted;

            // Adjust styles according to cooking delay metrics (fresh, warning, danger)
            // Fresh < 10 mins, Warning 10-15 mins, Danger > 15 mins
            timer.className = 'ticket-timer';
            if (minutes >= 15) {
                timer.classList.add('timer-danger');
            } else if (minutes >= 10) {
                timer.classList.add('timer-warning');
            } else {
                timer.classList.add('timer-fresh');
            }
        });
    }

    // Backdrop dismissal check
    function checkBackdropClick(event) {
        // Ignored
        event.stopPropagation();
    }

    // Modal show/hide
    function openClosureModal() {
        document.getElementById('closureModal').style.display = 'flex';
    }

    function closeClosureModal() {
        document.getElementById('closureModal').style.display = 'none';
    }

    // KDS actions calls
    function prepareItem(itemId) {
        fetch(`/kds/pedido-item/${itemId}/preparar`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            }
        })
        .catch(err => console.error("Error starting cooking:", err));
    }

    function readyItem(itemId) {
        fetch(`/kds/pedido-item/${itemId}/listo`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            }
        })
        .catch(err => console.error("Error completing cooking:", err));
    }
</script>
@endsection
