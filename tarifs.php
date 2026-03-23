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

    .pricing-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 30px;
        padding: 40px 0 60px;
    }

    .pricing-card {
        text-align: center;
        padding: 40px 30px;
        position: relative;
        overflow: hidden;
    }

    .pricing-card.featured {
        border-color: var(--neon);
        box-shadow: 0 0 30px rgba(139, 0, 255, 0.2);
        transform: scale(1.03);
    }

    .pricing-card.featured::before {
        content: 'POPULAIRE';
        position: absolute;
        top: 20px;
        right: -35px;
        background: linear-gradient(135deg, var(--neon), var(--purple-dark));
        color: #fff;
        padding: 5px 40px;
        font-size: 0.7rem;
        font-weight: 800;
        transform: rotate(45deg);
        letter-spacing: 1px;
    }

    .pricing-icon {
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        background: rgba(139, 0, 255, 0.1);
        border: 1px solid var(--glass-border);
        border-radius: 50%;
        font-size: 1.8rem;
        color: var(--neon);
    }

    .pricing-card h3 {
        font-size: 1.3rem;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .pricing-card .price-tag {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-bottom: 25px;
    }

    .pricing-card .price {
        font-size: 2.8rem;
        font-weight: 900;
        color: var(--purple);
        margin-bottom: 5px;
        text-shadow: 0 0 15px rgba(139, 0, 255, 0.3);
    }

    .pricing-card .price small {
        font-size: 0.9rem;
        color: var(--text-muted);
        font-weight: 400;
    }

    .pricing-card .price-note {
        font-size: 0.8rem;
        color: var(--text-muted);
        margin-bottom: 25px;
    }

    .pricing-features {
        list-style: none;
        margin-bottom: 30px;
        text-align: left;
    }

    .pricing-features li {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid rgba(139, 0, 255, 0.1);
        font-size: 0.9rem;
        color: var(--text);
    }

    .pricing-features li:last-child {
        border-bottom: none;
    }

    .pricing-features li i {
        color: var(--neon);
        font-size: 0.8rem;
        width: 18px;
        text-align: center;
    }

    .pricing-features li.disabled {
        color: var(--text-muted);
        opacity: 0.5;
    }

    .pricing-features li.disabled i {
        color: var(--text-muted);
    }

    /* SIZE TABLE */
    .size-section {
        padding: 40px 0 80px;
    }

    .size-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border: 1px solid var(--glass-border);
        border-radius: 15px;
        overflow: hidden;
        margin-top: 30px;
    }

    .size-table thead {
        background: rgba(139, 0, 255, 0.15);
    }

    .size-table th {
        padding: 15px 20px;
        text-align: left;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--purple);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .size-table td {
        padding: 14px 20px;
        border-top: 1px solid rgba(139, 0, 255, 0.1);
        font-size: 0.9rem;
        color: var(--text);
    }

    .size-table tbody tr {
        transition: background 0.3s;
    }

    .size-table tbody tr:hover {
        background: rgba(139, 0, 255, 0.05);
    }

    .size-table .type-icon {
        margin-right: 8px;
        color: var(--neon);
    }

    .pricing-note {
        text-align: center;
        padding: 30px;
        margin-top: 30px;
        font-size: 0.9rem;
        color: var(--text-muted);
        line-height: 1.7;
    }

    .pricing-note i {
        color: var(--neon);
        margin-right: 5px;
    }

    @media (max-width: 768px) {
        .pricing-card.featured {
            transform: none;
        }

        .page-header h1 {
            font-size: 2rem;
        }

        .size-table {
            font-size: 0.85rem;
        }

        .size-table th, .size-table td {
            padding: 10px 12px;
        }
    }
</style>

