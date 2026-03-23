<?php include 'admin_header.php'; ?>

<?php
$msg = '';
$msgType = '';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT image_path FROM realisations WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) {
        $images = json_decode($row['image_path'], true);
        if (is_array($images)) {
            foreach ($images as $img) {
                $fullPath = __DIR__ . '/../' . $img;
                if (file_exists($fullPath)) unlink($fullPath);
            }
        }
        $pdo->prepare("DELETE FROM realisations WHERE id = ?")->execute([$id]);
        $msg = "Réalisation supprimée avec succès.";
        $msgType = "success";
    }
}

// Handle add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $title = trim($_POST['title'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $imagePaths = [];
    if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
        $uploadDir = __DIR__ . '/../uploads/realisations/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
            if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                if (in_array($ext, $allowed)) {
                    $filename = uniqid('real_') . '.' . $ext;
                    move_uploaded_file($tmpName, $uploadDir . $filename);
                    $imagePaths[] = 'uploads/realisations/' . $filename;
                }
            }
        }
    }

    if (!empty($title) && !empty($imagePaths)) {
        $stmt = $pdo->prepare("INSERT INTO realisations (title, price, location, message, image_path) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $price, $location, $message, json_encode($imagePaths)]);
        $msg = "Réalisation ajoutée avec succès !";
        $msgType = "success";
    } else {
        $msg = "Veuillez remplir le titre et ajouter au moins une image.";
        $msgType = "danger";
    }
}

// Handle edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = (int)$_POST['edit_id'];
    $title = trim($_POST['edit_title'] ?? '');
    $price = trim($_POST['edit_price'] ?? '');
    $location = trim($_POST['edit_location'] ?? '');
    $message = trim($_POST['edit_message'] ?? '');

    // Get current images
    $stmt = $pdo->prepare("SELECT image_path FROM realisations WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    $currentImages = json_decode($row['image_path'], true) ?? [];

    // Remove deleted images
    $deletedImages = $_POST['delete_images'] ?? [];
    foreach ($deletedImages as $delImg) {
        $fullPath = __DIR__ . '/../' . $delImg;
        if (file_exists($fullPath)) unlink($fullPath);
        $currentImages = array_values(array_filter($currentImages, fn($i) => $i !== $delImg));
    }

    // Add new images
    if (isset($_FILES['edit_images']) && !empty($_FILES['edit_images']['name'][0])) {
        $uploadDir = __DIR__ . '/../uploads/realisations/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        foreach ($_FILES['edit_images']['tmp_name'] as $key => $tmpName) {
            if ($_FILES['edit_images']['error'][$key] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['edit_images']['name'][$key], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                if (in_array($ext, $allowed)) {
                    $filename = uniqid('real_') . '.' . $ext;
                    move_uploaded_file($tmpName, $uploadDir . $filename);
                    $currentImages[] = 'uploads/realisations/' . $filename;
                }
            }
        }
    }

    if (!empty($title)) {
        $stmt = $pdo->prepare("UPDATE realisations SET title = ?, price = ?, location = ?, message = ?, image_path = ? WHERE id = ?");
        $stmt->execute([$title, $price, $location, $message, json_encode($currentImages), $id]);
        $msg = "Réalisation modifiée avec succès !";
        $msgType = "success";
    }
}

