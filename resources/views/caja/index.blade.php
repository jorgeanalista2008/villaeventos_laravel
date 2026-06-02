@extends('layouts.app')

@section('title', 'Caja - Facturación')

@section('header_title')
    <i class="fa-solid fa-vault"></i> CAJA Y FACTURACIÓN
@endsection
@section('header_subtitle', 'Procese pagos de comandas y consolide ventas diarias')

@section('header_actions')
<!-- Cash Closure Button -->
<button class="btn-gold" style="background-color: var(--danger); color: white;" onclick="openClosureModal()">
    <i class="fa-solid fa-calculator"></i> Arqueo & Cierre de Caja
</button>
@endsection

@section('styles')
<style>
    .caja-layout {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 24px;
    }

    .orders-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .order-card-billing {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 20px;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.2s ease;
    }

    .order-card-billing:hover, .order-card-billing.active {
        border-color: var(--accent-gold);
        background-color: var(--bg-card);
        transform: translateX(4px);
    }

    .billing-panel {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 24px;
        min-height: 450px;
        display: flex;
        flex-direction: column;
    }

    .summary-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .summary-table th {
        color: var(--text-muted);
        text-align: left;
        padding: 8px;
        border-bottom: 1px solid var(--border-color);
    }

    .summary-table td {
        padding: 8px;
        border-bottom: 1px solid rgba(46, 46, 56, 0.4);
    }

    /* Form columns */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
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
        max-width: 480px;
        padding: 30px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.5);
    }
</style>
@endsection

