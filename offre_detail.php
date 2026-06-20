<?php
session_start();
require_once '../../config/connexion.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'etudiant') {
    header("Location: ../../login.php");
    exit();
}

$offre_id = intval($_GET['id'] ?? 0);
if ($offre_id === 0) {
    header("Location: offres.php");
    exit();
}

// Récupérer l'offre
$stmt = $pdo->prepare("
    SELECT o.*, e.nom_entreprise, e.secteur, e.ville as ville_entreprise,
           e.description as desc_entreprise, e.id as entreprise_id
    FROM offres_stage o
    JOIN entreprises e ON o.entreprise_id = e.id
    WHERE o.id = ? AND o.statut = 'disponible' AND o.validation = 'validee'
");
$stmt->execute([$offre_id]);
$offre = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$offre) {
    header("Location: offres.php");
    exit();
}

// Récupérer l'étudiant
$stmt = $pdo->prepare("SELECT id FROM etudiants WHERE utilisateur_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$etudiant    = $stmt->fetch(PDO::FETCH_ASSOC);
$etudiant_id = $etudiant['id'];

// Déjà postulé ?
$stmt = $pdo->prepare("SELECT id FROM candidatures WHERE etudiant_id = ? AND offre_id = ?");
$stmt->execute([$etudiant_id, $offre_id]);
$deja_postule = $stmt->fetch();

// Déjà en favori ?
$stmt = $pdo->prepare("SELECT id FROM favoris WHERE etudiant_id = ? AND offre_id = ?");
$stmt->execute([$etudiant_id, $offre_id]);
$est_favori = $stmt->fetch();

// Ajouter/retirer favori
if (isset($_GET['favori'])) {
    if ($est_favori) {
        $pdo->prepare("DELETE FROM favoris WHERE etudiant_id = ? AND offre_id = ?")
            ->execute([$etudiant_id, $offre_id]);
    } else {
        $pdo->prepare("INSERT INTO favoris (etudiant_id, offre_id) VALUES (?, ?)")
            ->execute([$etudiant_id, $offre_id]);
    }
    header("Location: offre_detail.php?id=$offre_id");
    exit();
}

// Autres offres de la même entreprise
$stmt = $pdo->prepare("
    SELECT * FROM offres_stage
    WHERE entreprise_id = ? AND id != ? AND statut = 'disponible' AND validation = 'validee'
    LIMIT 3
");
$stmt->execute([$offre['entreprise_id'], $offre_id]);
$autres_offres = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Nombre de candidatures pour cette offre
$nb_candidats = $pdo->prepare("SELECT COUNT(*) FROM candidatures WHERE offre_id = ?");
$nb_candidats->execute([$offre_id]);
$nb_candidats = $nb_candidats->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($offre['titre']) ?> — StageFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .navbar { background: #534AB7 !important; }
        .navbar-brand, .navbar-text { color: white !important; }
        .badge-domaine { background:#EEEDFE; color:#534AB7; padding:6px 16px; border-radius:20px; font-size:13px; font-weight:500; }
        .badge-ville   { background:#E1F5EE; color:#0F6E56; padding:6px 16px; border-radius:20px; font-size:13px; }
        .badge-duree   { background:#FFF3CD; color:#856404; padding:6px 16px; border-radius:20px; font-size:13px; }
        .btn-postuler {
            background: linear-gradient(135deg,#534AB7,#185FA5);
            color:white; border:none; border-radius:12px;
            padding:14px 36px; font-size:15px; font-weight:700;
            text-decoration:none; display:block; text-align:center;
            box-shadow: 0 8px 24px rgba(83,74,183,0.3);
            transition: all 0.2s;
        }
        .btn-postuler:hover { transform:translateY(-2px); color:white; box-shadow: 0 12px 32px rgba(83,74,183,0.4); }
        .btn-favori {
            background: white; color: #DC3545;
            border: 2px solid #DC3545; border-radius:12px;
            padding:13px; font-size:18px;
            text-decoration:none; display:block;
            text-align:center; transition: all 0.2s;
        }
        .btn-favori:hover { background:#FEF2F2; color:#DC3545; transform:translateY(-2px); }
        .btn-favori.active { background:#DC3545; color:white; }
        .info-box {
            background:white; border-radius:16px;
            padding:1.5rem; border:0.5px solid #e0e0e0;
            margin-bottom:16px;
        }
        .info-item {
            display:flex; align-items:center; gap:12px;
            padding:10px 0; border-bottom:0.5px solid #f0f0f0;
            font-size:14px;
        }
        .info-item:last-child { border-bottom:none; }
        .info-icon { font-size:20px; width:32px; text-align:center; flex-shrink:0; }
        .autre-offre {
            background:white; border-radius:12px;
            padding:1rem; border:0.5px solid #e0e0e0;
            margin-bottom:10px; text-decoration:none;
            display:block; transition:all 0.2s; color:inherit;
        }
        .autre-offre:hover { box-shadow:0 4px 16px rgba(83,74,183,0.1); transform:translateY(-2px); color:inherit; }
        .hero-offre {
            background: linear-gradient(135deg, #534AB7, #185FA5);
            border-radius: 20px; padding: 2rem;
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

    <!-- Fil d'ariane -->
    <nav style="font-size:13px; margin-bottom:20px;">
        <a href="offres.php" style="color:#534AB7; text-decoration:none;">← Retour aux offres</a>
    </nav>

    <div class="row g-4">

        <!-- Colonne gauche — Détails offre -->
        <div class="col-md-8">

            <!-- Hero de l'offre -->
            <div class="hero-offre">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h3 class="fw-bold mb-2">
                            <?= htmlspecialchars($offre['titre']) ?>
                        </h3>
                        <p class="mb-3" style="opacity:0.9; font-size:16px;">
                            🏢 <a href="entreprise_profil.php?id=<?= $offre['entreprise_id'] ?>"
                                  style="color:white; font-weight:600;">
                                <?= htmlspecialchars($offre['nom_entreprise']) ?>
                            </a>
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <?php if ($offre['domaine']): ?>
                                <span style="background:rgba(255,255,255,0.2); color:white; padding:5px 14px; border-radius:20px; font-size:13px;">
                                    <?= htmlspecialchars($offre['domaine']) ?>
                                </span>
                            <?php endif; ?>
                            <?php if ($offre['ville']): ?>
                                <span style="background:rgba(255,255,255,0.2); color:white; padding:5px 14px; border-radius:20px; font-size:13px;">
                                    📍 <?= htmlspecialchars($offre['ville']) ?>
                                </span>
                            <?php endif; ?>
                            <?php if ($offre['duree_mois']): ?>
                                <span style="background:rgba(255,255,255,0.2); color:white; padding:5px 14px; border-radius:20px; font-size:13px;">
                                    ⏱ <?= $offre['duree_mois'] ?> mois
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div style="background:rgba(255,255,255,0.2); border-radius:12px; padding:12px 16px; text-align:center; flex-shrink:0; margin-left:16px;">
                        <div style="font-size:24px; font-weight:800;"><?= $nb_candidats ?></div>
                        <div style="font-size:12px; opacity:0.85;">Candidats</div>
                    </div>
                </div>
            </div>

            <!-- Description complète -->
            <div class="bg-white rounded-4 p-4 shadow-sm mb-4">
                <h5 class="fw-semibold mb-3">📋 Description du poste</h5>
                <div style="font-size:15px; color:#444; line-height:1.9; white-space:pre-line;">
                    <?= htmlspecialchars($offre['description']) ?>
                </div>
            </div>

            <!-- À propos de l'entreprise -->
            <?php if ($offre['desc_entreprise']): ?>
            <div class="bg-white rounded-4 p-4 shadow-sm mb-4">
                <h5 class="fw-semibold mb-3">🏢 À propos de l'entreprise</h5>
                <p style="font-size:14px; color:#555; line-height:1.8; margin:0;">
                    <?= htmlspecialchars($offre['desc_entreprise']) ?>
                </p>
                <div class="mt-3">
                    <a href="entreprise_profil.php?id=<?= $offre['entreprise_id'] ?>"
                       style="color:#534AB7; font-size:14px; font-weight:600; text-decoration:none;">
                        Voir le profil complet →
                    </a>
                </div>
            </div>
            <?php endif; ?>

        </div>

        <!-- Colonne droite — Actions + Infos -->
        <div class="col-md-4">

            <!-- Boutons d'action -->
            <div class="bg-white rounded-4 p-4 shadow-sm mb-4">
                <?php if ($deja_postule): ?>
                    <div class="text-center py-3">
                        <div style="font-size:40px; margin-bottom:8px;">✅</div>
                        <p class="fw-semibold mb-0" style="color:#0A3622;">Candidature envoyée</p>
                        <p class="text-muted" style="font-size:13px;">Tu as déjà postulé à cette offre</p>
                        <a href="candidatures.php" style="color:#534AB7; font-size:13px; font-weight:500;">
                            Voir mes candidatures →
                        </a>
                    </div>
                <?php else: ?>
                    <a href="postuler.php?offre_id=<?= $offre_id ?>" class="btn-postuler mb-3">
                        🚀 Postuler maintenant
                    </a>
                <?php endif; ?>

                <a href="offre_detail.php?id=<?= $offre_id ?>&favori=1"
                   class="btn-favori <?= $est_favori ? 'active' : '' ?>">
                    <?= $est_favori ? '❤️ Retirer des favoris' : '🤍 Ajouter aux favoris' ?>
                </a>
            </div>

            <!-- Informations clés -->
            <div class="info-box">
                <h6 class="fw-semibold mb-3">Informations</h6>
                <div class="info-item">
                    <span class="info-icon">🏢</span>
                    <div>
                        <div style="font-size:12px; color:#888;">Entreprise</div>
                        <div style="font-weight:500;"><?= htmlspecialchars($offre['nom_entreprise']) ?></div>
                    </div>
                </div>
                <?php if ($offre['domaine']): ?>
                <div class="info-item">
                    <span class="info-icon">📋</span>
                    <div>
                        <div style="font-size:12px; color:#888;">Domaine</div>
                        <div style="font-weight:500;"><?= htmlspecialchars($offre['domaine']) ?></div>
                    </div>
                </div>
                <?php endif; ?>
                <?php if ($offre['ville']): ?>
                <div class="info-item">
                    <span class="info-icon">📍</span>
                    <div>
                        <div style="font-size:12px; color:#888;">Ville</div>
                        <div style="font-weight:500;"><?= htmlspecialchars($offre['ville']) ?></div>
                    </div>
                </div>
                <?php endif; ?>
                <?php if ($offre['duree_mois']): ?>
                <div class="info-item">
                    <span class="info-icon">⏱</span>
                    <div>
                        <div style="font-size:12px; color:#888;">Durée</div>
                        <div style="font-weight:500;"><?= $offre['duree_mois'] ?> mois</div>
                    </div>
                </div>
                <?php endif; ?>
                <div class="info-item">
                    <span class="info-icon">📅</span>
                    <div>
                        <div style="font-size:12px; color:#888;">Publié le</div>
                        <div style="font-weight:500;"><?= $offre['date_publication'] ?></div>
                    </div>
                </div>
                <div class="info-item">
                    <span class="info-icon">👥</span>
                    <div>
                        <div style="font-size:12px; color:#888;">Candidats</div>
                        <div style="font-weight:500;"><?= $nb_candidats ?> candidature(s)</div>
                    </div>
                </div>
            </div>

            <!-- Autres offres de l'entreprise -->
            <?php if (!empty($autres_offres)): ?>
            <div class="info-box">
                <h6 class="fw-semibold mb-3">Autres offres de cette entreprise</h6>
                <?php foreach ($autres_offres as $ao): ?>
                <a href="offre_detail.php?id=<?= $ao['id'] ?>" class="autre-offre">
                    <div class="fw-medium" style="font-size:14px; margin-bottom:4px;">
                        <?= htmlspecialchars($ao['titre']) ?>
                    </div>
                    <div style="font-size:12px; color:#888;">
                        <?= htmlspecialchars($ao['domaine']) ?>
                        <?= $ao['ville'] ? ' · 📍 '.$ao['ville'] : '' ?>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>
</body>
</html>