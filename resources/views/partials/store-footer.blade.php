<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="footer-top">
            <a href="{{ route('home') }}" class="footer-logo">ZAPATILLAS<span>.</span></a>

            <p class="footer-motto">
                {{ $contacto['lema_footer'] ?? 'Muévete con intención. Todo empieza por tus pies.' }}
            </p>

            <div class="footer-admin">
                <a href="{{ $footerAdminUrl }}">
                    {{ $footerAdminLabel }} <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
            </div>
        </div>

        <div class="footer-bottom">
            <span>© {{ date('Y') }} ZAPATILLAS. {{ $contacto['ciudad_footer'] ?? 'Lima, Perú' }}.</span>
            <span>Hecho para acompañarte.</span>
            <div class="footer-links">
                <a href="{{ route('tienda') }}">Catálogo</a>
                <span>·</span>
                <a href="{{ route('tienda.marcas') }}">Marcas</a>
                <span>·</span>
                <a href="{{ route('ofertas') }}">Ofertas</a>
                <span>·</span>
                <a href="{{ route('carrito') }}">Carrito</a>
                <span>·</span>
                <a href="{{ route('contacto') }}">Contacto</a>
            </div>
        </div>
    </div>
</footer>
