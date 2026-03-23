<?php
session_start();
require_once __DIR__ . '/db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - C'tout propre</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-nav {
            background: rgba(10, 0, 20, 0.95);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--glass-border);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .admin-nav .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .admin-nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
            font-weight: 700;
            color: #fff;
        }

        .admin-nav-brand i {
            color: var(--neon);
        }

        .admin-nav-brand .admin-badge {
            background: rgba(139, 0, 255, 0.2);
            border: 1px solid rgba(139, 0, 255, 0.4);
            color: var(--purple);
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .admin-nav-links {
            display: flex;
            align-items: center;
            gap: 15px;
            list-style: none;
        }

        .admin-nav-links a {
            color: var(--text-muted);
            font-size: 0.85rem;
            font-weight: 500;
            padding: 6px 14px;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .admin-nav-links a:hover,
        .admin-nav-links a.active {
            color: #fff;
            background: rgba(139, 0, 255, 0.15);
        }

        .admin-nav-links .logout-btn {
            color: var(--danger);
            border: 1px solid rgba(255, 82, 82, 0.3);
        }

        .admin-nav-links .logout-btn:hover {
            background: rgba(255, 82, 82, 0.15);
        }
    </style>
</head>
<body>

<nav class="admin-nav">
    <div class="container">
        <div class="admin-nav-brand">
            <i class="fas fa-car-side"></i>
            C'tout propre
            <span class="admin-badge">Admin</span>
        </div>
        <ul class="admin-nav-links">
            <?php $adminPage = basename($_SERVER['PHP_SELF']); ?>
            <li><a href="index.php" class="<?= $adminPage == 'index.php' ? 'active' : '' ?>"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a></li>
            <li><a href="admin_realisations.php" class="<?= $adminPage == 'admin_realisations.php' ? 'active' : '' ?>"><i class="fas fa-images"></i> Réalisations</a></li>
            <li><a href="admin_contacts.php" class="<?= $adminPage == 'admin_contacts.php' ? 'active' : '' ?>"><i class="fas fa-envelope"></i> Messages</a></li>
            <li><a href="admin_avis.php" class="<?= $adminPage == 'admin_avis.php' ? 'active' : '' ?>"><i class="fas fa-star"></i> Avis</a></li>
            <li><a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> Voir le site</a></li>
            <li><a href="?logout" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
        </ul>
    </div>
</nav>
