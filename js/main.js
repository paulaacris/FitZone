/**
 * JavaScript básico de FitZone:
 * - Menú móvil
 * - Filtro de clases en clases.php
 * - Envío del formulario de contacto con Fetch API
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Menú móvil
    const toggle = document.getElementById('nav-toggle');
    const nav = document.getElementById('nav-principal');
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            const abierto = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', abierto ? 'true' : 'false');
        });
    }

    // 2. Filtro en clases.php
    const selectorClases = document.getElementById('filtro-clases');
    const tarjetas = document.querySelectorAll('.card[data-categoria]');
    if (selectorClases && tarjetas.length) {
        selectorClases.addEventListener('change', function () {
            const categoria = selectorClases.value;
            tarjetas.forEach(function (card) {
                const visible = categoria === 'todas' || card.dataset.categoria === categoria;
                card.style.display = visible ? '' : 'none';
            });
        });
    }

    // 3. Formulario de contacto con Fetch API
    const form = document.getElementById('form-contacto');
    const feedback = document.getElementById('contacto-feedback');
    const btnEnviar = document.getElementById('btn-enviar-contacto');
    if (form && feedback && btnEnviar) {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            feedback.textContent = '';
            feedback.className = '';

            if (!form.checkValidity()) {
                feedback.textContent = 'Completa todos los campos con un correo válido.';
                feedback.classList.add('is-error');
                return;
            }

            btnEnviar.disabled = true;
            btnEnviar.textContent = 'Enviando...';

            try {
                const respuesta = await fetch('api/contacto.php', {
                    method: 'POST',
                    body: new FormData(form)
                });
                const datos = await respuesta.json();

                if (!respuesta.ok || !datos.ok) {
                    throw new Error(datos.error || 'Error al enviar el mensaje.');
                }

                feedback.textContent = datos.mensaje;
                feedback.classList.add('is-success');
                form.reset();
            } catch (error) {
                feedback.textContent = error.message;
                feedback.classList.add('is-error');
            } finally {
                btnEnviar.disabled = false;
                btnEnviar.textContent = 'Enviar Mensaje';
            }
        });
    }
});
