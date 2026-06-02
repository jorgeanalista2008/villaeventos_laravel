@extends('layouts.app')

@section('title', 'POS - Toma Pedidos')

@section('header_title', 'TOMA PEDIDOS')
@section('header_subtitle', 'Seleccione un salón y mesa para gestionar comandas')

@section('styles')
<style>
    .salon-tabs {
        display: flex;
        gap: 12px;
        margin-bottom: 24px;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 12px;
    }

    .tab-btn {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        color: var(--text-muted);
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .tab-btn.active, .tab-btn:hover {
        background-color: var(--accent-gold);
        color: #000;
        border-color: var(--accent-gold);
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.2);
    }

    .tables-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 24px;
    }

    .mesa-card {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 24px;
        text-align: center;
        cursor: pointer;
        position: relative;
        transition: all 0.2s ease;
        text-decoration: none;
        color: inherit;
    }

    /* Circle table graphics */
    .mesa-circle {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        margin: 0 auto 16px auto;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Cinzel', serif;
        font-size: 16px;
        font-weight: 700;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.3);
        position: relative;
        transition: all 0.3s ease;
    }

    /* Chair indicators surrounding the table circle */
    .mesa-chair {
        position: absolute;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: var(--border-color);
        border: 1px solid var(--bg-secondary);
    }

    /* Table states colors */
    .mesa-card.disponible .mesa-circle {
        background-color: rgba(16, 185, 129, 0.15);
        border: 2px solid var(--success);
        color: var(--success);
        box-shadow: 0 0 15px rgba(16, 185, 129, 0.1);
    }
    
    .mesa-card.ocupada .mesa-circle {
        background-color: rgba(239, 68, 68, 0.15);
        border: 2px solid var(--danger);
        color: var(--danger);
        box-shadow: 0 0 15px rgba(239, 68, 68, 0.1);
    }

    .mesa-card.disponible:hover {
        transform: translateY(-2px);
        border-color: var(--success);
    }

    .mesa-card.ocupada:hover {
        transform: translateY(-2px);
        border-color: var(--danger);
    }

    .mesa-capacity {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 6px;
    }

    .status-badge {
        font-size: 10px;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 1px;
        padding: 4px 10px;
        border-radius: 20px;
        display: inline-block;
        margin-top: 10px;
    }

    .mesa-card.disponible .status-badge {
        background-color: rgba(16, 185, 129, 0.1);
        color: var(--success);
    }

    .mesa-card.ocupada .status-badge {
        background-color: rgba(239, 68, 68, 0.1);
        color: var(--danger);
    }
</style>
@endsection

@section('content')
<!-- Salones Tabs -->
<div class="salon-tabs">
    @foreach($salones as $index => $salon)
        <button class="tab-btn {{ $index == 0 ? 'active' : '' }}" onclick="selectSalon({{ $salon->id }}, this)">
            {{ $salon->nombre }}
        </button>
    @endforeach
</div>

<!-- Mesas Layout Grid -->
<div class="tables-grid" id="tablesContainer">
    <!-- Will be loaded dynamically via JS -->
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Automatically select first salon
        const firstTab = document.querySelector('.tab-btn');
        if (firstTab) {
            firstTab.click();
        }
    });

    function selectSalon(salonId, button) {
        // Toggle active tab class
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');

        // Load tables for this salon
        fetch(`/pos/salon/${salonId}`)
            .then(res => res.json())
            .then(data => {
                renderTables(data.mesas);
            })
            .catch(err => console.error("Error loading tables:", err));
    }

    function renderTables(mesas) {
        const container = document.getElementById('tablesContainer');
        container.innerHTML = '';

        if (mesas.length === 0) {
            container.innerHTML = '<div style="grid-column: 1/-1; text-align: center; color: var(--text-muted); padding: 40px;">No hay mesas registradas en este salón.</div>';
            return;
        }

        mesas.forEach(mesa => {
            const statusClass = mesa.estado === 1 ? 'disponible' : 'ocupada';
            const statusText = mesa.estado === 1 ? 'Disponible' : 'Ocupada';
            
            // Build chairs coordinates mathematically for visuals
            let chairsHtml = '';
            const cap = parseInt(mesa.capacidad);
            for (let i = 0; i < cap; i++) {
                const angle = (i * 2 * Math.PI) / cap;
                // Place chair around 80px circle (radius = 40px + padding)
                const x = 50 + 44 * Math.cos(angle);
                const y = 50 + 44 * Math.sin(angle);
                
                // Set chair background color based on status
                const chairBg = mesa.estado === 1 ? 'var(--success)' : 'var(--danger)';
                chairsHtml += `<div class="mesa-chair" style="left: ${x}%; top: ${y}%; transform: translate(-50%, -50%); background-color: ${chairBg};"></div>`;
            }

            const card = `
                <a href="/pos/mesa/${mesa.id}" class="mesa-card ${statusClass}">
                    <div style="position: relative; width: 100px; height: 100px; margin: 0 auto 10px auto;">
                        <div class="mesa-circle">
                            ${mesa.numero.split(' ')[1] || mesa.numero}
                        </div>
                        ${chairsHtml}
                    </div>
                    <div style="font-weight: 600; font-size: 15px;">${mesa.numero}</div>
                    <div class="mesa-capacity">Capacidad: ${mesa.capacidad} pers.</div>
                    <span class="status-badge">${statusText}</span>
                </a>
            `;
            container.innerHTML += card;
        });
    }
</script>
@endsection
