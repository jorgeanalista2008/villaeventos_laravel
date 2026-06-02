@extends('layouts.app')

@section('title', "Mesa: {$mesa->numero}")

@section('header_title')
    <i class="fa-solid fa-table"></i> {{ $mesa->salon->nombre }} - {{ $mesa->numero }}
@endsection
@section('header_subtitle', 'Gestione el pedido y comanda actual')

@section('styles')
<style>
    .pos-layout {
        display: grid;
        grid-template-columns: 3fr 2fr;
        gap: 24px;
        height: calc(100vh - 160px);
    }

    /* Product catalog style */
    .catalog-panel {
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
    }

    .search-bar {
        margin-bottom: 20px;
        position: relative;
    }

    .search-bar i {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--accent-gold);
    }

    .search-bar input {
        padding-left: 44px;
    }

    .category-scroll {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        padding-bottom: 12px;
        margin-bottom: 20px;
        border-bottom: 1px solid var(--border-color);
        scrollbar-width: thin;
    }

    .category-pill {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        color: var(--text-muted);
        padding: 8px 16px;
        border-radius: 20px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        transition: all 0.2s ease;
    }

    .category-pill.active, .category-pill:hover {
        background-color: var(--accent-gold);
        color: #000;
        border-color: var(--accent-gold);
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 16px;
        overflow-y: auto;
        flex-grow: 1;
        padding-bottom: 20px;
    }

    .product-card {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 12px;
        text-align: center;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        transition: all 0.2s ease;
    }

    .product-card:hover {
        transform: translateY(-2px);
        border-color: var(--accent-gold);
    }

    .product-img {
        width: 100%;
        height: 100px;
        border-radius: 8px;
        object-fit: cover;
        background-color: var(--bg-card);
        margin-bottom: 10px;
    }

    .product-name {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 6px;
        height: 38px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-price {
        font-weight: 700;
        color: var(--accent-gold);
        font-size: 15px;
        margin-top: auto;
    }

    /* Comanda side order-panel style */
    .order-panel {
        display: flex;
        flex-direction: column;
        height: 100%;
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
    }

    .order-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border-color);
        background-color: var(--bg-card);
        font-family: 'Cinzel', serif;
        font-size: 16px;
        color: var(--accent-gold);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .order-items {
        flex-grow: 1;
        overflow-y: auto;
        padding: 20px;
    }

    .order-item-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding-bottom: 15px;
        margin-bottom: 15px;
        border-bottom: 1px solid rgba(46, 46, 56, 0.5);
    }

    .order-item-info {
        flex-grow: 1;
        margin-right: 12px;
    }

    .order-item-title {
        font-size: 14px;
        font-weight: 600;
    }

    .order-item-note {
        font-size: 11px;
        color: var(--text-muted);
        margin-top: 4px;
        font-style: italic;
    }

    .order-item-contornos {
        font-size: 11px;
        color: var(--accent-gold);
        margin-top: 2px;
    }

    .order-item-price {
        font-weight: 600;
        font-size: 14px;
    }

    .order-item-qty {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 8px;
    }

    .qty-btn {
        width: 24px;
        height: 24px;
        border-radius: 4px;
        background-color: var(--bg-card);
        border: 1px solid var(--border-color);
        color: var(--text-main);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        transition: all 0.2s ease;
    }

    .qty-btn:hover {
        background-color: var(--accent-gold);
        color: #000;
        border-color: var(--accent-gold);
    }

    .order-footer {
        padding: 20px;
        border-top: 1px solid var(--border-color);
        background-color: var(--bg-card);
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .total-label {
        font-family: 'Cinzel', serif;
        font-size: 16px;
        font-weight: 700;
    }

    .total-val {
        font-size: 22px;
        font-weight: 700;
        color: var(--accent-gold);
    }

    .actions-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    /* Modal dialog styling */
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
        max-width: 500px;
        padding: 30px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.5);
    }
</style>
@endsection

