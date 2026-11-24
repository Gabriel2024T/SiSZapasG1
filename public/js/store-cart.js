document.addEventListener('DOMContentLoaded', function () {
    const btnMostrarCheckout = document.getElementById('btnMostrarCheckout');
    const btnCancelarCheckout = document.getElementById('btnCancelarCheckout');
    const formularioCheckout = document.getElementById('formularioCheckout');
    const btnConfirmarPedido = document.getElementById('btnConfirmarPedido');
    const formVaciar = document.getElementById('formVaciarCarrito');

    // Mostrar y ocultar formulario de entrega
    if (btnMostrarCheckout && formularioCheckout) {
        btnMostrarCheckout.addEventListener('click', function () {
            formularioCheckout.hidden = false;
            btnMostrarCheckout.hidden = true;
            formularioCheckout.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    }

    if (btnCancelarCheckout && formularioCheckout && btnMostrarCheckout) {
        btnCancelarCheckout.addEventListener('click', function () {
            formularioCheckout.hidden = true;
            btnMostrarCheckout.hidden = false;
        });
    }

    // Confirmar antes de vaciar el carrito
    if (formVaciar) {
        formVaciar.addEventListener('submit', function (event) {
            if (!window.confirm('¿Vaciar el carrito?')) {
                event.preventDefault();
            }
        });
    }

    // Cambio automático entre campos de Boleta y Factura
    const radiosComprobante = document.querySelectorAll('input[name="tipo_comprobante"]');
    const camposBoleta = document.getElementById('camposBoleta');
    const camposFactura = document.getElementById('camposFactura');
    const opcionesVisuales = document.querySelectorAll('.comprobante-option');

    function actualizarCamposComprobante() {
        const seleccionado = document.querySelector('input[name="tipo_comprobante"]:checked');
        const tipo = seleccionado ? seleccionado.value : 'boleta';
        const esFactura = tipo === 'factura';

        if (camposBoleta) {
            camposBoleta.hidden = esFactura;
            camposBoleta.querySelectorAll('input').forEach(function (input) {
                input.disabled = esFactura;
                input.required = !esFactura;
            });
        }

        if (camposFactura) {
            camposFactura.hidden = !esFactura;
            camposFactura.querySelectorAll('input').forEach(function (input) {
                input.disabled = !esFactura;
                input.required = esFactura;
            });
        }

        opcionesVisuales.forEach(function (label) {
            label.classList.toggle('active', label.getAttribute('data-comprobante-label') === tipo);
        });
    }

    if (radiosComprobante.length > 0) {
        radiosComprobante.forEach(function (radio) {
            radio.addEventListener('change', actualizarCamposComprobante);
        });
        actualizarCamposComprobante();
    }

    // Solo permitir dígitos en DNI, RUC y celular
    ['dni', 'ruc', 'telefono'].forEach(function (id) {
        const input = document.getElementById(id);
        if (!input) return;
        input.addEventListener('input', function () {
            input.value = input.value.replace(/\D/g, '');
        });
    });

    // Evitar doble clic en "Confirmar pedido"
    if (formularioCheckout && btnConfirmarPedido) {
        let enviando = false;
        formularioCheckout.addEventListener('submit', function (event) {
            if (enviando) {
                event.preventDefault();
                return;
            }
            enviando = true;
            btnConfirmarPedido.disabled = true;
            btnConfirmarPedido.textContent = 'Procesando pedido...';
        });
    }
});