@section('content')
<div class="caja-layout">
    <!-- Active Orders List -->
    <div>
        <h3 class="card-title"><i class="fa-solid fa-list"></i> Comandas por Cobrar</h3>
        <div class="orders-list">
            @forelse($pedidos as $pedido)
                <div class="order-card-billing" id="card_{{ $pedido->id }}" onclick="loadBillingDetails({{ $pedido->id }}, this)">
                    <div>
                        <h4 style="font-family: 'Cinzel', serif; color: var(--accent-gold); font-size: 16px;">{{ $pedido->mesa->numero }}</h4>
                        <p style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">Mesero: {{ $pedido->mesero->nombre }} | Orden: #{{ $pedido->id }}</p>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-weight: 700; font-size: 16px;">${{ number_format($pedido->total, 2) }}</div>
                        <span style="font-size: 10px; color: var(--success); font-weight: bold;">
                            @if($pedido->estatus == 3) Listo para Servir @else En Preparación @endif
                        </span>
                    </div>
                </div>
            @empty
                <div class="glass-card" style="text-align: center; color: var(--text-muted); padding: 40px;">
                    No hay mesas activas esperando facturación.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Billing detail Form -->
    <div>
        <h3 class="card-title"><i class="fa-solid fa-file-invoice"></i> Detalle de Cobro</h3>
        <div class="billing-panel" id="billingPanel">
            <div id="noSelectionText" style="margin: auto; text-align: center; color: var(--text-muted); padding: 40px 0;">
                <i class="fa-solid fa-receipt" style="font-size: 48px; color: var(--border-color); margin-bottom: 16px; display: block;"></i>
                Seleccione una comanda de la izquierda para comenzar la facturación.
            </div>

            <!-- Detail elements populated dynamically -->
            <div id="billingDetails" style="display: none;">
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border-color); padding-bottom: 12px; margin-bottom: 15px;">
                    <h4 id="billingMesaLabel" style="font-family: 'Cinzel', serif; font-size: 18px; color: var(--accent-gold);">Mesa</h4>
                    <span id="billingOrderIdLabel" style="font-size: 13px; color: var(--text-muted);">Pedido: #</span>
                </div>

                <!-- Products table -->
                <table class="summary-table">
                    <thead>
                        <tr>
                            <th>Plato/Item</th>
                            <th style="text-align: center;">Cant</th>
                            <th style="text-align: right;">Total</th>
                        </tr>
                    </thead>
                    <tbody id="billingItemsContainer">
                        <!-- Platos rows -->
                    </tbody>
                </table>

                <!-- Customer registration form -->
                <div style="margin-top: 20px;">
                    <h5 style="font-size: 13px; text-transform: uppercase; color: var(--accent-gold); margin-bottom: 12px; letter-spacing: 1px;">Datos del Cliente</h5>
                    
                    <div class="form-grid">
                        <div class="form-group" style="margin-bottom: 12px;">
                            <label class="form-label" for="docCliente">Cédula / RIF</label>
                            <input type="text" id="docCliente" class="form-control" style="padding: 10px; font-size: 13px;" placeholder="V-12345678">
                        </div>
                        <div class="form-group" style="margin-bottom: 12px;">
                            <label class="form-label" for="nombreCliente">Nombre Completo</label>
                            <input type="text" id="nombreCliente" class="form-control" style="padding: 10px; font-size: 13px;" placeholder="Carlos Mendoza">
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group" style="margin-bottom: 12px;">
                            <label class="form-label" for="telCliente">Teléfono</label>
                            <input type="text" id="telCliente" class="form-control" style="padding: 10px; font-size: 13px;" placeholder="04125556677">
                        </div>
                        <div class="form-group" style="margin-bottom: 12px;">
                            <label class="form-label" for="emailCliente">Email (opcional)</label>
                            <input type="email" id="emailCliente" class="form-control" style="padding: 10px; font-size: 13px;" placeholder="carlos@correo.com">
                        </div>
                    </div>
                </div>

                <!-- Payment attributes -->
                <div style="margin-top: 20px; border-top: 1px solid var(--border-color); padding-top: 15px;">
                    <h5 style="font-size: 13px; text-transform: uppercase; color: var(--accent-gold); margin-bottom: 12px; letter-spacing: 1px;">Atributos del Pago</h5>
                    
                    <div class="form-grid">
                        <div class="form-group" style="margin-bottom: 12px;">
                            <label class="form-label" for="metodoPago">Método de Pago</label>
                            <select id="metodoPago" class="form-control" style="padding: 10px; font-size: 13px;">
                                <option value="efectivo">Efectivo ($)</option>
                                <option value="tarjeta">Tarjeta (Punto de Venta)</option>
                                <option value="pago_movil">Pago Móvil / Transf</option>
                                <option value="mixto">Pago Mixto</option>
                                <option value="credito">Crédito (Cuenta por Cobrar)</option>
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom: 12px;">
                            <label class="form-label" for="tasaDia">Tasa Referencial BCV ($ ➔ BS)</label>
                            <input type="number" id="tasaDia" class="form-control" style="padding: 10px; font-size: 13px;" step="0.01" value="{{ $tasa }}">
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group" style="margin-bottom: 12px;">
                            <label class="form-label" for="descuentoMonto">Monto Descuento ($)</label>
                            <input type="number" id="descuentoMonto" class="form-control" style="padding: 10px; font-size: 13px;" step="0.01" value="0.00" onkeyup="recalculateInvoicedTotal()">
                        </div>
                        <div class="form-group" style="margin-bottom: 12px;">
                            <label class="form-label">Total en Bolívares (BS)</label>
                            <div id="totalBsDisplay" style="font-size: 16px; font-weight: 700; color: var(--text-muted); padding: 10px 0;">0.00 BS</div>
                        </div>
                    </div>
                </div>

                <!-- Final Calculations -->
                <div style="background-color: var(--bg-card); padding: 15px; border-radius: 8px; margin-top: 15px; border: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <span style="font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Total a Cancelar</span>
                        <h3 id="finalInvoicedTotal" style="font-size: 26px; font-weight: 700; color: var(--accent-gold); margin-top: 4px;">$0.00</h3>
                    </div>
                    <button class="btn-gold" onclick="submitInvoicing()">
                        <i class="fa-solid fa-print"></i> Facturar & Registrar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cash Closure Modal -->
