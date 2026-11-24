document.addEventListener('DOMContentLoaded', function () {
    const inputTalla = document.getElementById('inputTalla');
    const botonesTalla = document.querySelectorAll('.size-option-btn');
    const infoStockTalla = document.getElementById('infoStockTalla');
    const avisoStockBajo = document.getElementById('avisoStockBajo');
    const inputCantidad = document.getElementById('inputCantidad');
    const avisoExcesoStock = document.getElementById('avisoExcesoStock');
    const formAgregar = document.getElementById('formAgregarCarrito');

    if (!inputTalla || botonesTalla.length === 0) return;

    let stockTallaActual = 0;

    function validarCantidadContraStock() {
        if (!inputCantidad || !avisoExcesoStock || stockTallaActual < 1) return true;

        const valor = parseInt(inputCantidad.value || '0', 10);
        if (valor > stockTallaActual) {
            avisoExcesoStock.textContent =
                'Stock insuficiente. El stock máximo disponible en esta talla es ' + stockTallaActual + '.';
            avisoExcesoStock.hidden = false;
            return false;
        }

        avisoExcesoStock.hidden = true;
        return true;
    }

    function seleccionarTalla(boton) {
        const talla = boton.dataset.talla || '';
        const stock = parseInt(boton.dataset.stock || '0', 10);
        if (stock < 1) return;

        stockTallaActual = stock;
        inputTalla.value = talla;

        botonesTalla.forEach(function (btn) {
            btn.classList.toggle('active', btn === boton);
        });

        if (inputCantidad) {
            inputCantidad.max = String(stock);
            validarCantidadContraStock();
        }

        if (infoStockTalla) {
            infoStockTalla.textContent =
                'Stock disponible en talla ' + talla + ': ' + stock + (stock === 1 ? ' unidad' : ' unidades');
            infoStockTalla.hidden = false;
        }

        if (avisoStockBajo) {
            if (stock <= 3) {
                avisoStockBajo.textContent = 'Quedan solo ' + stock + (stock === 1 ? ' par' : ' pares') + ' en esta talla.';
                avisoStockBajo.hidden = false;
            } else {
                avisoStockBajo.hidden = true;
            }
        }
    }

    botonesTalla.forEach(function (boton) {
        boton.addEventListener('click', function () {
            seleccionarTalla(boton);
        });

        if (inputTalla.value && boton.dataset.talla === inputTalla.value) {
            seleccionarTalla(boton);
        }
    });

    if (inputCantidad) {
        inputCantidad.addEventListener('input', validarCantidadContraStock);
    }

    if (formAgregar) {
        formAgregar.addEventListener('submit', function (event) {
            if (!validarCantidadContraStock()) {
                event.preventDefault();
            }
        });
    }
});
