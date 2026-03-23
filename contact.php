<?php include 'header.php'; ?>

<?php
$msg = '';
$msgType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $service = trim($_POST['service'] ?? '');
    $vehicle = trim($_POST['vehicle'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        $msg = "Veuillez remplir tous les champs obligatoires.";
        $msgType = "danger";
    } else {
        // Save to database if available
        $db_path = __DIR__ . '/admin/db.php';
        if (file_exists($db_path)) {
            require_once $db_path;
        }

        if (isset($pdo)) {
            try {
                // Create contacts table if it doesn't exist
                $pdo->exec("CREATE TABLE IF NOT EXISTS contacts (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    name TEXT NOT NULL,
                    email TEXT NOT NULL,
                    phone TEXT,
                    service TEXT,
                    vehicle TEXT,
                    message TEXT NOT NULL,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
                )");

                $stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone, service, vehicle, message) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $email, $phone, $service, $vehicle, $message]);
            } catch (Exception $e) {}
        }

        // Send email
        $to = "contact@ctoutpropre.fr";
        $subject = "Nouveau message - C'tout propre";
        $body = "Nom: $name\nEmail: $email\nTéléphone: $phone\nService: $service\nVéhicule: $vehicle\n\nMessage:\n$message";
        $headers = "From: $email\r\nReply-To: $email";
        @mail($to, $subject, $body, $headers);

        $msg = "Merci " . htmlspecialchars($name) . " ! Votre message a bien été envoyé. Nous vous répondrons dans les plus brefs délais.";
        $msgType = "success";
    }
}
?>