<div class="modal" id="closureModal" onclick="checkBackdropClick(event)">
    <div class="modal-content">
        <h3 class="card-title" style="color: var(--danger);"><i class="fa-solid fa-calculator"></i> Arqueo y Cierre General</h3>
        
        <form action="{{ route('caja.cierre') }}" method="POST">
            @csrf
            <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 20px;">
                ¿Desea cerrar el arqueo de caja de hoy? Esto calculará la suma de todos los tickets cobrados en efectivo, tarjeta, y pago móvil y bloqueará las transacciones del día.
            </p>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 25px;">
                <button type="button" class="btn-logout" style="border: 1px solid var(--text-muted); color: var(--text-muted); width: auto; padding: 10px 20px;" onclick="closeClosureModal()">
                    Cancelar
                </button>
                <button type="submit" class="btn-gold" style="background-color: var(--danger); color: white; width: auto; padding: 10px 20px;">
                    Confirmar Cierre Diario
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let activePedidoId = null;
    let baseOrderTotal = 0.00;

    // Backdrop dismissal check (Rule 1)
    function checkBackdropClick(event) {
        event.stopPropagation();
    }

    // Modal controls
    function openClosureModal() {
        document.getElementById('closureModal').style.display = 'flex';
    }

    function closeClosureModal() {
        document.getElementById('closureModal').style.display = 'none';
    }

    // Load comanda details
    function loadBillingDetails(pedidoId, cardElement) {
        document.querySelectorAll('.order-card-billing').forEach(c => c.classList.remove('active'));
        cardElement.classList.add('active');

        fetch(`/caja/pedido/${pedidoId}`)
            .then(res => res.json())
            .then(data => {
                const pedido = data.pedido;
                activePedidoId = pedido.id;
                baseOrderTotal = parseFloat(pedido.total);

                document.getElementById('noSelectionText').style.display = 'none';
                document.getElementById('billingDetails').style.display = 'block';

                document.getElementById('billingMesaLabel').innerText = pedido.mesa.numero;
                document.getElementById('billingOrderIdLabel').innerText = `Pedido: #${pedido.id}`;

                // Render items list
                const itemsContainer = document.getElementById('billingItemsContainer');
                itemsContainer.innerHTML = '';

                pedido.detalles.forEach(d => {
                    let contNames = '';
                    if (d.contornos && d.contornos.length > 0) {
                        contNames = `<div style="font-size: 11px; color: var(--accent-gold); margin-top: 2px;">+ Guarnición: ${d.contornos.map(c => c.nombre).join(', ')}</div>`;
                    }

                    itemsContainer.innerHTML += `
                        <tr>
                            <td>
                                <div style="font-weight:600;">${d.plato.nombre}</div>
                                ${d.nota ? `<div style="font-size: 11px; color: var(--text-muted); margin-top: 2px;">Obs: ${d.nota}</div>` : ''}
                                ${contNames}
                            </td>
                            <td style="text-align: center;">${d.cantidad}</td>
                            <td style="text-align: right; font-weight:600;">$${(parseFloat(d.precio_unitario) * d.cantidad).toFixed(2)}</td>
                        </tr>
                    `;
                });

                // Clear customer inputs
                document.getElementById('docCliente').value = '';
                document.getElementById('nombreCliente').value = '';
                document.getElementById('telCliente').value = '';
                document.getElementById('emailCliente').value = '';
                document.getElementById('descuentoMonto').value = '0.00';

                recalculateInvoicedTotal();
            })
            .catch(err => console.error("Error loading order details:", err));
    }

    // Recalculates final total and bolivares displays
    function recalculateInvoicedTotal() {
        const discount = parseFloat(document.getElementById('descuentoMonto').value) || 0.00;
        const finalTotal = Math.max(0.00, baseOrderTotal - discount);
        const tasa = parseFloat(document.getElementById('tasaDia').value) || 1.00;
        const totalBs = finalTotal * tasa;

        document.getElementById('finalInvoicedTotal').innerText = `$${finalTotal.toFixed(2)}`;
        document.getElementById('totalBsDisplay').innerText = `${totalBs.toLocaleString('es-VE', {minimumFractionDigits: 2, maximumFractionDigits: 2})} BS`;
    }

    // Submit invoicing call
    function submitInvoicing() {
        if (!activePedidoId) return;

        const payload = {
            nombre_cliente: document.getElementById('nombreCliente').value.trim(),
            documento_cliente: document.getElementById('docCliente').value.trim(),
            direccion_cliente: document.getElementById('direccionCliente') ? document.getElementById('direccionCliente').value.trim() : '',
            telefono_cliente: document.getElementById('telCliente').value.trim(),
            email_cliente: document.getElementById('emailCliente').value.trim(),
            metodo_pago: document.getElementById('metodoPago').value,
            descuento: parseFloat(document.getElementById('descuentoMonto').value) || 0.00,
            tasa: parseFloat(document.getElementById('tasaDia').value) || 1.00,
            _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        };

        fetch(`/caja/pedido/${activePedidoId}/facturar`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert("Factura emitida y comanda consolidada correctamente.");
                window.location.reload();
            } else {
                alert("Error al facturar comanda: " + data.message);
            }
        })
        .catch(err => {
            console.error("Error in invoicing request:", err);
            alert("Error de red al intentar facturar.");
        });
    }
</script>
@endsection
