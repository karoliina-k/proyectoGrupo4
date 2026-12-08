document.addEventListener('DOMContentLoaded', function () {
    const formRegistro = document.getElementById('form-registro');

    if (formRegistro) {
        formRegistro.addEventListener('submit', function (evento) {
            const password = document.getElementById('password').value;
            const password2 = document.getElementById('password2').value;

            if (password !== password2) {
                evento.preventDefault();
                alert('Las contraseñas no coinciden.');
            }
        });
    }
});
