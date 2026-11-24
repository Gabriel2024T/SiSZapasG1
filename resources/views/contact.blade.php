<x-store-layout
    title="Contacto — Zapatillas"
    :styles="['contacto.css']"
    :nav="$nav"
>
        <!-- ENCABEZADO DE CONTACTO -->
        <section class="page-hero">
            <div class="container page-hero-inner">
                <div>
                    <p class="section-kicker">ATENCIÓN AL CLIENTE</p>
                    <h1 class="page-title">Contacto y ayuda</h1>
                    <p class="page-subtitle">
                        ¿Tienes dudas sobre tallas, envíos o tu pedido? Escríbenos y te responderemos lo antes posible.
                    </p>
                </div>
                <a href="https://wa.me/{{ $contacto['whatsapp_numero'] }}?text=Hola%2C%20tengo%20una%20consulta%20sobre%20Zapatillas" target="_blank" rel="noopener" class="btn btn-whatsapp">
                    <i class="fa-brands fa-whatsapp"></i> Chatear por WhatsApp
                </a>
            </div>
        </section>

        <!-- FORMULARIO E INFORMACIÓN DE ATENCIÓN -->
        <section class="page-section">
            <div class="container contact-layout">

                <!-- Formulario -->
                <div class="contact-form-card">
                    <h2 class="contact-card-title">Envíanos un mensaje</h2>
                    <p class="contact-card-subtitle">Completa los datos y nuestro equipo te responderá por correo.</p>

                    <?php if ($mensajeExito !== ''): ?>
                        <div class="alert-success">{{ $mensajeExito }}</div>
                    <?php endif; ?>

                    <form action="{{ route('contacto.enviar') }}" method="POST" class="contact-form">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">

                        <div class="form-row">
                            <div class="form-group">
                                <label for="nombre">Nombre completo</label>
                                <input id="nombre" type="text" name="nombre" value="{{ old('nombre') }}" placeholder="Tu nombre" required>
                                <?php if ($errors->has('nombre')): ?>
                                    <div class="field-error">{{ $errors->first('nombre') }}</div>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label for="correo">Correo electrónico</label>
                                <input id="correo" type="email" name="correo" value="{{ old('correo') }}" placeholder="tu@correo.com" required>
                                <?php if ($errors->has('correo')): ?>
                                    <div class="field-error">{{ $errors->first('correo') }}</div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="asunto">Asunto</label>
                            <input id="asunto" type="text" name="asunto" value="{{ old('asunto') }}" placeholder="Ej. Consulta de talla o estado de pedido" required>
                            <?php if ($errors->has('asunto')): ?>
                                <div class="field-error">{{ $errors->first('asunto') }}</div>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label for="mensaje">Mensaje</label>
                            <textarea id="mensaje" name="mensaje" rows="5" minlength="10" placeholder="Cuéntanos en qué podemos ayudarte..." required>{{ old('mensaje') }}</textarea>
                            <?php if ($errors->has('mensaje')): ?>
                                <div class="field-error">{{ $errors->first('mensaje') }}</div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-primario">
                            Enviar mensaje <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </form>
                </div>

                <!-- Canales de atención -->
                <aside class="contact-info-column">
                    <div class="info-card info-card-dark">
                        <p class="section-kicker kicker-lima">RESPUESTA RÁPIDA</p>
                        <h3>Atención por WhatsApp</h3>
                        <p>Escríbenos directamente para confirmar disponibilidad de tallas o coordinar tu entrega.</p>
                        <a href="https://wa.me/{{ $contacto['whatsapp_numero'] }}?text=Hola%2C%20quisiera%20ayuda%20con%20una%20zapatilla" target="_blank" rel="noopener" class="btn btn-lima">
                            <i class="fa-brands fa-whatsapp"></i> {{ $contacto['whatsapp_visible'] }}
                        </a>
                    </div>

                    <div class="info-card">
                        <div class="info-row">
                            <i class="fa-regular fa-envelope"></i>
                            <div>
                                <h4>Correo de contacto</h4>
                                <a href="mailto:{{ $contacto['correo'] }}">{{ $contacto['correo'] }}</a>
                            </div>
                        </div>

                        <div class="info-row">
                            <i class="fa-regular fa-clock"></i>
                            <div>
                                <h4>Horario de atención</h4>
                                <p>{{ $contacto['horario'] }}</p>
                            </div>
                        </div>

                        <div class="info-row">
                            <i class="fa-solid fa-location-dot"></i>
                            <div>
                                <h4>{{ $contacto['ubicacion_titulo'] }}</h4>
                                <p>{{ $contacto['ubicacion_detalle'] }}</p>
                            </div>
                        </div>
                    </div>
                </aside>

            </div>
        </section>

        <!-- PREGUNTAS FRECUENTES -->
        <section class="faq-section">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="section-kicker">DUDAS COMUNES</p>
                        <h2 class="section-title">Preguntas frecuentes</h2>
                    </div>
                </div>

                <div class="faq-list">
                    <details class="faq-item" open>
                        <summary>¿Cuánto demora el envío de mi pedido?</summary>
                        <p>En Lima Metropolitana realizamos entregas entre 24 y 48 horas hábiles. Para provincias el plazo estimado es de 2 a 5 días hábiles según destino.</p>
                    </details>

                    <details class="faq-item">
                        <summary>¿Puedo cambiar la talla si no me queda bien?</summary>
                        <p>Sí. Tienes hasta 30 días calendario desde la entrega para solicitar un cambio de talla, siempre que las zapatillas estén sin uso y en su caja original.</p>
                    </details>

                    <details class="faq-item">
                        <summary>¿Qué métodos de pago aceptan?</summary>
                        <p>Puedes pagar con Yape o Plin, tarjeta de débito/crédito o efectivo contra entrega al confirmar tu compra en el carrito.</p>
                    </details>

                    <details class="faq-item">
                        <summary>¿Todas las zapatillas son originales?</summary>
                        <p>Sí, todos nuestros modelos de Nike, Jordan, Adidas, Puma y New Balance son 100% originales y cuentan con garantía ante defectos de fábrica.</p>
                    </details>
                </div>
            </div>
        </section>
</x-store-layout>
