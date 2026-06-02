@extends('layouts.app')

@section('title', 'Inventario')

@section('header_title')
    <i class="fa-solid fa-boxes-stacked"></i> GESTIÓN DE INVENTARIOS
@endsection
@section('header_subtitle', 'Controle stocks de materia prima, porciones preparadas y bebidas directas')

@section('header_actions')
<div style="display:flex; gap:12px;">
    <!-- Purchase routing -->
    <a href="{{ route('inventario.compras') }}" class="btn-logout" style="border: 1px solid var(--accent-gold); color: var(--accent-gold); text-decoration: none; display: flex; align-items: center; justify-content: center; padding: 10px 20px;">
        <i class="fa-solid fa-file-invoice"></i> Ver Compras
    </a>
    
    <!-- Fractionation (Mise en Place) modal button -->
    <button class="btn-gold" style="background-color: var(--warning); color: black;" onclick="openProcesarModal()">
        <i class="fa-solid fa-arrows-split-up-and-left"></i> Procesar Insumo (Mise en Place)
    </button>

    <!-- Register purchase modal button -->
    <button class="btn-gold" onclick="openCompraModal()">
        <i class="fa-solid fa-plus"></i> Registrar Compra
    </button>
</div>
@endsection

@section('styles')
<style>
    .inv-tabs {
        display: flex;
        gap: 12px;
        margin-bottom: 24px;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 12px;
    }

    .inv-table-panel {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 24px;
    }

    .stock-badge-normal {
        color: var(--success);
        font-weight: 700;
    }

    .stock-badge-low {
        color: var(--danger);
        font-weight: 700;
        animation: blinker-danger 1.5s linear infinite;
    }

    @keyframes blinker-danger {
        50% { opacity: 0.3; }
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
        max-width: 600px;
        padding: 30px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.5);
    }
</style>
@endsection

@section('content')
<!-- Inventory categories tabs -->
<div class="inv-tabs">
    <button class="tab-btn active" onclick="showCategory('bulk', this)">Materia Prima (A Granel)</button>
    <button class="tab-btn" onclick="showCategory('portion', this)">Porciones (Mise en Place)</button>
    <button class="tab-btn" onclick="showCategory('beverage', this)">Bebidas Directas</button>
</div>

