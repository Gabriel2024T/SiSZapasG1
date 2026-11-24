<!-- A. BARRA SUPERIOR -->
<div class="banner">
    <div class="container banner-inner">
        <span><i class="fa-solid fa-truck-fast"></i> Envío gratis en compras desde S/ 299</span>
        <span class="separador">·</span>
        <span><i class="fa-solid fa-rotate"></i> Cambios fáciles hasta en 30 días</span>
        <span class="separador solo-pc">·</span>
        <span class="solo-pc"><i class="fa-solid fa-shield-halved"></i> Zapatillas 100% originales</span>
    </div>
</div>

<!-- B. HEADER PRINCIPAL -->
<header class="main-header" id="mainHeader">
    <div class="container header-inner">
        <a href="{{ route('home') }}" class="logo">ZAPATILLAS<span>.</span></a>

        <nav class="main-nav" id="mainNav">
            <a href="{{ route('home') }}" class="nav-link {{ ($paginaActiva ?? '') === 'inicio' ? 'active' : '' }}">Inicio</a>
            <a href="{{ route('tienda') }}" class="nav-link {{ ($paginaActiva ?? '') === 'catalogo' ? 'active' : '' }}">Catálogo</a>
            <a href="{{ route('tienda.marcas') }}" class="nav-link {{ ($paginaActiva ?? '') === 'marcas' ? 'active' : '' }}">Marcas</a>
            <a href="{{ route('ofertas') }}" class="nav-link ofertas {{ ($paginaActiva ?? '') === 'ofertas' ? 'active' : '' }}">Ofertas</a>
            <a href="{{ route('contacto') }}" class="nav-link {{ ($paginaActiva ?? '') === 'contacto' ? 'active' : '' }}">Contacto</a>
        </nav>

        <div class="header-actions">
            <form action="{{ route('tienda') }}" method="GET" class="search-form" id="searchForm">
                <button type="submit" class="search-btn" aria-label="Buscar">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
                <input
                    type="search"
                    name="search"
                    value="{{ $searchQuery ?? '' }}"
                    class="search-input"
                    placeholder="Buscar..."
                >
            </form>

            <button type="button" class="icon-btn mobile-search-btn" id="searchToggle" aria-label="Buscar">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>

            <a href="{{ $accountUrl }}" class="icon-btn">
                <i class="fa-regular fa-user"></i>
                <span class="action-text">{{ $accountLabel }}</span>
            </a>

            <a href="{{ route('carrito') }}" class="icon-btn cart-btn" aria-label="Carrito">
                <i class="fa-solid fa-bag-shopping"></i>
                <span class="cart-badge">{{ $cartCount }}</span>
            </a>

            <button type="button" class="menu-toggle" id="menuToggle" aria-label="Menú">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </div>
</header>
