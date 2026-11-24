document.addEventListener('DOMContentLoaded', function () {
    const botones = document.querySelectorAll('.auth-toggle-password');

    botones.forEach(function (boton) {
        boton.addEventListener('click', function () {
            const inputId = boton.getAttribute('data-target');
            const input = inputId ? document.getElementById(inputId) : null;
            const icono = boton.querySelector('i');

            if (!input) return;

            const oculto = input.type === 'password';
            input.type = oculto ? 'text' : 'password';
            boton.setAttribute('aria-label', oculto ? 'Ocultar contraseña' : 'Mostrar contraseña');

            if (icono) {
                icono.className = oculto ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
            }
        });
    });
});
