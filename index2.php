<?php include 'header.php'; ?>

<?php
$db_path = __DIR__ . '/admin/db.php';
if (file_exists($db_path)) {
    require_once $db_path;
}

$latestRealisations = [];
if (isset($pdo)) {
    try {
        $latestRealisations = $pdo->query("SELECT * FROM realisations ORDER BY id DESC LIMIT 6")->fetchAll();
    } catch (Exception $e) {}
}
?>

<style>
    /* ============================
       HERO V2 - SPLIT LAYOUT
       ============================ */
    .hero2 {
        min-height: 90vh;
        display: flex;
        align-items: center;
        padding: 40px 0;
        position: relative;
        overflow: hidden;
    }

    .hero2::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 50%;
        height: 100%;
        background: radial-gradient(ellipse at 70% 50%, rgba(139, 0, 255, 0.12) 0%, transparent 70%);
        pointer-events: none;
    }

    .hero2::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        right: 0;
        height: 100px;
        background: linear-gradient(to top, var(--bg-dark), transparent);
        pointer-events: none;
    }

    .hero2-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: center;
    }

    .hero2-left h1 {
        font-size: 3.2rem;
        font-weight: 900;
        line-height: 1.1;
        margin-bottom: 25px;
    }

    .hero2-left h1 .line1 {
        display: block;
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--purple);
        letter-spacing: 4px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .hero2-left h1 .gradient-text {
        background: linear-gradient(135deg, #fff 30%, var(--purple));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero2-desc {
        color: var(--text-muted);
        font-size: 1.05rem;
        line-height: 1.8;
        margin-bottom: 35px;
        max-width: 480px;
    }

    .hero2-buttons {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 45px;
    }

    .hero2-trust {
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .trust-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--text-muted);
        font-size: 0.85rem;
    }

    .trust-item i {
        color: var(--neon);
        font-size: 1rem;
    }

    /* Hero right - Floating cards */
    .hero2-right {
        position: relative;
        height: 500px;
    }

    .float-card {
        position: absolute;
        background: var(--glass);
        backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        padding: 20px;
        animation: float 6s ease-in-out infinite;
    }

    .float-card:nth-child(1) {
        top: 0;
        right: 0;
        width: 280px;
        animation-delay: 0s;
    }

    .float-card:nth-child(2) {
        top: 50%;
        left: 0;
        transform: translateY(-50%);
        width: 240px;
        animation-delay: 2s;
    }

    .float-card:nth-child(3) {
        bottom: 0;
        right: 30px;
        width: 260px;
        animation-delay: 4s;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-15px); }
    }

    .float-card:nth-child(2) {
        animation-name: float2;
    }

    @keyframes float2 {
        0%, 100% { transform: translateY(-50%); }
        50% { transform: translateY(calc(-50% - 15px)); }
    }

    .float-card-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(139, 0, 255, 0.15);
        border-radius: 12px;
        color: var(--neon);
        font-size: 1.2rem;
        margin-bottom: 12px;
    }

    .float-card h4 {
        font-size: 0.95rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .float-card p {
        color: var(--text-muted);
        font-size: 0.8rem;
        line-height: 1.5;
    }

    .float-card .rating {
        display: flex;
        gap: 3px;
        margin-top: 8px;
    }

    .float-card .rating i {
        color: #ffd700;
        font-size: 0.85rem;
    }

    /* ============================
       SERVICES V2 - HORIZONTAL SCROLL CARDS
       ============================ */
    .services2-scroll {
        display: flex;
        gap: 25px;
        overflow-x: auto;
        padding: 10px 0 30px;
        scroll-snap-type: x mandatory;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }

    .services2-scroll::-webkit-scrollbar {
        display: none;
    }

    .service2-card {
        flex: 0 0 300px;
        scroll-snap-align: start;
        padding: 0;
        overflow: hidden;
        cursor: pointer;
    }

    .service2-card-top {
        height: 160px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .service2-card-top::before {
        content: '';
        position: absolute;
        inset: 0;
        opacity: 0.15;
        transition: opacity 0.3s;
    }

    .service2-card:nth-child(1) .service2-card-top::before {
        background: linear-gradient(135deg, #8b00ff, #4b0082);
    }

    .service2-card:nth-child(2) .service2-card-top::before {
        background: linear-gradient(135deg, #6200ea, #304ffe);
    }

    .service2-card:nth-child(3) .service2-card-top::before {
        background: linear-gradient(135deg, #aa00ff, #6200ea);
    }

    .service2-card:nth-child(4) .service2-card-top::before {
        background: linear-gradient(135deg, #7c4dff, #536dfe);
    }

    .service2-card:nth-child(5) .service2-card-top::before {
        background: linear-gradient(135deg, #d500f9, #8b00ff);
    }

    .service2-card:hover .service2-card-top::before {
        opacity: 0.35;
    }

    .service2-card-top i {
        font-size: 3.5rem;
        color: var(--neon);
        z-index: 1;
        transition: transform 0.3s;
    }

    .service2-card:hover .service2-card-top i {
        transform: scale(1.15);
    }

    .service2-card-number {
        position: absolute;
        top: 12px;
        left: 15px;
        font-size: 3rem;
        font-weight: 900;
        color: rgba(139, 0, 255, 0.1);
        z-index: 0;
    }

    .service2-card-body {
        padding: 25px;
    }

    .service2-card-body h3 {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .service2-card-body p {
        color: var(--text-muted);
        font-size: 0.85rem;
        line-height: 1.6;
        margin-bottom: 15px;
    }

    .service2-link {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--purple);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .service2-link i {
        transition: transform 0.3s;
    }

    .service2-card:hover .service2-link i {
        transform: translateX(5px);
    }

    /* ============================
       BEFORE/AFTER SECTION
       ============================ */
    .ba-section {
        padding: 80px 0;
    }

    .ba-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    .ba-card {
        padding: 0;
        overflow: hidden;
        position: relative;
    }

    .ba-card-img {
        height: 280px;
        overflow: hidden;
        position: relative;
    }

    .ba-card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }

    .ba-card:hover .ba-card-img img {
        transform: scale(1.08);
    }

    .ba-card-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 25px 20px 20px;
        background: linear-gradient(to top, rgba(10, 0, 20, 0.95), transparent);
    }

    .ba-card-overlay h4 {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .ba-card-overlay .ba-meta {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .ba-card-overlay .ba-price {
        background: rgba(139, 0, 255, 0.25);
        color: var(--purple);
        padding: 2px 10px;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .ba-card-overlay .ba-location {
        color: var(--text-muted);
        font-size: 0.75rem;
    }

    .ba-card-thumbstrip {
        display: flex;
        gap: 5px;
        padding: 10px 15px;
        background: rgba(0, 0, 0, 0.3);
    }

    .ba-card-thumbstrip img {
        width: 45px;
        height: 35px;
        object-fit: cover;
        border-radius: 5px;
        border: 1px solid var(--glass-border);
        cursor: pointer;
        transition: all 0.2s;
        opacity: 0.7;
    }

    .ba-card-thumbstrip img:hover {
        opacity: 1;
        border-color: var(--neon);
        transform: scale(1.1);
    }

    .ba-card .photo-count {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(5px);
        color: #fff;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        z-index: 2;
    }

    /* ============================
       TESTIMONIALS
       ============================ */
    .testimonials-section {
        padding: 80px 0;
    }

    .testimonials-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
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

    /* ============================
       CTA V2 - GRADIENT BOX
       ============================ */
    .cta2 {
        margin: 40px 0 80px;
        border-radius: 25px;
        padding: 60px 40px;
        text-align: center;
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, rgba(139, 0, 255, 0.15), rgba(75, 0, 130, 0.2));
        border: 1px solid rgba(139, 0, 255, 0.3);
    }

    .cta2::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle at 30% 50%, rgba(139, 0, 255, 0.1) 0%, transparent 50%);
        animation: ctaPulse 6s ease-in-out infinite;
    }

    @keyframes ctaPulse {
        0%, 100% { transform: rotate(0deg); }
        50% { transform: rotate(3deg); }
    }

    .cta2 > * {
        position: relative;
        z-index: 1;
    }

    .cta2 h2 {
        font-size: 2.2rem;
        font-weight: 900;
        margin-bottom: 10px;
    }

    .cta2 p {
        color: var(--text-muted);
        font-size: 1.05rem;
        max-width: 500px;
        margin: 0 auto 30px;
    }

    .cta2-buttons {
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .cta2-phone {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 1.3rem;
        font-weight: 800;
        color: #fff;
        margin-top: 25px;
        text-shadow: 0 0 15px rgba(139, 0, 255, 0.4);
    }

    .cta2-phone i {
        color: var(--neon);
    }

    /* ============================
       PROCESS V2 - TIMELINE
       ============================ */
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

    /* ============================
       RESPONSIVE
       ============================ */
    @media (max-width: 992px) {
        .hero2-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .hero2-right {
            height: 350px;
        }

        .ba-grid {
            grid-template-columns: 1fr 1fr;
        }

        .testimonials-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .hero2 {
            min-height: auto;
            padding: 60px 0;
        }

        .hero2-left h1 {
            font-size: 2.2rem;
        }

        .hero2-right {
            display: none;
        }

        .ba-grid {
            grid-template-columns: 1fr;
        }

        .service2-card {
            flex: 0 0 260px;
        }

        .cta2 {
            padding: 40px 25px;
        }

        .cta2 h2 {
            font-size: 1.6rem;
        }
    }
</style>

<div class="container">

    <!-- ============================
         HERO V2
         ============================ -->
    <section class="hero2">
        <div class="hero2-grid">
            <div class="hero2-left">
                <h1>
                    <span class="line1">C'tout propre - Calais</span>
                    <span class="gradient-text">L'art du nettoyage automobile</span>
                </h1>
                <p class="hero2-desc">
                    Service professionnel de nettoyage auto à Calais. Du simple lavage au detailing complet, 
                    nous traitons votre véhicule avec passion et expertise.
                </p>
                <div class="hero2-buttons">
                    <a href="contact.php" class="btn-neon"><i class="fas fa-calendar-check"></i> Prendre rendez-vous</a>
                    <a href="tarifs.php" class="btn-neon-outline"><i class="fas fa-tags"></i> Voir les tarifs</a>
                </div>
                <div class="hero2-trust">
                    <div class="trust-item"><i class="fas fa-check-circle"></i> 500+ véhicules</div>
                    <div class="trust-item"><i class="fas fa-star"></i> 5/5 avis clients</div>
                    <div class="trust-item"><i class="fas fa-shield-alt"></i> Satisfaction garantie</div>
                </div>
            </div>

            <div class="hero2-right">
                <div class="float-card">
                    <div class="float-card-icon"><i class="fas fa-gem"></i></div>
                    <h4>Formule complète</h4>
                    <p>Intérieur + Extérieur. Le plus demandé par nos clients.</p>
                    <div class="rating">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                </div>
                <div class="float-card">
                    <div class="float-card-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <h4>Calais & environs</h4>
                    <p>Intervention à domicile ou sur place, à votre convenance.</p>
                </div>
                <div class="float-card">
                    <div class="float-card-icon"><i class="fas fa-hand-sparkles"></i></div>
                    <h4>Résultat garanti</h4>
                    <p>Produits pro et techniques éprouvées pour un rendu impeccable.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================
         SERVICES V2 - HORIZONTAL SCROLL
         ============================ -->
    <section>
        <div class="section-title">
            <h2>Ce que nous proposons</h2>
            <p>Faites défiler pour découvrir nos prestations</p>
            <div class="line"></div>
        </div>

        <div class="services2-scroll">
            <div class="glass-card service2-card" onclick="location.href='services.php'">
                <div class="service2-card-top">
                    <span class="service2-card-number">01</span>
                    <i class="fas fa-couch"></i>
                </div>
                <div class="service2-card-body">
                    <h3>Nettoyage Intérieur</h3>
                    <p>Aspiration, shampouinage sièges, nettoyage plastiques et vitres. Parfum offert.</p>
                    <span class="service2-link">En savoir plus <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>

            <div class="glass-card service2-card" onclick="location.href='services.php'">
                <div class="service2-card-top">
                    <span class="service2-card-number">02</span>
                    <i class="fas fa-spray-can"></i>
                </div>
                <div class="service2-card-body">
                    <h3>Nettoyage Extérieur</h3>
                    <p>Lavage carrosserie, jantes, pneus, vitres. Séchage microfibre et dressing pneus.</p>
                    <span class="service2-link">En savoir plus <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>

            <div class="glass-card service2-card" onclick="location.href='services.php'">
                <div class="service2-card-top">
                    <span class="service2-card-number">03</span>
                    <i class="fas fa-gem"></i>
                </div>
                <div class="service2-card-body">
                    <h3>Formule Complète</h3>
                    <p>Le meilleur des deux : intérieur + extérieur + cire de protection.</p>
                    <span class="service2-link">En savoir plus <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>

            <div class="glass-card service2-card" onclick="location.href='services.php'">
                <div class="service2-card-top">
                    <span class="service2-card-number">04</span>
                    <i class="fas fa-magic"></i>
                </div>
                <div class="service2-card-body">
                    <h3>Detailing Premium</h3>
                    <p>Correction peinture, polish, traitement céramique. Le soin ultime.</p>
                    <span class="service2-link">En savoir plus <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>

            <div class="glass-card service2-card" onclick="location.href='services.php'">
                <div class="service2-card-top">
                    <span class="service2-card-number">05</span>
                    <i class="fas fa-chair"></i>
                </div>
                <div class="service2-card-body">
                    <h3>Rénovation Cuir</h3>
                    <p>Nettoyage, dégraissage, réhydratation et protection anti-UV du cuir.</p>
                    <span class="service2-link">En savoir plus <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================
         REALISATIONS V2 - OVERLAY CARDS
         ============================ -->
    <section class="ba-section">
        <div class="section-title">
            <h2>Nos Dernières Réalisations</h2>
            <p>Avant / Après : la preuve en images de notre savoir-faire.</p>
            <div class="line"></div>
        </div>

        <?php if (!empty($latestRealisations)): ?>
            <div class="ba-grid">
                <?php foreach ($latestRealisations as $r): ?>
                    <?php
                    $images = json_decode($r['image_path'], true);
                    if (!is_array($images)) $images = $r['image_path'] ? [$r['image_path']] : [];
                    $jsonImages = htmlspecialchars(json_encode($images));
                    ?>
                    <div class="glass-card ba-card">
                        <div class="ba-card-img"
                             style="cursor:pointer;"
                             onclick="openLb(<?= $jsonImages ?>, 0, '<?= htmlspecialchars(addslashes($r['title'])) ?>')">
                            <?php if (!empty($images)): ?>
                                <img src="<?= htmlspecialchars($images[0]) ?>" alt="<?= htmlspecialchars($r['title']) ?>">
                            <?php endif; ?>
                            <?php if (count($images) > 1): ?>
                                <span class="photo-count"><i class="fas fa-camera"></i> <?= count($images) ?></span>
                            <?php endif; ?>
                            <div class="ba-card-overlay">
                                <h4><?= htmlspecialchars($r['title']) ?></h4>
                                <div class="ba-meta">
                                    <?php if ($r['price']): ?>
                                        <span class="ba-price"><?= htmlspecialchars($r['price']) ?></span>
                                    <?php endif; ?>
                                    <?php if ($r['location']): ?>
                                        <span class="ba-location"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($r['location']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php if (count($images) > 1): ?>
                            <div class="ba-card-thumbstrip">
                                <?php foreach (array_slice($images, 1, 5) as $idx => $thumb): ?>
                                    <img src="<?= htmlspecialchars($thumb) ?>" alt="Détail"
                                        onclick="openLb(<?= $jsonImages ?>, <?= $idx + 1 ?>, '<?= htmlspecialchars(addslashes($r['title'])) ?>')">
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align:center; padding:60px 20px; color:var(--text-muted);">
                <i class="fas fa-images" style="font-size:3rem; opacity:0.2; display:block; margin-bottom:15px;"></i>
                <p>Les réalisations apparaîtront ici une fois ajoutées depuis l'admin.</p>
            </div>
        <?php endif; ?>

        <div style="text-align:center; margin-top:35px;">
            <a href="realisations.php" class="btn-neon-outline"><i class="fas fa-th-large"></i> Voir toutes nos réalisations</a>
        </div>
    </section>

    <!-- ============================
         PROCESS - TIMELINE
         ============================ -->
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

    <!-- ============================
         TESTIMONIALS
         ============================ -->
    <section class="testimonials-section">
        <div class="section-title">
            <h2>Ce que disent nos clients</h2>
            <p>La satisfaction de nos clients est notre meilleure publicité.</p>
            <div class="line"></div>
        </div>

        <div class="testimonials-grid">
            <div class="glass-card testimonial-card">
                <div class="testimonial-stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p class="testimonial-text">
                    "Ma voiture n'avait jamais été aussi propre ! Le travail est minutieux, le résultat bluffant. Je recommande à 100%."
                </p>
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
                <p class="testimonial-text">
                    "Service au top ! Ponctuel, professionnel et résultat impeccable. Mon Audi brille comme au premier jour."
                </p>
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
                <p class="testimonial-text">
                    "Excellent rapport qualité-prix. L'intérieur de ma Clio était vraiment sale, maintenant c'est comme neuf !"
                </p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">J</div>
                    <div>
                        <div class="testimonial-name">Julie D.</div>
                        <div class="testimonial-vehicle">Renault Clio</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================
         CTA V2
         ============================ -->
    <div class="cta2">
        <h2>Votre véhicule mérite le meilleur</h2>
        <p>Devis gratuit en moins de 24h. Résultat garanti ou on recommence.</p>
        <div class="cta2-buttons">
            <a href="contact.php" class="btn-neon"><i class="fas fa-paper-plane"></i> Demander un devis</a>
            <a href="realisations.php" class="btn-neon-outline"><i class="fas fa-images"></i> Voir nos résultats</a>
        </div>
        <div class="cta2-phone">
            <i class="fas fa-phone-alt"></i> 06 XX XX XX XX
        </div>
    </div>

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
