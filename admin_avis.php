<?php include 'admin_header.php'; ?>

<?php
$msg = '';
$msgType = '';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM avis WHERE id = ?")->execute([$id]);
    $msg = "Avis supprimé.";
    $msgType = "success";
}

// Handle add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = trim($_POST['name'] ?? '');
    $vehicle = trim($_POST['vehicle'] ?? '');
    $rating = (int)($_POST['rating'] ?? 5);
    $message = trim($_POST['message'] ?? '');
    $source = trim($_POST['source'] ?? 'Facebook');

    if ($rating < 1) $rating = 1;
    if ($rating > 5) $rating = 5;

    if (!empty($name) && !empty($message)) {
        $stmt = $pdo->prepare("INSERT INTO avis (name, vehicle, rating, message, source) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $vehicle, $rating, $message, $source]);
        $msg = "Avis ajouté avec succès !";
        $msgType = "success";
    } else {
        $msg = "Veuillez remplir le nom et le message.";
        $msgType = "danger";
    }
}

// Handle edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = (int)$_POST['edit_id'];
    $name = trim($_POST['edit_name'] ?? '');
    $vehicle = trim($_POST['edit_vehicle'] ?? '');
    $rating = (int)($_POST['edit_rating'] ?? 5);
    $message = trim($_POST['edit_message'] ?? '');
    $source = trim($_POST['edit_source'] ?? 'Facebook');

    if ($rating < 1) $rating = 1;
    if ($rating > 5) $rating = 5;

    if (!empty($name) && !empty($message)) {
        $stmt = $pdo->prepare("UPDATE avis SET name = ?, vehicle = ?, rating = ?, message = ?, source = ? WHERE id = ?");
        $stmt->execute([$name, $vehicle, $rating, $message, $source, $id]);
        $msg = "Avis modifié avec succès !";
        $msgType = "success";
    }
}

