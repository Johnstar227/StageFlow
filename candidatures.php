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

$stmt = $pdo->prepare("
    SELECT c.*, o.titre, o.ville, o.duree_mois, o.domaine, e.nom_entreprise
    FROM candidatures c
    JOIN offres_stage o ON c.offre_id = o.id
    JOIN entreprises e ON o.entreprise_id = e.id
    WHERE c.etudiant_id = ?
    ORDER BY c.date_candidature DESC
");
$stmt->execute([$etudiant_id]);
$candidatures = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes candidatures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .navbar { background: #534AB7 !important; }
        .navbar-brand, .navbar-text { color: white !important; }
        .badge-statut { padding: 5px 14px; border-radius: 20px; font-size: 13px; font-weight: 500; }
        .statut-en_attente { background:#FFF3CD; color:#856404; }
        .statut-acceptee   { background:#D1E7DD; color:#0A3622; }
        .statut-refusee    { background:#F8D7DA; color:#58151C; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a href="tableau_bord.php" class="navbar-brand fw-semibold">🎓 StageFlow</a>
        <div class="ms-auto d-flex gap-3 align-items-center">
            <span class="navbar-text" style="font-size:14px;">
                <?= htmlspecialchars($_SESSION['user_nom']) ?>
            </span>
            <a href="../../logout.php" class="btn btn-sm btn-outline-light">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container py-4">

    <?php if (isset($_GET['succes'])): ?>
        <div class="alert alert-success mb-4">
            Candidature envoyée avec succès !
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-semibold mb-0">Mes candidatures</h5>
            <small class="text-muted"><?= count($candidatures) ?> candidature(s)</small>
        </div>
        <a href="offres.php" class="btn btn-sm"
           style="background:#534AB7; color:white; border-radius:8px;">
            Voir les offres
        </a>
    </div>

    <?php if (empty($candidatures)): ?>
        <div class="bg-white rounded-4 p-5 text-center shadow-sm">
            <div style="font-size:40px; margin-bottom:12px;">📭</div>
            <h6 class="fw-semibold">Aucune candidature</h6>
            <p class="text-muted" style="font-size:14px;">
                Tu n'as pas encore postulé à un stage.
            </p>
            <a href="offres.php" class="btn"
               style="background:#534AB7; color:white; border-radius:8px;">
                Voir les offres disponibles
            </a>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-4 shadow-sm overflow-hidden">
            <table class="table table-hover align-middle mb-0" style="font-size:14px;">
                <thead style="background:#f8f9fa;">
                    <tr>
                        <th class="fw-medium ps-4">Poste</th>
                        <th class="fw-medium">Entreprise</th>
                        <th class="fw-medium">Ville</th>
                        <th class="fw-medium">Date</th>
                        <th class="fw-medium">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($candidatures as $c): ?>
                    <tr>
                        <td class="ps-4 fw-medium"><?= htmlspecialchars($c['titre']) ?></td>
                        <td class="text-muted"><?= htmlspecialchars($c['nom_entreprise']) ?></td>
                        <td class="text-muted"><?= htmlspecialchars($c['ville'] ?? '-') ?></td>
                        <td class="text-muted"><?= $c['date_candidature'] ?></td>
                        <td>
                            <span class="badge-statut statut-<?= $c['statut'] ?>">
                                <?= ucfirst(str_replace('_', ' ', $c['statut'])) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

</div>
</body>
</html>