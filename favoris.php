<?php
session_start();
require_once '../../config/connexion.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'etudiant') {
    header("Location: ../../login.php");
    exit();
}

$stmt = $pdo->prepare("SELECT id FROM etudiants WHERE utilisateur_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$etudiant    = $stmt->fetch(PDO::FETCH_ASSOC);
$etudiant_id = $etudiant['id'];

// Retirer un favori depuis cette page
if (isset($_GET['retirer']) && is_numeric($_GET['retirer'])) {
    $pdo->prepare("DELETE FROM favoris WHERE etudiant_id = ? AND offre_id = ?")
        ->execute([$etudiant_id, intval($_GET['retirer'])]);
    header("Location: favoris.php");
    exit();
}

// Récupérer toutes les offres favorites
$stmt = $pdo->prepare("
    SELECT o.*, e.nom_entreprise, e.id as entreprise_id, f.date_ajout
    FROM favoris f
    JOIN offres_stage o ON f.offre_id = o.id
    JOIN entreprises e ON o.entreprise_id = e.id
    WHERE f.etudiant_id = ?
    ORDER BY f.date_ajout DESC
");
$stmt->execute([$etudiant_id]);
$favoris = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Candidatures déjà envoyées
$stmt = $pdo->prepare("SELECT offre_id FROM candidatures WHERE etudiant_id = ?");
$stmt->execute([$etudiant_id]);
$deja_postule = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Favoris — StageFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .navbar { background: #534AB7 !important; }
        .navbar-brand, .navbar-text { color: white !important; }
        .offre-card {
            background: white; border-radius: 14px;
            padding: 1.4rem; border: 0.5px solid #e0e0e0;
            transition: box-shadow 0.2s, transform 0.2s;
        }
        .offre-card:hover {
            box-shadow: 0 8px 24px rgba(83,74,183,0.1);
            transform: translateY(-2px);
        }
        .badge-domaine { background:#EEEDFE; color:#534AB7; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:500; }
        .badge-ville   { background:#E1F5EE; color:#0F6E56; padding:4px 12px; border-radius:20px; font-size:12px; }
        .badge-duree   { background:#FFF3CD; color:#856404; padding:4px 12px; border-radius:20px; font-size:12px; }
        .btn-postuler  { background:#534AB7; color:white; border:none; border-radius:8px; padding:8px 20px; font-size:14px; text-decoration:none; }
        .btn-postuler:hover { background:#3C3489; color:white; }
        .btn-deja      { background:#D1E7DD; color:#0A3622; border:none; border-radius:8px; padding:8px 20px; font-size:14px; cursor:not-allowed; }
        .lien-entreprise { color:#185FA5; text-decoration:none; font-weight:500; }
        .lien-entreprise:hover { text-decoration:underline; }
        .btn-retirer {
            background: none; border: none;
            color: #DC3545; cursor: pointer;
            font-size: 20px; padding: 4px 8px;
            border-radius: 8px; transition: transform 0.2s;
            text-decoration: none;
        }
        .btn-retirer:hover { transform: scale(1.2); color: #DC3545; }
        .hero-favoris {
            background: linear-gradient(135deg, #DC3545 0%, #C82333 100%);
            border-radius: 16px; padding: 1.5rem 2rem;
            color: white; margin-bottom: 24px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a href="tableau_bord.php" class="navbar-brand fw-semibold">🎓 StageFlow</a>
        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="navbar-text" style="font-size:14px;">
                <?= htmlspecialchars($_SESSION['user_nom']) ?>
            </span>
            <a href="../../logout.php" class="btn btn-sm btn-outline-light">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container py-4">

    <!-- Hero -->
    <div class="hero-favoris">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h5 class="fw-bold mb-1">❤️ Mes offres favorites</h5>
                <p class="mb-0" style="opacity:0.9; font-size:14px;">
                    <?= count($favoris) ?> offre(s) sauvegardée(s)
                </p>
            </div>
            <a href="offres.php"
               style="background:rgba(255,255,255,0.2); color:white; border-radius:10px;
                      padding:8px 18px; font-size:14px; text-decoration:none; font-weight:500;">
                Voir toutes les offres
            </a>
        </div>
    </div>

    <?php if (empty($favoris)): ?>
        <div class="bg-white rounded-4 p-5 text-center shadow-sm">
            <div style="font-size:48px; margin-bottom:16px;">🤍</div>
            <h6 class="fw-semibold mb-2">Aucune offre en favori</h6>
            <p class="text-muted mb-4" style="font-size:14px;">
                Clique sur le cœur 🤍 sur une offre pour la sauvegarder ici.
            </p>
            <a href="offres.php" class="btn"
               style="background:#534AB7; color:white; border-radius:10px; padding:10px 28px;">
                Parcourir les offres
            </a>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($favoris as $offre): ?>
            <div class="col-md-6">
                <div class="offre-card h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="fw-semibold mb-0" style="font-size:15px;">
                            <?= htmlspecialchars($offre['titre']) ?>
                        </h6>
                        <!-- Bouton retirer favori -->
                        <a href="favoris.php?retirer=<?= $offre['id'] ?>"
                           class="btn-retirer" title="Retirer des favoris"
                           onclick="return confirm('Retirer cette offre de vos favoris ?')">
                            ❤️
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
                            Ajouté le <?= date('d/m/Y', strtotime($offre['date_ajout'])) ?>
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

    <div class="mt-4">
        <a href="tableau_bord.php" class="btn btn-outline-secondary btn-sm">
            ← Retour au tableau de bord
        </a>
    </div>

</div>
</body>
</html>