@section('content')
<div class="pos-layout">
    <!-- Catalog Section -->
    <div class="catalog-panel">
        <!-- Search bar -->
        <div class="search-bar">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="searchInput" class="form-control" placeholder="Buscar plato o bebida..." onkeyup="filterProducts()">
        </div>

        <!-- Categories -->
        <div class="category-scroll">
            <button class="category-pill active" onclick="selectCategory('all', this)">Todos</button>
            @foreach($categorias as $cat)
                <button class="category-pill" onclick="selectCategory({{ $cat->id }}, this)">{{ $cat->nombre }}</button>
            @endforeach
        </div>

        <!-- Catalog Grid -->
        <div class="products-grid" id="catalogGrid">
            @foreach($platos as $plato)
                <div class="product-card" data-category="{{ $plato->idCategoria }}" data-name="{{ strtolower($plato->nombre) }}" onclick="openProductModal({{ $plato->id }}, '{{ addslashes($plato->nombre) }}', {{ $plato->precio }}, '{{ $plato->opciones_preparacion }}')">
                    @if($plato->imagen)
                        <img src="{{ asset($plato->imagen) }}" class="product-img" alt="{{ $plato->nombre }}">
                    @else
                        <div class="product-img" style="display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 24px;">
                            <i class="fa-solid fa-bowl-food"></i>
                        </div>
                    @endif
                    <div class="product-name">{{ $plato->nombre }}</div>
                    <div class="product-price">${{ number_format($plato->precio, 2) }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Active Comanda Section -->
    <div class="order-panel">
        <div class="order-header">
            <span>Comanda Actual</span>
            <span style="font-size: 12px; color: var(--text-muted);">
                @if($pedidoActivo)
                    ID Pedido: #{{ $pedidoActivo->id }}
                @else
                    Nuevo Pedido
                @endif
            </span>
        </div>

        <!-- Order items list -->
        <div class="order-items" id="orderItemsContainer">
            @if($pedidoActivo)
                <!-- Load existing comanda items as read-only or addable -->
                <p style="color: var(--text-muted); font-size: 12px; font-weight: bold; margin-bottom: 12px; text-transform: uppercase;">
                    <i class="fa-solid fa-list-check"></i> Enviados a Cocinar
                </p>
                @foreach($pedidoActivo->detalles as $detail)
                    <div class="order-item-row" style="opacity: 0.7;">
                        <div class="order-item-info">
                            <div class="order-item-title">{{ $detail->plato->nombre }} x {{ $detail->cantidad }}</div>
                            @if($detail->nota)
                                <div class="order-item-note">Observaciones: {{ $detail->nota }}</div>
                            @endif
                            @if($detail->contornos->count() > 0)
                                <div class="order-item-contornos">
                                    Contornos: {{ $detail->contornos->pluck('nombre')->join(', ') }}
                                </div>
                            @endif
                        </div>
                        <div class="order-item-price">${{ number_format($detail->precio_unitario * $detail->cantidad, 2) }}</div>
                    </div>
                @endforeach
                <div style="border-bottom: 2px dashed var(--border-color); margin-bottom: 20px;"></div>
            @endif

            <!-- New temporary items -->
            <p style="color: var(--accent-gold); font-size: 12px; font-weight: bold; margin-bottom: 12px; text-transform: uppercase;">
                <i class="fa-solid fa-cart-plus"></i> Productos por Adicionar
            </p>
            <div id="newItemsList">
                <p id="emptyCartText" style="color: var(--text-muted); font-size: 13px; text-align: center; padding: 20px 0;">No hay nuevos platos agregados.</p>
            </div>
        </div>

        <!-- Total calculations and action buttons -->
        <div class="order-footer">
            <div class="total-row">
                <span class="total-label">Total Comanda</span>
                <span class="total-val" id="totalAmount">
                    @if($pedidoActivo)
                        ${{ number_format($pedidoActivo->total, 2) }}
                    @else
                        $0.00
                    @endif
                </span>
            </div>

            <!-- Notes -->
            @if(!$pedidoActivo)
                <div class="form-group" style="margin-bottom: 15px;">
                    <input type="text" id="orderGeneralNote" class="form-control" style="padding: 10px; font-size: 12px;" placeholder="Agregar nota general del pedido (opcional)...">
                </div>
            @endif

            <div class="actions-grid">
                @if($pedidoActivo)
                    <!-- Can cancel or add items -->
                    <button class="btn-logout" style="border: 1px solid var(--danger); color: var(--danger); padding: 12px;" onclick="openCancelModal()">
                        <i class="fa-solid fa-ban"></i> Anular
                    </button>
                    <button class="btn-gold" id="btnSubmitOrder" style="padding: 12px;" onclick="submitAdicion()" disabled>
                        <i class="fa-solid fa-plus"></i> Adicionar
                    </button>
                @else
                    <!-- New order actions -->
                    <a href="{{ route('pos.index') }}" class="btn-logout" style="border: 1px solid var(--text-muted); color: var(--text-muted); text-decoration: none; padding: 12px; text-align: center; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-arrow-left"></i> Volver
                    </a>
                    <button class="btn-gold" id="btnSubmitOrder" style="padding: 12px;" onclick="submitOrder()" disabled>
                        <i class="fa-solid fa-paper-plane"></i> Guardar
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Product options / comments Modal -->
<div class="modal" id="productModal" onclick="checkBackdropClick(event)">
    <div class="modal-content">
        <h3 class="card-title" id="modalProductName">Configurar Plato</h3>
        
        <!-- Options select -->
        <div class="form-group" id="opcionesGroup" style="display: none;">
            <label class="form-label" id="opcionesLabel">Términos / Opciones</label>
            <div id="opcionesContainer" style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <!-- Loaded dynamically -->
            </div>
        </div>

        <!-- Contornos selection -->
        <div class="form-group" id="contornosGroup" style="display: none;">
            <label class="form-label">Acompañantes / Contornos</label>
            <div id="contornosContainer" style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; max-height: 150px; overflow-y: auto;">
                @foreach($contornos as $c)
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer;">
                        <input type="checkbox" name="modal_contornos" value="{{ $c->id }}" data-price="{{ $c->price }}" data-name="{{ $c->nombre }}">
                        <span>{{ $c->nombre }} (+${{ number_format($c->precio, 2) }})</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- General note for item -->
        <div class="form-group">
            <label class="form-label" for="modalItemNote">Observación Especial</label>
            <input type="text" id="modalItemNote" class="form-control" placeholder="Sin cebolla, extra salsa, etc...">
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 25px;">
            <button class="btn-logout" style="border: 1px solid var(--text-muted); color: var(--text-muted); width: auto; padding: 10px 20px;" onclick="closeProductModal()">
                Cancelar
            </button>
            <button class="btn-gold" style="width: auto; padding: 10px 20px;" onclick="addCurrentItemToCart()">
                Agregar
            </button>
        </div>
    </div>
</div>

<!-- Cancel Pedido Justification Modal -->
<div class="modal" id="cancelModal" onclick="checkBackdropClick(event)">
    <div class="modal-content">
        <h3 class="card-title" style="color: var(--danger);"><i class="fa-solid fa-triangle-exclamation"></i> Anular Comanda</h3>
        
        <div class="form-group">
            <label class="form-label" for="cancelReason">Motivo de Anulación (Requerido)</label>
            <textarea id="cancelReason" class="form-control" rows="3" placeholder="Indique la justificación para anular la comanda y reintegrar el stock..." required></textarea>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 25px;">
            <button class="btn-logout" style="border: 1px solid var(--text-muted); color: var(--text-muted); width: auto; padding: 10px 20px;" onclick="closeCancelModal()">
                Regresar
            </button>
            <button class="btn-gold" style="background-color: var(--danger); color: white; width: auto; padding: 10px 20px;" onclick="confirmAnullation()">
                Confirmar Anulación
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let activeCategory = 'all';
    let tempCartItems = [];
    let currentPlatoId = null;
    let currentPlatoPrice = 0.00;
    
    // Total calculation
    const baseTotal = @if($pedidoActivo) {{ $pedidoActivo->total }} @else 0.00 @endif;

    // Filter products category
    function selectCategory(catId, button) {
        document.querySelectorAll('.category-pill').forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
        activeCategory = catId;
        filterProducts();
    }

    // Filter by search name and category
    function filterProducts() {
        const query = document.getElementById('searchInput').value.toLowerCase();
        const cards = document.querySelectorAll('.product-card');

        cards.forEach(card => {
            const cat = card.getAttribute('data-category');
            const name = card.getAttribute('data-name');
            
            const matchesCategory = (activeCategory === 'all' || cat == activeCategory);
            const matchesSearch = name.includes(query);

            if (matchesCategory && matchesSearch) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Critical Requirement 1: Non-dismissing on backdrop clicks
    function checkBackdropClick(event) {
        // Modal window should only close when pressing Cancel / Confirm button, not when clicking backdrop
        event.stopPropagation();
    }

    // Open options modal
    function openProductModal(platoId, name, price, optionsStr) {
        currentPlatoId = platoId;
        currentPlatoPrice = parseFloat(price);

        document.getElementById('modalProductName').innerText = name;
        document.getElementById('modalItemNote').value = '';

        // Reset checkboxes
        document.querySelectorAll('input[name="modal_contornos"]').forEach(chk => chk.checked = false);

        // Options check
        const optContainer = document.getElementById('opcionesContainer');
        optContainer.innerHTML = '';
        if (optionsStr && optionsStr.trim() !== '') {
            document.getElementById('opcionesGroup').style.display = 'block';
            const opts = optionsStr.split(',');
            opts.forEach((opt, idx) => {
                const optTrim = opt.trim();
                const idLabel = `opt_${idx}`;
                optContainer.innerHTML += `
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer;">
                        <input type="radio" name="modal_opcion" value="${optTrim}" id="${idLabel}" ${idx === 0 ? 'checked' : ''}>
                        <span>${optTrim}</span>
                    </label>
                `;
            });
        } else {
            document.getElementById('opcionesGroup').style.display = 'none';
        }

        // Display contornos for selection
        document.getElementById('contornosGroup').style.display = 'block';

        // Show Modal
        document.getElementById('productModal').style.display = 'flex';
    }

    function closeProductModal() {
        document.getElementById('productModal').style.display = 'none';
    }

    function addCurrentItemToCart() {
        // Collect selected options and notes
        const selectedRadio = document.querySelector('input[name="modal_opcion"]:checked');
        const optionVal = selectedRadio ? selectedRadio.value : '';
        const itemNote = document.getElementById('modalItemNote').value.trim();

        // Combine notes
        let combinedNotes = [];
        if (optionVal) combinedNotes.push(optionVal);
        if (itemNote) combinedNotes.push(itemNote);
        const finalNote = combinedNotes.join(' - ');

        // Collect contornos
        let contornosIds = [];
        let contornosNames = [];
        let contornosPrice = 0.00;

        document.querySelectorAll('input[name="modal_contornos"]:checked').forEach(chk => {
            contornosIds.push(parseInt(chk.value));
            contornosNames.push(chk.getAttribute('data-name'));
        });

        // Add to tempCart
        const itemObj = {
            idPlato: currentPlatoId,
            nombre: document.getElementById('modalProductName').innerText,
            precioBase: currentPlatoPrice,
            cantidad: 1,
            nota: finalNote,
            contornos: contornosIds,
            contornosNames: contornosNames,
        };

        tempCartItems.push(itemObj);
        renderTempCart();
        closeProductModal();
    }

    function renderTempCart() {
        const container = document.getElementById('newItemsList');
        const emptyText = document.getElementById('emptyCartText');
        const submitBtn = document.getElementById('btnSubmitOrder');

        // Clear previous new items rows
        document.querySelectorAll('.temp-item-row').forEach(row => row.remove());

        if (tempCartItems.length === 0) {
            emptyText.style.display = 'block';
            submitBtn.disabled = true;
            updateTotals();
            return;
        }

        emptyText.style.display = 'none';
        submitBtn.disabled = false;

        tempCartItems.forEach((item, index) => {
            let contText = '';
            if (item.contornosNames.length > 0) {
                contText = `<div class="order-item-contornos">Guarnición: ${item.contornosNames.join(', ')}</div>`;
            }

            const row = document.createElement('div');
            row.className = 'order-item-row temp-item-row';
            row.innerHTML = `
                <div class="order-item-info">
                    <div class="order-item-title">${item.nombre}</div>
                    ${item.nota ? `<div class="order-item-note">Obs: ${item.nota}</div>` : ''}
                    ${contText}
                    <div class="order-item-qty">
                        <button class="qty-btn" onclick="updateQty(${index}, -1)"><i class="fa-solid fa-minus"></i></button>
                        <span style="font-weight:600; font-size:14px;">${item.cantidad}</span>
                        <button class="qty-btn" onclick="updateQty(${index}, 1)"><i class="fa-solid fa-plus"></i></button>
                    </div>
                </div>
                <div style="text-align: right;">
                    <div class="order-item-price">$${((item.precioBase) * item.cantidad).toFixed(2)}</div>
                    <button style="background:transparent; border:none; color:var(--danger); cursor:pointer; margin-top:8px; font-size:12px;" onclick="removeItem(${index})">
                        <i class="fa-solid fa-trash"></i> Quitar
                    </button>
                </div>
            `;
            container.appendChild(row);
        });

        updateTotals();
    }

    function updateQty(index, dir) {
        tempCartItems[index].cantidad += dir;
        if (tempCartItems[index].cantidad <= 0) {
            tempCartItems.splice(index, 1);
        }
        renderTempCart();
    }

    function removeItem(index) {
        tempCartItems.splice(index, 1);
        renderTempCart();
    }

    function updateTotals() {
        let tempTotal = 0.00;
        tempCartItems.forEach(item => {
            tempTotal += item.precioBase * item.cantidad;
        });

        const finalTotal = baseTotal + tempTotal;
        document.getElementById('totalAmount').innerText = `$${finalTotal.toFixed(2)}`;
    }

    // Submit new order comanda
    function submitOrder() {
        const payload = {
            idMesa: {{ $mesa->id }},
            nota: document.getElementById('orderGeneralNote') ? document.getElementById('orderGeneralNote').value : '',
            items: tempCartItems,
            _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        };

        fetch("{{ route('pos.guardar') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.href = "{{ route('pos.index') }}";
            } else {
                alert("Error al guardar pedido: " + data.message);
            }
        })
        .catch(err => {
            console.error("Error submitting order:", err);
            alert("Error de red al registrar comanda.");
        });
    }

    // Add items to existing comanda
    function submitAdicion() {
        const payload = {
            idPedido: {{ $pedidoActivo->id ?? 0 }},
            items: tempCartItems,
            _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        };

        fetch("{{ route('pos.adicionar') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            } else {
                alert("Error al adicionar platos: " + data.message);
            }
        })
        .catch(err => {
            console.error("Error submitting items addition:", err);
            alert("Error de red al adicionar comanda.");
        });
    }

    // Cancel / Anullation Modals
    function openCancelModal() {
        document.getElementById('cancelReason').value = '';
        document.getElementById('cancelModal').style.display = 'flex';
    }

    function closeCancelModal() {
        document.getElementById('cancelModal').style.display = 'none';
    }

    function confirmAnullation() {
        const reason = document.getElementById('cancelReason').value.trim();
        if (reason === '') {
            alert("Debe escribir un motivo para cancelar la comanda.");
            return;
        }

        const payload = {
            idPedido: {{ $pedidoActivo->id ?? 0 }},
            motivo_cancelacion: reason,
            _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        };

        fetch("{{ route('pos.cancelar') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.href = "{{ route('pos.index') }}";
            } else {
                alert("Error al anular pedido: " + data.message);
            }
        })
        .catch(err => {
            console.error("Error canceling comanda:", err);
            alert("Error de red al intentar anular.");
        });
    }
</script>
@endsection
