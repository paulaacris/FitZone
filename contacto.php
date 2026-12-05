<?php
$currentPage = 'contacto';
require_once __DIR__ . '/includes/header.php';
?>

<main class="container">
    <!-- Cabecera de contacto -->
    <section class="page-header">
        <h1>Contacto y Prueba Gratuita</h1>
        <p>¿Quieres probar una clase o consultar sobre nuestros planes? Escríbenos y guardaremos tu solicitud.</p>
    </section>

    <section class="section contact-grid">
        <!-- Datos de ubicación y horarios -->
        <article class="card">
            <h2>Información del Club</h2>
            <p>Visítanos en el centro de Palma para conocer nuestras salas de entrenamiento.</p>
            <ul>
                <li><strong>Dirección:</strong> Universitat de les Illes Balears, Palma</li>
                <li><strong>Teléfono:</strong> +34 971 000 000</li>
                <li><strong>Correo:</strong> info@fitzone-club.es</li>
            </ul>

            <h3>Horario de apertura</h3>
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th scope="col">Días</th>
                        <th scope="col">Horario</th>
                        <th scope="col">Servicios</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Lunes a Viernes</td>
                        <td>06:30 - 22:30</td>
                        <td>Sala y clases dirigidas</td>
                    </tr>
                    <tr>
                        <td>Sábados</td>
                        <td>08:00 - 20:00</td>
                        <td>Sala y clases matinales</td>
                    </tr>
                    <tr>
                        <td>Domingos y festivos</td>
                        <td>08:00 - 20:00</td>
                        <td>Sala libre y zona spa</td>
                    </tr>
                </tbody>
            </table>
        </article>

        <!-- Formulario enviado por Fetch API a api/contacto.php -->
        <article class="card">
            <h2>Envíanos un mensaje</h2>
            <form id="form-contacto" novalidate>
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" placeholder="Ej. Laura Gómez" required>

                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" placeholder="laura@ejemplo.es" required>

                <label for="asunto">Asunto</label>
                <select id="asunto" name="asunto" required>
                    <option value="">Selecciona un motivo...</option>
                    <option value="Pase de prueba gratuito">Pase de prueba gratuito</option>
                    <option value="Información sobre planes">Información sobre planes</option>
                    <option value="Consulta de clases dirigidas">Consulta de clases dirigidas</option>
                </select>

                <label for="mensaje">Mensaje</label>
                <textarea id="mensaje" name="mensaje" rows="4" placeholder="Cuéntanos tus objetivos..." required></textarea>

                <button type="submit" id="btn-enviar-contacto" class="btn btn-primary">Enviar Mensaje</button>
                <p id="contacto-feedback" role="status" aria-live="polite"></p>
            </form>
        </article>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