<style>
    .page-header {
        text-align: center;
        padding: 60px 0 30px;
    }

    .page-header h1 {
        font-size: 2.5rem;
        font-weight: 900;
        text-shadow: 0 0 20px rgba(139, 0, 255, 0.4);
        margin-bottom: 15px;
    }

    .page-header p {
        color: var(--text-muted);
        font-size: 1.1rem;
        max-width: 600px;
        margin: 0 auto;
    }

    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        padding: 40px 0 80px;
    }

    .contact-form-card {
        padding: 35px;
    }

    .contact-form-card h3 {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 25px;
        color: var(--purple);
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .contact-info-section {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .contact-info-card {
        padding: 25px;
        display: flex;
        align-items: flex-start;
        gap: 18px;
    }

    .contact-info-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(139, 0, 255, 0.1);
        border: 1px solid var(--glass-border);
        border-radius: 15px;
        font-size: 1.2rem;
        color: var(--neon);
        flex-shrink: 0;
    }

    .contact-info-card h4 {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .contact-info-card p {
        color: var(--text-muted);
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .contact-hours {
        padding: 25px;
    }

    .contact-hours h4 {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 15px;
        color: var(--purple);
    }

    .hours-list {
        list-style: none;
    }

    .hours-list li {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid rgba(139, 0, 255, 0.1);
        font-size: 0.9rem;
    }

    .hours-list li:last-child {
        border-bottom: none;
    }

    .hours-list .day {
        color: var(--text);
        font-weight: 500;
    }

    .hours-list .time {
        color: var(--purple);
        font-weight: 600;
    }

    .hours-list .closed {
        color: var(--text-muted);
        opacity: 0.6;
    }

    .social-links {
        display: flex;
        gap: 12px;
        margin-top: 15px;
    }

    .social-links a {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(139, 0, 255, 0.1);
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        color: var(--purple);
        font-size: 1.1rem;
        transition: all 0.3s;
    }

    .social-links a:hover {
        background: var(--neon);
        color: #fff;
        box-shadow: 0 0 15px rgba(139, 0, 255, 0.5);
        transform: translateY(-3px);
    }

    select.form-input {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23bb86fc' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 15px center;
        padding-right: 40px;
    }

    select.form-input option {
        background: #1a0033;
        color: #fff;
    }

    @media (max-width: 768px) {
        .contact-grid {
            grid-template-columns: 1fr;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .page-header h1 {
            font-size: 2rem;
        }
    }
</style>

<div class="container">

    <div class="page-header">
        <h1><i class="fas fa-paper-plane" style="margin-right: 10px; color: var(--neon);"></i>Contactez-nous</h1>
        <p>Un devis gratuit, une question, ou simplement envie de discuter ? On est là !</p>
    </div>

    <?php if ($msg): ?>
        <div class="alert alert-<?= $msgType ?>">
            <i class="fas fa-<?= $msgType === 'success' ? 'check-circle' : 'exclamation-circle' ?>" style="margin-right: 8px;"></i><?= $msg ?>
        </div>
    <?php endif; ?>

    <div class="contact-grid">

        <!-- FORM -->
        <div class="glass-card contact-form-card">
            <h3><i class="fas fa-envelope" style="margin-right: 8px;"></i>Envoyez-nous un message</h3>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nom complet *</label>
                        <input type="text" name="name" class="form-input" placeholder="Votre nom" required>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" class="form-input" placeholder="votre@email.com" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Téléphone</label>
                        <input type="tel" name="phone" class="form-input" placeholder="06 XX XX XX XX">
                    </div>
                    <div class="form-group">
                        <label>Service souhaité</label>
                        <select name="service" class="form-input">
                            <option value="">-- Choisir --</option>
                            <option value="interieur">Nettoyage intérieur</option>
                            <option value="exterieur">Nettoyage extérieur</option>
                            <option value="complet">Formule complète</option>
                            <option value="detailing">Detailing premium</option>
                            <option value="cuir">Rénovation cuir</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Véhicule (marque, modèle, année)</label>
                    <input type="text" name="vehicle" class="form-input" placeholder="Ex: Peugeot 308, 2021">
                </div>

                <div class="form-group">
                    <label>Votre message *</label>
                    <textarea name="message" class="form-input" rows="5" placeholder="Décrivez votre besoin, l'état du véhicule..." required></textarea>
                </div>

                <button type="submit" name="contact_submit" class="btn-neon" style="width: 100%; justify-content: center;">
                    <i class="fas fa-paper-plane"></i> Envoyer le message
                </button>
            </form>
        </div>

        <!-- INFO -->
        <div class="contact-info-section">
            <div class="glass-card contact-info-card">
                <div class="contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div>
                    <h4>Adresse</h4>
                    <p>Calais, Pas-de-Calais (62)<br>Intervention à domicile</p>
                </div>
            </div>

            <div class="glass-card contact-info-card">
                <div class="contact-info-icon"><i class="fas fa-phone"></i></div>
                <div>
                    <h4>Téléphone</h4>
                    <p>06 XX XX XX XX<br><small style="color: var(--text-muted);">Appel ou SMS</small></p>
                </div>
            </div>

            <div class="glass-card contact-info-card">
                <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
                <div>
                    <h4>Email</h4>
                    <p>contact@ctoutpropre.fr</p>
                </div>
            </div>

            <div class="glass-card contact-hours">
                <h4><i class="fas fa-clock" style="margin-right: 8px;"></i>Horaires</h4>
                <ul class="hours-list">
                    <li><span class="day">Lundi - Vendredi</span><span class="time">8h00 - 19h00</span></li>
                    <li><span class="day">Samedi</span><span class="time">9h00 - 18h00</span></li>
                    <li><span class="day">Dimanche</span><span class="closed">Fermé</span></li>
                </ul>
            </div>

            <div class="glass-card contact-info-card">
                <div class="contact-info-icon"><i class="fas fa-share-alt"></i></div>
                <div>
                    <h4>Réseaux sociaux</h4>
                    <p style="margin-bottom: 10px;">Suivez-nous pour voir nos derniers travaux !</p>
                    <div class="social-links">
                        <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" title="TikTok"><i class="fab fa-tiktok"></i></a>
                        <a href="#" title="Snapchat"><i class="fab fa-snapchat-ghost"></i></a>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<?php include 'footer.php'; ?>
