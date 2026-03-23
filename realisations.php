<?php include 'header.php'; ?>

<?php
$db_path = __DIR__ . '/admin/db.php';
if (file_exists($db_path)) {
    require_once $db_path;
}

$realisations = [];
if (isset($pdo)) {
    try {
        $realisations = $pdo->query("SELECT * FROM realisations ORDER BY id DESC")->fetchAll();
    } catch (Exception $e) {}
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

    .real-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 30px;
        padding: 40px 0 60px;
    }

    .real-item {
        display: flex;
        flex-direction: column;
        padding: 0;
        overflow: hidden;
    }

    .real-item-img {
        height: 250px;
        overflow: hidden;
        position: relative;
        cursor: pointer;
    }

    .real-item-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }

    .real-item:hover .real-item-img img {
        transform: scale(1.1);
    }

    .real-item-img .photo-badge {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background: rgba(0, 0, 0, 0.7);
        color: #fff;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        backdrop-filter: blur(5px);
    }

    .real-item-body {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .real-item-title {
        font-size: 1.15rem;
        font-weight: 700;
        text-align: center;
        margin-bottom: 12px;
    }

    .real-item-meta {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 15px;
        margin-bottom: 12px;
        flex-wrap: wrap;
    }

    .real-meta-tag {
        background: rgba(139, 0, 255, 0.15);
        border: 1px solid rgba(139, 0, 255, 0.3);
        color: var(--purple);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .real-item-desc {
        color: var(--text-muted);
        font-size: 0.85rem;
        line-height: 1.6;
        text-align: center;
        margin-top: auto;
    }

    .thumb-row {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(60px, 1fr));
        gap: 8px;
        padding: 0 20px 15px;
    }

    .thumb-row img {
        width: 100%;
        aspect-ratio: 1;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid var(--glass-border);
        cursor: pointer;
        transition: all 0.2s;
    }

    .thumb-row img:hover {
        border-color: var(--neon);
        transform: translateY(-3px);
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        color: var(--text-muted);
    }

    .empty-state i {
        font-size: 4rem;
        opacity: 0.2;
        margin-bottom: 20px;
        display: block;
    }

    @media (max-width: 768px) {
        .real-gallery {
            grid-template-columns: 1fr;
        }

        .page-header h1 {
            font-size: 2rem;
        }
    }
</style>

<div class="container">

    <div class="page-header">
        <h1><i class="fas fa-images" style="margin-right: 10px; color: var(--neon);"></i>Nos Réalisations</h1>
        <p>Découvrez nos derniers nettoyages et transformations. Cliquez sur une image pour l'agrandir.</p>
    </div>

    <?php if (empty($realisations)): ?>
        <div class="empty-state">
            <i class="fas fa-images"></i>
            <p>Aucune réalisation ajoutée pour le moment.<br>Revenez bientôt !</p>
        </div>
    <?php else: ?>
        <div class="real-gallery">
            <?php foreach ($realisations as $r): ?>
                <?php
                $images = json_decode($r['image_path'], true);
                if (!is_array($images)) {
                    $images = $r['image_path'] ? [$r['image_path']] : [];
                }
                $jsonImages = htmlspecialchars(json_encode($images));
                ?>
                <div class="glass-card real-item">
                    <div class="real-item-img"
                        onclick="openLb(<?= $jsonImages ?>, 0, '<?= htmlspecialchars(addslashes($r['title'])) ?>')">
                        <?php if (!empty($images)): ?>
                            <img src="<?= htmlspecialchars($images[0]) ?>" alt="<?= htmlspecialchars($r['title']) ?>">
                            <?php if (count($images) > 1): ?>
                                <div class="photo-badge"><i class="fas fa-images"></i> <?= count($images) ?> photos</div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div style="height:100%; display:flex; align-items:center; justify-content:center; background:rgba(0,0,0,0.3);">
                                <i class="fas fa-image" style="font-size:3rem; opacity:0.15;"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="real-item-body">
                        <div class="real-item-title"><?= htmlspecialchars($r['title']) ?></div>

                        <div class="real-item-meta">
                            <?php if ($r['price']): ?>
                                <span class="real-meta-tag"><i class="fas fa-tag" style="margin-right:4px;"></i><?= htmlspecialchars($r['price']) ?></span>
                            <?php endif; ?>
                            <?php if ($r['location']): ?>
                                <span class="real-meta-tag"><i class="fas fa-map-marker-alt" style="margin-right:4px;"></i><?= htmlspecialchars($r['location']) ?></span>
                            <?php endif; ?>
                        </div>

                        <?php if ($r['message']): ?>
                            <p class="real-item-desc"><?= nl2br(htmlspecialchars($r['message'])) ?></p>
                        <?php endif; ?>
                    </div>

                    <?php if (count($images) > 1): ?>
                        <div class="thumb-row">
                            <?php foreach ($images as $idx => $img):
                                if ($idx == 0) continue; ?>
                                <img src="<?= htmlspecialchars($img) ?>" alt="Détail"
                                    onclick="openLb(<?= $jsonImages ?>, <?= $idx ?>, '<?= htmlspecialchars(addslashes($r['title'])) ?>')">
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- CTA -->
    <section style="text-align: center; padding: 40px 0 80px;">
        <h2 style="font-size: 2rem; font-weight: 800; margin-bottom: 15px; text-shadow: 0 0 15px rgba(139,0,255,0.4);">Envie du même résultat ?</h2>
        <p style="color: var(--text-muted); max-width: 500px; margin: 0 auto 30px;">Contactez-nous pour un devis gratuit et sans engagement.</p>
        <a href="contact.php" class="btn-neon"><i class="fas fa-paper-plane"></i> Demander un devis</a>
    </section>

</div>

<!-- Lightbox -->
<div id="lightbox" class="lightbox">
    <span class="lb-close" onclick="closeLb()">&times;</span>
    <div class="lb-nav">
        <button class="lb-btn lb-prev" onclick="changeLb(-1)"><i class="fas fa-chevron-left"></i></button>
        <img class="lb-img" id="lbImg">
        <button class="lb-btn lb-next" onclick="changeLb(1)"><i class="fas fa-chevron-right"></i></button>
    </div>
    <div class="lb-caption" id="lbCaption"></div>
    <div class="lb-counter" id="lbCounter"></div>
</div>

<script>
let lbGroup=[], lbIdx=0, lbTitle='';
function openLb(imgs, idx, title) {
    lbGroup=imgs; lbIdx=idx; lbTitle=title;
    document.getElementById('lightbox').style.display='flex';
    document.body.style.overflow='hidden';
    updateLb();
}
function updateLb() {
    document.getElementById('lbImg').src=lbGroup[lbIdx];
    document.getElementById('lbCaption').textContent=lbTitle;
    document.getElementById('lbCounter').textContent=(lbIdx+1)+' / '+lbGroup.length;
    document.querySelectorAll('.lightbox .lb-btn').forEach(b => b.style.display=lbGroup.length>1?'flex':'none');
}
function changeLb(s) {
    lbIdx+=s;
    if(lbIdx<0) lbIdx=lbGroup.length-1;
    if(lbIdx>=lbGroup.length) lbIdx=0;
    updateLb();
}
function closeLb() {
    document.getElementById('lightbox').style.display='none';
    document.body.style.overflow='';
}
document.addEventListener('keydown', function(e) {
    if(document.getElementById('lightbox').style.display==='flex') {
        if(e.key==='ArrowLeft') changeLb(-1);
        if(e.key==='ArrowRight') changeLb(1);
        if(e.key==='Escape') closeLb();
    }
});
</script>

<?php include 'footer.php'; ?>
