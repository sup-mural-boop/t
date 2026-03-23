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

    .service-detail {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        align-items: center;
        padding: 60px 0;
        border-bottom: 1px solid var(--glass-border);
    }

    .service-detail:nth-child(even) {
        direction: rtl;
    }

    .service-detail:nth-child(even) > * {
        direction: ltr;
    }

    .service-detail:last-child {
        border-bottom: none;
    }

    .service-visual {
        background: var(--glass);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .service-visual i {
        font-size: 5rem;
        color: var(--neon);
        opacity: 0.6;
        transition: all 0.5s;
    }

    .service-detail:hover .service-visual i {
        opacity: 1;
        transform: scale(1.1);
        text-shadow: 0 0 40px rgba(139, 0, 255, 0.6);
    }

    .service-visual::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, transparent, var(--neon), transparent);
    }

    .service-info h2 {
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 15px;
        color: #fff;
    }

    .service-info .service-tag {
        display: inline-block;
        background: rgba(139, 0, 255, 0.15);
        border: 1px solid rgba(139, 0, 255, 0.3);
        color: var(--purple);
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .service-info p {
        color: var(--text-muted);
        line-height: 1.8;
        margin-bottom: 20px;
        font-size: 0.95rem;
    }

    .service-features {
        list-style: none;
        margin-bottom: 25px;
    }

    .service-features li {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        color: var(--text);
        font-size: 0.9rem;
    }

    .service-features li i {
        color: var(--neon);
        font-size: 0.8rem;
        width: 20px;
        text-align: center;
    }

    .process-section {
        padding: 80px 0;
    }

    .process-steps {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
        margin-top: 50px;
    }

    .process-step {
        text-align: center;
        padding: 30px 20px;
        position: relative;
    }

    .step-number {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        background: linear-gradient(135deg, var(--neon), var(--purple-dark));
        border-radius: 50%;
        font-size: 1.2rem;
        font-weight: 800;
        color: #fff;
        box-shadow: 0 0 20px rgba(139, 0, 255, 0.3);
    }

    .process-step h4 {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .process-step p {
        color: var(--text-muted);
        font-size: 0.85rem;
        line-height: 1.6;
    }

    @media (max-width: 768px) {
        .service-detail {
            grid-template-columns: 1fr;
        }

        .service-detail:nth-child(even) {
            direction: ltr;
        }

        .process-steps {
            grid-template-columns: 1fr 1fr;
        }

        .page-header h1 {
            font-size: 2rem;
        }
    }

    @media (max-width: 480px) {
        .process-steps {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="container">

    <div class="page-header">
        <h1><i class="fas fa-concierge-bell" style="margin-right: 10px; color: var(--neon);"></i>Nos Services</h1>
        <p>Des prestations professionnelles pour redonner l'éclat du neuf à votre véhicule.</p>
    </div>

    <!-- SERVICE 1 -->
    <div class="service-detail">
        <div class="service-visual">
            <i class="fas fa-couch"></i>
        </div>
        <div class="service-info">
            <span class="service-tag"><i class="fas fa-star"></i> Populaire</span>
            <h2>Nettoyage Intérieur</h2>
            <p>Un nettoyage en profondeur de tout l'habitacle de votre véhicule. Nous redonnons fraîcheur et propreté à chaque recoin de votre intérieur.</p>
            <ul class="service-features">
                <li><i class="fas fa-check"></i> Aspiration complète (sièges, moquettes, coffre)</li>
                <li><i class="fas fa-check"></i> Nettoyage et désinfection des plastiques</li>
                <li><i class="fas fa-check"></i> Nettoyage des vitres intérieures</li>
                <li><i class="fas fa-check"></i> Shampouinage des sièges tissu / cuir</li>
                <li><i class="fas fa-check"></i> Nettoyage du tableau de bord et console</li>
                <li><i class="fas fa-check"></i> Parfum d'ambiance offert</li>
            </ul>
            <a href="contact.php" class="btn-neon"><i class="fas fa-paper-plane"></i> Demander un devis</a>
        </div>
    </div>

    <!-- SERVICE 2 -->
    <div class="service-detail">
        <div class="service-visual">
            <i class="fas fa-spray-can"></i>
        </div>
        <div class="service-info">
            <span class="service-tag"><i class="fas fa-bolt"></i> Rapide</span>
            <h2>Nettoyage Extérieur</h2>
            <p>Votre carrosserie retrouve son brillant d'origine grâce à notre lavage professionnel et nos techniques de protection.</p>
            <ul class="service-features">
                <li><i class="fas fa-check"></i> Prélavage et décontamination</li>
                <li><i class="fas fa-check"></i> Lavage carrosserie au shampooing pro</li>
                <li><i class="fas fa-check"></i> Nettoyage des jantes et pneus</li>
                <li><i class="fas fa-check"></i> Lustrage des vitres extérieures</li>
                <li><i class="fas fa-check"></i> Séchage soigné à la microfibre</li>
                <li><i class="fas fa-check"></i> Dressing pneus (effet mouillé)</li>
            </ul>
            <a href="contact.php" class="btn-neon"><i class="fas fa-paper-plane"></i> Demander un devis</a>
        </div>
    </div>

    <!-- SERVICE 3 -->
    <div class="service-detail">
        <div class="service-visual">
            <i class="fas fa-gem"></i>
        </div>
        <div class="service-info">
            <span class="service-tag"><i class="fas fa-fire"></i> Best-seller</span>
            <h2>Formule Complète</h2>
            <p>La formule idéale : intérieur + extérieur pour un véhicule totalement remis à neuf. Notre prestation la plus demandée.</p>
            <ul class="service-features">
                <li><i class="fas fa-check"></i> Tout le nettoyage intérieur inclus</li>
                <li><i class="fas fa-check"></i> Tout le nettoyage extérieur inclus</li>
                <li><i class="fas fa-check"></i> Traitement anti-odeurs</li>
                <li><i class="fas fa-check"></i> Cire de protection carrosserie</li>
                <li><i class="fas fa-check"></i> Nettoyage compartiment moteur (en option)</li>
                <li><i class="fas fa-check"></i> Tarif avantageux vs formules séparées</li>
            </ul>
            <a href="contact.php" class="btn-neon"><i class="fas fa-paper-plane"></i> Demander un devis</a>
        </div>
    </div>

    <!-- SERVICE 4 -->
    <div class="service-detail">
        <div class="service-visual">
            <i class="fas fa-magic"></i>
        </div>
        <div class="service-info">
            <span class="service-tag"><i class="fas fa-crown"></i> Premium</span>
            <h2>Detailing Premium</h2>
            <p>Le soin ultime pour les passionnés d'automobile. Correction de peinture, polissage et protection céramique pour un résultat exceptionnel.</p>
            <ul class="service-features">
                <li><i class="fas fa-check"></i> Correction des micro-rayures</li>
                <li><i class="fas fa-check"></i> Polish machine multi-étapes</li>
                <li><i class="fas fa-check"></i> Traitement céramique longue durée</li>
                <li><i class="fas fa-check"></i> Rénovation des optiques</li>
                <li><i class="fas fa-check"></i> Rénovation du cuir (si applicable)</li>
                <li><i class="fas fa-check"></i> Protection hydrophobe vitres</li>
            </ul>
            <a href="contact.php" class="btn-neon"><i class="fas fa-paper-plane"></i> Demander un devis</a>
        </div>
    </div>

    <!-- SERVICE 5 -->
    <div class="service-detail">
        <div class="service-visual">
            <i class="fas fa-chair"></i>
        </div>
        <div class="service-info">
            <span class="service-tag"><i class="fas fa-tools"></i> Spécialisé</span>
            <h2>Rénovation Cuir & Sellerie</h2>
            <p>Vos sièges en cuir ont perdu leur éclat ? Nous leur redonnons vie grâce à un traitement de rénovation professionnel.</p>
            <ul class="service-features">
                <li><i class="fas fa-check"></i> Nettoyage en profondeur du cuir</li>
                <li><i class="fas fa-check"></i> Dégraissage et décontamination</li>
                <li><i class="fas fa-check"></i> Réhydratation et nourrissage</li>
                <li><i class="fas fa-check"></i> Protection anti-UV et anti-craquelure</li>
                <li><i class="fas fa-check"></i> Résultat souple et brillant</li>
            </ul>
            <a href="contact.php" class="btn-neon"><i class="fas fa-paper-plane"></i> Demander un devis</a>
        </div>
    </div>

    <!-- PROCESS -->
    <section class="process-section">
        <div class="section-title">
            <h2>Comment ça marche ?</h2>
            <p>Un processus simple et rapide en 4 étapes.</p>
            <div class="line"></div>
        </div>

        <div class="process-steps">
            <div class="glass-card process-step">
                <div class="step-number">1</div>
                <h4>Contactez-nous</h4>
                <p>Décrivez votre véhicule et le service souhaité via notre formulaire ou par téléphone.</p>
            </div>
            <div class="glass-card process-step">
                <div class="step-number">2</div>
                <h4>Devis gratuit</h4>
                <p>Nous vous envoyons un devis détaillé et transparent, sans engagement.</p>
            </div>
            <div class="glass-card process-step">
                <div class="step-number">3</div>
                <h4>Rendez-vous</h4>
                <p>On fixe un créneau qui vous convient. On se déplace ou vous venez à nous.</p>
            </div>
            <div class="glass-card process-step">
                <div class="step-number">4</div>
                <h4>Résultat garanti</h4>
                <p>Votre véhicule est comme neuf. 100% satisfait ou on recommence !</p>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section style="text-align: center; padding-bottom: 80px;">
        <h2 style="font-size: 2rem; font-weight: 800; margin-bottom: 15px; text-shadow: 0 0 15px rgba(139,0,255,0.4);">Un service sur mesure ?</h2>
        <p style="color: var(--text-muted); max-width: 500px; margin: 0 auto 30px;">Vous avez un besoin spécifique ? Contactez-nous et nous créerons une prestation adaptée.</p>
        <a href="contact.php" class="btn-neon"><i class="fas fa-paper-plane"></i> Nous contacter</a>
    </section>

</div>

<?php include 'footer.php'; ?>
