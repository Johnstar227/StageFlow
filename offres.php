<?php
session_start();
require_once '../../config/connexion.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'etudiant') {
    header("Location: ../../login.php");
    exit();
}

$stmt = $pdo->prepare("SELECT id, filiere FROM etudiants WHERE utilisateur_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$etudiant    = $stmt->fetch(PDO::FETCH_ASSOC);
$etudiant_id = $etudiant['id'];
$ma_filiere  = $etudiant['filiere']; // filière de l'étudiant connecté

// Ajouter ou retirer un favori
if (isset($_GET['favori']) && is_numeric($_GET['favori'])) {
    $offre_id = intval($_GET['favori']);
    $stmt = $pdo->prepare("SELECT id FROM favoris WHERE etudiant_id = ? AND offre_id = ?");
    $stmt->execute([$etudiant_id, $offre_id]);
    if ($stmt->fetch()) {
        $pdo->prepare("DELETE FROM favoris WHERE etudiant_id = ? AND offre_id = ?")
            ->execute([$etudiant_id, $offre_id]);
    } else {
        $pdo->prepare("INSERT INTO favoris (etudiant_id, offre_id) VALUES (?, ?)")
            ->execute([$etudiant_id, $offre_id]);
    }
    header("Location: offres.php");
    exit();
}

$search    = trim($_GET['search'] ?? '');
$domaine   = trim($_GET['domaine'] ?? '');
$ville     = trim($_GET['ville'] ?? '');
$duree_min = intval($_GET['duree_min'] ?? 0);
$duree_max = intval($_GET['duree_max'] ?? 0);
$tri       = trim($_GET['tri'] ?? 'recent');

$sql = "SELECT o.*, e.nom_entreprise, e.ville as ville_entreprise, e.secteur, e.id as entreprise_id
        FROM offres_stage o
        JOIN entreprises e ON o.entreprise_id = e.id
        WHERE o.statut = 'disponible' AND o.validation = 'validee'
        AND o.domaine = ?";
$params = [$ma_filiere];

if (!empty($search)) {
    $sql .= " AND (o.titre LIKE ? OR o.description LIKE ? OR e.nom_entreprise LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if (!empty($domaine)) {
    $sql .= " AND o.domaine = ?";
    $params[] = $domaine;
}
if (!empty($ville)) {
    $sql .= " AND o.ville LIKE ?";
    $params[] = "%$ville%";
}
if ($duree_min > 0) {
    $sql .= " AND o.duree_mois >= ?";
    $params[] = $duree_min;
}
if ($duree_max > 0) {
    $sql .= " AND o.duree_mois <= ?";
    $params[] = $duree_max;
}

// Les offres sponsorisées apparaissent toujours en premier
switch ($tri) {
    case 'duree_asc':  $sql .= " ORDER BY o.sponsorisee DESC, o.duree_mois ASC"; break;
    case 'duree_desc': $sql .= " ORDER BY o.sponsorisee DESC, o.duree_mois DESC"; break;
    case 'alpha':      $sql .= " ORDER BY o.sponsorisee DESC, o.titre ASC"; break;
    default:           $sql .= " ORDER BY o.sponsorisee DESC, o.date_publication DESC"; break;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$offres = $stmt->fetchAll(PDO::FETCH_ASSOC);

$domaines = $pdo->query("
    SELECT DISTINCT domaine FROM offres_stage
    WHERE domaine != '' AND statut = 'disponible'
    ORDER BY domaine ASC
")->fetchAll(PDO::FETCH_COLUMN);

$stmt = $pdo->prepare("SELECT offre_id FROM candidatures WHERE etudiant_id = ?");
$stmt->execute([$etudiant_id]);
$deja_postule = $stmt->fetchAll(PDO::FETCH_COLUMN);

$stmt = $pdo->prepare("SELECT offre_id FROM favoris WHERE etudiant_id = ?");
$stmt->execute([$etudiant_id]);
$mes_favoris = $stmt->fetchAll(PDO::FETCH_COLUMN);

$filtres_actifs = !empty($search) || !empty($domaine) || !empty($ville) || $duree_min > 0 || $duree_max > 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Offres de stage — StageFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .navbar { background: #534AB7 !important; }
        .navbar-brand, .navbar-text { color: white !important; }
        .offre-card {
            background: white; border-radius: 14px;
            padding: 1.4rem; border: 0.5px solid #e0e0e0;
            transition: box-shadow 0.2s, transform 0.2s;
            height: 100%;
        }
        .offre-card:hover {
            box-shadow: 0 8px 24px rgba(83,74,183,0.1);
            transform: translateY(-2px);
        }
        .offre-card.sponsorisee {
            border: 2px solid #F59E0B;
            background: linear-gradient(to bottom right, #FFFBEB, white);
        }
        .badge-domaine { background:#EEEDFE; color:#534AB7; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:500; }
        .badge-ville   { background:#E1F5EE; color:#0F6E56; padding:4px 12px; border-radius:20px; font-size:12px; }
        .badge-duree   { background:#FFF3CD; color:#856404; padding:4px 12px; border-radius:20px; font-size:12px; }
        .badge-sponsor { background:linear-gradient(135deg,#F59E0B,#D97706); color:white; padding:4px 12px; border-radius:20px; font-size:11px; font-weight:700; }
        .btn-postuler  { background:#534AB7; color:white; border:none; border-radius:8px; padding:8px 20px; font-size:14px; text-decoration:none; }
        .btn-postuler:hover { background:#3C3489; color:white; }
        .btn-deja      { background:#D1E7DD; color:#0A3622; border:none; border-radius:8px; padding:8px 20px; font-size:14px; cursor:not-allowed; }
        .lien-entreprise { color:#185FA5; text-decoration:none; font-weight:500; }
        .lien-entreprise:hover { text-decoration:underline; color:#0C447C; }
        .filtre-actif { background:#EEEDFE; border:1px solid #534AB7; border-radius:20px; padding:4px 12px; font-size:12px; color:#534AB7; display:inline-flex; align-items:center; gap:6px; }
        .btn-reset { background:#f8f9fa; color:#534AB7; border:1px solid #e0e0e0; border-radius:8px; font-size:13px; }
        .btn-reset:hover { background:#EEEDFE; }
        .btn-favori { background:none; border:none; cursor:pointer; font-size:20px; padding:4px 8px; border-radius:8px; transition:transform 0.2s; }
        .btn-favori:hover { transform:scale(1.2); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a href="tableau_bord.php" class="navbar-brand fw-semibold">🎓 StageFlow</a>
        <div class="ms-auto d-flex align-items-center gap-3">
            <a href="favoris.php"
               style="color:white; text-decoration:none; font-size:14px; background:rgba(255,255,255,0.15); padding:6px 14px; border-radius:8px;">
                ❤️ Mes favoris
                <?php $nb_fav = count($mes_favoris); if ($nb_fav > 0): ?>
                <span style="background:#DC3545; color:white; border-radius:20px; padding:1px 7px; font-size:11px; margin-left:4px;">
                    <?= $nb_fav ?>
                </span>
                <?php endif; ?>
            </a>
            <span class="navbar-text" style="font-size:14px;">
                <?= htmlspecialchars($_SESSION['user_nom']) ?>
            </span>
            <a href="../../logout.php" class="btn btn-sm btn-outline-light">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-semibold mb-0">Offres de stage disponibles</h5>
            <small class="text-muted"><?= count($offres) ?> offre(s) trouvée(s)</small>
        </div>
        <a href="tableau_bord.php" class="btn btn-sm btn-outline-secondary">
            Retour au tableau de bord
        </a>
    </div>

    <!-- Filtres -->
    <form method="GET" class="bg-white rounded-4 p-4 mb-3 shadow-sm">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-medium mb-1" style="font-size:13px;">🔍 Recherche</label>
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Titre, entreprise, description..."
                       value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-medium mb-1" style="font-size:13px;">Domaine</label>
                <select name="domaine" class="form-select form-select-sm">
                    <option value="">Tous</option>
                    <?php foreach ($domaines as $d): ?>
                        <option value="<?= $d ?>" <?= $domaine === $d ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-medium mb-1" style="font-size:13px;">Ville</label>
                <input type="text" name="ville" class="form-control form-control-sm"
                       placeholder="Ex: Cotonou"
                       value="<?= htmlspecialchars($ville) ?>">
            </div>
            <div class="col-md-1">
                <label class="form-label fw-medium mb-1" style="font-size:13px;">Min (mois)</label>
                <input type="number" name="duree_min" class="form-control form-control-sm"
                       min="1" max="24" placeholder="1"
                       value="<?= $duree_min > 0 ? $duree_min : '' ?>">
            </div>
            <div class="col-md-1">
                <label class="form-label fw-medium mb-1" style="font-size:13px;">Max (mois)</label>
                <input type="number" name="duree_max" class="form-control form-control-sm"
                       min="1" max="24" placeholder="12"
                       value="<?= $duree_max > 0 ? $duree_max : '' ?>">
            </div>
            <div class="col-md-1">
                <label class="form-label fw-medium mb-1" style="font-size:13px;">Trier par</label>
                <select name="tri" class="form-select form-select-sm">
                    <option value="recent"     <?= $tri==='recent'     ? 'selected':'' ?>>Récent</option>
                    <option value="alpha"      <?= $tri==='alpha'      ? 'selected':'' ?>>A-Z</option>
                    <option value="duree_asc"  <?= $tri==='duree_asc'  ? 'selected':'' ?>>Durée ↑</option>
                    <option value="duree_desc" <?= $tri==='duree_desc' ? 'selected':'' ?>>Durée ↓</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-sm w-100 fw-medium"
                        style="background:#534AB7; color:white; border-color:#534AB7;">
                    Filtrer
                </button>
            </div>
        </div>

        <?php if ($filtres_actifs): ?>
        <div class="d-flex align-items-center gap-2 mt-3 flex-wrap">
            <span style="font-size:13px; color:#666;">Filtres actifs :</span>
            <?php if (!empty($search)): ?>
                <span class="filtre-actif">🔍 <?= htmlspecialchars($search) ?></span>
            <?php endif; ?>
            <?php if (!empty($domaine)): ?>
                <span class="filtre-actif">📋 <?= htmlspecialchars($domaine) ?></span>
            <?php endif; ?>
            <?php if (!empty($ville)): ?>
                <span class="filtre-actif">📍 <?= htmlspecialchars($ville) ?></span>
            <?php endif; ?>
            <?php if ($duree_min > 0): ?>
                <span class="filtre-actif">⏱ Min <?= $duree_min ?> mois</span>
            <?php endif; ?>
            <?php if ($duree_max > 0): ?>
                <span class="filtre-actif">⏱ Max <?= $duree_max ?> mois</span>
            <?php endif; ?>
            <a href="offres.php" class="btn btn-reset btn-sm ms-2">✕ Réinitialiser</a>
        </div>
        <?php endif; ?>
    </form>

    <!-- Liste des offres -->
    <?php if (empty($offres)): ?>
        <div class="bg-white rounded-4 p-5 text-center shadow-sm">
            <div style="font-size:40px; margin-bottom:12px;">🔍</div>
            <h6 class="fw-semibold">Aucune offre trouvée</h6>
            <p class="text-muted mb-3" style="font-size:14px;">
                Essaie de modifier tes filtres de recherche.
            </p>
            <a href="offres.php" class="btn btn-sm"
               style="background:#534AB7; color:white; border-radius:8px;">
                Voir toutes les offres
            </a>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($offres as $offre): ?>
            <?php $est_favori = in_array($offre['id'], $mes_favoris); ?>
            <div class="col-md-6">
                <div class="offre-card <?= !empty($offre['sponsorisee']) ? 'sponsorisee' : '' ?>">

                    <!-- Badge sponsorisé -->
                    <?php if (!empty($offre['sponsorisee'])): ?>
                    <div class="mb-2">
                        <span class="badge-sponsor">⭐ Sponsorisé</span>
                    </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <a href="offre_detail.php?id=<?= $offre['id'] ?>"
                           style="color:#333; text-decoration:none; flex:1;">
                            <h6 class="fw-semibold mb-0" style="font-size:15px;">
                                <?= htmlspecialchars($offre['titre']) ?>
                            </h6>
                        </a>
                        <!-- Bouton Favori -->
                        <a href="offres.php?favori=<?= $offre['id'] ?>"
                           class="btn-favori"
                           title="<?= $est_favori ? 'Retirer des favoris' : 'Ajouter aux favoris' ?>">
                            <?= $est_favori ? '❤️' : '🤍' ?>
                        </a>
                    </div>

                    <p class="mb-2" style="font-size:14px;">
                        🏢 <a href="entreprise_profil.php?id=<?= $offre['entreprise_id'] ?>"
                              class="lien-entreprise">
                            <?= htmlspecialchars($offre['nom_entreprise']) ?>
                        </a>
                    </p>

                    <p class="text-muted mb-3" style="font-size:13px; line-height:1.6;">
                        <?= htmlspecialchars(substr($offre['description'], 0, 120)) ?>...
                    </p>

                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <?php if ($offre['domaine']): ?>
                            <span class="badge-domaine"><?= htmlspecialchars($offre['domaine']) ?></span>
                        <?php endif; ?>
                        <?php if ($offre['ville']): ?>
                            <span class="badge-ville">📍 <?= htmlspecialchars($offre['ville']) ?></span>
                        <?php endif; ?>
                        <?php if ($offre['duree_mois']): ?>
                            <span class="badge-duree">⏱ <?= $offre['duree_mois'] ?> mois</span>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            Publié le <?= $offre['date_publication'] ?>
                        </small>
                        <?php if (in_array($offre['id'], $deja_postule)): ?>
                            <button class="btn-deja" disabled>✓ Déjà postulé</button>
                        <?php else: ?>
                            <a href="postuler.php?offre_id=<?= $offre['id'] ?>"
                               class="btn-postuler">
                                Postuler
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>
</body>
</html>