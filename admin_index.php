<?php include 'admin_header.php'; ?>

<?php
// Get stats
$nbRealisations = $pdo->query("SELECT COUNT(*) FROM realisations")->fetchColumn();
$nbContacts = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
$nbAvis = $pdo->query("SELECT COUNT(*) FROM avis")->fetchColumn();

// Average rating
$avgRating = $pdo->query("SELECT COALESCE(AVG(rating), 0) FROM avis")->fetchColumn();
$avgRating = round($avgRating, 1);

// Latest 5 contacts
$latestContacts = $pdo->query("SELECT * FROM contacts ORDER BY id DESC LIMIT 5")->fetchAll();

// Latest 3 avis
$latestAvis = $pdo->query("SELECT * FROM avis ORDER BY id DESC LIMIT 3")->fetchAll();

// Latest 3 realisations
$latestRealisations = $pdo->query("SELECT * FROM realisations ORDER BY id DESC LIMIT 3")->fetchAll();
?>

<style>
    .dashboard {
        padding: 30px 0 60px;
    }

    .dashboard-welcome {
        margin-bottom: 35px;
    }

    .dashboard-welcome h1 {
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .dashboard-welcome p {
        color: var(--text-muted);
        font-size: 0.95rem;
    }

    /* STAT CARDS */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 35px;
    }

    .stat-card {
        padding: 25px;
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .stat-icon {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        font-size: 1.3rem;
        flex-shrink: 0;
    }

    .stat-icon.purple {
        background: rgba(139, 0, 255, 0.15);
        color: var(--neon);
        border: 1px solid rgba(139, 0, 255, 0.3);
    }

    .stat-icon.blue {
        background: rgba(24, 119, 242, 0.12);
        color: #1877f2;
        border: 1px solid rgba(24, 119, 242, 0.25);
    }

    .stat-icon.gold {
        background: rgba(255, 215, 0, 0.1);
        color: #ffd700;
        border: 1px solid rgba(255, 215, 0, 0.25);
    }

    .stat-icon.green {
        background: rgba(0, 200, 83, 0.1);
        color: #00c853;
        border: 1px solid rgba(0, 200, 83, 0.25);
    }

    .stat-info h3 {
        font-size: 1.8rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 4px;
    }

    .stat-info p {
        color: var(--text-muted);
        font-size: 0.8rem;
        font-weight: 500;
    }

    /* QUICK ACTIONS */
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 35px;
    }

    .quick-action {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 20px;
        border-radius: 14px;
        background: var(--glass);
        border: 1px solid var(--glass-border);
        color: #fff;
        font-size: 0.9rem;
        font-weight: 600;
        transition: all 0.3s;
        text-decoration: none;
    }

    .quick-action:hover {
        background: rgba(139, 0, 255, 0.15);
        border-color: rgba(139, 0, 255, 0.4);
        transform: translateY(-2px);
    }

    .quick-action i {
        font-size: 1.1rem;
        color: var(--purple);
    }

    /* TWO COLUMN LAYOUT */
    .dashboard-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin-bottom: 30px;
    }

    .dashboard-panel {
        padding: 25px;
    }

    .panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .panel-header h3 {
        font-size: 1.05rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .panel-header h3 i {
        color: var(--neon);
    }

    .panel-header a {
        color: var(--purple);
        font-size: 0.8rem;
        font-weight: 600;
        transition: color 0.3s;
    }

    .panel-header a:hover {
        color: #fff;
    }

    /* LATEST MESSAGES LIST */
    .msg-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid rgba(139, 0, 255, 0.08);
    }

    .msg-item:last-child {
        border-bottom: none;
    }

    .msg-item-avatar {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--neon), var(--purple-dark));
        border-radius: 50%;
        color: #fff;
        font-weight: 700;
        font-size: 0.8rem;
        flex-shrink: 0;
    }

    .msg-item-content {
        flex: 1;
        min-width: 0;
    }

    .msg-item-name {
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 2px;
    }

    .msg-item-text {
        color: var(--text-muted);
        font-size: 0.78rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.4;
    }

    .msg-item-date {
        color: var(--text-muted);
        font-size: 0.7rem;
        flex-shrink: 0;
        margin-top: 2px;
    }

    /* LATEST AVIS LIST */
    .avis-item {
        padding: 12px 0;
        border-bottom: 1px solid rgba(139, 0, 255, 0.08);
    }

    .avis-item:last-child {
        border-bottom: none;
    }

    .avis-item-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 6px;
    }

    .avis-item-stars {
        display: flex;
        gap: 2px;
    }

    .avis-item-stars i {
        font-size: 0.7rem;
        color: #ffd700;
    }

    .avis-item-stars i.empty {
        color: rgba(255, 215, 0, 0.2);
    }

    .avis-item-name {
        font-size: 0.85rem;
        font-weight: 600;
    }

    .avis-item-text {
        color: var(--text-muted);
        font-size: 0.78rem;
        font-style: italic;
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* LATEST REALISATIONS */
    .real-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .real-thumb {
        position: relative;
        aspect-ratio: 4/3;
        border-radius: 10px;
        overflow: hidden;
    }

    .real-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .real-thumb-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 8px 10px;
        background: linear-gradient(transparent, rgba(0,0,0,0.8));
    }

    .real-thumb-overlay span {
        font-size: 0.7rem;
        font-weight: 600;
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* EMPTY */
    .panel-empty {
        text-align: center;
        padding: 25px;
        color: var(--text-muted);
        font-size: 0.85rem;
    }

    .panel-empty i {
        display: block;
        font-size: 1.8rem;
        opacity: 0.15;
        margin-bottom: 8px;
    }

    @media (max-width: 992px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .quick-actions {
            grid-template-columns: repeat(2, 1fr);
        }

        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .quick-actions {
            grid-template-columns: 1fr;
        }

        .real-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<div class="container dashboard">

    <div class="dashboard-welcome">
        <h1><i class="fas fa-tachometer-alt" style="margin-right: 10px; color: var(--neon);"></i>Tableau de bord</h1>
        <p>Bienvenue sur le panel d'administration de C'tout propre - Calais</p>
    </div>

    <!-- STATS -->
    <div class="stats-grid">
        <div class="glass-card stat-card">
            <div class="stat-icon purple">
                <i class="fas fa-images"></i>
            </div>
            <div class="stat-info">
                <h3><?= $nbRealisations ?></h3>
                <p>Réalisations</p>
            </div>
        </div>

        <div class="glass-card stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="stat-info">
                <h3><?= $nbContacts ?></h3>
                <p>Messages reçus</p>
            </div>
        </div>

        <div class="glass-card stat-card">
            <div class="stat-icon gold">
                <i class="fas fa-star"></i>
            </div>
            <div class="stat-info">
                <h3><?= $nbAvis ?></h3>
                <p>Avis clients</p>
            </div>
        </div>

        <div class="glass-card stat-card">
            <div class="stat-icon green">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-info">
                <h3><?= $avgRating > 0 ? $avgRating . '/5' : '—' ?></h3>
                <p>Note moyenne</p>
            </div>
        </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="quick-actions">
        <a href="admin_realisations.php" class="quick-action">
            <i class="fas fa-plus-circle"></i> Ajouter une réalisation
        </a>
        <a href="admin_avis.php" class="quick-action">
            <i class="fas fa-star"></i> Ajouter un avis
        </a>
        <a href="admin_contacts.php" class="quick-action">
            <i class="fas fa-envelope-open-text"></i> Voir les messages
        </a>
        <a href="../index.php" target="_blank" class="quick-action">
            <i class="fas fa-external-link-alt"></i> Voir le site
        </a>
    </div>

    <!-- TWO COLUMNS -->
    <div class="dashboard-grid">

        <!-- LATEST MESSAGES -->
        <div class="glass-card dashboard-panel">
            <div class="panel-header">
                <h3><i class="fas fa-envelope"></i> Derniers messages</h3>
                <a href="admin_contacts.php">Voir tout &rarr;</a>
            </div>

            <?php if (empty($latestContacts)): ?>
                <div class="panel-empty">
                    <i class="fas fa-envelope-open"></i>
                    Aucun message reçu
                </div>
            <?php else: ?>
                <?php foreach ($latestContacts as $c): ?>
                    <div class="msg-item">
                        <div class="msg-item-avatar"><?= mb_strtoupper(mb_substr($c['name'], 0, 1)) ?></div>
                        <div class="msg-item-content">
                            <div class="msg-item-name"><?= htmlspecialchars($c['name']) ?></div>
                            <div class="msg-item-text"><?= htmlspecialchars($c['message']) ?></div>
                        </div>
                        <div class="msg-item-date"><?= date('d/m', strtotime($c['created_at'])) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- LATEST AVIS -->
        <div class="glass-card dashboard-panel">
            <div class="panel-header">
                <h3><i class="fas fa-star"></i> Derniers avis</h3>
                <a href="admin_avis.php">Voir tout &rarr;</a>
            </div>

            <?php if (empty($latestAvis)): ?>
                <div class="panel-empty">
                    <i class="fas fa-star"></i>
                    Aucun avis ajouté
                </div>
            <?php else: ?>
                <?php foreach ($latestAvis as $a): ?>
                    <div class="avis-item">
                        <div class="avis-item-header">
                            <span class="avis-item-name"><?= htmlspecialchars($a['name']) ?></span>
                            <div class="avis-item-stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?= $i > $a['rating'] ? 'empty' : '' ?>"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <div class="avis-item-text">"<?= htmlspecialchars($a['message']) ?>"</div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>

    <!-- LATEST REALISATIONS -->
    <div class="glass-card dashboard-panel">
        <div class="panel-header">
            <h3><i class="fas fa-images"></i> Dernières réalisations</h3>
            <a href="admin_realisations.php">Voir tout &rarr;</a>
        </div>

        <?php if (empty($latestRealisations)): ?>
            <div class="panel-empty">
                <i class="fas fa-images"></i>
                Aucune réalisation ajoutée
            </div>
        <?php else: ?>
            <div class="real-grid">
                <?php foreach ($latestRealisations as $r): ?>
                    <?php
                    $images = json_decode($r['image_path'], true);
                    $thumb = is_array($images) && !empty($images) ? $images[0] : ($r['image_path'] ?: '');
                    ?>
                    <div class="real-thumb">
                        <?php if ($thumb): ?>
                            <img src="../<?= htmlspecialchars($thumb) ?>" alt="<?= htmlspecialchars($r['title']) ?>">
                        <?php endif; ?>
                        <div class="real-thumb-overlay">
                            <span><?= htmlspecialchars($r['title']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