<!-- Stock tables panel -->
<div class="inv-table-panel">
    <!-- Category 1: Bulk Raw Insumos -->
    <div id="section_bulk" class="inv-section">
        <h3 class="card-title"><i class="fa-solid fa-wheat-awn"></i> Materia Prima a Granel</h3>
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border-color); color:var(--text-muted);">
                    <th style="padding: 12px 8px;">Nombre Insumo</th>
                    <th style="padding: 12px 8px;">Medida</th>
                    <th style="padding: 12px 8px;">Costo Unitario ($)</th>
                    <th style="padding: 12px 8px;">Stock Mínimo</th>
                    <th style="padding: 12px 8px;">Stock Actual</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bulkInsumos as $ing)
                    @php
                        $isCritical = $ing->stock_actual <= $ing->stock_minimo;
                    @endphp
                    <tr style="border-bottom: 1px solid rgba(46, 46, 56, 0.4);">
                        <td style="padding: 12px 8px; font-weight:600;">{{ $ing->nombre }}</td>
                        <td style="padding: 12px 8px;">{{ $ing->unidad_medida }}</td>
                        <td style="padding: 12px 8px;">${{ number_format($ing->costo_unitario, 2) }}</td>
                        <td style="padding: 12px 8px;">{{ number_format($ing->stock_minimo, 3) }}</td>
                        <td style="padding: 12px 8px;" class="{{ $isCritical ? 'stock-badge-low' : 'stock-badge-normal' }}">
                            {{ number_format($ing->stock_actual, 3) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:20px; text-align:center; color:var(--text-muted);">No hay materia prima registrada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Category 2: Portioned Insumos (Mise en Place) -->
    <div id="section_portion" class="inv-section" style="display: none;">
        <h3 class="card-title"><i class="fa-solid fa-arrows-split-up-and-left"></i> Porciones Individuales</h3>
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border-color); color:var(--text-muted);">
                    <th style="padding: 12px 8px;">Nombre Porción</th>
                    <th style="padding: 12px 8px;">Medida</th>
                    <th style="padding: 12px 8px;">Costo Unitario ($)</th>
                    <th style="padding: 12px 8px;">Stock Mínimo</th>
                    <th style="padding: 12px 8px;">Stock Actual</th>
                </tr>
            </thead>
            <tbody>
                @forelse($portionInsumos as $ing)
                    @php
                        $isCritical = $ing->stock_actual <= $ing->stock_minimo;
                    @endphp
                    <tr style="border-bottom: 1px solid rgba(46, 46, 56, 0.4);">
                        <td style="padding: 12px 8px; font-weight:600;">{{ $ing->nombre }}</td>
                        <td style="padding: 12px 8px;">{{ $ing->unidad_medida }}</td>
                        <td style="padding: 12px 8px;">${{ number_format($ing->costo_unitario, 2) }}</td>
                        <td style="padding: 12px 8px;">{{ number_format($ing->stock_minimo, 3) }}</td>
                        <td style="padding: 12px 8px;" class="{{ $isCritical ? 'stock-badge-low' : 'stock-badge-normal' }}">
                            {{ number_format($ing->stock_actual, 3) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:20px; text-align:center; color:var(--text-muted);">No hay porciones registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Category 3: Beverages / Drinks -->
    <div id="section_beverage" class="inv-section" style="display: none;">
        <h3 class="card-title"><i class="fa-solid fa-beer-mug-empty"></i> Bebidas y Licores</h3>
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border-color); color:var(--text-muted);">
                    <th style="padding: 12px 8px;">Nombre Bebida</th>
                    <th style="padding: 12px 8px;">Medida</th>
                    <th style="padding: 12px 8px;">Costo Unitario ($)</th>
                    <th style="padding: 12px 8px;">Stock Mínimo</th>
                    <th style="padding: 12px 8px;">Stock Actual</th>
                </tr>
            </thead>
            <tbody>
                @forelse($beverages as $ing)
                    @php
                        $isCritical = $ing->stock_actual <= $ing->stock_minimo;
                    @endphp
                    <tr style="border-bottom: 1px solid rgba(46, 46, 56, 0.4);">
                        <td style="padding: 12px 8px; font-weight:600;">{{ $ing->nombre }}</td>
                        <td style="padding: 12px 8px;">{{ $ing->unidad_medida }}</td>
                        <td style="padding: 12px 8px;">${{ number_format($ing->costo_unitario, 2) }}</td>
                        <td style="padding: 12px 8px;">{{ number_format($ing->stock_minimo, 3) }}</td>
                        <td style="padding: 12px 8px;" class="{{ $isCritical ? 'stock-badge-low' : 'stock-badge-normal' }}">
                            {{ number_format($ing->stock_actual, 3) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:20px; text-align:center; color:var(--text-muted);">No hay bebidas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Purchase Modal -->
<div class="modal" id="compraModal" onclick="checkBackdropClick(event)">
    <div class="modal-content" style="max-width: 650px;">
        <h3 class="card-title"><i class="fa-solid fa-cart-plus"></i> Registrar Compra de Factura</h3>
        
        <form action="{{ route('inventario.compras.store') }}" method="POST">
            @csrf
            
            <div class="form-grid">
                <div class="form-group" style="margin-bottom:15px;">
                    <label class="form-label" for="compraProv">Proveedor</label>
                    <select name="idProveedor" id="compraProv" class="form-control" required>
                        @foreach($proveedores as $prov)
                            <option value="{{ $prov->id }}">{{ $prov->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:15px;">
                    <label class="form-label" for="compraNota">Nota o Factura #</label>
                    <input type="text" name="nota" id="compraNota" class="form-control" placeholder="Factura Nro. 1205...">
                </div>
            </div>

            <!-- Items checklist -->
            <div style="border: 1px solid var(--border-color); border-radius:8px; padding:15px; margin-bottom:20px; background-color: var(--bg-primary);">
                <label class="form-label" style="margin-bottom:10px;">Adicionar Insumo Comprado</label>
                <div style="display:flex; gap:10px; margin-bottom:15px;">
                    <select id="addItemSelect" class="form-control" style="flex-grow:2;">
                        @foreach($bulkInsumos->merge($beverages) as $ing)
                            <option value="{{ $ing->id }}" data-name="{{ $ing->nombre }}" data-medida="{{ $ing->unidad_medida }}">{{ $ing->nombre }} ({{ $ing->unidad_medida }})</option>
                        @endforeach
                    </select>
                    <button type="button" class="btn-gold" style="width:auto; padding:10px 15px;" onclick="addItemToPurchase()">
                        <i class="fa-solid fa-plus"></i>
                    </button>
                </div>

                <div style="max-height: 180px; overflow-y:auto;">
                    <table style="width:100%; border-collapse:collapse; font-size:12px;" id="purchaseItemsTable">
                        <thead>
                            <tr style="color:var(--text-muted); border-bottom:1px solid var(--border-color);">
                                <th style="padding:6px 0; text-align:left;">Insumo</th>
                                <th style="padding:6px 0; text-align:center;">Cantidad</th>
                                <th style="padding:6px 0; text-align:center;">Costo Unit ($)</th>
                                <th style="padding:6px 0; text-align:right;">Quitar</th>
                            </tr>
                        </thead>
                        <tbody id="purchaseItemsContainer">
                            <!-- Items rows loaded dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px;">
                <button type="button" class="btn-logout" style="border: 1px solid var(--text-muted); color: var(--text-muted); width: auto; padding: 10px 20px;" onclick="closeCompraModal()">
                    Cancelar
                </button>
                <button type="submit" class="btn-gold" style="width: auto; padding: 10px 20px;">
                    Guardar Compra
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Fractionation (Mise en place) Modal -->
<div class="modal" id="procesarModal" onclick="checkBackdropClick(event)">
    <div class="modal-content">
        <h3 class="card-title" style="color:var(--warning);"><i class="fa-solid fa-arrows-split-up-and-left"></i> Procesar Insumo (Fraccionamiento)</h3>
        
        <form action="{{ route('inventario.procesar') }}" method="POST">
            @csrf

            <!-- Origin bulk ingredient -->
            <div class="form-group">
                <label class="form-label" for="procOrig">Insumo Origen (A Granel / Bulk)</label>
                <select name="idIngredienteOrigen" id="procOrig" class="form-control" required>
                    @foreach($bulkInsumos as $ing)
                        <option value="{{ $ing->id }}">{{ $ing->nombre }} (Stock: {{ number_format($ing->stock_actual, 2) }} {{ $ing->unidad_medida }})</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="procCantOrig">Cantidad Origen Descontar</label>
                <input type="number" name="cantidadOrigen" id="procCantOrig" class="form-control" step="0.001" min="0.001" placeholder="0.000" required>
            </div>

            <!-- Destination portioned ingredient -->
            <div class="form-group">
                <label class="form-label" for="procDest">Insumo Destino (Porción Procesada)</label>
                <select name="idIngredienteDestino" id="procDest" class="form-control" required>
                    @foreach($portionInsumos as $ing)
                        <option value="{{ $ing->id }}">{{ $ing->nombre }} (Unidades actuales: {{ number_format($ing->stock_actual, 0) }})</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="procCantDest">Cantidad Destino a Generar (Porciones obtenidas)</label>
                <input type="number" name="cantidadDestino" id="procCantDest" class="form-control" step="0.001" min="0.001" placeholder="0.000" required>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 25px;">
                <button type="button" class="btn-logout" style="border: 1px solid var(--text-muted); color: var(--text-muted); width: auto; padding: 10px 20px;" onclick="closeProcesarModal()">
                    Cancelar
                </button>
                <button type="submit" class="btn-gold" style="background-color: var(--warning); color: black; width: auto; padding: 10px 20px;">
                    Procesar Fraccionamiento
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let purchaseItemIndex = 0;

    function showCategory(cat, button) {
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');

        document.querySelectorAll('.inv-section').forEach(sec => sec.style.display = 'none');
        document.getElementById(`section_${cat}`).style.display = 'block';
    }

    // Backdrop clicks guard
    function checkBackdropClick(event) {
        event.stopPropagation();
    }

    // Modal controllers
    function openCompraModal() {
        document.getElementById('purchaseItemsContainer').innerHTML = '';
        purchaseItemIndex = 0;
        document.getElementById('compraModal').style.display = 'flex';
    }

    function closeCompraModal() {
        document.getElementById('compraModal').style.display = 'none';
    }

    function openProcesarModal() {
        document.getElementById('procesarModal').style.display = 'flex';
    }

    function closeProcesarModal() {
        document.getElementById('procesarModal').style.display = 'none';
    }

    // Add item rows in purchase modal
    function addItemToPurchase() {
        const select = document.getElementById('addItemSelect');
        const ingId = select.value;
        const ingName = select.options[select.selectedIndex].getAttribute('data-name');
        const ingMedida = select.options[select.selectedIndex].getAttribute('data-medida');

        // Prevent duplicate add
        if (document.getElementById(`p_row_${ingId}`)) {
            alert("Este insumo ya se encuentra agregado en la lista.");
            return;
        }

        const container = document.getElementById('purchaseItemsContainer');
        const row = document.createElement('tr');
        row.id = `p_row_${ingId}`;
        row.style.borderBottom = '1px solid rgba(46,46,56,0.3)';

        row.innerHTML = `
            <td style="padding:8px 0; font-weight:600;">
                ${ingName} (${ingMedida})
                <input type="hidden" name="items[${purchaseItemIndex}][idIngrediente]" value="${ingId}">
            </td>
            <td style="padding:8px 0; text-align:center;">
                <input type="number" name="items[${purchaseItemIndex}][cantidad]" class="form-control" style="width:80px; padding:6px; font-size:12px; display:inline-block;" step="0.001" min="0.001" placeholder="0.0" required>
            </td>
            <td style="padding:8px 0; text-align:center;">
                <input type="number" name="items[${purchaseItemIndex}][costo_unitario]" class="form-control" style="width:80px; padding:6px; font-size:12px; display:inline-block;" step="0.01" min="0.01" placeholder="0.00" required>
            </td>
            <td style="padding:8px 0; text-align:right;">
                <button type="button" style="background:transparent; border:none; color:var(--danger); cursor:pointer; font-size:14px;" onclick="removePurchaseRow(${ingId})">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </td>
        `;

        container.appendChild(row);
        purchaseItemIndex++;
    }

    function removePurchaseRow(ingId) {
        document.getElementById(`p_row_${ingId}`).remove();
    }
</script>
@endsection
