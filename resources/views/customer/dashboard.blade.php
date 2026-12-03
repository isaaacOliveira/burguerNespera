@extends('layouts.app')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    body {
        background-color: #f8f9fa !important;
    }
    .nav-pills-custom .nav-link {
        color: #495057;
        font-weight: 600;
        border-radius: 50px;
        padding: 10px 22px;
        transition: all 0.2s ease;
    }
    .nav-pills-custom .nav-link.active {
        background-color: #d62300 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(214, 35, 0, 0.25);
    }
    .qty-control {
        display: inline-flex;
        align-items: center;
        border: 1px solid #dee2e6;
        border-radius: 50px;
        overflow: hidden;
        background: #fff;
    }
    .qty-btn {
        border: none;
        background: #f1f3f5;
        width: 32px;
        height: 32px;
        font-weight: bold;
        color: #212529;
        cursor: pointer;
        transition: background 0.15s;
    }
    .qty-btn:hover {
        background: #e9ecef;
    }
    .qty-input {
        width: 44px;
        text-align: center;
        border: none;
        font-weight: 700;
        font-size: 0.95rem;
        background: transparent;
    }

    /* Endereços de Entrega + Janela Curta Acima */
    .delivery-wrapper {
        position: relative;
    }
    .delivery-bar {
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 15px 20px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .delivery-bar:hover {
        border-color: #d62300;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
    }
    .delivery-arrow {
        transition: transform 0.2s ease;
        font-size: 1.1rem;
    }
    .delivery-arrow.open {
        transform: rotate(90deg);
    }
    .delivery-popover-above {
        position: absolute;
        bottom: calc(100% + 10px);
        left: 0;
        right: 0;
        background: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 16px;
        box-shadow: 0 14px 32px rgba(0, 0, 0, 0.14);
        z-index: 40;
        max-height: 270px;
        overflow-y: auto;
        padding: 14px;
    }
    .address-option-card {
        border: 1px solid #eceff1;
        border-radius: 12px;
        padding: 10px 14px;
        cursor: pointer;
        transition: all 0.15s ease;
        background: #fcfcfd;
    }
    .address-option-card:hover {
        border-color: #d62300;
        background: #fff5f5;
    }

    /* Métodos de Pagamento */
    .payment-card {
        background: #ffffff;
        border: 2px solid #e9ecef;
        border-radius: 14px;
        padding: 14px 16px;
        cursor: pointer;
        transition: all 0.2s ease;
        height: 100%;
    }
    .payment-card:hover {
        border-color: #adb5bd;
        transform: translateY(-2px);
    }
    .payment-card.selected {
        border-color: #d62300;
        background-color: #fff8f7;
        box-shadow: 0 6px 16px rgba(214, 35, 0, 0.12);
    }

    /* Resumo Final */
    .checkout-summary-bar {
        background: linear-gradient(135deg, #1f1f1f 0%, #2d2d2d 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 22px 28px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }
    .btn-finalizar {
        background-color: #ffc107;
        color: #ffffff;
        border: none;
        font-weight: 700;
        padding: 12px 32px;
        border-radius: 50px;
        font-size: 1.05rem;
        transition: all 0.2s ease;
    }
    .btn-finalizar:hover {
        background-color: #ffca2c;
        color: #ffffff;
        transform: scale(1.02);
    }

    /* Janela Pequena de Pagamento Express */
    .express-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.55);
        z-index: 1050;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .express-modal-backdrop.show {
        display: flex;
    }
    .express-modal-box {
        background: #ffffff;
        border-radius: 18px;
        max-width: 430px;
        width: 100%;
        padding: 24px;
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.25);
    }
</style>

@section('content')
@if(Auth::check() && Auth::user()->role === 'admin')
    <div class="container py-5">
        <div class="alert alert-warning shadow-sm rounded-4 p-4 text-center">
            <h4 class="fw-bold mb-2"><i class="bi bi-shield-exclamation me-2"></i> Acesso Restrito ao Cliente</h4>
            <p class="mb-3">Esta área pertence exclusivamente aos clientes. Como és Administrador, utiliza o painel de gestão.</p>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-dark rounded-pill px-4 fw-bold">
                Ir para o Painel do Admin
            </a>
        </div>
    </div>
@else
@php
    $deliveredOrders = $orders->where('status', 'entregue');
    $deliveredCount = $deliveredOrders->count();
    $deliveryAddresses = $addresses ?? collect();
    $clientId = Auth::id();
@endphp

<div class="container mb-5" data-client-id="{{ $clientId }}">
    <div class="row justify-content-center">
        <div class="col-lg-11">

            <!-- Mensagens de Sucesso ou Erro -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Alerta dinâmico para métodos indisponíveis ou feedback -->
            <div id="dynamic-feedback-alert" class="alert alert-warning alert-dismissible fade d-none shadow-sm rounded-3" role="alert">
                <i class="bi bi-info-circle-fill me-2"></i>
                <span id="dynamic-feedback-text"></span>
                <button type="button" class="btn-close" onclick="hideFeedbackAlert()" aria-label="Close"></button>
            </div>

            <!-- Cabeçalho do Dashboard do Cliente -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Painel do Cliente</h2>
                    <p class="text-muted mb-0">Olá, <strong>{{ Auth::user()->name }}</strong>! Gere os teus pedidos, entregas e dados da conta.</p>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <!-- Sineta de SMS / Notificações de Pedidos Entregues -->
                    <div class="dropdown">
                        <button class="btn btn-white bg-white border shadow-sm rounded-circle position-relative p-2" type="button" id="smsBellDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="width: 46px; height: 46px;" title="Notificações SMS de Entrega">
                            <i class="bi bi-bell-fill fs-5 text-dark"></i>
                            @if($deliveredCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">
                                    {{ $deliveredCount }}
                                </span>
                            @endif
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-3" aria-labelledby="smsBellDropdown" style="min-width: 310px; border-radius: 14px;">
                            <li class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-2">
                                <span class="fw-bold text-dark"><i class="bi bi-chat-dots-fill text-success me-1"></i> Notificações de Entrega (SMS)</span>
                                <span class="badge bg-success-subtle text-success">{{ $deliveredCount }}</span>
                            </li>
                            @if($deliveredCount > 0)
                                @foreach($deliveredOrders as $delivered)
                                    <li class="py-2 border-bottom small">
                                        <div class="fw-semibold text-dark">
                                            <i class="bi bi-check2-circle text-success me-1"></i> Pedido #{{ $delivered->id }} entregue!
                                        </div>
                                        <div class="text-muted">
                                            {{ $delivered->quantity }}x {{ $delivered->burger->name ?? 'Hambúrguer' }} — {{ $delivered->updated_at->format('d/m/Y H:i') }}
                                        </div>
                                    </li>
                                @endforeach
                            @else
                                <li class="text-center text-muted py-3 small">
                                    Nenhuma notificação de entrega no momento.
                                </li>
                            @endif
                        </ul>
                    </div>

                    <!-- Botão Adicionar Mais Pedidos -->
                    <a href="{{ route('home') }}#menu-hamburgueres" class="btn btn-warning fw-bold shadow-sm rounded-pill px-4">
                        <i class="bi bi-plus-circle-fill me-1"></i> Adicionar Mais Pedidos
                    </a>
                </div>
            </div>

            <!-- Navegação entre Painéis -->
            <ul class="nav nav-pills nav-pills-custom mb-4 gap-2" id="clientDashboardTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="orders-tab" data-bs-toggle="pill" data-bs-target="#panel-orders" type="button" role="tab" aria-controls="panel-orders" aria-selected="true">
                        <i class="bi bi-bag-check-fill me-2"></i> Meus Pedidos
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="delivered-tab" data-bs-toggle="pill" data-bs-target="#panel-delivered" type="button" role="tab" aria-controls="panel-delivered" aria-selected="false">
                        <i class="bi bi-box-seam-fill me-2"></i> Meus Pedidos Recebidos
                        @if($deliveredCount > 0)
                            <span class="badge bg-success ms-1 rounded-pill">{{ $deliveredCount }}</span>
                        @endif
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="profile-tab" data-bs-toggle="pill" data-bs-target="#panel-profile" type="button" role="tab" aria-controls="panel-profile" aria-selected="false">
                        <i class="bi bi-person-gear me-2"></i> Meu Perfil
                    </button>
                </li>
            </ul>

            <!-- Conteúdo das Abas -->
            <div class="tab-content" id="clientDashboardTabsContent">

                <!-- PAINEL 1: MEUS PEDIDOS -->
                <div class="tab-pane fade show active" id="panel-orders" role="tabpanel" aria-labelledby="orders-tab">

                    <!-- Card de Novo Item Selecionado da Página Inicial (apenas adiciona à lista local) -->
                    @if(request()->has('add_burger') && isset($selectedBurger))
                        <div class="card border-warning border-2 shadow-sm rounded-4 mb-4 bg-white" id="selected-burger-card">
                            <div class="card-body p-4">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $selectedBurger->image }}" alt="{{ $selectedBurger->name }}" class="rounded-3" style="width: 75px; height: 75px; object-fit: cover;">
                                        <div>
                                            <span class="badge bg-warning text-dark mb-1">Novo Item Selecionado</span>
                                            <h5 class="fw-bold mb-1">{{ $selectedBurger->name }}</h5>
                                            <span class="text-success fw-bold">{{ number_format($selectedBurger->price, 2, ',', '.') }} Kz / un</span>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center gap-3 mb-0">
                                        <div>
                                            <label class="form-label small fw-bold text-muted mb-1 d-block">Definir Quantidade</label>
                                            <input type="number"
                                                   id="selected-burger-qty"
                                                   value="1"
                                                   min="1"
                                                   max="50"
                                                   class="form-control fw-bold text-center"
                                                   style="width: 90px;">
                                        </div>
                                        <button type="button"
                                                class="btn btn-danger fw-bold rounded-pill px-4 py-2 mt-3"
                                                onclick="confirmSelectedBurgerToList({
                                                    burgerId: {{ $selectedBurger->id }},
                                                    name: @js($selectedBurger->name),
                                                    unitPrice: {{ (float) $selectedBurger->price }}
                                                })">
                                            <i class="bi bi-check-lg me-1"></i> Confirmar na Lista
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Tabela de Itens na Lista (Antes do Pagamento) -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-receipt-cutoff text-danger me-2"></i> Lista de Pedidos</h5>
                            <a href="{{ route('home') }}#menu-hamburgueres" class="btn btn-sm btn-outline-danger rounded-pill fw-semibold">
                                <i class="bi bi-plus-lg me-1"></i> Adicionar Outro Hambúrguer
                            </a>
                        </div>
                        <div class="card-body p-0">
                            <div id="empty-orders-box" class="text-center py-5 px-3 d-none">
                                <i class="bi bi-bag-x fs-1 text-muted d-block mb-2"></i>
                                <h5 class="text-muted mb-3">A tua lista de pedidos está vazia.</h5>
                            </div>

                            <div class="table-responsive" id="orders-table-wrapper">
                                <table class="table table-hover align-middle mb-0" id="orders-table">
                                    <thead class="table-light text-secondary text-uppercase small">
                                        <tr>
                                            <th class="ps-4">Sel.</th>
                                            <th>Item #</th>
                                            <th>Produto</th>
                                            <th>Quantidade</th>
                                            <th>Preço Total</th>
                                            <th>Data</th>
                                            <th class="text-end pe-4">Ação</th>
                                        </tr>
                                    </thead>
                                    <tbody id="orders-tbody"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- ENDEREÇOS DE ENTREGA -->
                    <div class="delivery-wrapper mb-3">
                        <div id="delivery-popover" class="delivery-popover-above d-none">
                            <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
                                <span class="fw-bold small text-dark">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> Selecionar Endereço de Entrega
                                </span>
                                <button type="button" class="btn-close btn-sm" onclick="toggleDeliveryPopover(false)"></button>
                            </div>
                            <div class="d-flex flex-column gap-2">
                                @forelse($deliveryAddresses as $addr)
                                    @php
                                        $fullLabel = "{$addr->province}, {$addr->city} — {$addr->neighborhood}, {$addr->street}";
                                    @endphp
                                    <div class="address-option-card d-flex justify-content-between align-items-center gap-2"
                                         onclick="selectDeliveryAddress(@js($fullLabel), {{ (float) $addr->price }})">
                                        <div>
                                            <div class="fw-bold text-dark small">
                                                {{ $addr->province }} • {{ $addr->city }}
                                            </div>
                                            <div class="text-muted small">
                                                {{ $addr->neighborhood }} — {{ $addr->street }}
                                            </div>
                                        </div>
                                        <span class="badge bg-success-subtle text-success fw-bold px-3 py-2 rounded-pill text-nowrap">
                                            + {{ number_format($addr->price, 2, ',', '.') }} Kz
                                        </span>
                                    </div>
                                @empty
                                    <div class="text-center text-muted small py-3">
                                        Nenhum endereço cadastrado pelo Admin no momento.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <div class="delivery-bar d-flex align-items-center justify-content-between" onclick="toggleDeliveryPopover()">
                            <div class="d-flex align-items-center gap-2">
                                <span class="fs-5"><i class="bi bi-geo-alt-fill text-danger"></i></span>
                                <div>
                                    <span class="fw-bold text-dark">Endereços de entrega</span>
                                    <div id="selected-address-text" class="small text-muted">
                                        Nenhum endereço selecionado (definido pelo Admin)
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span id="selected-freight-badge" class="badge bg-light text-dark border d-none"></span>
                                <i id="delivery-arrow-icon" class="bi bi-chevron-right delivery-arrow text-secondary"></i>
                            </div>
                        </div>
                    </div>

                    <!-- MÉTODOS DE PAGAMENTO -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-3 p-md-4">
                            <h6 class="fw-bold text-dark mb-3">
                                <i class="bi bi-cash-coin"></i> Método de Pagamento
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-2">
                                    <div id="pay-card-express" class="payment-card d-flex align-items-center justify-content-between" onclick="selectPaymentMethod('express')">
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ asset('images/pagamento/express.jpg') }}"
                                                 alt="Multicaixa Express"
                                                 class="object-fit-contain"
                                                 style="height: 40px; width: auto;">
                                        </div>
                                        <i class="bi bi-check-circle-fill text-danger d-none" id="check-express"></i>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div id="pay-card-paypay" class="payment-card d-flex align-items-center justify-content-between" onclick="selectPaymentMethod('paypay')">
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ asset('images/pagamento/paypay.jpg') }}"
                                                 alt="paypay"
                                                 class="object-fit-contain"
                                                 style="height: 40px; width: auto;">
                                        </div>
                                        <span class="badge bg-light text-muted small">Indisponível</span>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div id="pay-card-card" class="payment-card d-flex align-items-center justify-content-between" onclick="selectPaymentMethod('card')">
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ asset('images/pagamento/visa.jpg') }}"
                                                 alt="visa"
                                                 class="object-fit-contain"
                                                 style="height: 40px; width: auto;">
                                        </div>
                                        <span class="badge bg-light text-muted small">Indisponível</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- RESUMO FINAL -->
                    <div class="checkout-summary-bar d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <span class="text-uppercase small text-warning fw-bold d-block">Resumo dos Pedidos Selecionados</span>
                            <div class="d-flex align-items-baseline gap-2 mt-1">
                                <span class="text-light">Total a Pagar:</span>
                                <h2 class="fw-bold text-white mb-0" id="grand-total-display">0,00 Kz</h2>
                            </div>
                            <small class="text-secondary" id="selected-items-count">0 itens selecionados</small>
                        </div>

                        <div>
                            <button type="button" id="btn-finalizar-pedido" class="btn btn-finalizar shadow" onclick="handleFinalizarClick()">
                                <i class="bi bi-bag-check-fill me-2 text-white"></i> <span class="text-white">Finalizar Pedido</span>
                            </button>
                        </div>
                    </div>

                </div>

                <!-- PAINEL 2: MEUS PEDIDOS RECEBIDOS / ENTREGUES -->
                <div class="tab-pane fade" id="panel-delivered" role="tabpanel" aria-labelledby="delivered-tab">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0 text-dark">
                                <i class="bi bi-box-seam-fill text-success me-2"></i> Pedidos Recebidos
                            </h5>
                            <span class="badge bg-success-subtle text-success fw-semibold px-3 py-2 rounded-pill">
                                {{ $deliveredCount }} {{ $deliveredCount === 1 ? 'pedido recebido' : 'pedidos recebidos' }}
                            </span>
                        </div>
                        <div class="card-body p-0">
                            @if($deliveredOrders->isEmpty())
                                <div class="text-center py-5 px-3">
                                    <i class="bi bi-box-seam fs-1 text-muted d-block mb-2"></i>
                                    <h5 class="text-muted mb-0">Ainda não tens pedidos recebidos.</h5>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light text-secondary text-uppercase small">
                                            <tr>
                                                <th class="ps-4">Pedido #</th>
                                                <th>Produto</th>
                                                <th>Quantidade</th>
                                                <th>Preço Total</th>
                                                <th>Data</th>
                                                <th class="text-end pe-4">Estado</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($deliveredOrders as $order)
                                                @php
                                                    $unitPrice = $order->quantity > 0 ? ($order->total_price / $order->quantity) : ($order->burger->price ?? 0);
                                                @endphp
                                                <tr>
                                                    <td class="fw-bold ps-4">#{{ $order->id }}</td>
                                                    <td>
                                                        <span class="fw-semibold text-dark d-block">{{ $order->burger->name ?? 'Produto' }}</span>
                                                        <small class="text-muted">{{ number_format($unitPrice, 2, ',', '.') }} Kz cada</small>
                                                    </td>
                                                    <td><span class="fw-bold">{{ $order->quantity }}x</span></td>
                                                    <td class="fw-bold text-success">{{ number_format($order->total_price, 2, ',', '.') }} Kz</td>
                                                    <td class="text-muted small">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                                    <td class="text-end pe-4">
                                                        <span class="badge bg-success text-white px-3 py-2 rounded-pill fw-semibold text-uppercase">Entregue</span>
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

                <!-- PAINEL 3: MEU PERFIL -->
                <div class="tab-pane fade" id="panel-profile" role="tabpanel" aria-labelledby="profile-tab">
                    <div class="row justify-content-center">
                        <div class="col-md-8 col-lg-7">
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-header bg-white border-bottom py-3 px-4">
                                    <h5 class="fw-bold mb-0 text-dark">
                                        <i class="bi bi-person-vcard text-danger me-2"></i> Dados do Perfil & Contacto
                                    </h5>
                                </div>
                                <div class="card-body p-4">
                                    <form action="{{ route('profile.update') }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Nome Completo</label>
                                            <input type="text"
                                                   name="name"
                                                   class="form-control @error('name') is-invalid @enderror"
                                                   value="{{ old('name', Auth::user()->name) }}"
                                                   required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">E-mail</label>
                                            <input type="email"
                                                   name="email"
                                                   class="form-control @error('email') is-invalid @enderror"
                                                   value="{{ old('email', Auth::user()->email) }}"
                                                   required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-4">
                                            <label class="form-label fw-semibold">Número de Telefone (para entregas e SMS)</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light fw-bold">+244</span>
                                                <input type="text"
                                                       name="phone"
                                                       class="form-control @error('phone') is-invalid @enderror"
                                                       placeholder="9XX XXX XXX"
                                                       value="{{ old('phone', Auth::user()->phone ?? '') }}">
                                                @error('phone')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-danger fw-bold rounded-pill px-4">
                                            <i class="bi bi-save me-1"></i> Guardar Dados
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- JANELA PEQUENA EXPRESS -->
<div id="express-payment-modal" class="express-modal-backdrop" onclick="closeExpressModalOnBackdrop(event)">
    <div class="express-modal-box">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('images/pagamento/express.jpg') }}"
                     alt="Multicaixa Express"
                     class="object-fit-contain"
                     style="height: 40px; width: auto;">
                <h5 class="fw-bold mb-0 text-dark">Pagamento Express</h5>
            </div>
            <button type="button" class="btn-close" onclick="closeExpressModal()"></button>
        </div>

        <div class="bg-light rounded-3 p-3 mb-3 border">
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted small">Entidade:</span>
                <strong class="text-dark">10116</strong>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted small">Referência:</span>
                <strong class="text-dark">954761049</strong>
            </div>
            <div class="d-flex justify-content-between border-top pt-2 mt-2">
                <span class="text-muted small">Valor Total:</span>
                <strong class="text-success" id="express-modal-total">0,00 Kz</strong>
            </div>
        </div>

        <form id="express-proof-form" onsubmit="submitExpressProof(event)">
            <div class="mb-3">
                <label class="form-label fw-semibold small">Anexar a imagem do comprovante</label>
                <input type="file" id="express-proof-file" name="proof_image" class="form-control form-control-sm" accept="image/*" required>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <button type="button" class="btn btn-light rounded-pill px-4" onclick="closeExpressModal()">Fechar</button>
                <button type="submit" id="btn-express-pagar" class="btn btn-success fw-bold rounded-pill px-4">
                    <i class="bi bi-check2-circle me-1"></i> Pagar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const clientId = document.querySelector('[data-client-id]')?.dataset.clientId || 'guest';
    const draftStorageKey = `burguernespera_draft_list_${clientId}`;

    let draftItems = [];
    let selectedDeliveryFee = 0;
    let selectedAddressName = '';
    let selectedPaymentMethod = null;
    let currentGrandTotal = 0;

    function formatKz(value) {
        return Number(value || 0).toLocaleString('pt-PT', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }) + ' Kz';
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function showFeedbackAlert(message, type = 'warning') {
        const alertBox = document.getElementById('dynamic-feedback-alert');
        const textBox = document.getElementById('dynamic-feedback-text');
        alertBox.className = `alert alert-${type} alert-dismissible fade show shadow-sm rounded-3`;
        textBox.textContent = message;
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function hideFeedbackAlert() {
        const alertBox = document.getElementById('dynamic-feedback-alert');
        alertBox.classList.add('d-none');
        alertBox.classList.remove('show');
    }

    function saveDraftItems() {
        sessionStorage.setItem(draftStorageKey, JSON.stringify(draftItems));
    }

    function loadDraftItems() {
        try {
            const raw = sessionStorage.getItem(draftStorageKey);
            draftItems = raw ? JSON.parse(raw) : [];
            if (!Array.isArray(draftItems)) draftItems = [];
        } catch (e) {
            draftItems = [];
        }
    }

    // Adiciona o item selecionado da página inicial APENAS na lista local (não envia ao Admin)
    function confirmSelectedBurgerToList(burgerData) {
        const qtyInput = document.getElementById('selected-burger-qty');
        let qty = parseInt(qtyInput?.value, 10) || 1;
        if (qty < 1) qty = 1;
        if (qty > 99) qty = 99;

        const existingIndex = draftItems.findIndex(item => Number(item.burgerId) === Number(burgerData.burgerId));

        if (existingIndex >= 0) {
            draftItems[existingIndex].quantity = Math.min(99, Number(draftItems[existingIndex].quantity) + qty);
            draftItems[existingIndex].selected = true;
        } else {
            draftItems.push({
                draftId: `${burgerData.burgerId}-${Date.now()}`,
                burgerId: Number(burgerData.burgerId),
                name: burgerData.name,
                unitPrice: Number(burgerData.unitPrice),
                quantity: qty,
                selected: true,
                // Espaço reservado para quando o pedido for finalizado com sucesso:
                status: 'rascunho',
                completedAt: null
            });
        }

        saveDraftItems();
        renderDraftTable();

        const card = document.getElementById('selected-burger-card');
        if (card) card.remove();

        showFeedbackAlert(
            `Item "${burgerData.name}" (${qty}x) confirmado na tua lista! Seleciona os itens, o endereço e o pagamento Express para finalizar.`,
            'success'
        );
    }

    function renderDraftTable() {
        const tbody = document.getElementById('orders-tbody');
        const emptyBox = document.getElementById('empty-orders-box');
        const tableWrapper = document.getElementById('orders-table-wrapper');

        if (!tbody) return;

        if (draftItems.length === 0) {
            tbody.innerHTML = '';
            tableWrapper.classList.add('d-none');
            emptyBox.classList.remove('d-none');
            recalculateGrandTotal();
            return;
        }

        emptyBox.classList.add('d-none');
        tableWrapper.classList.remove('d-none');

        tbody.innerHTML = draftItems.map((item, idx) => {
            const rowTotal = Number(item.unitPrice) * Number(item.quantity);
            // Data só aparece após pedido realizado com sucesso
            const dateDisplay = item.completedAt ? escapeHtml(item.completedAt) : '—';

            return `
                <tr class="order-row"
                    data-draft-id="${escapeHtml(item.draftId)}"
                    data-burger-id="${Number(item.burgerId)}"
                    data-unit-price="${Number(item.unitPrice)}"
                    data-order-status="${escapeHtml(item.status || 'rascunho')}"
                    data-completed-at="${escapeHtml(item.completedAt || '')}">
                    <td class="ps-4">
                        <input type="checkbox"
                               class="form-check-input order-select-checkbox"
                               ${item.selected ? 'checked' : ''}
                               onchange="toggleItemSelection(${idx}, this.checked)">
                    </td>
                    <td class="fw-bold">#${idx + 1}</td>
                    <td>
                        <span class="fw-semibold text-dark d-block">${escapeHtml(item.name)}</span>
                        <small class="text-muted">${formatKz(item.unitPrice)} cada</small>
                    </td>
                    <td>
                        <div class="qty-control">
                            <button type="button" class="qty-btn" onclick="changeDraftQty(${idx}, -1)">-</button>
                            <input type="number"
                                   class="qty-input row-qty-input"
                                   value="${Number(item.quantity)}"
                                   min="1"
                                   max="99"
                                   onchange="setDraftQty(${idx}, this.value)">
                            <button type="button" class="qty-btn" onclick="changeDraftQty(${idx}, 1)">+</button>
                        </div>
                    </td>
                    <td class="fw-bold text-success row-total-cell" data-row-total="${rowTotal}">
                        ${formatKz(rowTotal)}
                    </td>
                    <td class="text-muted small order-date-cell">${dateDisplay}</td>
                    <td class="text-end pe-4">
                        <button type="button"
                                class="btn btn-sm btn-outline-danger px-3 rounded-pill fw-medium"
                                onclick="removeDraftItem(${idx})">
                            <i class="bi bi-trash3-fill me-1"></i> Eliminar
                        </button>
                    </td>
                </tr>
            `;
        }).join('');

        recalculateGrandTotal();
    }

    function toggleItemSelection(index, isChecked) {
        if (!draftItems[index]) return;
        draftItems[index].selected = Boolean(isChecked);
        saveDraftItems();
        recalculateGrandTotal();
    }

    function changeDraftQty(index, delta) {
        if (!draftItems[index]) return;
        let next = (parseInt(draftItems[index].quantity, 10) || 1) + delta;
        if (next < 1) next = 1;
        if (next > 99) next = 99;
        draftItems[index].quantity = next;
        saveDraftItems();
        renderDraftTable();
    }

    function setDraftQty(index, value) {
        if (!draftItems[index]) return;
        let next = parseInt(value, 10) || 1;
        if (next < 1) next = 1;
        if (next > 99) next = 99;
        draftItems[index].quantity = next;
        saveDraftItems();
        renderDraftTable();
    }

    function removeDraftItem(index) {
        if (!draftItems[index]) return;
        draftItems.splice(index, 1);
        saveDraftItems();
        renderDraftTable();
    }

    function getSelectedDraftItems() {
        return draftItems.filter(item => Boolean(item.selected));
    }

    function toggleDeliveryPopover(forceState = null) {
        const popover = document.getElementById('delivery-popover');
        const arrow = document.getElementById('delivery-arrow-icon');
        const shouldOpen = forceState !== null ? forceState : popover.classList.contains('d-none');

        if (shouldOpen) {
            popover.classList.remove('d-none');
            arrow.classList.add('open');
        } else {
            popover.classList.add('d-none');
            arrow.classList.remove('open');
        }
    }

    function selectDeliveryAddress(label, fee) {
        selectedAddressName = label;
        selectedDeliveryFee = parseFloat(fee) || 0;

        document.getElementById('selected-address-text').textContent = label;
        document.getElementById('selected-address-text').classList.remove('text-muted');
        document.getElementById('selected-address-text').classList.add('text-dark', 'fw-semibold');

        const freightBadge = document.getElementById('selected-freight-badge');
        freightBadge.textContent = 'Frete: ' + formatKz(selectedDeliveryFee);
        freightBadge.classList.remove('d-none');

        toggleDeliveryPopover(false);
        recalculateGrandTotal();
    }

    function selectPaymentMethod(method) {
        if (method === 'paypay' || method === 'card') {
            showFeedbackAlert('Método de pagamento não disponível no momento.', 'warning');
            return;
        }

        hideFeedbackAlert();
        selectedPaymentMethod = 'express';

        document.getElementById('pay-card-express').classList.add('selected');
        document.getElementById('check-express').classList.remove('d-none');
    }

    function recalculateGrandTotal() {
        const selected = getSelectedDraftItems();
        let itemsTotal = 0;
        let count = 0;

        selected.forEach(item => {
            itemsTotal += Number(item.unitPrice) * Number(item.quantity);
            count += Number(item.quantity);
        });

        const hasFreight = selectedDeliveryFee > 0 && selected.length > 0;
        currentGrandTotal = itemsTotal + (hasFreight ? selectedDeliveryFee : 0);

        document.getElementById('grand-total-display').textContent = formatKz(currentGrandTotal);

        const itemsLabel = `${count} ${count === 1 ? 'item selecionado' : 'itens selecionados'}`;
        document.getElementById('selected-items-count').textContent = hasFreight
            ? `${itemsLabel} + frete`
            : itemsLabel;
    }

    // Garante que existem itens selecionados antes de seguir para o pagamento Express
    function handleFinalizarClick() {
        const selected = getSelectedDraftItems();

        if (selected.length === 0) {
            showFeedbackAlert('Seleciona pelo menos um item na lista para seguir com o pagamento.', 'warning');
            return;
        }

        if (selectedPaymentMethod !== 'express') {
            showFeedbackAlert('Seleciona o método de pagamento Express para finalizar o pedido.', 'warning');
            return;
        }

        hideFeedbackAlert();
        document.getElementById('express-modal-total').textContent = formatKz(currentGrandTotal);
        document.getElementById('express-payment-modal').classList.add('show');
    }

    function closeExpressModal() {
        document.getElementById('express-payment-modal').classList.remove('show');
    }

    function closeExpressModalOnBackdrop(event) {
        if (event.target.id === 'express-payment-modal') {
            closeExpressModal();
        }
    }

    async function submitExpressProof(event) {
        event.preventDefault();

        // 1. Garante que há pelo menos 1 item marcado na lista
        const selected = getSelectedDraftItems();
        if (selected.length === 0) {
            closeExpressModal();
            showFeedbackAlert('Seleciona pelo menos um item na lista para seguir com o pagamento.', 'warning');
            return;
        }

        // 2. Garante que o cliente escolheu a imagem do comprovante
        const fileInput = document.getElementById('express-proof-file');
        if (!fileInput.files.length) {
            alert('Por favor, anexa a imagem do comprovante.');
            return;
        }

        // 3. Bloqueia o botão "Pagar" enquanto envia para não clicar duas vezes
        const payBtn = document.getElementById('btn-express-pagar');
        const originalBtnHtml = payBtn ? payBtn.innerHTML : '';
        if (payBtn) {
            payBtn.disabled = true;
            payBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> A enviar...';
        }

        // 4. Monta o pacote de dados (FormData) para o Laravel
        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('payment_method', 'express');
        formData.append('proof_image', fileInput.files[0]);
        formData.append('delivery_address', selectedAddressName || '');
        formData.append('delivery_fee', selectedDeliveryFee || 0);
        formData.append('items', JSON.stringify(selected.map(item => ({
            burger_id: item.burgerId,
            name: item.name,
            quantity: item.quantity,
            unit_price: item.unitPrice,
            subtotal: item.unitPrice * item.quantity
        }))));

        try {
            // 5. Envia para a rota order.checkout (OrderController@checkout)
            const response = await fetch('{{ route("order.checkout") }}', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            });

            const rawText = await response.text()

             let data= {};
                 try {
             data=JSON.parse(rawText);
                }catch (e) {
                                throw new Error( ' O servidor Respondeu Com HTML em vez de JSON (verifica se estáas autenticado e se a rota/order/chechout existe).');
                         }
                         
            if (!response.ok) {
                throw new Error(data.message || 'Não foi possível concluir o pagamento.');
            }

            // 6. Remove da lista apenas os itens que foram pagos agora
            draftItems = draftItems.filter(item => !Boolean(item.selected));
            saveDraftItems();
            renderDraftTable();

            fileInput.value = '';
            closeExpressModal();

            showFeedbackAlert(
                `${data.message} (Data/Hora: ${data.completed_at})`,
                'success'
            );
        } catch (error) {
            showFeedbackAlert(error.message || 'Erro ao enviar o comprovante.', 'danger');
        } finally {
            // 7. Reativa o botão "Pagar"
            if (payBtn) {
                payBtn.disabled = false;
                payBtn.innerHTML = originalBtnHtml;
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadDraftItems();
        renderDraftTable();
    });
</script>
@endif
@endsection