// Get all avis
$avisList = $pdo->query("SELECT * FROM avis ORDER BY id DESC")->fetchAll();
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

    /* ADD FORM */
    .add-form-card {
        padding: 30px;
        margin-bottom: 30px;
    }

    .add-form-card h3 {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 20px;
        color: var(--purple);
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 15px;
    }

    .form-row-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    /* RATING INPUT */
    .rating-input {
        display: flex;
        gap: 5px;
        align-items: center;
    }

    .rating-input .star {
        font-size: 1.5rem;
        color: rgba(255, 215, 0, 0.2);
        cursor: pointer;
        transition: color 0.2s;
    }

    .rating-input .star.active {
        color: #ffd700;
    }

    .rating-input .star:hover {
        color: #ffd700;
    }

    /* AVIS CARDS */
    .avis-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 20px;
    }

    .avis-card {
        padding: 25px;
        position: relative;
    }

    .avis-card::before {
        content: '\201C';
        position: absolute;
        top: 10px;
        left: 18px;
        font-size: 3.5rem;
        color: rgba(139, 0, 255, 0.12);
        font-family: serif;
        line-height: 1;
    }

    .avis-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    .avis-stars {
        display: flex;
        gap: 3px;
    }

    .avis-stars i {
        color: #ffd700;
        font-size: 0.85rem;
    }

    .avis-stars i.empty {
        color: rgba(255, 215, 0, 0.2);
    }

    .avis-source-badge {
        background: rgba(24, 119, 242, 0.15);
        border: 1px solid rgba(24, 119, 242, 0.3);
        color: #1877f2;
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .avis-card-text {
        color: var(--text-muted);
        font-size: 0.9rem;
        line-height: 1.6;
        font-style: italic;
        margin-bottom: 15px;
    }

    .avis-card-author {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    .avis-avatar {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--neon), var(--purple-dark));
        border-radius: 50%;
        color: #fff;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .avis-name {
        font-size: 0.9rem;
        font-weight: 700;
    }

    .avis-vehicle {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    .avis-actions {
        display: flex;
        gap: 10px;
        border-top: 1px solid rgba(139, 0, 255, 0.1);
        padding-top: 12px;
    }

    .btn-edit {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 16px;
        background: rgba(139, 0, 255, 0.15);
        border: 1px solid rgba(139, 0, 255, 0.4);
        color: var(--purple);
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        font-family: 'Poppins', sans-serif;
    }

    .btn-edit:hover {
        background: var(--neon);
        color: #fff;
    }

    .btn-delete {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 16px;
        background: rgba(255, 82, 82, 0.1);
        border: 1px solid rgba(255, 82, 82, 0.3);
        color: var(--danger);
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        font-family: 'Poppins', sans-serif;
    }

    .btn-delete:hover {
        background: var(--danger);
        color: #fff;
    }

    /* EDIT MODAL */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(5px);
        z-index: 2000;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .modal-overlay.show {
        display: flex;
    }

    .modal-card {
        width: 100%;
        max-width: 550px;
        max-height: 90vh;
        overflow-y: auto;
        padding: 30px;
    }

    .modal-card h3 {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 20px;
        color: var(--purple);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .modal-close {
        background: none;
        border: none;
        color: var(--text-muted);
        font-size: 1.5rem;
        cursor: pointer;
        transition: color 0.3s;
    }

    .modal-close:hover {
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

    .info-box {
        padding: 15px 20px;
        background: rgba(24, 119, 242, 0.08);
        border: 1px solid rgba(24, 119, 242, 0.2);
        border-radius: 12px;
        margin-bottom: 25px;
        font-size: 0.85rem;
        color: var(--text-muted);
        line-height: 1.6;
    }

    .info-box i {
        color: #1877f2;
        margin-right: 6px;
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
        .form-row {
            grid-template-columns: 1fr;
        }

        .form-row-2 {
            grid-template-columns: 1fr;
        }

        .avis-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="container admin-content">

    <div class="admin-title">
        <h1><i class="fas fa-star" style="margin-right: 10px; color: var(--neon);"></i>Gérer les avis clients</h1>
        <span class="count-badge"><?= count($avisList) ?> avis</span>
    </div>

    <?php if ($msg): ?>
        <div class="alert alert-<?= $msgType ?>">
            <i class="fas fa-<?= $msgType === 'success' ? 'check-circle' : 'exclamation-circle' ?>" style="margin-right: 8px;"></i><?= $msg ?>
        </div>
    <?php endif; ?>

    <div class="info-box">
        <i class="fab fa-facebook"></i> <strong>Astuce :</strong> Copiez les avis que vos clients laissent sur votre page Facebook et ajoutez-les ici. Ils s'afficheront automatiquement sur la page d'accueil de votre site.
    </div>

    <!-- ADD FORM -->
    <div class="glass-card add-form-card">
        <h3><i class="fas fa-plus-circle" style="margin-right: 8px;"></i>Ajouter un avis client</h3>
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Nom du client *</label>
                    <input type="text" name="name" class="form-input" placeholder="Ex: Sophie L." required>
                </div>
                <div class="form-group">
                    <label>Véhicule</label>
                    <input type="text" name="vehicle" class="form-input" placeholder="Ex: Peugeot 3008">
                </div>
                <div class="form-group">
                    <label>Source</label>
                    <select name="source" class="form-input">
                        <option value="Facebook">Facebook</option>
                        <option value="Google">Google</option>
                        <option value="Instagram">Instagram</option>
                        <option value="Bouche à oreille">Bouche à oreille</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Note</label>
                <div class="rating-input" id="addRating">
                    <i class="fas fa-star star active" data-val="1"></i>
                    <i class="fas fa-star star active" data-val="2"></i>
                    <i class="fas fa-star star active" data-val="3"></i>
                    <i class="fas fa-star star active" data-val="4"></i>
                    <i class="fas fa-star star active" data-val="5"></i>
                    <input type="hidden" name="rating" id="addRatingVal" value="5">
                </div>
            </div>

            <div class="form-group">
                <label>Avis du client *</label>
                <textarea name="message" class="form-input" rows="3" placeholder="Copiez ici l'avis laissé par le client sur Facebook..." required></textarea>
            </div>

            <button type="submit" name="add" class="btn-neon" style="width: 100%; justify-content: center;">
                <i class="fas fa-plus"></i> Ajouter l'avis
            </button>
        </form>
    </div>

    <!-- LIST -->
    <?php if (empty($avisList)): ?>
        <div class="empty-state">
            <i class="fas fa-star"></i>
            <p>Aucun avis pour le moment.<br>Ajoutez les avis de vos clients Facebook ci-dessus !</p>
        </div>
    <?php else: ?>
        <div class="avis-grid">
            <?php foreach ($avisList as $a): ?>
                <div class="glass-card avis-card">
                    <div class="avis-card-header">
                        <div class="avis-stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?= $i > $a['rating'] ? 'empty' : '' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <?php if ($a['source']): ?>
                            <span class="avis-source-badge"><i class="fab fa-<?= strtolower($a['source']) === 'facebook' ? 'facebook-f' : (strtolower($a['source']) === 'google' ? 'google' : (strtolower($a['source']) === 'instagram' ? 'instagram' : 'comment')) ?>"></i> <?= htmlspecialchars($a['source']) ?></span>
                        <?php endif; ?>
                    </div>

                    <p class="avis-card-text">"<?= htmlspecialchars($a['message']) ?>"</p>

                    <div class="avis-card-author">
                        <div class="avis-avatar"><?= mb_strtoupper(mb_substr($a['name'], 0, 1)) ?></div>
                        <div>
                            <div class="avis-name"><?= htmlspecialchars($a['name']) ?></div>
                            <?php if ($a['vehicle']): ?>
                                <div class="avis-vehicle"><?= htmlspecialchars($a['vehicle']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="avis-actions">
                        <button class="btn-edit" onclick="openEditAvis(<?= $a['id'] ?>, <?= htmlspecialchars(json_encode($a['name'])) ?>, <?= htmlspecialchars(json_encode($a['vehicle'] ?? '')) ?>, <?= $a['rating'] ?>, <?= htmlspecialchars(json_encode($a['message'])) ?>, <?= htmlspecialchars(json_encode($a['source'] ?? 'Facebook')) ?>)">
                            <i class="fas fa-edit"></i> Modifier
                        </button>
                        <a href="?delete=<?= $a['id'] ?>" class="btn-delete" onclick="return confirm('Supprimer cet avis ?')">
                            <i class="fas fa-trash"></i> Supprimer
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<!-- EDIT MODAL -->
<div class="modal-overlay" id="editModal">
    <div class="glass-card modal-card">
        <h3>
            <span><i class="fas fa-edit" style="margin-right: 8px;"></i>Modifier l'avis</span>
            <button class="modal-close" onclick="closeEditModal()">&times;</button>
        </h3>
        <form method="POST">
            <input type="hidden" name="edit_id" id="editId">
            <div class="form-group">
                <label>Nom du client *</label>
                <input type="text" name="edit_name" id="editName" class="form-input" required>
            </div>
            <div class="form-row-2">
                <div class="form-group">
                    <label>Véhicule</label>
                    <input type="text" name="edit_vehicle" id="editVehicle" class="form-input">
                </div>
                <div class="form-group">
                    <label>Source</label>
                    <select name="edit_source" id="editSource" class="form-input">
                        <option value="Facebook">Facebook</option>
                        <option value="Google">Google</option>
                        <option value="Instagram">Instagram</option>
                        <option value="Bouche à oreille">Bouche à oreille</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Note</label>
                <div class="rating-input" id="editRating">
                    <i class="fas fa-star star active" data-val="1"></i>
                    <i class="fas fa-star star active" data-val="2"></i>
                    <i class="fas fa-star star active" data-val="3"></i>
                    <i class="fas fa-star star active" data-val="4"></i>
                    <i class="fas fa-star star active" data-val="5"></i>
                    <input type="hidden" name="edit_rating" id="editRatingVal" value="5">
                </div>
            </div>
            <div class="form-group">
                <label>Avis du client *</label>
                <textarea name="edit_message" id="editMessage" class="form-input" rows="4" required></textarea>
            </div>
            <button type="submit" name="edit" class="btn-neon" style="width: 100%; justify-content: center;">
                <i class="fas fa-save"></i> Enregistrer
            </button>
        </form>
    </div>
</div>

<script>
// Star rating system
function setupRating(containerId, hiddenId) {
    const container = document.getElementById(containerId);
    const hidden = document.getElementById(hiddenId);
    const stars = container.querySelectorAll('.star');

    stars.forEach(function(star) {
        star.addEventListener('click', function() {
            const val = parseInt(this.dataset.val);
            hidden.value = val;
            stars.forEach(function(s) {
                s.classList.toggle('active', parseInt(s.dataset.val) <= val);
            });
        });
    });
}

setupRating('addRating', 'addRatingVal');
setupRating('editRating', 'editRatingVal');

// Edit modal
function openEditAvis(id, name, vehicle, rating, message, source) {
    document.getElementById('editId').value = id;
    document.getElementById('editName').value = name;
    document.getElementById('editVehicle').value = vehicle || '';
    document.getElementById('editMessage').value = message;
    document.getElementById('editSource').value = source || 'Facebook';

    // Set rating stars
    document.getElementById('editRatingVal').value = rating;
    document.querySelectorAll('#editRating .star').forEach(function(s) {
        s.classList.toggle('active', parseInt(s.dataset.val) <= rating);
    });

    document.getElementById('editModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeEditModal() {
    document.getElementById('editModal').classList.remove('show');
    document.body.style.overflow = '';
}

document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) closeEditModal();
});
</script>

</body>
</html>
