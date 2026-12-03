@extends('layouts.app')

<!-- Inclusão do Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    body {
        background-color: #fcfbf9 !important;
    }
    .hero-banner {
        background-image: linear-gradient(135deg, rgba(15, 15, 15, 0.82) 0%, rgba(214, 35, 0, 0.45) 100%), url('https://images.unsplash.com/photo-1568901346375-23c9450c58cd?q=80&w=1200');
        background-size: cover;
        background-position: center;
        border-radius: 20px;
    }
    .card-burger {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        background-color: #ffffff;
        border-radius: 16px !important;
    }
    .card-burger:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.1) !important;
    }
    .burger-img-wrapper {
        position: relative;
        overflow: hidden;
        height: 240px;
    }
    .burger-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .card-burger:hover .burger-img-wrapper img {
        transform: scale(1.05);
    }
    .price-badge {
        background-color: #fff3cd;
        color: #856404;
        font-weight: 800;
        padding: 6px 14px;
        border-radius: 50px;
        display: inline-block;
    }
    .btn-burger-prime {
        background-color: #d62300 !important;
        color: #ffffff !important;
        border: none;
        transition: all 0.2s ease;
    }
    .btn-burger-prime:hover {
        background-color: #b51c00 !important;
        transform: scale(1.01);
    }

    /* Botão Flutuante do WhatsApp */
    .whatsapp-float {
        position: fixed;
        width: 60px;
        height: 60px;
        bottom: 90px;
        right: 20px;
        background-color: #25d366;
        color: #fff;
        border-radius: 50%;
        text-align: center;
        font-size: 30px;
        box-shadow: 0px 4px 10px rgba(0,0,0,0.3);
        z-index: 100;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: transform 0.3s ease;
    }
    .whatsapp-float:hover {
        transform: scale(1.1);
        color: #fff;
    }

    /* Botão Voltar ao Topo */
    #backToTop {
        position: fixed;
        width: 45px;
        height: 45px;
        bottom: 30px;
        right: 27px;
        background-color: #333333;
        color: #ffffff;
        border: none;
        border-radius: 50%;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        box-shadow: 0px 2px 8px rgba(0,0,0,0.2);
        z-index: 99;
        cursor: pointer;
        transition: background-color 0.3s;
    }
    #backToTop:hover {
        background-color: #d62300;
    }
</style>

@section('content')
<div class="container mb-5">
    <!-- Banner Principal Premium -->
    <div class="p-5 mb-5 text-white text-center shadow hero-banner">
        <span class="badge bg-warning text-dark text-uppercase fw-bold px-3 py-2 rounded-pill mb-3">
            <i class="bi bi-star-fill me-1"></i> Sabor Artesanal de Verdade
        </span>
        <h1 class="display-4 fw-bold text-white mb-3">Os Melhores Hambúrgueres Artesanais</h1>
        <p class="fs-5 text-light mb-4">Escolhe o teu favorito, ajusta a quantidade no teu painel e recebe quentinho em casa!</p>
        <a href="#menu-hamburgueres" class="btn btn-warning btn-lg fw-bold rounded-pill px-4 shadow-sm">
            <i class="bi bi-arrow-down-circle-fill me-2"></i> Ver Cardápio
        </a>
    </div>

    <!-- Lista de Produtos Dinâmicos -->
    <div id="menu-hamburgueres" class="d-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center">
            <div class="bg-danger p-2 rounded-3 text-white me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 44px; height: 44px;">
                <i class="bi bi-fire fs-4"></i>
            </div>
            <div>
                <h2 class="fw-bold text-dark mb-0" style="font-family: 'Arial Black', Gadget, sans-serif;">Nossos Hambúrgueres</h2>
                <small class="text-muted">Clica em "Fazer Pedido" para escolher a quantidade e acompanhamentos no teu painel</small>
            </div>
        </div>
        @auth
            <a href="{{ url('/dashboard') }}" class="btn btn-outline-dark rounded-pill fw-semibold d-none d-md-inline-flex align-items-center">
                <i class="bi bi-bag-check-fill me-2 text-danger"></i> Ir para Meus Pedidos
            </a>
        @endauth
    </div>

    <div class="row">
        @if(isset($burgers) && count($burgers) > 0)
            @foreach($burgers as $burger)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0 overflow-hidden card-burger">
                        <div class="burger-img-wrapper">
                            <img src="{{ $burger->image }}" alt="{{ $burger->name }}">
                        </div>
                        <div class="card-body d-flex flex-column p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title fw-bold text-dark fs-4 mb-0">{{ $burger->name }}</h5>
                            </div>
                            <p class="card-text text-muted flex-grow-1 fs-6 mb-3">{{ $burger->description }}</p>

                            <!-- Preço Unitário -->
                            <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                                <div>
                                    <small class="text-muted d-block">Preço unitário</small>
                                    <span class="fs-4 fw-bold text-success">{{ number_format($burger->price, 2, ',', '.') }} Kz</span>
                                </div>
                                <span class="price-badge small">
                                    <i class="bi bi-clock me-1"></i> 20-30 min
                                </span>
                            </div>

                            <!-- Redireciona para o Dashboard do Cliente com o produto selecionado para definir quantidade -->
                            @auth
                                <div class="mt-3">
                                    <a href="{{ url('/dashboard?add_burger=' . $burger->id) }}" class="btn btn-burger-prime w-100 fw-bold shadow-sm py-2.5 rounded-pill text-uppercase">
                                        <i class="bi bi-bag-plus-fill me-2"></i> Fazer Pedido
                                    </a>
                                </div>
                            @else
                                <div class="mt-3">
                                    <a href="{{ route('login') }}" class="btn btn-outline-secondary w-100 fw-bold py-2.5 rounded-pill text-uppercase">
                                        <i class="bi bi-box-arrow-in-right me-2"></i> Iniciar sessão para pedir
                                    </a>
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-12 text-center py-5">
                <div class="card border-0 shadow-sm p-5 bg-white rounded-3">
                    <p class="text-muted fs-5 mb-0"><i class="bi bi-exclamation-circle-fill text-warning me-2"></i> Nenhum hambúrguer disponível no momento. Volte mais tarde!</p>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Botão Flutuante do WhatsApp -->
