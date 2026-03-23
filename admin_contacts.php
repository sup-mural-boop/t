<?php include 'admin_header.php'; ?>

<?php
$msg = '';
$msgType = '';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM contacts WHERE id = ?")->execute([$id]);
    $msg = "Message supprimé.";
    $msgType = "success";
}

// Get all contacts
$contacts = $pdo->query("SELECT * FROM contacts ORDER BY id DESC")->fetchAll();
?>

<style>
    .admin-content {
        padding: 30px 0 60px;
    }

    .admin-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .admin-title h1 {
        font-size: 1.8rem;
        font-weight: 800;
    }

    .admin-title .count-badge {
        background: rgba(139, 0, 255, 0.15);
        border: 1px solid rgba(139, 0, 255, 0.3);
        color: var(--purple);
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .msg-card {
        padding: 25px;
        margin-bottom: 15px;
    }

    .msg-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .msg-name {
        font-size: 1.05rem;
        font-weight: 700;
    }

    .msg-date {
        color: var(--text-muted);
        font-size: 0.8rem;
    }

    .msg-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 12px;
    }

    .msg-meta span {
        background: rgba(139, 0, 255, 0.1);
        border: 1px solid rgba(139, 0, 255, 0.2);
        color: var(--purple);
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 0.8rem;
    }

    .msg-meta span i {
        margin-right: 4px;
    }

    .msg-body {
        color: var(--text-muted);
        font-size: 0.9rem;
        line-height: 1.6;
        padding: 15px;
        background: rgba(0, 0, 0, 0.2);
        border-radius: 10px;
        margin-bottom: 12px;
    }

    .msg-actions {
        display: flex;
        gap: 10px;
    }

    .msg-actions a {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-reply {
        background: rgba(139, 0, 255, 0.15);
        border: 1px solid rgba(139, 0, 255, 0.3);
        color: var(--purple);
    }

    .btn-reply:hover {
        background: var(--neon);
        color: #fff;
    }

    .btn-del {
        background: rgba(255, 82, 82, 0.1);
        border: 1px solid rgba(255, 82, 82, 0.3);
        color: var(--danger);
    }

    .btn-del:hover {
        background: var(--danger);
        color: #fff;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-muted);
    }

    .empty-state i {
        font-size: 3rem;
        opacity: 0.2;
        margin-bottom: 15px;
        display: block;
    }
</style>

<div class="container admin-content">

    <div class="admin-title">
        <h1><i class="fas fa-envelope" style="margin-right: 10px; color: var(--neon);"></i>Messages reçus</h1>
        <span class="count-badge"><?= count($contacts) ?> message(s)</span>
    </div>

    <?php if ($msg): ?>
        <div class="alert alert-<?= $msgType ?>">
            <i class="fas fa-check-circle" style="margin-right: 8px;"></i><?= $msg ?>
        </div>
    <?php endif; ?>

    <?php if (empty($contacts)): ?>
        <div class="empty-state">
            <i class="fas fa-envelope-open"></i>
            <p>Aucun message reçu pour le moment.</p>
        </div>
    <?php else: ?>
        <?php foreach ($contacts as $c): ?>
            <div class="glass-card msg-card">
                <div class="msg-header">
                    <span class="msg-name"><i class="fas fa-user" style="margin-right: 6px; color: var(--neon);"></i><?= htmlspecialchars($c['name']) ?></span>
                    <span class="msg-date"><i class="fas fa-clock"></i> <?= $c['created_at'] ?></span>
                </div>
                <div class="msg-meta">
                    <span><i class="fas fa-envelope"></i> <?= htmlspecialchars($c['email']) ?></span>
                    <?php if ($c['phone']): ?>
                        <span><i class="fas fa-phone"></i> <?= htmlspecialchars($c['phone']) ?></span>
                    <?php endif; ?>
                    <?php if ($c['service']): ?>
                        <span><i class="fas fa-concierge-bell"></i> <?= htmlspecialchars($c['service']) ?></span>
                    <?php endif; ?>
                    <?php if ($c['vehicle']): ?>
                        <span><i class="fas fa-car"></i> <?= htmlspecialchars($c['vehicle']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="msg-body">
                    <?= nl2br(htmlspecialchars($c['message'])) ?>
                </div>
                <div class="msg-actions">
                    <a href="mailto:<?= htmlspecialchars($c['email']) ?>?subject=Re: Demande C'tout propre" class="btn-reply">
                        <i class="fas fa-reply"></i> Répondre
                    </a>
                    <a href="?delete=<?= $c['id'] ?>" class="btn-del" onclick="return confirm('Supprimer ce message ?')">
                        <i class="fas fa-trash"></i> Supprimer
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

</body>
</html>
