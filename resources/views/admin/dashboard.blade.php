@extends('layouts.app')

<!-- Inclusão do Bootstrap Icons para o layout profissional -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    @media print {
        body * {
            visibility: hidden !important;
        }
        #invoiceModal,
        #invoiceModal * {
            visibility: visible !important;
        }
        #invoiceModal {
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #ffffff !important;
        }
        .no-print {
            display: none !important;
        }
    }
</style>

@section('content')
@php
    $pendingOrders = $orders->where('status', 'pendente');
    $deliveredOrders = $orders->where('status', 'entregue');
    $pendingCount = $pendingOrders->count();
    $deliveredCount = $deliveredOrders->count();
    $deliveryAddressesList = $deliveryAddresses ?? collect();
@endphp

<div class="container-fluid px-4">

    <!-- Header Superior com Saudação Profissional -->
    <div class="d-flex justify-content-between align-items-center bg-white p-4 rounded-3 shadow-sm mb-4">
        <div class="d-flex align-items-center">
            <div class="bg-dark text-warning p-3 rounded-3 me-3">
                <i class="bi bi-shield-lock-fill fs-3"></i>
            </div>
            <div>
                <h4 class="fw-bold text-dark mb-0">Painel de Administração</h4>
                <p class="text-muted mb-0">Bem-vindo de volta.</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Menu de Separadores Nav Tabs -->
    <ul class="nav nav-pills mb-4 bg-white p-2 rounded-3 shadow-sm flex-wrap gap-1" id="adminTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold px-4" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button" role="tab">
                <i class="bi bi-egg-fried me-2"></i> Cardápio & Produtos
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold px-4" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab">
                <i class="bi bi-receipt-cutoff me-2"></i> Pedidos Realizados
                @if($pendingCount > 0)
                    <span class="badge bg-danger ms-2">{{ $pendingCount }}</span>
                @endif
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold px-4" id="delivered-orders-tab" data-bs-toggle="tab" data-bs-target="#delivered-orders" type="button" role="tab">
                <i class="bi bi-box-seam-fill me-2"></i> Pedidos Entregues
                @if($deliveredCount > 0)
                    <span class="badge bg-success ms-2">{{ $deliveredCount }}</span>
                @endif
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold px-4" id="addresses-tab" data-bs-toggle="tab" data-bs-target="#addresses" type="button" role="tab">
                <i class="bi bi-geo-alt-fill me-2"></i> Cadastrar Endereços de Entrega
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold px-4" id="customers-tab" data-bs-toggle="tab" data-bs-target="#customers" type="button" role="tab">
                <i class="bi bi-people-fill me-2"></i> Clientes Cadastrados
            </button>
        </li>
    </ul>

    <!-- Conteúdo dos Separadores -->
    <div class="tab-content" id="adminTabsContent">

        <!-- SEPARADOR 1: PRODUTOS -->
        <div class="tab-pane fade show active" id="products" role="tabpanel">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-header bg-dark text-warning fw-bold d-flex align-items-center">
                            <i class="bi bi-plus-circle-fill me-2"></i> Novo Hambúrguer
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.burgers.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-medium"><i class="bi bi-tag-fill me-1 text-muted"></i> Nome do Hambúrguer</label>
                                    <input type="text" name="name" class="form-control" placeholder="Ex: Cheese Bacon" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-medium"><i class="bi bi-card-text me-1 text-muted"></i> Descrição / Ingredientes</label>
                                    <textarea name="description" class="form-control" rows="3" placeholder="Carne 180g, queijo cheddar..."></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-medium"><i class="bi bi-cash-stack me-1 text-muted"></i> Preço (Kz)</label>
                                    <input type="number" step="0.01" name="price" class="form-control" placeholder="0,00" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-medium"><i class="bi bi-image-fill me-1 text-muted"></i> Foto do Produto</label>
                                    <input type="text" name="image" placeholder="coloque o link da imagem aqui" class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-dark text-warning w-100 fw-bold rounded-pill">
                                    <i class="bi bi-cloud-arrow-up-fill me-2"></i> Publicar no Site
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8 mb-4">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-header bg-dark text-white fw-bold d-flex align-items-center">
                            <i class="bi bi-grid-3x3-gap-fill me-2"></i> Produtos Publicados
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3"><i class="bi bi-image me-1"></i> Foto</th>
                                            <th><i class="bi bi-tag me-1"></i> Nome</th>
                                            <th><i class="bi bi-cash me-1"></i> Preço</th>
                                            <th class="text-end pe-4"><i class="bi bi-gear me-1"></i> Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($burgers as $burger)
                                            <tr>
                                                <td class="ps-3">
                                                    <img src="{{ $burger->image }}" alt="{{ $burger->name }}" style="width: 80px; height: 80px; object-fit: cover;">
                                                </td>
                                                <td class="fw-bold text-dark">{{ $burger->name }}</td>
                                                <td class="text-success fw-bold">{{ number_format($burger->price, 2, ',', '.') }} Kz</td>
                                                <td class="text-end pe-4">
                                                    <form action="{{ route('admin.burgers.destroy', $burger->id) }}" method="POST" onsubmit="return confirm('Deseja mesmo remover este produto?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                            <i class="bi bi-trash3-fill"></i> Remover
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SEPARADOR 2: PEDIDOS REALIZADOS (APENAS PENDENTES) -->
        <div class="tab-pane fade" id="orders" role="tabpanel">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-dark text-white fw-bold d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-cart-check-fill me-2"></i> Pedidos Realizados (Pendentes)</span>
                    <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i> {{ $pendingCount }} pendentes</span>
                </div>
                <div class="card-body p-0">
                    @if($pendingOrders->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Não existem pedidos pendentes no momento.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4"><i class="bi bi-hash me-1"></i> ID</th>
                                        <th><i class="bi bi-person-fill me-1"></i> Cliente</th>
                                        <th><i class="bi bi-telephone-fill me-1"></i> Telefone</th>
                                        <th><i class="bi bi-egg-fried me-1"></i> Hambúrguer</th>
                                        <th><i class="bi bi-tag-fill me-1"></i> Preço Unitário</th>
                                        <th><i class="bi bi-layers-fill me-1"></i> Qtd.</th>
                                        <th><i class="bi bi-cash-coin me-1"></i> Preço Total</th>
                                        <th><i class="bi bi-calendar-event me-1"></i> Data e Hora do Pedido</th>
                                        <th><i class="bi bi-info-circle-fill me-1"></i> Estado</th>
                                        <th class="text-end pe-4"><i class="bi bi-sliders me-1"></i> Ação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingOrders as $order)
                                        @php
                                            $unitPrice = $order->burger->price ?? ($order->quantity > 0 ? ($order->total_price / $order->quantity) : 0);
                                            $orderedAtFormatted = optional($order->created_at)->format('d/m/Y H:i') ?? '—';
                                            $estimatedDeliveredAt = now()->format('d/m/Y H:i');
                                        @endphp
                                        <tr>
                                            <td class="ps-4 fw-bold text-secondary">#{{ $order->id }}</td>
                                            <td class="fw-semibold text-dark"><i class="bi bi-person me-1"></i> {{ $order->user->name ?? 'Cliente' }}</td>
                                            <td class="text-muted"><i class="bi bi-telephone me-1"></i> {{ $order->user->phone ?? '—' }}</td>
                                            <td class="fw-bold">{{ $order->burger->name ?? 'Produto' }}</td>
                                            <td>{{ number_format($unitPrice, 2, ',', '.') }} Kz</td>
                                            <td><span class="badge bg-light text-dark border px-2">{{ $order->quantity }}x</span></td>
                                            <td class="text-success fw-bold">{{ number_format($order->total_price, 2, ',', '.') }} Kz</td>
                                            <td class="text-muted small"><i class="bi bi-clock me-1"></i> {{ $orderedAtFormatted }}</td>
                                            <td>
                                                <span class="badge bg-warning text-dark px-2.5 py-1.5 rounded-pill fw-semibold">
                                                    <i class="bi bi-clock-history me-1"></i> PENDENTE
                                                </span>
                                            </td>
                                            <td class="text-end pe-4">
                                                <button type="button"
                                                        class="btn btn-sm btn-success rounded-pill px-3 fw-bold"
                                                        onclick="openDeliverInvoiceModal(this)"
                                                        data-action="{{ route('admin.orders.status', $order->id) }}"
                                                        data-order-id="#{{ $order->id }}"
                                                        data-customer="{{ $order->user->name ?? 'Cliente' }}"
                                                        data-phone="{{ $order->user->phone ?? '—' }}"
                                                        data-product="{{ $order->burger->name ?? 'Produto' }}"
                                                        data-unit-price="{{ number_format($unitPrice, 2, ',', '.') }} Kz"
                                                        data-quantity="{{ $order->quantity }}x"
                                                        data-total-price="{{ number_format($order->total_price, 2, ',', '.') }} Kz"
                                                        data-ordered-at="{{ $orderedAtFormatted }}"
                                                        data-delivered-at="{{ $estimatedDeliveredAt }}"
                                                        data-status="ENTREGUE">
                                                    <i class="bi bi-receipt me-1"></i> Entregue / Fatura
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- SEPARADOR 3: PEDIDOS ENTREGUES (APENAS ENTREGUES) -->
        <div class="tab-pane fade" id="delivered-orders" role="tabpanel">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-dark text-white fw-bold d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-box-seam-fill me-2"></i> Pedidos Entregues</span>
                    <span class="badge bg-success"><i class="bi bi-check2-all me-1"></i> {{ $deliveredCount }} entregues</span>
                </div>
                <div class="card-body p-0">
                    @if($deliveredOrders->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-box-seam fs-1 d-block mb-2"></i>
                            Ainda não há pedidos entregues.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4"><i class="bi bi-hash me-1"></i> ID</th>
                                        <th><i class="bi bi-person-fill me-1"></i> Cliente</th>
                                        <th><i class="bi bi-telephone-fill me-1"></i> Telefone</th>
                                        <th><i class="bi bi-egg-fried me-1"></i> Hambúrguer</th>
                                        <th><i class="bi bi-tag-fill me-1"></i> Preço Unitário</th>
                                        <th><i class="bi bi-layers-fill me-1"></i> Qtd.</th>
                                        <th><i class="bi bi-cash-coin me-1"></i> Preço Total</th>
                                        <th><i class="bi bi-calendar-event me-1"></i> Data e Hora do Pedido</th>
                                        <th><i class="bi bi-calendar-check me-1"></i> Data e Hora da Entrega</th>
                                        <th class="text-end pe-4"><i class="bi bi-info-circle-fill me-1"></i> Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($deliveredOrders as $order)
                                        @php
                                            $unitPrice = $order->burger->price ?? ($order->quantity > 0 ? ($order->total_price / $order->quantity) : 0);
                                            $orderedAtFormatted = optional($order->created_at)->format('d/m/Y H:i') ?? '—';
                                            $deliveredAtFormatted = optional($order->updated_at)->format('d/m/Y H:i') ?? '—';
                                        @endphp
                                        <tr>
                                            <td class="ps-4 fw-bold text-secondary">#{{ $order->id }}</td>
                                            <td class="fw-semibold text-dark"><i class="bi bi-person me-1"></i> {{ $order->user->name ?? 'Cliente' }}</td>
                                            <td class="text-muted"><i class="bi bi-telephone me-1"></i> {{ $order->user->phone ?? '—' }}</td>
                                            <td class="fw-bold">{{ $order->burger->name ?? 'Produto' }}</td>
                                            <td>{{ number_format($unitPrice, 2, ',', '.') }} Kz</td>
                                            <td><span class="badge bg-light text-dark border px-2">{{ $order->quantity }}x</span></td>
                                            <td class="text-success fw-bold">{{ number_format($order->total_price, 2, ',', '.') }} Kz</td>
                                            <td class="text-muted small"><i class="bi bi-clock me-1"></i> {{ $orderedAtFormatted }}</td>
                                            <td class="text-success fw-semibold small"><i class="bi bi-check2-circle me-1"></i> {{ $deliveredAtFormatted }}</td>
                                            <td class="text-end pe-4">
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-bold me-1"
                                                        onclick="openViewInvoiceModal(this)"
                                                        data-order-id="#{{ $order->id }}"
                                                        data-customer="{{ $order->user->name ?? 'Cliente' }}"
                                                        data-phone="{{ $order->user->phone ?? '—' }}"
                                                        data-product="{{ $order->burger->name ?? 'Produto' }}"
                                                        data-unit-price="{{ number_format($unitPrice, 2, ',', '.') }} Kz"
                                                        data-quantity="{{ $order->quantity }}x"
                                                        data-total-price="{{ number_format($order->total_price, 2, ',', '.') }} Kz"
                                                        data-ordered-at="{{ $orderedAtFormatted }}"
                                                        data-delivered-at="{{ $deliveredAtFormatted }}"
                                                        data-status="ENTREGUE">
                                                    <i class="bi bi-printer-fill me-1"></i> Fatura
                                                </button>
                                                <span class="badge bg-success text-white px-2.5 py-1.5 rounded-pill fw-semibold">
                                                    <i class="bi bi-check2-all me-1"></i> ENTREGUE
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- SEPARADOR 4: CADASTRAR ENDEREÇOS DE ENTREGA -->
        <div class="tab-pane fade" id="addresses" role="tabpanel">
            <div class="row">
                <!-- Formulário de Novo Endereço (Botão Salvar) -->
                <div class="col-lg-4 mb-4">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-header bg-dark text-warning fw-bold d-flex align-items-center">
                            <i class="bi bi-geo-alt-fill me-2"></i> Novo Endereço de Entrega
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.addresses.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-medium"><i class="bi bi-map-fill me-1 text-danger"></i> Província</label>
                                    <input type="text" name="province" class="form-control" placeholder="Ex: Benguela" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-medium"><i class="bi bi-building-fill me-1 text-primary"></i> Cidade</label>
                                    <input type="text" name="city" class="form-control" placeholder="Ex: Benguela / Lobito" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-medium"><i class="bi bi-pin-map-fill me-1 text-warning"></i> Bairro</label>
                                    <input type="text" name="neighborhood" class="form-control" placeholder="Ex: Bairro da Graça" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-medium"><i class="bi bi-signpost-split-fill me-1 text-info"></i> Rua</label>
                                    <input type="text" name="street" class="form-control" placeholder="Ex: Rua Principal, Casa n.º 24" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-medium"><i class="bi bi-truck me-1 text-success"></i> Preço de Entrega (Kz)</label>
                                    <input type="number" step="0.01" min="0" name="price" class="form-control" placeholder="1500.00" required>
                                </div>
                                <button type="submit" class="btn btn-success w-100 fw-bold rounded-pill">
                                    <i class="bi bi-save-fill me-2"></i> Salvar Endereço
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Lista de Endereços Guardados (Editar e Excluir) -->
                <div class="col-lg-8 mb-4">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-header bg-dark text-white fw-bold d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-list-ul me-2"></i> Endereços Predefinidos para o Cliente</span>
                            <span class="badge bg-warning text-dark"><i class="bi bi-database-check me-1"></i> {{ $deliveryAddressesList->count() }} na BD</span>
                        </div>
                        <div class="card-body p-0">
                            @if($deliveryAddressesList->isEmpty())
                                <div class="text-center py-5 text-muted">
                                    <i class="bi bi-geo fs-1 d-block mb-2"></i>
                                    Nenhum endereço cadastrado na base de dados ainda.
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="ps-3"><i class="bi bi-map me-1"></i> Província</th>
                                                <th><i class="bi bi-building me-1"></i> Cidade</th>
                                                <th><i class="bi bi-pin-map me-1"></i> Bairro</th>
                                                <th><i class="bi bi-signpost-split me-1"></i> Rua</th>
                                                <th><i class="bi bi-truck me-1"></i> Preço de Entrega</th>
                                                <th class="text-end pe-3"><i class="bi bi-gear me-1"></i> Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($deliveryAddressesList as $addr)
                                                <tr>
                                                    <td class="ps-3 fw-bold text-dark"><i class="bi bi-geo-alt text-danger me-1"></i> {{ $addr->province }}</td>
                                                    <td>{{ $addr->city }}</td>
                                                    <td>{{ $addr->neighborhood }}</td>
                                                    <td>{{ $addr->street }}</td>
                                                    <td class="text-success fw-bold">{{ number_format($addr->price, 2, ',', '.') }} Kz</td>
                                                    <td class="text-end pe-3 text-nowrap">
                                                        <button type="button"
                                                                class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editAddressModal{{ $addr->id }}">
                                                            <i class="bi bi-pencil-square me-1"></i> Editar
                                                        </button>

                                                        <form action="{{ route('admin.addresses.destroy', $addr->id) }}"
                                                              method="POST"
                                                              class="d-inline"
                                                              onsubmit="return confirm('Deseja mesmo excluir este endereço de entrega?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">
                                                                <i class="bi bi-trash3-fill me-1"></i> Excluir
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>

                                                <!-- MODAL EDITAR ENDEREÇO -->
                                                <div class="modal fade" id="editAddressModal{{ $addr->id }}" tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content border-0 shadow">
                                                            <div class="modal-header bg-dark text-white">
                                                                <h5 class="modal-title fw-bold">
                                                                    <i class="bi bi-pencil-square me-2 text-warning"></i> Editar Endereço de Entrega
                                                                </h5>
                                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                                            </div>
                                                            <form action="{{ route('admin.addresses.update', $addr->id) }}" method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="modal-body text-start">
                                                                    <div class="mb-3">
                                                                        <label class="form-label fw-bold"><i class="bi bi-map-fill me-1 text-danger"></i> Província</label>
                                                                        <input type="text" name="province" class="form-control" value="{{ $addr->province }}" required>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label fw-bold"><i class="bi bi-building-fill me-1 text-primary"></i> Cidade</label>
                                                                        <input type="text" name="city" class="form-control" value="{{ $addr->city }}" required>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label fw-bold"><i class="bi bi-pin-map-fill me-1 text-warning"></i> Bairro</label>
                                                                        <input type="text" name="neighborhood" class="form-control" value="{{ $addr->neighborhood }}" required>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label fw-bold"><i class="bi bi-signpost-split-fill me-1 text-info"></i> Rua</label>
                                                                        <input type="text" name="street" class="form-control" value="{{ $addr->street }}" required>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label fw-bold"><i class="bi bi-truck me-1 text-success"></i> Preço de Entrega (Kz)</label>
                                                                        <input type="number" step="0.01" min="0" name="price" class="form-control" value="{{ $addr->price }}" required>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer bg-light">
                                                                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                                                                        <i class="bi bi-x-lg me-1"></i> Cancelar
                                                                    </button>
                                                                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                                                                        <i class="bi bi-save2-fill me-1"></i> Salvar Alterações
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SEPARADOR 5: GESTÃO DE CLIENTES -->
        <div class="tab-pane fade" id="customers" role="tabpanel">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-dark text-white fw-bold d-flex align-items-center">
                    <i class="bi bi-people-fill me-2"></i> Clientes Registados no Sistema
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4"><i class="bi bi-person-badge me-1"></i> Nome do Cliente</th>
                                    <th><i class="bi bi-envelope-fill me-1"></i> E-mail Corporativo / Pessoal</th>
                                    <th><i class="bi bi-telephone-fill me-1"></i> Telefone</th>
                                    <th><i class="bi bi-calendar-check me-1"></i> Membro Desde</th>
                                    <th class="text-end pe-4"><i class="bi bi-gear me-1"></i> Ações de Gestão</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr>
                                        <td class="ps-4 fw-bold text-dark"><i class="bi bi-person me-1"></i> {{ $user->name }}</td>
                                        <td class="text-muted"><i class="bi bi-envelope me-1"></i> {{ $user->email }}</td>
                                        <td class="text-dark"><i class="bi bi-telephone me-1"></i> {{ $user->phone ?? '—' }}</td>
                                        <td><i class="bi bi-calendar3 me-1"></i> {{ $user->created_at->format('d/m/Y') }}</td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-outline-primary rounded-pill px-3 me-2" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">
                                                <i class="bi bi-pencil-square me-1"></i> Editar
                                            </button>

                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem a certeza que deseja banir/eliminar este cliente?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">
                                                    <i class="bi bi-trash3-fill me-1"></i> Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- JANELA MODAL POP-UP PARA EDITAR E SALVAR O CLIENTE -->
                                    <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header bg-dark text-white">
                                                    <h5 class="modal-title fw-bold"><i class="bi bi-person-gear me-2"></i> Editar Dados do Cliente</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body text-start">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold"><i class="bi bi-person-fill me-1"></i> Nome Completo</label>
                                                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold"><i class="bi bi-envelope-fill me-1"></i> E-mail</label>
                                                            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold"><i class="bi bi-telephone-fill me-1"></i> Telefone</label>
                                                            <input type="text" name="phone" class="form-control" value="{{ $user->phone ?? '' }}" placeholder="9XX XXX XXX">
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer bg-light">
                                                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                                                            <i class="bi bi-x-lg me-1"></i> Cancelar
                                                        </button>
                                                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                                                            <i class="bi bi-save2-fill me-1"></i> Salvar Alterações
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ========================================================= -->
<!-- JANELA MODAL DE FATURA 🧾 + IMPRIMIR / GUARDAR EM PDF     -->
<!-- ========================================================= -->
<div class="modal fade" id="invoiceModal" tabindex="-1" aria-labelledby="invoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-dark text-white rounded-top-4 no-print">
                <h5 class="modal-title fw-bold" id="invoiceModalLabel">
                    <i class="bi bi-receipt me-2 text-warning"></i> 🧾 Fatura do Pedido <span id="inv-modal-order-id" class="text-warning"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>

            <div class="modal-body p-4 p-md-5" id="invoice-printable-content">
                <div class="border-bottom pb-3 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                        <div>
                            <h3 class="fw-bold text-dark mb-1"><i class="bi bi-shop me-2 text-danger"></i> BurguerNespera</h3>
                            <p class="mb-0 text-muted small">
                                <i class="bi bi-telephone-fill me-1"></i> <strong>Contacto:</strong> 934692550 &nbsp;|&nbsp;
                                <i class="bi bi-card-heading me-1"></i> <strong>NIF:</strong> 0092345BA041
                            </p>
                            <p class="mb-0 text-muted small">
                                <i class="bi bi-geo-alt-fill me-1"></i> <strong>Endereço:</strong> Benguela
                            </p>
                        </div>
                        <div class="text-md-end">
                            <span class="badge bg-dark text-warning px-3 py-2 rounded-pill fs-6"><i class="bi bi-receipt-cutoff me-1"></i> FATURA 🧾</span>
                            <div class="small text-muted mt-2">
                                <div><i class="bi bi-calendar-event me-1"></i> <strong>Pedido Realizado:</strong> <span id="inv-ordered-at">—</span></div>
                                <div><i class="bi bi-calendar-check me-1"></i> <strong>Pedido Entregue:</strong> <span id="inv-delivered-at">—</span></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-light rounded-3 p-3 mb-4 border">
                    <div class="row small">
                        <div class="col-sm-6">
                            <i class="bi bi-person-fill me-1"></i> <strong>Cliente:</strong> <span id="inv-customer">—</span>
                        </div>
                        <div class="col-sm-6 text-sm-end">
                            <i class="bi bi-telephone-fill me-1"></i> <strong>Telefone do Cliente:</strong> <span id="inv-phone">—</span>
                        </div>
                    </div>
                </div>

                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th>ID</th>
                                <th>Produto Comprado</th>
                                <th>Preço Unitário</th>
                                <th>Qtd.</th>
                                <th>Preço Total</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold" id="inv-id">—</td>
                                <td class="fw-semibold" id="inv-product">—</td>
                                <td id="inv-unit-price">—</td>
                                <td id="inv-quantity">—</td>
                                <td class="fw-bold text-success" id="inv-total-price">—</td>
                                <td>
                                    <span class="badge bg-success text-white px-3 py-2 rounded-pill" id="inv-status">ENTREGUE</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2 border-top small text-muted">
                    <span><i class="bi bi-geo-alt me-1"></i> BurguerNespera — Benguela</span>
                    <span><i class="bi bi-shield-check me-1"></i> Documento gerado no Painel de Administração</span>
                </div>
            </div>

            <div class="modal-footer bg-light rounded-bottom-4 d-flex flex-wrap justify-content-between gap-2 no-print">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i> Fechar
                </button>

                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-dark rounded-pill px-4 fw-bold" onclick="printInvoicePdf()">
                        <i class="bi bi-file-earmark-pdf-fill me-1 text-warning"></i> Imprimir / Guardar PDF
                    </button>

                    <form id="inv-deliver-form" action="" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="entregue">
                        <button type="submit" id="inv-confirm-deliver-btn" class="btn btn-success rounded-pill px-4 fw-bold">
                            <i class="bi bi-check2-circle me-1"></i> Confirmar Entrega
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function fillInvoiceModal(el) {
        const orderId = el.dataset.orderId || '—';
        const customer = el.dataset.customer || 'Cliente';
        const phone = el.dataset.phone || '—';
        const product = el.dataset.product || 'Produto';
        const unitPrice = el.dataset.unitPrice || '0,00 Kz';
        const quantity = el.dataset.quantity || '1x';
        const totalPrice = el.dataset.totalPrice || '0,00 Kz';
        const orderedAt = el.dataset.orderedAt || '—';
        const deliveredAt = el.dataset.deliveredAt || '—';
        const status = el.dataset.status || 'ENTREGUE';

        document.getElementById('inv-modal-order-id').textContent = orderId;
        document.getElementById('inv-id').textContent = orderId;
        document.getElementById('inv-customer').textContent = customer;
        document.getElementById('inv-phone').textContent = phone;
        document.getElementById('inv-product').textContent = product;
        document.getElementById('inv-unit-price').textContent = unitPrice;
        document.getElementById('inv-quantity').textContent = quantity;
        document.getElementById('inv-total-price').textContent = totalPrice;
        document.getElementById('inv-ordered-at').textContent = orderedAt;
        document.getElementById('inv-delivered-at').textContent = deliveredAt;
        document.getElementById('inv-status').textContent = status;
    }

    function openDeliverInvoiceModal(btn) {
        fillInvoiceModal(btn);

        const form = document.getElementById('inv-deliver-form');
        const confirmBtn = document.getElementById('inv-confirm-deliver-btn');
        form.action = btn.dataset.action;
        form.classList.remove('d-none');
        confirmBtn.disabled = false;

        const modal = new bootstrap.Modal(document.getElementById('invoiceModal'));
        modal.show();
    }

    function openViewInvoiceModal(btn) {
        fillInvoiceModal(btn);

        const form = document.getElementById('inv-deliver-form');
        form.classList.add('d-none');

        const modal = new bootstrap.Modal(document.getElementById('invoiceModal'));
        modal.show();
    }

    function printInvoicePdf() {
        window.print();
    }
</script>
@endsection
