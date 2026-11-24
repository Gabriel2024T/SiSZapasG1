document.addEventListener('DOMContentLoaded', function () {
    const header = document.getElementById('mainHeader');
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('mainNav');
    const searchToggle = document.getElementById('searchToggle');
    const searchForm = document.getElementById('searchForm');

    // 1. Sombra del header al hacer scroll
    window.addEventListener('scroll', function () {
        if (header) {
            header.classList.toggle('scrolled', window.scrollY > 12);
        }
    });

    // 2. Menú móvil
    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', function () {
            const abierto = mainNav.classList.toggle('open');
            if (searchForm) searchForm.classList.remove('open');
            menuToggle.innerHTML = abierto
                ? '<i class="fa-solid fa-xmark"></i>'
                : '<i class="fa-solid fa-bars"></i>';
        });

        mainNav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                mainNav.classList.remove('open');
                menuToggle.innerHTML = '<i class="fa-solid fa-bars"></i>';
            });
        });
    }

    // 3. Buscador móvil
    if (searchToggle && searchForm) {
        searchToggle.addEventListener('click', function () {
            const abierto = searchForm.classList.toggle('open');
            if (mainNav) mainNav.classList.remove('open');
            if (abierto) {
                const input = searchForm.querySelector('input');
                if (input) input.focus();
            }
        });
    }

    // 4. Carrusel principal de banners publicitarios (Inicio)
    const heroCarousel = document.getElementById('heroCarousel');

    if (heroCarousel) {
        const heroSlides = Array.from(heroCarousel.querySelectorAll('.hero-slide'));
        const heroDots = Array.from(heroCarousel.querySelectorAll('.hero-dot'));
        const heroPrev = document.getElementById('heroPrev');
        const heroNext = document.getElementById('heroNext');

        if (heroSlides.length > 1) {
            let indiceActual = 0;
            let temporizador = null;
            let pausadoPorInteraccion = false;

            function detenerAuto() {
                if (temporizador) {
                    window.clearTimeout(temporizador);
                    temporizador = null;
                }
            }

            function programarSiguiente() {
                detenerAuto();
                if (pausadoPorInteraccion) return;

                const seg = parseInt(heroSlides[indiceActual].dataset.duration || '5', 10);
                const ms = Math.max(2, isNaN(seg) ? 5 : seg) * 1000;
                temporizador = window.setTimeout(function () {
                    irASlide(indiceActual + 1, false);
                }, ms);
            }

            function irASlide(nuevoIndice, fueManual) {
                indiceActual = (nuevoIndice + heroSlides.length) % heroSlides.length;

                heroSlides.forEach(function (slide, i) {
                    const activo = i === indiceActual;
                    slide.classList.toggle('active', activo);
                    slide.setAttribute('aria-hidden', activo ? 'false' : 'true');
                });

                heroDots.forEach(function (dot, i) {
                    const activo = i === indiceActual;
                    dot.classList.toggle('active', activo);
                    dot.setAttribute('aria-selected', activo ? 'true' : 'false');
                });

                if (fueManual) {
                    pausadoPorInteraccion = true;
                    detenerAuto();
                } else {
                    programarSiguiente();
                }
            }

            if (heroPrev) {
                heroPrev.addEventListener('click', function () {
                    irASlide(indiceActual - 1, true);
                });
            }

            if (heroNext) {
                heroNext.addEventListener('click', function () {
                    irASlide(indiceActual + 1, true);
                });
            }

            heroDots.forEach(function (dot) {
                dot.addEventListener('click', function () {
                    const destino = parseInt(dot.dataset.slide || '0', 10);
                    irASlide(destino, true);
                });
            });

            // Pausar al pasar el cursor o enfocar; reanudar al salir si no se pausó manualmente
            heroCarousel.addEventListener('mouseenter', detenerAuto);
            heroCarousel.addEventListener('mouseleave', function () {
                if (!pausadoPorInteraccion) {
                    programarSiguiente();
                }
            });

            // Soporte táctil para deslizar con el dedo en celulares
            let inicioX = 0;
            heroCarousel.addEventListener('touchstart', function (event) {
                inicioX = event.touches[0].clientX;
                detenerAuto();
            }, { passive: true });

            heroCarousel.addEventListener('touchend', function (event) {
                const finX = event.changedTouches[0].clientX;
                const diferencia = inicioX - finX;
                if (Math.abs(diferencia) > 40) {
                    irASlide(diferencia > 0 ? indiceActual + 1 : indiceActual - 1, true);
                } else if (!pausadoPorInteraccion) {
                    programarSiguiente();
                }
            }, { passive: true });

            programarSiguiente();
        }
    }

    // 5. Slider del banner promocional (Inicio)
    const slides = document.querySelectorAll('#promoSlider .promo-slide');
    const prevBtn = document.getElementById('promoPrev');
    const nextBtn = document.getElementById('promoNext');
    const counter = document.getElementById('promoCounter');

    if (slides.length > 0) {
        let actual = 0;

        function mostrarSlide(nuevoIndice) {
            actual = (nuevoIndice + slides.length) % slides.length;
            slides.forEach(function (slide, i) {
                slide.classList.toggle('active', i === actual);
            });
            if (counter) {
                counter.textContent = '0' + (actual + 1) + ' — 0' + slides.length;
            }
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                mostrarSlide(actual - 1);
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                mostrarSlide(actual + 1);
            });
        }

        setInterval(function () {
            mostrarSlide(actual + 1);
        }, 6500);
    }

    // 6. Carrusel horizontal reutilizable (Marcas y Categorías)
    document.querySelectorAll('.brand-carousel').forEach(function (carousel) {
        const track = carousel.querySelector('.brand-carousel-track');
        const btnPrev = carousel.querySelector('.brand-carousel-prev');
        const btnNext = carousel.querySelector('.brand-carousel-next');

        if (!track || !btnPrev || !btnNext) return;

        function actualizarFlechas() {
            const maxScroll = track.scrollWidth - track.clientWidth;
            btnPrev.disabled = track.scrollLeft <= 2;
            btnNext.disabled = track.scrollLeft >= maxScroll - 2;
        }

        function desplazar(direccion) {
            const tarjeta = track.firstElementChild;
            const paso = tarjeta ? tarjeta.offsetWidth + 16 : 260;
            track.scrollBy({ left: direccion * paso, behavior: 'smooth' });
        }

        btnPrev.addEventListener('click', function () {
            desplazar(-1);
        });

        btnNext.addEventListener('click', function () {
            desplazar(1);
        });

        // Arrastre horizontal con mouse sin interferir con el clic normal en tarjetas
        let arrastrando = false;
        let movio = false;
        let inicioX = 0;
        let scrollInicial = 0;

        track.addEventListener('mousedown', function (event) {
            arrastrando = true;
            movio = false;
            inicioX = event.pageX;
            scrollInicial = track.scrollLeft;
        });

        window.addEventListener('mousemove', function (event) {
            if (!arrastrando) return;
            const delta = event.pageX - inicioX;
            if (Math.abs(delta) > 6) {
                movio = true;
                track.scrollLeft = scrollInicial - delta;
            }
        });

        window.addEventListener('mouseup', function () {
            arrastrando = false;
        });

        track.addEventListener('click', function (event) {
            if (movio) {
                event.preventDefault();
                movio = false;
            }
        });

        track.addEventListener('scroll', actualizarFlechas);
        window.addEventListener('resize', actualizarFlechas);
        actualizarFlechas();
    });
});