<div class="container">

    <div class="page-header">
        <h1><i class="fas fa-tags" style="margin-right: 10px; color: var(--neon);"></i>Nos Tarifs</h1>
        <p>Des formules claires et transparentes pour tous les budgets. Devis gratuit et personnalisé sur demande.</p>
    </div>

    <div class="pricing-grid">

        <!-- INTERIEUR -->
        <div class="glass-card pricing-card">
            <div class="pricing-icon"><i class="fas fa-couch"></i></div>
            <h3>Nettoyage Intérieur</h3>
            <p class="price-tag">L'essentiel pour un intérieur propre</p>
            <div class="price">À partir de 50€</div>
            <p class="price-note">Selon taille du véhicule</p>
            <ul class="pricing-features">
                <li><i class="fas fa-check"></i> Aspiration complète</li>
                <li><i class="fas fa-check"></i> Nettoyage plastiques</li>
                <li><i class="fas fa-check"></i> Vitres intérieures</li>
                <li><i class="fas fa-check"></i> Shampouinage sièges</li>
                <li><i class="fas fa-check"></i> Parfum offert</li>
                <li class="disabled"><i class="fas fa-times"></i> Nettoyage extérieur</li>
                <li class="disabled"><i class="fas fa-times"></i> Cire de protection</li>
            </ul>
            <a href="contact.php" class="btn-neon" style="width: 100%; justify-content: center;">Devis gratuit</a>
        </div>

        <!-- COMPLET -->
        <div class="glass-card pricing-card featured">
            <div class="pricing-icon"><i class="fas fa-gem"></i></div>
            <h3>Formule Complète</h3>
            <p class="price-tag">Intérieur + Extérieur</p>
            <div class="price">À partir de 90€</div>
            <p class="price-note">Selon taille du véhicule</p>
            <ul class="pricing-features">
                <li><i class="fas fa-check"></i> Aspiration complète</li>
                <li><i class="fas fa-check"></i> Nettoyage plastiques</li>
                <li><i class="fas fa-check"></i> Vitres int. & ext.</li>
                <li><i class="fas fa-check"></i> Shampouinage sièges</li>
                <li><i class="fas fa-check"></i> Lavage carrosserie</li>
                <li><i class="fas fa-check"></i> Jantes & pneus</li>
                <li><i class="fas fa-check"></i> Cire de protection</li>
            </ul>
            <a href="contact.php" class="btn-neon" style="width: 100%; justify-content: center;">Devis gratuit</a>
        </div>

        <!-- DETAILING -->
        <div class="glass-card pricing-card">
            <div class="pricing-icon"><i class="fas fa-magic"></i></div>
            <h3>Detailing Premium</h3>
            <p class="price-tag">Le soin ultime</p>
            <div class="price">Sur devis</div>
            <p class="price-note">Tarif selon état et taille</p>
            <ul class="pricing-features">
                <li><i class="fas fa-check"></i> Formule complète incluse</li>
                <li><i class="fas fa-check"></i> Correction peinture</li>
                <li><i class="fas fa-check"></i> Polish multi-étapes</li>
                <li><i class="fas fa-check"></i> Traitement céramique</li>
                <li><i class="fas fa-check"></i> Rénovation optiques</li>
                <li><i class="fas fa-check"></i> Protection hydrophobe</li>
                <li><i class="fas fa-check"></i> Rénovation cuir</li>
            </ul>
            <a href="contact.php" class="btn-neon" style="width: 100%; justify-content: center;">Demander un devis</a>
        </div>

    </div>

    <!-- SIZE TABLE -->
    <div class="size-section">
        <div class="section-title">
            <h2>Grille selon la taille du véhicule</h2>
            <p>Les tarifs varient selon la catégorie de votre véhicule.</p>
            <div class="line"></div>
        </div>

        <table class="size-table">
            <thead>
                <tr>
                    <th>Type de véhicule</th>
                    <th>Intérieur</th>
                    <th>Extérieur</th>
                    <th>Formule complète</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><i class="fas fa-car type-icon"></i> Citadine (Clio, 208, C3...)</td>
                    <td>50€</td>
                    <td>40€</td>
                    <td>80€</td>
                </tr>
                <tr>
                    <td><i class="fas fa-car-side type-icon"></i> Berline (308, Golf, A3...)</td>
                    <td>60€</td>
                    <td>50€</td>
                    <td>100€</td>
                </tr>
                <tr>
                    <td><i class="fas fa-truck-pickup type-icon"></i> SUV / Crossover</td>
                    <td>70€</td>
                    <td>60€</td>
                    <td>120€</td>
                </tr>
                <tr>
                    <td><i class="fas fa-shuttle-van type-icon"></i> Monospace / Utilitaire</td>
                    <td>80€</td>
                    <td>65€</td>
                    <td>130€</td>
                </tr>
            </tbody>
        </table>

        <div class="glass-card pricing-note">
            <p><i class="fas fa-info-circle"></i> Les tarifs affichés sont indicatifs et peuvent varier selon l'état du véhicule. Un supplément peut s'appliquer pour les véhicules très encrassés, les poils d'animaux, ou les taches tenaces.</p>
            <p style="margin-top: 10px;"><i class="fas fa-gift"></i> <strong>Offre fidélité :</strong> -10% dès la 3ème prestation !</p>
        </div>
    </div>

    <!-- CTA -->
    <section style="text-align: center; padding-bottom: 80px;">
        <h2 style="font-size: 2rem; font-weight: 800; margin-bottom: 15px; text-shadow: 0 0 15px rgba(139,0,255,0.4);">Besoin d'un devis personnalisé ?</h2>
        <p style="color: var(--text-muted); max-width: 500px; margin: 0 auto 30px;">Envoyez-nous des photos de votre véhicule et nous vous ferons un devis gratuit et sans engagement.</p>
        <a href="contact.php" class="btn-neon"><i class="fas fa-paper-plane"></i> Devis gratuit</a>
    </section>

</div>

<?php include 'footer.php'; ?>
