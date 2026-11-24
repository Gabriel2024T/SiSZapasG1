document.addEventListener('DOMContentLoaded', function () {
    const btnImprimir = document.getElementById('btnImprimirTicket');

    if (btnImprimir) {
        btnImprimir.addEventListener('click', function () {
            window.print();
        });
    }

    if (document.body.getAttribute('data-auto-print') === '1') {
        window.setTimeout(function () {
            window.print();
        }, 250);
    }
});
