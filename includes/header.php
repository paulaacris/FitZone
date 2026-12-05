<?php
$currentPage = $currentPage ?? 'inicio';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FITZONE</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Cabecera fija compartida en todas las páginas -->
    <header>
        <div class="container">
            <!-- Logotipo y nombre del gimnasio -->
            <a href="index.php" class="brand">
                <img src="img/logo.svg" alt="FitZone">
                <span>FIT<strong>ZONE</strong></span>
            </a>

            <!-- Botón menú hamburguesa para móvil -->
            <button type="button" id="nav-toggle" aria-expanded="false" aria-controls="nav-principal" aria-label="Abrir menú">☰</button>

            <!-- Menú de navegación principal -->
            <nav id="nav-principal" aria-label="Menú principal">
                <a href="index.php" <?php if ($currentPage === 'inicio') echo 'class="active" aria-current="page"'; ?>>Inicio</a>
                <a href="clases.php" <?php if ($currentPage === 'clases') echo 'class="active" aria-current="page"'; ?>>Clases</a>
                <a href="dashboard.php" <?php if ($currentPage === 'dashboard') echo 'class="active" aria-current="page"'; ?>>Dashboard</a>
                <a href="contacto.php" <?php if ($currentPage === 'contacto') echo 'class="active" aria-current="page"'; ?>>Contacto</a>
            </nav>
        </div>
    </header>
