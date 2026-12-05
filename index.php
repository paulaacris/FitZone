<?php
$currentPage = 'inicio';
require_once __DIR__ . '/includes/header.php';
?>

<main class="container">
    <!-- Sección principal con imagen de fondo -->
    <section class="hero">
        <h1>ENTRENA CON <span class="text-accent">PROPÓSITO</span>, MIDE TU PROGRESO</h1>
        <p>
            Combina fuerza, cardio y bienestar en un club diseñado para superarte cada semana.
            Consulta la asistencia y evolución de nuestras clases en tiempo real.
        </p>
        <div class="acciones">
            <a href="contacto.php" class="btn btn-primary">Únete ahora</a>
            <a href="dashboard.php" class="btn btn-secondary">Ver Dashboard</a>
        </div>
    </section>

    <!-- Áreas de entrenamiento -->
    <section class="section">
        <h2>Áreas de entrenamiento</h2>
        <p>Tres pilares diseñados para adaptarse a tu ritmo y nivel físico.</p>

        <div class="cards-grid">
            <article class="card">
                <h3>Spinning y Zumba</h3>
                <p>Sesiones de alta energía para potenciar tu resistencia cardiovascular y quemar calorías.</p>
                <a href="clases.php" class="card-link">Ver clases &rarr;</a>
            </article>

            <article class="card">
                <h3>CrossFit y BodyPump</h3>
                <p>Entrenamiento funcional y levantamiento con barra guiado por entrenadores certificados.</p>
                <a href="clases.php" class="card-link">Ver clases &rarr;</a>
            </article>

            <article class="card">
                <h3>Yoga y Pilates</h3>
                <p>Control postural, movilidad articular y respiración consciente para tu recuperación.</p>
                <a href="clases.php" class="card-link">Ver clases &rarr;</a>
            </article>
        </div>
    </section>

    <!-- Planes de suscripción -->
    <section class="section">
        <h2>Planes de membresía</h2>
        <p>Elige el plan que mejor encaje con tu rutina. Sin permanencia.</p>

        <div class="cards-grid">
            <article class="card">
                <h3>Básico</h3>
                <p class="plan-price">29,90€ <span>/ mes</span></p>
                <p>Acceso a sala de musculación y cardio en horario de mañanas.</p>
                <a href="contacto.php" class="btn btn-secondary">Elegir Básico</a>
            </article>

            <article class="card plan-featured">
                <h3>Pro</h3>
                <p class="plan-price">44,90€ <span>/ mes</span></p>
                <p>Acceso ilimitado todo el día con todas las clases dirigidas incluidas.</p>
                <a href="contacto.php" class="btn btn-primary">Elegir Pro</a>
            </article>

            <article class="card">
                <h3>Elite</h3>
                <p class="plan-price">64,90€ <span>/ mes</span></p>
                <p>Todo lo del plan Pro + 2 sesiones mensuales con entrenador personal.</p>
                <a href="contacto.php" class="btn btn-secondary">Elegir Elite</a>
            </article>
        </div>
    </section>

    <!-- Carrusel fluido horizontal de testimonios -->
    <section class="section">
        <h2>Comunidad FitZone</h2>
        <p>Desliza para conocer la experiencia de nuestros socios y nuestras zonas de entrenamiento.</p>

        <div class="carousel" aria-label="Testimonios de socios">
            <article class="card">
                <h3>Carlos Ruiz</h3>
                <p>"Las sesiones de Spinning por la tarde tienen un ambiente increíble y siempre hay buen ritmo."</p>
                <p class="meta">Socio desde enero · Plan Básico</p>
            </article>

            <article class="card">
                <h3>Marta Pons</h3>
                <p>"Con el Plan Pro combino CrossFit y Yoga cada semana. Poder ver la ocupación en el Dashboard ayuda mucho."</p>
                <p class="meta">Socia desde enero · Plan Pro</p>
            </article>

            <article class="card">
                <h3>Elena Vidal</h3>
                <p>"El seguimiento con entrenador personal del Plan Elite me ayudó a mejorar mi marca en dos meses."</p>
                <p class="meta">Socia desde febrero · Plan Elite</p>
            </article>

            <article class="card">
                <h3>David Soler</h3>
                <p>"Material olímpico nuevo, vestuarios impecables y entrenadores muy atentos a la técnica."</p>
                <p class="meta">Socio desde febrero · Plan Pro</p>
            </article>

            <article class="card">
                <h3>Laura Gómez</h3>
                <p>"Empecé con una clase de prueba gratuita en Pilates y ya llevo todo el año entrenando aquí."</p>
                <p class="meta">Socia desde marzo · Plan Pro</p>
            </article>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
