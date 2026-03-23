<?php include 'header.php'; ?>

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

    .about-intro {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: center;
        padding: 50px 0;
    }

    .about-visual {
        height: 400px;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid var(--glass-border);
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--glass);
        position: relative;
    }

    .about-visual i {
        font-size: 6rem;
        color: var(--neon);
        opacity: 0.4;
    }

    .about-visual::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, transparent, var(--neon), transparent);
    }

    .about-text h2 {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 20px;
        line-height: 1.3;
    }

    .about-text h2 .highlight {
        background: linear-gradient(135deg, var(--neon), var(--purple));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .about-text p {
        color: var(--text-muted);
        line-height: 1.8;
        margin-bottom: 15px;
        font-size: 0.95rem;
    }

    /* VALUES */
    .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 25px;
        padding: 40px 0 60px;
    }

    .value-card {
        text-align: center;
        padding: 40px 25px;
    }

    .value-icon {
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

    .value-card:hover .value-icon {
        background: var(--neon);
        color: #fff;
        box-shadow: 0 0 25px rgba(139, 0, 255, 0.5);
        transform: scale(1.1);
    }

    .value-card h3 {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .value-card p {
        color: var(--text-muted);
        font-size: 0.9rem;
        line-height: 1.6;
    }

    /* STATS */
    .stats-section {
        padding: 60px 0;
        text-align: center;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
        margin-top: 40px;
    }

    .stat-card {
        padding: 30px 20px;
        text-align: center;
    }

    .stat-card .stat-num {
        font-size: 2.5rem;
        font-weight: 900;
        color: var(--purple);
        text-shadow: 0 0 15px rgba(139, 0, 255, 0.3);
        margin-bottom: 8px;
    }

    .stat-card .stat-lbl {
        font-size: 0.9rem;
        color: var(--text-muted);
    }

    /* ENGAGEMENT */
    .engagement-section {
        padding: 60px 0;
    }

    .engagement-list {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-top: 40px;
    }

    .engagement-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 25px;
    }

    .engagement-item i {
        color: var(--neon);
        font-size: 1.3rem;
        margin-top: 3px;
        flex-shrink: 0;
    }

    .engagement-item h4 {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .engagement-item p {
        color: var(--text-muted);
        font-size: 0.85rem;
        line-height: 1.6;
    }

    @media (max-width: 768px) {
        .about-intro {
            grid-template-columns: 1fr;
        }

        .about-visual {
            height: 250px;
        }

        .stats-grid {
            grid-template-columns: 1fr 1fr;
        }

        .engagement-list {
            grid-template-columns: 1fr;
        }

        .page-header h1 {
            font-size: 2rem;
        }

        .about-text h2 {
            font-size: 1.6rem;
        }
    }

    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="container">

    <div class="page-header">
        <h1><i class="fas fa-users" style="margin-right: 10px; color: var(--neon);"></i>À propos</h1>
        <p>Découvrez qui nous sommes et pourquoi nous sommes passionnés par ce que nous faisons.</p>
    </div>

    <!-- INTRO -->
    <div class="about-intro">
        <div class="about-visual">
            <i class="fas fa-car-side"></i>
        </div>
        <div class="about-text">
            <h2>C'tout propre,<br>le nettoyage auto<br><span class="highlight">qui fait la différence</span></h2>
            <p>Basé à <strong>Calais</strong>, C'tout propre est né d'une passion pour l'automobile et le souci du détail. Nous proposons des services de nettoyage professionnel pour redonner l'éclat du neuf à votre véhicule.</p>
            <p>Que vous ayez une citadine du quotidien ou un véhicule premium, nous traitons chaque voiture avec le même soin et la même exigence. Notre objectif : que vous retrouviez le plaisir de monter dans une voiture impeccable.</p>
            <p>Nous utilisons exclusivement des <strong>produits professionnels</strong> et des techniques éprouvées pour garantir un résultat irréprochable à chaque intervention.</p>
            <a href="contact.php" class="btn-neon" style="margin-top: 15px;"><i class="fas fa-paper-plane"></i> Nous contacter</a>
        </div>
    </div>

    <!-- VALUES -->
    <section>
        <div class="section-title">
            <h2>Nos Valeurs</h2>
            <p>Ce qui nous guide au quotidien dans notre travail.</p>
            <div class="line"></div>
        </div>

        <div class="values-grid">
            <div class="glass-card value-card">
                <div class="value-icon"><i class="fas fa-heart"></i></div>
                <h3>Passion</h3>
                <p>Nous aimons ce que nous faisons. Chaque véhicule est traité avec enthousiasme et fierté.</p>
            </div>
            <div class="glass-card value-card">
                <div class="value-icon"><i class="fas fa-search"></i></div>
                <h3>Minutie</h3>
                <p>Le diable est dans les détails. Nous ne laissons rien au hasard pour un résultat parfait.</p>
            </div>
            <div class="glass-card value-card">
                <div class="value-icon"><i class="fas fa-handshake"></i></div>
                <h3>Confiance</h3>
                <p>Tarifs transparents, communication claire et respect de vos biens. Votre confiance est notre priorité.</p>
            </div>
            <div class="glass-card value-card">
                <div class="value-icon"><i class="fas fa-leaf"></i></div>
                <h3>Respect</h3>
                <p>Respect de votre véhicule, de votre temps et de l'environnement avec des produits éco-responsables.</p>
            </div>
        </div>
    </section>

    <!-- STATS -->
    <section class="stats-section">
        <div class="section-title">
            <h2>C'tout propre en chiffres</h2>
            <div class="line"></div>
        </div>

        <div class="stats-grid">
            <div class="glass-card stat-card">
                <div class="stat-num">500+</div>
                <div class="stat-lbl">Véhicules nettoyés</div>
            </div>
            <div class="glass-card stat-card">
                <div class="stat-num">5/5</div>
                <div class="stat-lbl">Note moyenne</div>
            </div>
            <div class="glass-card stat-card">
                <div class="stat-num">100%</div>
                <div class="stat-lbl">Clients satisfaits</div>
            </div>
            <div class="glass-card stat-card">
                <div class="stat-num">Calais</div>
                <div class="stat-lbl">& environs</div>
            </div>
        </div>
    </section>

    <!-- ENGAGEMENTS -->
    <section class="engagement-section">
        <div class="section-title">
            <h2>Nos Engagements</h2>
            <p>Ce que nous garantissons à chaque client.</p>
            <div class="line"></div>
        </div>

        <div class="engagement-list">
            <div class="glass-card engagement-item">
                <i class="fas fa-shield-alt"></i>
                <div>
                    <h4>Satisfaction garantie</h4>
                    <p>Si le résultat ne vous convient pas, on recommence. Simple et sans discussion.</p>
                </div>
            </div>
            <div class="glass-card engagement-item">
                <i class="fas fa-euro-sign"></i>
                <div>
                    <h4>Devis gratuit</h4>
                    <p>Pas de surprise. Vous connaissez le prix avant de vous engager.</p>
                </div>
            </div>
            <div class="glass-card engagement-item">
                <i class="fas fa-clock"></i>
                <div>
                    <h4>Ponctualité</h4>
                    <p>Nous respectons les horaires convenus. Votre temps est précieux.</p>
                </div>
            </div>
            <div class="glass-card engagement-item">
                <i class="fas fa-lock"></i>
                <div>
                    <h4>Véhicule en sécurité</h4>
                    <p>Votre véhicule est entre de bonnes mains. Nous en prenons le plus grand soin.</p>
                </div>
            </div>
            <div class="glass-card engagement-item">
                <i class="fas fa-recycle"></i>
                <div>
                    <h4>Éco-responsable</h4>
                    <p>Utilisation raisonnée de l'eau et produits respectueux de l'environnement.</p>
                </div>
            </div>
            <div class="glass-card engagement-item">
                <i class="fas fa-star"></i>
                <div>
                    <h4>Qualité pro</h4>
                    <p>Matériel et produits professionnels pour un résultat digne d'un detailing center.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section style="text-align: center; padding-bottom: 80px;">
        <h2 style="font-size: 2rem; font-weight: 800; margin-bottom: 15px; text-shadow: 0 0 15px rgba(139,0,255,0.4);">Prêt à essayer ?</h2>
        <p style="color: var(--text-muted); max-width: 500px; margin: 0 auto 30px;">Faites confiance à C'tout propre pour prendre soin de votre véhicule.</p>
        <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
            <a href="contact.php" class="btn-neon"><i class="fas fa-paper-plane"></i> Nous contacter</a>
            <a href="realisations.php" class="btn-neon-outline"><i class="fas fa-images"></i> Voir nos réalisations</a>
        </div>
    </section>

</div>

<?php include 'footer.php'; ?>
