<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>C'tout propre - Nettoyage Auto Premium à Calais</title>
    <meta name="description" content="C'tout propre - Service professionnel de nettoyage automobile à Calais. Nettoyage intérieur, extérieur, complet et detailing.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <?php
    session_start();
    ?>
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a href="index.php" class="navbar-brand">
            <i class="fas fa-car-side"></i>
            C'tout <span>propre</span>
        </a>

        <button class="nav-toggle" onclick="toggleNav()" aria-label="Menu">
            <i class="fas fa-bars"></i>
        </button>

        <ul class="nav-links" id="navLinks">
            <?php $page = basename($_SERVER['PHP_SELF']); ?>
            <li><a href="index.php" class="<?= $page == 'index.php' ? 'active' : '' ?>"><i class="fas fa-home me-1"></i> Accueil</a></li>
            <li><a href="services.php" class="<?= $page == 'services.php' ? 'active' : '' ?>"><i class="fas fa-concierge-bell me-1"></i> Services</a></li>
            <li><a href="tarifs.php" class="<?= $page == 'tarifs.php' ? 'active' : '' ?>"><i class="fas fa-tags me-1"></i> Tarifs</a></li>
            <li><a href="realisations.php" class="<?= $page == 'realisations.php' ? 'active' : '' ?>"><i class="fas fa-images me-1"></i> Réalisations</a></li>
            <li><a href="a-propos.php" class="<?= $page == 'a-propos.php' ? 'active' : '' ?>"><i class="fas fa-users me-1"></i> À propos</a></li>
            <li><a href="contact.php" class="nav-cta <?= $page == 'contact.php' ? 'active' : '' ?>"><i class="fas fa-paper-plane"></i> Contact</a></li>
        </ul>
    </div>
</nav>

<script>
function toggleNav() {
    document.getElementById('navLinks').classList.toggle('open');
}
</script>
