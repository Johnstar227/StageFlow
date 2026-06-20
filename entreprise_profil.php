<?php
session_start();
require_once '../../config/connexion.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'etudiant') {
    header("Location: ../../login.php");
    exit();
}

$entreprise_id = intval($_GET['id'] ?? 0);
if ($entreprise_id === 0) {
    header("Location: offres.php");
    exit();
}

// Récupérer le profil de l'entreprise
$stmt = $pdo->prepare("
    SELECT e.*, u.email, u.date_inscription
    FROM entreprises e
    JOIN utilisateurs u ON e.utilisateur_id = u.id
    WHERE e.id = ?
");
$stmt->execute([$entreprise_id]);
$entreprise = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$entreprise) {
    header("Location: offres.php");
    exit();
}

// Offres actives de cette entreprise
$stmt = $pdo->prepare("
    SELECT * FROM offres_stage
    WHERE entreprise_id = ?
    AND statut = 'disponible'
    AND validation = 'validee'
    ORDER BY date_publication DESC
");
$stmt->execute([$entreprise_id]);
$offres = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Nombre total de candidatures acceptées
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM candidatures c
    JOIN offres_stage o ON c.offre_id = o.id
    WHERE o.entreprise_id = ? AND c.statut = 'acceptee'
");
$stmt->execute([$entreprise_id]);
$nb_acceptees = $stmt->fetchColumn();

// Vérifier si l'étudiant a déjà postulé
$stmt = $pdo->prepare("SELECT id FROM etudiants WHERE utilisateur_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$etudiant = $stmt->fetch(PDO::FETCH_ASSOC);
$etudiant_id = $etudiant['id'];

$stmt = $pdo->prepare("SELECT offre_id FROM candidatures WHERE etudiant_id = ?");
$stmt->execute([$etudiant_id]);
$deja_postule = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($entreprise['nom_entreprise']) ?> — StageFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .navbar { background: #534AB7 !important; }
        .navbar-brand, .navbar-text { color: white !important; }
        .hero-entreprise {
            background: linear-gradient(135deg, #185FA5 0%, #534AB7 100%);
            border-radius: 16px; padding: 2rem;
            color: white; margin-bottom: 24px;
        }
        .avatar-entreprise {
            width: 80px; height: 80px; border-radius: 16px;
            background: white; display: flex;
            align-items: center; justify-content: center;
            font-size: 28px; font-weight: 700;
            color: #534AB7; flex-shrink: 0;
        }
        .stat-box {
            background: rgba(255,255,255,0.15);
            border-radius: 10px; padding: 12px 20px;
            text-align: center;
        }
        .offre-card {
            background: white; border-radius: 14px;
            padding: 1.4rem; border: 0.5px solid #e0e0e0;
            transition: box-shadow 0.2s;
        }
        .offre-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .badge-domaine {
            background: #EEEDFE; color: #534AB7;
            padding: 4px 12px; border-radius: 20px; font-size: 12px;
        }
        .badge-ville {
            background: #E1F5EE; color: #0F6E56;
            padding: 4px 12px; border-radius: 20px; font-size: 12px;
        }
        .badge-duree {
            background: #FFF3CD; color: #856404;
            padding: 4px 12px; border-radius: 20px; font-size: 12px;
        }
        .btn-postuler {
            background: #534AB7; color: white;
            border: none; border-radius: 8px;
            padding: 8px 20px; font-size: 14px;
            text-decoration: none;
        }
        .btn-postuler:hover { background: #3C3489; color: white; }
        .btn-deja {
            background: #D1E7DD; color: #0A3622;
            border: none; border-radius: 8px;
            padding: 8px 20px; font-size: 14px;
            cursor: not-allowed;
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

    <!-- Hero entreprise -->
    <div class="hero-entreprise">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-4 mb-3">
                    <div class="avatar-entreprise">
                        <?= strtoupper(substr($entreprise['nom_entreprise'], 0, 2)) ?>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-1">
                            <?= htmlspecialchars($entreprise['nom_entreprise']) ?>
                        </h4>
                        <div style="opacity:0.85; font-size:14px;">
                            <?= $entreprise['secteur'] ? '🏭 '.$entreprise['secteur'] : '' ?>
                            <?= $entreprise['ville'] ? ' · 📍 '.$entreprise['ville'] : '' ?>
                        </div>
                    </div>
                </div>
                <?php if ($entreprise['description']): ?>
                <p style="opacity:0.9; font-size:14px; line-height:1.7; margin:0;">
                    <?= htmlspecialchars($entreprise['description']) ?>
                </p>
                <?php endif; ?>
            </div>
            <div class="col-md-4">
                <div class="d-flex gap-3 justify-content-md-end mt-3 mt-md-0 flex-wrap">
                    <div class="stat-box">
                        <div style="font-size:24px; font-weight:700;"><?= count($offres) ?></div>
                        <div style="font-size:12px; opacity:0.85;">Offres actives</div>
                    </div>
                    <div class="stat-box">
                        <div style="font-size:24px; font-weight:700;"><?= $nb_acceptees ?></div>
                        <div style="font-size:12px; opacity:0.85;">Stages accordés</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Infos contact -->
    <div class="bg-white rounded-4 p-4 shadow-sm mb-4">
        <h6 class="fw-semibold mb-3">Informations</h6>
        <div class="row g-3" style="font-size:14px;">
            <div class="col-md-4">
                <span class="text-muted">Email :</span>
                <span class="ms-2"><?= htmlspecialchars($entreprise['email']) ?></span>
            </div>
            <?php if ($entreprise['secteur']): ?>
            <div class="col-md-4">
                <span class="text-muted">Secteur :</span>
                <span class="ms-2"><?= htmlspecialchars($entreprise['secteur']) ?></span>
            </div>
            <?php endif; ?>
            <?php if ($entreprise['ville']): ?>
            <div class="col-md-4">
                <span class="text-muted">Ville :</span>
                <span class="ms-2"><?= htmlspecialchars($entreprise['ville']) ?></span>
            </div>
            <?php endif; ?>
            <div class="col-md-4">
                <span class="text-muted">Membre depuis :</span>
                <span class="ms-2"><?= $entreprise['date_inscription'] ?></span>
            </div>
        </div>
    </div>

    <!-- Offres actives -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-semibold mb-0">
            Offres de stage disponibles
            <span class="text-muted" style="font-size:13px;">
                (<?= count($offres) ?>)
            </span>
        </h6>
        <a href="offres.php" class="btn btn-sm btn-outline-secondary">
            Voir toutes les offres
        </a>
    </div>

    <?php if (empty($offres)): ?>
        <div class="bg-white rounded-4 p-4 text-center shadow-sm">
            <p class="text-muted mb-0" style="font-size:14px;">
                Cette entreprise n'a pas d'offres actives pour le moment.
            </p>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($offres as $o): ?>
            <div class="col-md-6">
                <div class="offre-card">
                    <h6 class="fw-semibold mb-1" style="font-size:15px;">
                        <?= htmlspecialchars($o['titre']) ?>
                    </h6>
                    <p class="text-muted mb-3" style="font-size:13px; line-height:1.6;">
                        <?= htmlspecialchars(substr($o['description'], 0, 120)) ?>...
                    </p>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <?php if ($o['domaine']): ?>
                            <span class="badge-domaine"><?= htmlspecialchars($o['domaine']) ?></span>
                        <?php endif; ?>
                        <?php if ($o['ville']): ?>
                            <span class="badge-ville">📍 <?= htmlspecialchars($o['ville']) ?></span>
                        <?php endif; ?>
                        <?php if ($o['duree_mois']): ?>
                            <span class="badge-duree">⏱ <?= $o['duree_mois'] ?> mois</span>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            Publié le <?= $o['date_publication'] ?>
                        </small>
                        <?php if (in_array($o['id'], $deja_postule)): ?>
                            <button class="btn-deja" disabled>✓ Déjà postulé</button>
                        <?php else: ?>
                            <a href="postuler.php?offre_id=<?= $o['id'] ?>"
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
        <a href="offres.php" class="btn btn-outline-secondary">
            ← Retour aux offres
        </a>
    </div>

</div>
</body>
</html>