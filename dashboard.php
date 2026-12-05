<?php
$currentPage = 'dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<main class="container">
    <!-- Cabecera de la página del dashboard -->
    <section class="page-header">
        <h1>Dashboard de Datos</h1>
        <p>Ocupación de clases, asistencia frente al clima y distribución de socios.</p>
    </section>

    <section class="section">
        <!-- Vuelve a pedir los datos a PHP con Fetch API -->
        <div class="filter-bar">
            <label for="filtro-dashboard">Filtrar por categoría:</label>
            <select id="filtro-dashboard">
                <option value="todas">Todas las categorías</option>
                <option value="Cardio">Cardio</option>
                <option value="Fuerza">Fuerza</option>
                <option value="Cuerpo y Mente">Cuerpo y Mente</option>
            </select>
        </div>

        <!-- Cuadrícula de visualizaciones -->
        <div class="dashboard-grid">
            <article class="card">
                <h2>Ocupación media por clase</h2>
                <div id="grafico-clases" class="chart-box"></div>
            </article>

            <article class="card card-wide">
                <h2>Asistencia y temperatura en Palma</h2>
                <p>Temperatura media mensual (API externa Open-Meteo) frente a la asistencia a clases.</p>
                <div id="grafico-clima" class="chart-box"></div>
            </article>

            <article class="card">
                <h2>Socios por plan</h2>
                <div id="grafico-planes" class="chart-box"></div>
            </article>

            <article class="card">
                <h2>Ingresos por plan</h2>
                <table class="schedule-table">
                    <thead>
                        <tr>
                            <th scope="col">Plan</th>
                            <th scope="col">Precio</th>
                            <th scope="col">Socios</th>
                            <th scope="col">Ingresos/mes</th>
                        </tr>
                    </thead>
                    <tbody id="tabla-planes"></tbody>
                </table>
            </article>
        </div>

        <!-- Mensaje de error si falla alguna petición -->
        <p id="dashboard-error" class="is-error" role="alert"></p>
    </section>
</main>

<!-- Highcharts y su módulo de accesibilidad -->
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<script src="js/dashboard.js"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
