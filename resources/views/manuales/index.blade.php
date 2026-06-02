@extends('layouts.app')

@section('title', 'Manuales del Sistema')

@section('header_title')
    <i class="fa-solid fa-book-open"></i> MANUALES Y DOCUMENTACIÓN
@endsection
@section('header_subtitle', 'Consulte guías de usuario y el diccionario de base de datos')

@section('styles')
<style>
    .manual-tabs {
        display: flex;
        gap: 12px;
        margin-bottom: 24px;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 12px;
    }

    .manual-content {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 30px;
        line-height: 1.6;
    }

    .doc-section {
        margin-bottom: 30px;
    }

    .doc-section h3 {
        font-family: 'Cinzel', serif;
        color: var(--accent-gold);
        font-size: 18px;
        margin-bottom: 12px;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 6px;
    }

    .doc-section p {
        margin-bottom: 15px;
        color: var(--text-main);
        font-size: 14px;
    }

    .doc-section ul, .doc-section ol {
        margin-left: 20px;
        margin-bottom: 15px;
        font-size: 14px;
        color: var(--text-main);
    }

    .doc-section li {
        margin-bottom: 8px;
    }
</style>
@endsection

@section('content')
<!-- Help tabs -->
<div class="manual-tabs">
    <button class="tab-btn active" onclick="showManual('user_guide', this)">Guía de Llenado y Flujo</button>
    <button class="tab-btn" onclick="showManual('dictionary', this)">Diccionario de Datos (DB)</button>
</div>

<!-- Manuals Content Panel -->
<div class="manual-content">
    
    <!-- Tab 1: User Guide -->
    <div id="manual_user_guide" class="manual-tab-section">
        <div class="doc-section">
            <h3>📖 Flujo Correcto para Llenar Datos</h3>
            <p>Para que el sistema de Villa Evento funcione a la perfección, los datos deben ingresarse en un orden lógico, ya que algunas pantallas necesitan información creada previamente en otras secciones:</p>
            
            <ol>
                <li>
                    <strong>Salones y Mesas (Distribución Física):</strong>
                    <ul>
                        <li>Primero ingresa a <strong>Administración > Salones</strong> y registra las áreas físicas (ej. Terraza, Salón VIP, Área Piscina).</li>
                        <li>Luego asocia cada mesa a un salón desde <strong>Administración > Mesas</strong>. La capacidad determina cuántas sillas se dibujan en el mapa táctil del mesero.</li>
                    </ul>
                </li>
                <li>
                    <strong>Inventario e Insumos (Materia Prima):</strong>
                    <ul>
                        <li><strong>Insumos a Granel:</strong> Registra insumos que compras en volumen (ej. Carne, Harina, Aceite). Establece el costo y el stock mínimo para alertas.</li>
                        <li><strong>Porciones:</strong> Insumos fraccionados (ej. Porción de Carne de 150g). Activa <em>Es Porción = SÍ</em>. Se producen descontando del ingrediente bulk a través del módulo <strong>Procesar Insumos</strong>.</li>
                        <li><strong>Bebidas y Licores:</strong> Artículos de venta directa sin receta (ej. Cerveza, Refrescos). Activa <em>Es Bebida = SÍ</em>. Sube una foto (se convertirá automáticamente a WebP de 600x600 px).</li>
                    </ul>
                </li>
                <li>
                    <strong>Platos, Recetas y Contornos:</strong>
                    <ul>
                        <li><strong>Categorías de Menú:</strong> Cree las secciones de la carta (ej. Entradas, Carnes, Postres) indicando su orden de aparición.</li>
                        <li><strong>Contornos (Acompañantes):</strong> Registra las guarniciones que el cliente puede elegir. Opcionalmente puedes configurar su receta para descontar stock.</li>
                        <li><strong>Platos y Recetas:</strong> Registra el plato comercial y su precio de venta, luego ingresa a <strong>Recetas</strong> y asocia la lista de ingredientes que consume para que el sistema descuente stock de forma exacta con cada comanda.</li>
                    </ul>
                </li>
            </ol>
        </div>
    </div>

    <!-- Tab 2: Data Dictionary -->
    <div id="manual_dictionary" class="manual-tab-section" style="display: none;">
        <div class="doc-section">
            <h3>🗄️ Diccionario Técnico de Base de Datos</h3>
            <p>Estructura y propósito de las tablas fundamentales del sistema de restaurante Villa Evento:</p>
            
            <ul>
                <li><strong>users (user):</strong> Registra los operadores autorizados para usar el sistema. Los roles se dividen en Administradores (1), Meseros (2), Cocineros (3) y Cajeros (4).</li>
                <li><strong>cocina:</strong> Estaciones físicas del restaurante a las cuales se comandan y envían los platos (ej: Cocina Caliente, Barra de Bebidas).</li>
                <li><strong>categoria_menu:</strong> Lista de divisiones o secciones del menú digital táctil.</li>
                <li><strong>ingrediente:</strong> Almacén unificado de insumos (bulk, porciones y bebidas embotelladas).</li>
                <li><strong>plato:</strong> Menú comercial disponible para comanda, enlazado a su estación de cocina y costo de receta.</li>
                <li><strong>receta:</strong> Líneas de ensamble de ingredientes consumidos por plato.</li>
                <li><strong>contorno:</strong> Guarniciones opcionales elegidas por el comensal.</li>
                <li><strong>salon y mesa:</strong> Distribución y mapa geográfico físico de las mesas y sillas del salón.</li>
                <li><strong>pedido y detalle_pedido:</strong> Gestión y desglose de tickets comanda enviados a cocinar con temporizadores.</li>
                <li><strong>factura:</strong> Consolidación financiera y facturaciones cobradas en caja por métodos de pago.</li>
                <li><strong>compra y detalle_compra:</strong> Auditoría de reposición de insumos a proveedores y recálculo automático de costos promedio.</li>
                <li><strong>cuenta_por_cobrar:</strong> Créditos otorgados a clientes especiales y control de abonos aplicados.</li>
            </ul>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    function showManual(tab, button) {
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');

        document.querySelectorAll('.manual-tab-section').forEach(sec => sec.style.display = 'none');
        document.getElementById(`manual_${tab}`).style.display = 'block';
    }
</script>
@endsection
