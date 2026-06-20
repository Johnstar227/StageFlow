<?php
session_start();
require_once '../../config/connexion.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'etudiant') {
    header("Location: ../../login.php");
    exit();
}

$offre_id = intval($_GET['offre_id'] ?? 0);
if ($offre_id === 0) {
    header("Location: offres.php");
    exit();
}

// Récupérer l'offre
$stmt = $pdo->prepare("
    SELECT o.*, e.nom_entreprise, e.secteur, e.ville as ville_ent
    FROM offres_stage o
    JOIN entreprises e ON o.entreprise_id = e.id
    WHERE o.id = ? AND o.statut = 'disponible'
");
$stmt->execute([$offre_id]);
$offre = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$offre) {
    header("Location: offres.php");
    exit();
}

// Récupérer l'id étudiant
$stmt = $pdo->prepare("SELECT id FROM etudiants WHERE utilisateur_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$etudiant = $stmt->fetch(PDO::FETCH_ASSOC);
$etudiant_id = $etudiant['id'];

// Vérifier si déjà postulé
$stmt = $pdo->prepare("SELECT id FROM candidatures WHERE etudiant_id = ? AND offre_id = ?");
$stmt->execute([$etudiant_id, $offre_id]);
if ($stmt->rowCount() > 0) {
    header("Location: offres.php");
    exit();
}

$succes = "";
$erreur = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lettre = trim($_POST['lettre_motivation'] ?? '');

    if (empty($lettre)) {
        $erreur = "Veuillez écrire une lettre de motivation.";
    } else {
        $today = date('Y-m-d');
        $stmt = $pdo->prepare("INSERT INTO candidatures 
            (etudiant_id, offre_id, date_candidature, statut, lettre_motivation)
            VALUES (?, ?, ?, 'en_attente', ?)");
        $stmt->execute([$etudiant_id, $offre_id, $today, $lettre]);

        header("Location: candidatures.php?succes=1");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postuler — <?= htmlspecialchars($offre['titre']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .navbar { background: #534AB7 !important; }
        .navbar-brand, .navbar-text { color: white !important; }
        .card { border: none; border-radius: 16px; }
        .btn-violet { background: #534AB7; color: white; border: none; border-radius: 10px; }
        .btn-violet:hover { background: #3C3489; color: white; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a href="tableau_bord.php" class="navbar-brand fw-semibold">🎓 GestionStages</a>
        <div class="ms-auto">
            <a href="../../logout.php" class="btn btn-sm btn-outline-light">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container py-4" style="max-width:700px;">

    <!-- Détail de l'offre -->
    <div class="card shadow-sm p-4 mb-4">
        <h5 class="fw-semibold mb-1"><?= htmlspecialchars($offre['titre']) ?></h5>
        <p class="text-muted mb-3" style="font-size:14px;">
            🏢 <?= htmlspecialchars($offre['nom_entreprise']) ?>
            <?php if ($offre['ville']): ?>
                · 📍 <?= htmlspecialchars($offre['ville']) ?>
            <?php endif; ?>
            <?php if ($offre['duree_mois']): ?>
                · ⏱ <?= $offre['duree_mois'] ?> mois
            <?php endif; ?>
        </p>
        <p style="font-size:14px; line-height:1.7; color:#444;">
            <?= nl2br(htmlspecialchars($offre['description'])) ?>
        </p>
    </div>

    <!-- Formulaire de candidature -->
    <div class="card shadow-sm p-4">
        <h6 class="fw-semibold mb-3">Ma lettre de motivation</h6>

        <?php if ($erreur): ?>
            <div class="alert alert-danger py-2" style="font-size:14px;"><?= $erreur ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <textarea name="lettre_motivation" class="form-control"
                          rows="8" required
                          placeholder="Madame, Monsieur,

Je me permets de vous adresser ma candidature pour le poste de...

En vous remerciant de l'attention portée à ma candidature,
Veuillez agréer, Madame, Monsieur, l'expression de mes salutations distinguées."></textarea>
                <small class="text-muted">Minimum 100 caractères recommandés.</small>
            </div>
            <div class="d-flex gap-2">
                <a href="offres.php" class="btn btn-outline-secondary flex-fill">
                    Annuler
                </a>
                <button type="submit" class="btn btn-violet flex-fill py-2 fw-medium">
                    Envoyer ma candidature
                </button>
            </div>
        </form>
    </div>

</div>
</body>
</html>