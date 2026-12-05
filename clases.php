<?php
$currentPage = 'clases';
require_once __DIR__ . '/includes/header.php';
?>

<main class="container">
    <!-- Cabecera de la página de clases -->
    <section class="page-header">
        <h1>Clases Dirigidas</h1>
        <p>Seis disciplinas adaptadas a cada objetivo. Filtra por categoría para planificar tu semana.</p>
    </section>

    <section class="section">
        <!-- Selector para filtrar las tarjetas con JS -->
        <div class="filter-bar">
            <label for="filtro-clases">Filtrar por categoría:</label>
            <select id="filtro-clases">
                <option value="todas">Todas las categorías</option>
                <option value="Cardio">Cardio</option>
                <option value="Fuerza">Fuerza</option>
                <option value="Cuerpo y Mente">Cuerpo y Mente</option>
            </select>
        </div>

        <!-- Cuadrícula de clases disponibles -->
        <div class="cards-grid">
            <article class="card" data-categoria="Cardio">
                <p class="tag tag-cardio">Cardio · Máx. 25 plazas</p>
                <h2>Spinning</h2>
                <p>Ciclismo indoor de alta intensidad alternando intervalos de montaña y sprint.</p>
                <p class="meta">Lunes y Miércoles · 18:30 (45 min)</p>
            </article>

            <article class="card" data-categoria="Fuerza">
                <p class="tag tag-fuerza">Fuerza · Máx. 20 plazas</p>
                <h2>CrossFit</h2>
                <p>Circuitos funcionales de alta intensidad con halterofilia, calistenia y cardio.</p>
                <p class="meta">Martes y Jueves · 19:30 (60 min)</p>
            </article>

            <article class="card" data-categoria="Fuerza">
                <p class="tag tag-fuerza">Fuerza · Máx. 30 plazas</p>
                <h2>BodyPump</h2>
                <p>Entrenamiento con barra y discos para tonificar todo el cuerpo al ritmo musical.</p>
                <p class="meta">Lunes, Miércoles y Viernes · 10:00 (55 min)</p>
            </article>

            <article class="card" data-categoria="Cuerpo y Mente">
                <p class="tag tag-mente">Cuerpo y Mente · Máx. 18 plazas</p>
                <h2>Yoga</h2>
                <p>Secuencias de Vinyasa y respiración consciente para ganar flexibilidad y calma.</p>
                <p class="meta">Martes y Jueves · 09:00 (60 min)</p>
            </article>

            <article class="card" data-categoria="Cuerpo y Mente">
                <p class="tag tag-mente">Cuerpo y Mente · Máx. 16 plazas</p>
                <h2>Pilates</h2>
                <p>Fortalecimiento profundo del core, alineación de espalda y control postural.</p>
                <p class="meta">Miércoles y Viernes · 17:30 (50 min)</p>
            </article>

            <article class="card" data-categoria="Cardio">
                <p class="tag tag-cardio">Cardio · Máx. 28 plazas</p>
                <h2>Zumba</h2>
                <p>Coreografías dinámicas de baile fitness para quemar energía en grupo.</p>
                <p class="meta">Viernes y Sábados · 11:30 (50 min)</p>
            </article>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
