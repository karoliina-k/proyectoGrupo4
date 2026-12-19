// Espera hasta que se haya cargado el documento HTML
document.addEventListener('DOMContentLoaded', function () {

    // Recupera el formulario de registro o de restablecimiento
    const formulario =
        document.getElementById('form-registro') ||
        document.getElementById('form-restablecer');

    // Comprueba si existe alguno de los formularios
    if (formulario) {

        // Detecta el envío del formulario
        formulario.addEventListener('submit', function (evento) {

            // Obtiene el valor de la primera contraseña
            const password = document.getElementById('password').value;

            // Obtiene el valor de la segunda contraseña
            const password2 = document.getElementById('password2').value;

            // Comprueba los requisitos de la contraseña
            if (
                password.length < 8 ||
                !/[A-Z]/.test(password) ||
                !/[a-z]/.test(password) ||
                !/[0-9]/.test(password)
            ) {

                // Impide que se envíe el formulario
                evento.preventDefault();

                // Muestra un aviso al usuario
                alert(
                    'La contraseña debe contener al menos 8 caracteres, ' +
                    'una mayúscula, una minúscula y un número.'
                );

                // Finaliza la ejecución de la función
                return;
            }

            // Comprueba si las contraseñas son diferentes
            if (password !== password2) {

                // Impide el envío del formulario
                evento.preventDefault();

                // Informa al usuario del error
                alert('Las contraseñas no coinciden.');
            }
        });
    }
});