<a href="https://wa.me/244934692550?text=Ol%C3%A1%21+Gostaria+de+fazer+um+pedido+de+hamb%C3%BArguer." class="whatsapp-float" target="_blank" title="Fale Connosco no WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>

<!-- Botão Seta para Cima (Voltar ao Topo) -->
<button id="backToTop" title="Voltar ao topo">
    <i class="bi bi-arrow-up-short"></i>
</button>

<!-- Rodapé Profissional da Hamburgueria -->
<footer class="bg-dark text-white pt-5 pb-4 mt-5 border-top border-warning border-3">
    <div class="container text-center text-md-start">
        <div class="row">
            <div class="col-md-4 col-lg-4 col-xl-3 mx-auto mb-4">
                <h5 class="text-warning fw-bold text-uppercase mb-4"><i class="bi bi-egg-fried me-2"></i> BurguerNêspera</h5>
                <p class="text-secondary">Os melhores ingredientes artesanais preparados com a máxima qualidade diretamente para a sua mesa.</p>
            </div>
            <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-4">
                <h5 class="text-uppercase fw-bold text-warning mb-4"><i class="bi bi-clock me-2"></i> Horário de Atendimento</h5>
                <p class="text-secondary mb-1">Segunda a Sábado: 08:00h às 22:00h</p>
                <p class="text-secondary">Domingos: 08:00h às 21:00h</p>
            </div>
            <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
                <h5 class="text-uppercase fw-bold text-warning mb-4"><i class="bi bi-telephone-outbound me-2"></i> Call Center & Apoio</h5>
                <p class="text-secondary"><i class="bi bi-geo-alt-fill me-2"></i> Benguela, Angola</p>
                <p class="text-secondary"><i class="bi bi-whatsapp me-2"></i> +244 934 692 550</p>
            </div>
        </div>
        <hr class="bg-secondary my-4">
        <div class="row align-items-center">
            <div class="col-md-12 text-center">
                <p class="text-secondary mb-0">&copy; {{ date('Y') }} BurguerNêspera - Todos os direitos reservados.</p>
            </div>
        </div>
    </div>
</footer>

<script>
    const backToTopBtn = document.getElementById("backToTop");

    window.onscroll = function() {
        if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
            backToTopBtn.style.display = "flex";
        } else {
            backToTopBtn.style.display = "none";
        }
    };

    backToTopBtn.addEventListener("click", function() {
        window.scrollTo({ top: 0, behavior: "smooth" });
    });
</script>
@endsection