// Get all realisations
$realisations = $pdo->query("SELECT * FROM realisations ORDER BY id DESC")->fetchAll();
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

    /* CARDS */
    .admin-real-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
    }

    .admin-real-card {
        overflow: hidden;
        padding: 0;
    }

    .admin-real-card-img {
        height: 200px;
        overflow: hidden;
        position: relative;
    }

    .admin-real-card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .admin-real-card-img .img-count {
        position: absolute;
        bottom: 8px;
        right: 8px;
        background: rgba(0,0,0,0.7);
        color: #fff;
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 0.75rem;
    }

    .admin-real-card-body {
        padding: 20px;
    }

    .admin-real-card-body h4 {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .admin-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 10px;
    }

    .admin-meta span {
        background: rgba(139, 0, 255, 0.1);
        border: 1px solid rgba(139, 0, 255, 0.2);
        color: var(--purple);
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 0.75rem;
    }

    .admin-real-card-body p {
        color: var(--text-muted);
        font-size: 0.85rem;
        line-height: 1.5;
        margin-bottom: 15px;
    }

    .admin-actions {
        display: flex;
        gap: 10px;
    }

    .btn-edit {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 18px;
        background: rgba(139, 0, 255, 0.15);
        border: 1px solid rgba(139, 0, 255, 0.4);
        color: var(--purple);
        border-radius: 8px;
        font-size: 0.85rem;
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
        padding: 8px 18px;
        background: rgba(255, 82, 82, 0.1);
        border: 1px solid rgba(255, 82, 82, 0.3);
        color: var(--danger);
        border-radius: 8px;
        font-size: 0.85rem;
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
        max-width: 600px;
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

    .current-images {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
        gap: 10px;
        margin-bottom: 15px;
    }

    .current-img-wrap {
        position: relative;
        aspect-ratio: 1;
        border-radius: 8px;
        overflow: hidden;
        border: 2px solid var(--glass-border);
        cursor: pointer;
        transition: all 0.3s;
    }

    .current-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .current-img-wrap .del-mark {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 0, 0, 0.5);
        display: none;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.5rem;
    }

    .current-img-wrap.marked {
        opacity: 0.4;
        border-color: var(--danger);
    }

    .current-img-wrap.marked .del-mark {
        display: flex;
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

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }

        .admin-real-grid {
            grid-template-columns: 1fr;
        }

        .admin-title {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="container admin-content">

    <div class="admin-title">
        <h1><i class="fas fa-images" style="margin-right: 10px; color: var(--neon);"></i>Gérer les réalisations</h1>
        <span class="count-badge"><?= count($realisations) ?> réalisation(s)</span>
    </div>

    <?php if ($msg): ?>
        <div class="alert alert-<?= $msgType ?>">
            <i class="fas fa-<?= $msgType === 'success' ? 'check-circle' : 'exclamation-circle' ?>" style="margin-right: 8px;"></i><?= $msg ?>
        </div>
    <?php endif; ?>

    <!-- ADD FORM -->
    <div class="glass-card add-form-card">
        <h3><i class="fas fa-plus-circle" style="margin-right: 8px;"></i>Ajouter une réalisation</h3>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group">
                    <label>Titre *</label>
                    <input type="text" name="title" class="form-input" placeholder="Ex: Nettoyage Peugeot 308" required>
                </div>
                <div class="form-group">
                    <label>Prix</label>
                    <input type="text" name="price" class="form-input" placeholder="Ex: 90€">
                </div>
                <div class="form-group">
                    <label>Localisation</label>
                    <input type="text" name="location" class="form-input" placeholder="Ex: Calais">
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="message" class="form-input" rows="3" placeholder="Décrivez le travail effectué..."></textarea>
            </div>
            <div class="form-group">
                <label>Photos *</label>
                <input type="file" name="images[]" class="form-input" accept="image/*" multiple required>
            </div>
            <button type="submit" name="add" class="btn-neon" style="width: 100%; justify-content: center;">
                <i class="fas fa-plus"></i> Ajouter la réalisation
            </button>
        </form>
    </div>

    <!-- LIST -->
    <?php if (empty($realisations)): ?>
        <div class="empty-state">
            <i class="fas fa-images"></i>
            <p>Aucune réalisation pour le moment.<br>Ajoutez-en une ci-dessus !</p>
        </div>
    <?php else: ?>
        <div class="admin-real-grid">
            <?php foreach ($realisations as $r): ?>
                <?php
                $images = json_decode($r['image_path'], true);
                if (!is_array($images)) $images = $r['image_path'] ? [$r['image_path']] : [];
                ?>
                <div class="glass-card admin-real-card">
                    <div class="admin-real-card-img">
                        <?php if (!empty($images)): ?>
                            <img src="../<?= htmlspecialchars($images[0]) ?>" alt="<?= htmlspecialchars($r['title']) ?>">
                            <?php if (count($images) > 1): ?>
                                <span class="img-count"><i class="fas fa-images"></i> <?= count($images) ?></span>
                            <?php endif; ?>
                        <?php else: ?>
                            <div style="height:100%; display:flex; align-items:center; justify-content:center; background:rgba(0,0,0,0.3);">
                                <i class="fas fa-image" style="font-size:2rem; opacity:0.2;"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="admin-real-card-body">
                        <h4><?= htmlspecialchars($r['title']) ?></h4>
                        <div class="admin-meta">
                            <?php if ($r['price']): ?>
                                <span><i class="fas fa-tag"></i> <?= htmlspecialchars($r['price']) ?></span>
                            <?php endif; ?>
                            <?php if ($r['location']): ?>
                                <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($r['location']) ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if ($r['message']): ?>
                            <p><?= nl2br(htmlspecialchars(mb_strimwidth($r['message'], 0, 120, '...'))) ?></p>
                        <?php endif; ?>
                        <div class="admin-actions">
                            <button class="btn-edit" onclick="openEditModal(<?= $r['id'] ?>, <?= htmlspecialchars(json_encode($r['title'])) ?>, <?= htmlspecialchars(json_encode($r['price'] ?? '')) ?>, <?= htmlspecialchars(json_encode($r['location'] ?? '')) ?>, <?= htmlspecialchars(json_encode($r['message'] ?? '')) ?>, <?= htmlspecialchars(json_encode($images)) ?>)">
                                <i class="fas fa-edit"></i> Modifier
                            </button>
                            <a href="?delete=<?= $r['id'] ?>" class="btn-delete" onclick="return confirm('Supprimer cette réalisation ?')">
                                <i class="fas fa-trash"></i> Supprimer
                            </a>
                        </div>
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
            <span><i class="fas fa-edit" style="margin-right: 8px;"></i>Modifier la réalisation</span>
            <button class="modal-close" onclick="closeEditModal()">&times;</button>
        </h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="edit_id" id="editId">
            <div class="form-group">
                <label>Titre *</label>
                <input type="text" name="edit_title" id="editTitle" class="form-input" required>
            </div>
            <div class="form-group">
                <label>Prix</label>
                <input type="text" name="edit_price" id="editPrice" class="form-input">
            </div>
            <div class="form-group">
                <label>Localisation</label>
                <input type="text" name="edit_location" id="editLocation" class="form-input">
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="edit_message" id="editMessage" class="form-input" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label>Images actuelles <small style="color: var(--text-muted);">(cliquer pour marquer à supprimer)</small></label>
                <div class="current-images" id="currentImages"></div>
                <div id="deleteInputs"></div>
            </div>

            <div class="form-group">
                <label>Ajouter de nouvelles photos</label>
                <input type="file" name="edit_images[]" class="form-input" accept="image/*" multiple>
            </div>

            <button type="submit" name="edit" class="btn-neon" style="width: 100%; justify-content: center;">
                <i class="fas fa-save"></i> Enregistrer les modifications
            </button>
        </form>
    </div>
</div>

<script>
function openEditModal(id, title, price, location, message, images) {
    document.getElementById('editId').value = id;
    document.getElementById('editTitle').value = title;
    document.getElementById('editPrice').value = price || '';
    document.getElementById('editLocation').value = location || '';
    document.getElementById('editMessage').value = message || '';

    const container = document.getElementById('currentImages');
    const delInputs = document.getElementById('deleteInputs');
    container.innerHTML = '';
    delInputs.innerHTML = '';

    images.forEach(function(img) {
        const wrap = document.createElement('div');
        wrap.className = 'current-img-wrap';
        wrap.innerHTML = '<img src="../' + img + '"><div class="del-mark"><i class="fas fa-times"></i></div>';
        wrap.onclick = function() {
            wrap.classList.toggle('marked');
            if (wrap.classList.contains('marked')) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'delete_images[]';
                input.value = img;
                input.id = 'del-' + img.replace(/[^a-zA-Z0-9]/g, '_');
                delInputs.appendChild(input);
            } else {
                const el = document.getElementById('del-' + img.replace(/[^a-zA-Z0-9]/g, '_'));
                if (el) el.remove();
            }
        };
        container.appendChild(wrap);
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
