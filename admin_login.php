<?php
session_start();
require_once 'db.php';

$error = '';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin_realisations.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $user['username'];
            header('Location: admin_realisations.php');
            exit;
        } else {
            $error = "Identifiant ou mot de passe incorrect.";
        }
    } else {
        $error = "Veuillez remplir tous les champs.";
    }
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
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 45px 35px;
            text-align: center;
        }

        .login-card .login-icon {
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            background: rgba(139, 0, 255, 0.1);
            border: 1px solid var(--glass-border);
            border-radius: 50%;
            font-size: 2rem;
            color: var(--neon);
        }

        .login-card h1 {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .login-card .sub {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 30px;
        }

        .login-card .form-group {
            text-align: left;
        }

        .login-card .form-input {
            width: 100%;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .back-link:hover {
            color: var(--purple);
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="glass-card login-card">
        <div class="login-icon"><i class="fas fa-lock"></i></div>
        <h1>Administration</h1>
        <p class="sub">C'tout propre - Calais</p>

        <?php if ($error): ?>
            <div class="alert alert-danger" style="margin-bottom: 20px;">
                <i class="fas fa-exclamation-circle" style="margin-right: 6px;"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nom d'utilisateur</label>
                <input type="text" name="username" class="form-input" placeholder="admin" required autofocus>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-input" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-neon" style="width: 100%; justify-content: center; margin-top: 10px;">
                <i class="fas fa-sign-in-alt"></i> Se connecter
            </button>
        </form>

        <a href="../index.php" class="back-link"><i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Retour au site</a>
    </div>
</div>

</body>
</html>
