<?php include 'header.php'; ?>

<?php
$db_path = __DIR__ . '/admin/db.php';
if (file_exists($db_path)) {
    require_once $db_path;
}

$latestRealisations = [];
$avis = [];
if (isset($pdo)) {
    try {
        $latestRealisations = $pdo->query("SELECT * FROM realisations ORDER BY id DESC LIMIT 3")->fetchAll();
    } catch (Exception $e) {}
    try {
        $avis = $pdo->query("SELECT * FROM avis ORDER BY id DESC LIMIT 6")->fetchAll();
    } catch (Exception $e) {}
}
?>

<style>
    /* HERO */
    .hero {
        padding: 60px 0 80px;
        position: relative;
    }

    .hero-box {
        background: linear-gradient(135deg, #0a1628 0%, #0d2847 25%, #1a4a7a 50%, #0d2847 75%, #060d18 100%);
        border-radius: 24px;
        padding: 60px 50px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(30, 100, 200, 0.2);
        box-shadow: 0 20px 60px rgba(0, 40, 120, 0.25), inset 0 1px 0 rgba(100, 180, 255, 0.08);
        text-align: center;
    }

    .hero-box::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle at 30% 40%, rgba(30, 120, 255, 0.12) 0%, transparent 50%),
                    radial-gradient(circle at 70% 60%, rgba(0, 80, 200, 0.08) 0%, transparent 40%);
        animation: heroPulse 8s ease-in-out infinite;
    }

    .hero-box::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(180deg, rgba(10, 22, 40, 0) 0%, rgba(6, 13, 24, 0.4) 100%);
        pointer-events: none;
    }

    @keyframes heroPulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 1; }
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .hero-badge {
        display: inline-block;
        background: rgba(30, 120, 255, 0.15);
        border: 1px solid rgba(30, 120, 255, 0.35);
        color: #6db3f8;
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 25px;
        backdrop-filter: blur(5px);
    }

    .hero h1 {
        font-size: 3.5rem;
        font-weight: 900;
        line-height: 1.15;
        margin-bottom: 20px;
        color: #fff;
    }

    .hero h1 .highlight {
        background: linear-gradient(135deg, #4da0ff, #a0d0ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-sub {
        font-size: 1.1rem;
        color: rgba(180, 210, 240, 0.8);
        max-width: 600px;
        margin: 0 auto 35px;
        line-height: 1.7;
    }

    .hero-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }

    .hero-buttons .btn-hero-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 14px 32px;
        background: linear-gradient(135deg, #1a6dcc, #2980e8);
        color: #fff;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.95rem;
        transition: all 0.3s;
        border: 1px solid rgba(60, 140, 255, 0.4);
        box-shadow: 0 4px 20px rgba(30, 100, 220, 0.35);
    }

    .hero-buttons .btn-hero-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(30, 100, 220, 0.5);
        background: linear-gradient(135deg, #2079de, #3a90f0);
    }

    .hero-buttons .btn-hero-outline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 14px 32px;
        background: rgba(30, 100, 200, 0.1);
        color: #6db3f8;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.95rem;
        transition: all 0.3s;
        border: 1px solid rgba(60, 140, 255, 0.3);
    }

    .hero-buttons .btn-hero-outline:hover {
        background: rgba(30, 100, 200, 0.2);
        border-color: rgba(60, 140, 255, 0.5);
        transform: translateY(-2px);
    }

    .hero-divider {
        width: 80px;
        height: 2px;
        background: linear-gradient(90deg, transparent, rgba(60, 140, 255, 0.4), transparent);
        margin: 35px auto;
    }

    .hero-stats {
        display: flex;
        justify-content: center;
        gap: 50px;
        flex-wrap: wrap;
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 900;
        color: #6db3f8;
        text-shadow: 0 0 25px rgba(30, 120, 255, 0.35);
    }

    .stat-label {
        font-size: 0.85rem;
        color: rgba(160, 195, 230, 0.7);
        margin-top: 5px;
    }

    /* SERVICES PREVIEW */
    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }

    .service-preview {
        text-align: center;
        padding: 40px 25px;
    }

    .service-icon {
        width: 80px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        background: rgba(139, 0, 255, 0.1);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        font-size: 2rem;
        color: var(--neon);
        transition: all 0.3s;
    }

    .service-preview:hover .service-icon {
        background: var(--neon);
        color: #fff;
        box-shadow: 0 0 25px rgba(139, 0, 255, 0.5);
        transform: scale(1.1);
    }

    .service-preview h3 {
        font-size: 1.15rem;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .service-preview p {
        color: var(--text-muted);
        font-size: 0.9rem;
        line-height: 1.6;
    }

    /* WHY US */
    .why-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }

    .why-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 25px;
    }

    .why-item i {
        color: var(--neon);
        font-size: 1.4rem;
        margin-top: 3px;
        flex-shrink: 0;
    }

    .why-item h4 {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .why-item p {
        color: var(--text-muted);
        font-size: 0.85rem;
        line-height: 1.6;
    }

    /* REALISATIONS PREVIEW */
    .real-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 25px;
    }

    .real-card {
        overflow: hidden;
        padding: 0;
    }

    .real-card-img {
        height: 220px;
        overflow: hidden;
        position: relative;
    }

    .real-card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }

    .real-card:hover .real-card-img img {
        transform: scale(1.1);
    }

    .real-card-thumbs {
        position: absolute;
        bottom: 10px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 6px;
        background: rgba(0, 0, 0, 0.65);
        backdrop-filter: blur(6px);
        padding: 5px 8px;
        border-radius: 10px;
        border: 1px solid rgba(139, 0, 255, 0.4);
    }

    .real-card-thumbs img {
        width: 38px;
        height: 38px;
        object-fit: cover;
        border-radius: 5px;
        border: 1px solid rgba(255,255,255,0.3);
        cursor: pointer;
        transition: transform 0.2s;
    }

    .real-card-thumbs img:hover {
        transform: scale(1.15);
        border-color: var(--neon);
    }

    .real-card-body {
        padding: 20px;
    }

    .real-card-title {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .real-card-title h3 {
        font-size: 1.1rem;
        font-weight: 700;
        text-align: center;
    }

    .real-price-tag {
        background: rgba(139, 0, 255, 0.2);
        border: 1px solid rgba(139, 0, 255, 0.4);
        color: var(--purple);
        padding: 3px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .real-card-img .multi-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(139, 0, 255, 0.8);
        color: #fff;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    /* TIMELINE */
    .timeline-section {
        padding: 80px 0;
    }

    .timeline {
        position: relative;
        max-width: 700px;
        margin: 50px auto 0;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 30px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, var(--neon), var(--purple-dark), transparent);
    }

    .timeline-item {
        display: flex;
        gap: 25px;
        margin-bottom: 35px;
        position: relative;
    }

    .timeline-dot {
        width: 60px;
        height: 60px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--bg-dark);
        border: 2px solid var(--neon);
        border-radius: 50%;
        color: var(--neon);
        font-weight: 900;
        font-size: 1.1rem;
        z-index: 1;
        box-shadow: 0 0 15px rgba(139, 0, 255, 0.3);
    }

    .timeline-content {
        padding-top: 10px;
    }

    .timeline-content h4 {
        font-size: 1.05rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .timeline-content p {
        color: var(--text-muted);
        font-size: 0.85rem;
        line-height: 1.6;
    }

    /* TESTIMONIALS */
    .testimonials-section {
        padding: 80px 0;
    }

    .testimonials-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 25px;
    }

    .testimonial-card {
        padding: 30px;
        position: relative;
    }

    .testimonial-card::before {
        content: '\201C';
        position: absolute;
        top: 15px;
        left: 20px;
        font-size: 4rem;
        color: rgba(139, 0, 255, 0.15);
        font-family: serif;
        line-height: 1;
    }

    .testimonial-stars {
        display: flex;
        gap: 3px;
        margin-bottom: 15px;
    }

    .testimonial-stars i {
        color: #ffd700;
        font-size: 0.9rem;
    }

    .testimonial-stars i.empty {
        color: rgba(255, 215, 0, 0.2);
    }

    .testimonial-text {
        color: var(--text-muted);
        font-size: 0.9rem;
        line-height: 1.7;
        font-style: italic;
        margin-bottom: 20px;
    }

    .testimonial-author {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .testimonial-avatar {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--neon), var(--purple-dark));
        border-radius: 50%;
        color: #fff;
        font-weight: 700;
        font-size: 0.95rem;
    }

    .testimonial-name {
        font-size: 0.9rem;
        font-weight: 700;
    }

    .testimonial-vehicle {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    .testimonial-source {
        font-size: 0.7rem;
        color: var(--purple);
        margin-top: 2px;
    }

    /* CTA SECTION */
    .cta-section {
        text-align: center;
        padding: 80px 0;
    }

    .cta-section h2 {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 15px;
        text-shadow: 0 0 15px rgba(139, 0, 255, 0.4);
    }

    .cta-section p {
        color: var(--text-muted);
        max-width: 500px;
        margin: 0 auto 30px;
        font-size: 1.05rem;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .hero-box {
            padding: 40px 25px;
            border-radius: 18px;
        }

        .hero h1 {
            font-size: 2.3rem;
        }

        .hero-stats {
            gap: 30px;
        }

        .stat-number {
            font-size: 2rem;
        }

        .testimonials-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="container">

    <!-- HERO -->
    <section class="hero">
        <div class="hero-box">
            <div class="hero-content">
                <div class="hero-badge"><i class="fas fa-star" style="margin-right: 6px;"></i> Nettoyage automobile professionnel</div>
                <h1>Votre véhicule mérite<br>d'être <span class="highlight">impeccable</span></h1>
                <p class="hero-sub">Nettoyage intérieur, extérieur et detailing premium à Calais. Nous redonnons l'éclat du neuf à votre voiture.</p>
                <div class="hero-buttons">
                    <a href="contact.php" class="btn-hero-primary"><i class="fas fa-paper-plane"></i> Devis gratuit</a>
                    <a href="realisations.php" class="btn-hero-outline"><i class="fas fa-images"></i> Nos réalisations</a>
                </div>

                <div class="hero-divider"></div>

                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Véhicules nettoyés</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">5/5</div>
                        <div class="stat-label">Note clients</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">100%</div>
                        <div class="stat-label">Satisfaction</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES PREVIEW -->
    <section>
        <div class="section-title">
            <h2>Nos Services</h2>
            <p>Des prestations adaptées à chaque besoin, réalisées avec soin et professionnalisme.</p>
            <div class="line"></div>
        </div>

        <div class="services-grid">
            <div class="glass-card service-preview">
                <div class="service-icon"><i class="fas fa-couch"></i></div>
                <h3>Nettoyage intérieur</h3>
                <p>Aspiration complète, nettoyage des plastiques, vitres, sièges et moquettes. Un intérieur comme neuf.</p>
            </div>
            <div class="glass-card service-preview">
                <div class="service-icon"><i class="fas fa-spray-can"></i></div>
                <h3>Nettoyage extérieur</h3>
                <p>Lavage complet, décontamination, lustrage et protection de la carrosserie pour un éclat durable.</p>
            </div>
            <div class="glass-card service-preview">
                <div class="service-icon"><i class="fas fa-gem"></i></div>
                <h3>Formule complète</h3>
                <p>La combinaison parfaite : intérieur + extérieur pour un véhicule totalement remis à neuf.</p>
            </div>
            <div class="glass-card service-preview">
                <div class="service-icon"><i class="fas fa-magic"></i></div>
                <h3>Detailing premium</h3>
                <p>Correction de peinture, polish, traitement céramique. Le soin ultime pour les passionnés.</p>
            </div>
        </div>

        <div style="text-align: center; margin-top: 35px;">
            <a href="services.php" class="btn-neon-outline"><i class="fas fa-arrow-right"></i> Tous nos services</a>
        </div>
    </section>

    <!-- LATEST REALISATIONS -->
    <section>
        <div class="section-title">
            <h2>Nos Dernières Réalisations</h2>
            <p>Découvrez le résultat de notre travail sur les véhicules de nos clients.</p>
            <div class="line"></div>
        </div>

        <div class="real-grid">
            <?php if (!empty($latestRealisations)): ?>
                <?php foreach ($latestRealisations as $r): ?>
                    <?php
                    $images = json_decode($r['image_path'], true);
                    if (!is_array($images)) {
                        $images = $r['image_path'] ? [$r['image_path']] : [];
                    }
                    $jsonImages = htmlspecialchars(json_encode($images));
                    ?>
                    <div class="glass-card real-card">
                        <div class="real-card-img">
                            <?php if (!empty($images)): ?>
                                <img src="<?= htmlspecialchars($images[0]) ?>"
                                    alt="<?= htmlspecialchars($r['title']) ?>"
                                    style="cursor:pointer;"
                                    onclick="openLb(<?= $jsonImages ?>, 0, '<?= htmlspecialchars(addslashes($r['title'])) ?>')">
                                <?php if (count($images) > 1): ?>
                                    <span class="multi-badge"><i class="fas fa-images"></i> <?= count($images) ?> photos</span>
                                    <div class="real-card-thumbs">
                                        <?php foreach (array_slice($images, 1, 4) as $idx => $thumb): ?>
                                            <img src="<?= htmlspecialchars($thumb) ?>"
                                                alt="Photo <?= $idx + 2 ?>"
                                                onclick="openLb(<?= $jsonImages ?>, <?= $idx + 1 ?>, '<?= htmlspecialchars(addslashes($r['title'])) ?>')">
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <div style="height:100%; display:flex; align-items:center; justify-content:center; background:rgba(0,0,0,0.3);">
                                    <i class="fas fa-image" style="font-size:3rem; opacity:0.15;"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="real-card-body">
                            <div class="real-card-title">
                                <h3><?= htmlspecialchars($r['title']) ?></h3>
                                <?php if ($r['price']): ?>
                                    <span class="real-price-tag"><?= htmlspecialchars($r['price']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="glass-card real-card">
                    <div class="real-card-img">
                        <div style="height:100%; display:flex; align-items:center; justify-content:center; background:rgba(0,0,0,0.3);">
                            <i class="fas fa-car" style="font-size:3rem; opacity:0.15;"></i>
                        </div>
                    </div>
                    <div class="real-card-body">
                        <div class="real-card-title"><h3>Bientôt disponible</h3></div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div style="text-align:center; margin-top:35px;">
            <a href="realisations.php" class="btn-neon-outline"><i class="fas fa-th-large"></i> Toutes nos réalisations</a>
        </div>
    </section>

    <!-- WHY US -->
    <section>
        <div class="section-title">
            <h2>Pourquoi Nous Choisir ?</h2>
            <p>La qualité et le professionnalisme au service de votre véhicule.</p>
            <div class="line"></div>
        </div>

        <div class="why-grid">
            <div class="glass-card why-item">
                <i class="fas fa-award"></i>
                <div>
                    <h4>Expertise reconnue</h4>
                    <p>Des années d'expérience dans le nettoyage et le detailing automobile.</p>
                </div>
            </div>
            <div class="glass-card why-item">
                <i class="fas fa-pump-soap"></i>
                <div>
                    <h4>Produits premium</h4>
                    <p>Nous utilisons uniquement des produits professionnels haut de gamme.</p>
                </div>
            </div>
            <div class="glass-card why-item">
                <i class="fas fa-hand-sparkles"></i>
                <div>
                    <h4>Travail minutieux</h4>
                    <p>Chaque détail compte. Nous prenons le temps de faire les choses bien.</p>
                </div>
            </div>
            <div class="glass-card why-item">
                <i class="fas fa-clock"></i>
                <div>
                    <h4>Ponctualité</h4>
                    <p>Respect des délais et disponibilité pour s'adapter à votre emploi du temps.</p>
                </div>
            </div>
            <div class="glass-card why-item">
                <i class="fas fa-euro-sign"></i>
                <div>
                    <h4>Tarifs transparents</h4>
                    <p>Des prix clairs et justes, sans surprise. Devis gratuit avant chaque intervention.</p>
                </div>
            </div>
            <div class="glass-card why-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <h4>Calais & environs</h4>
                    <p>Nous intervenons à Calais et dans les communes environnantes.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- COMMENT CA MARCHE - TIMELINE -->
    <section class="timeline-section">
        <div class="section-title">
            <h2>Comment ça marche ?</h2>
            <p>4 étapes simples pour un véhicule comme neuf.</p>
            <div class="line"></div>
        </div>

        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-dot">1</div>
                <div class="timeline-content">
                    <h4>Contactez-nous</h4>
                    <p>Par téléphone, formulaire ou réseaux sociaux. Décrivez votre véhicule et vos besoins.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-dot">2</div>
                <div class="timeline-content">
                    <h4>Devis gratuit en 24h</h4>
                    <p>On vous envoie un devis détaillé, clair et sans engagement. Vous décidez tranquillement.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-dot">3</div>
                <div class="timeline-content">
                    <h4>On s'occupe de tout</h4>
                    <p>Au créneau convenu, on prend en charge votre véhicule. Vous n'avez rien à faire.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-dot">4</div>
                <div class="timeline-content">
                    <h4>Récupérez votre véhicule</h4>
                    <p>Votre voiture est comme neuve. Photos avant/après et satisfaction garantie.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- AVIS CLIENTS -->
    <section class="testimonials-section">
        <div class="section-title">
            <h2>Ce que disent nos clients</h2>
            <p>La satisfaction de nos clients est notre meilleure publicité.</p>
            <div class="line"></div>
        </div>

        <div class="testimonials-grid">
            <?php if (!empty($avis)): ?>
                <?php foreach ($avis as $a): ?>
                    <div class="glass-card testimonial-card">
                        <div class="testimonial-stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?= $i > $a['rating'] ? 'empty' : '' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="testimonial-text">"<?= htmlspecialchars($a['message']) ?>"</p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar"><?= mb_strtoupper(mb_substr($a['name'], 0, 1)) ?></div>
                            <div>
                                <div class="testimonial-name"><?= htmlspecialchars($a['name']) ?></div>
                                <?php if ($a['vehicle']): ?>
                                    <div class="testimonial-vehicle"><?= htmlspecialchars($a['vehicle']) ?></div>
                                <?php endif; ?>
                                <?php if ($a['source']): ?>
                                    <div class="testimonial-source"><i class="fab fa-facebook" style="margin-right:4px;"></i><?= htmlspecialchars($a['source']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Avis par défaut si aucun en base -->
                <div class="glass-card testimonial-card">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Ma voiture n'avait jamais été aussi propre ! Le travail est minutieux, le résultat bluffant. Je recommande à 100%."</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">S</div>
                        <div>
                            <div class="testimonial-name">Sophie L.</div>
                            <div class="testimonial-vehicle">Peugeot 3008</div>
                        </div>
                    </div>
                </div>
                <div class="glass-card testimonial-card">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Service au top ! Ponctuel, professionnel et résultat impeccable. Mon Audi brille comme au premier jour."</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">M</div>
                        <div>
                            <div class="testimonial-name">Mehdi B.</div>
                            <div class="testimonial-vehicle">Audi A4</div>
                        </div>
                    </div>
                </div>
                <div class="glass-card testimonial-card">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Excellent rapport qualité-prix. L'intérieur de ma Clio était vraiment sale, maintenant c'est comme neuf !"</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">J</div>
                        <div>
                            <div class="testimonial-name">Julie D.</div>
                            <div class="testimonial-vehicle">Renault Clio</div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <h2>Prêt à redonner vie à votre véhicule ?</h2>
        <p>Contactez-nous dès maintenant pour un devis gratuit et sans engagement.</p>
        <a href="contact.php" class="btn-neon"><i class="fas fa-phone"></i> Nous contacter</a>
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
