<?php
session_start();
require_once '../../config/connexion.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'etudiant') {
    header("Location: ../../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$succes  = "";
$erreur  = "";

// Récupérer les infos actuelles
$stmt = $pdo->prepare("
    SELECT u.*, e.id as etudiant_id, e.universite, e.filiere, e.niveau, e.cv_fichier
    FROM utilisateurs u
    JOIN etudiants e ON e.utilisateur_id = u.id
    WHERE u.id = ?
");
$stmt->execute([$user_id]);
$profil = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom        = trim($_POST['nom']);
    $prenom     = trim($_POST['prenom']);
    $universite = trim($_POST['universite']);
    $filiere    = trim($_POST['filiere']);
    $niveau     = trim($_POST['niveau']);

    if (empty($nom) || empty($prenom)) {
        $erreur = "Le nom et le prénom sont obligatoires.";
    } else {
        // Mettre à jour utilisateurs
        $stmt = $pdo->prepare("UPDATE utilisateurs SET nom=?, prenom=? WHERE id=?");
        $stmt->execute([$nom, $prenom, $user_id]);

        // Mettre à jour etudiants
        $stmt = $pdo->prepare("UPDATE etudiants SET universite=?, filiere=?, niveau=? WHERE utilisateur_id=?");
        $stmt->execute([$universite, $filiere, $niveau, $user_id]);

        // Upload CV
        if (!empty($_FILES['cv']['name'])) {
            $ext = strtolower(pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION));
            if ($ext === 'pdf') {
                $cv_nom = 'cv_' . $user_id . '_' . time() . '.pdf';
                $dossier = '../../assets/cv/';
                if (!is_dir($dossier)) mkdir($dossier, 0777, true);
                move_uploaded_file($_FILES['cv']['tmp_name'], $dossier . $cv_nom);
                $stmt = $pdo->prepare("UPDATE etudiants SET cv_fichier=? WHERE utilisateur_id=?");
                $stmt->execute([$cv_nom, $user_id]);
                $profil['cv_fichier'] = $cv_nom;
            } else {
                $erreur = "Le CV doit être un fichier PDF.";
            }
        }

        // Mettre à jour la session
        $_SESSION['user_nom'] = $prenom . ' ' . $nom;

        $succes = "Profil mis à jour avec succès !";

        // Recharger les données
        $stmt = $pdo->prepare("
            SELECT u.*, e.id as etudiant_id, e.universite, e.filiere, e.niveau, e.cv_fichier
            FROM utilisateurs u
            JOIN etudiants e ON e.utilisateur_id = u.id
            WHERE u.id = ?
        ");
        $stmt->execute([$user_id]);
        $profil = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .navbar { background: #534AB7 !important; }
        .navbar-brand, .navbar-text { color: white !important; }
        .card { border: none; border-radius: 16px; }
        .btn-violet { background:#534AB7; color:white; border:none; border-radius:10px; }
        .btn-violet:hover { background:#3C3489; color:white; }
        .avatar {
            width: 80px; height: 80px; border-radius: 50%;
            background: #EEEDFE; display: flex;
            align-items: center; justify-content: center;
            font-size: 32px; font-weight: 600;
            color: #534AB7; margin: 0 auto 16px;
        }
        .info-label { font-size: 12px; color: #888; margin-bottom: 2px; }
        .info-value { font-size: 15px; font-weight: 500; }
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

<div class="container py-4" style="max-width:800px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-semibold mb-0">Mon profil</h5>
        <a href="tableau_bord.php" class="btn btn-sm btn-outline-secondary">Retour</a>
    </div>

    <?php if ($succes): ?>
        <div class="alert alert-success py-2 mb-4"><?= $succes ?></div>
    <?php endif; ?>
    <?php if ($erreur): ?>
        <div class="alert alert-danger py-2 mb-4"><?= $erreur ?></div>
    <?php endif; ?>

    <div class="row g-4">

        <!-- Carte résumé -->
        <div class="col-md-4">
            <div class="card shadow-sm p-4 text-center">
                <div class="avatar">
                    <?= strtoupper(substr($profil['prenom'], 0, 1) . substr($profil['nom'], 0, 1)) ?>
                </div>
                <h6 class="fw-semibold mb-1">
                    <?= htmlspecialchars($profil['prenom'].' '.$profil['nom']) ?>
                </h6>
                <p class="text-muted mb-3" style="font-size:13px;">
                    <?= htmlspecialchars($profil['email']) ?>
                </p>
                <div class="text-start">
                    <div class="mb-2">
                        <div class="info-label">Université</div>
                        <div class="info-value">
                            <?= $profil['universite'] ? htmlspecialchars($profil['universite']) : '—' ?>
                        </div>
                    </div>
                    <div class="mb-2">
                        <div class="info-label">Filière</div>
                        <div class="info-value">
                            <?= $profil['filiere'] ? htmlspecialchars($profil['filiere']) : '—' ?>
                        </div>
                    </div>
                    <div class="mb-2">
                        <div class="info-label">Niveau</div>
                        <div class="info-value">
                            <?= $profil['niveau'] ? htmlspecialchars($profil['niveau']) : '—' ?>
                        </div>
                    </div>
                    <div class="mb-0">
                        <div class="info-label">CV</div>
                        <div class="info-value">
                            <?php if ($profil['cv_fichier']): ?>
                                <a href="../../assets/cv/<?= $profil['cv_fichier'] ?>"
                                   target="_blank" style="color:#534AB7; font-size:13px;">
                                    Voir mon CV
                                </a>
                            <?php else: ?>
                                <span style="font-size:13px; color:#888;">Aucun CV</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulaire modification -->
        <div class="col-md-8">
            <div class="card shadow-sm p-4">
                <h6 class="fw-semibold mb-4">Modifier mes informations</h6>
                <form method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label fw-medium" style="font-size:14px;">Nom</label>
                            <input type="text" name="nom" class="form-control"
                                   value="<?= htmlspecialchars($profil['nom']) ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-medium" style="font-size:14px;">Prénom</label>
                            <input type="text" name="prenom" class="form-control"
                                   value="<?= htmlspecialchars($profil['prenom']) ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium" style="font-size:14px;">Université</label>
                            <input type="text" name="universite" class="form-control"
                                   placeholder="Ex: Université d'Abomey-Calavi"
                                   value="<?= htmlspecialchars($profil['universite'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium" style="font-size:14px;">Filière</label>
                            <input type="text" name="filiere" class="form-control"
                                   placeholder="Ex: Informatique"
                                   value="<?= htmlspecialchars($profil['filiere'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium" style="font-size:14px;">Niveau</label>
                            <select name="niveau" class="form-select">
                                <option value="">-- Choisir --</option>
                                <?php
                                $niveaux = ['Licence 1','Licence 2','Licence 3','Master 1','Master 2'];
                                foreach ($niveaux as $n):
                                ?>
                                <option value="<?= $n ?>"
                                    <?= ($profil['niveau'] ?? '') === $n ? 'selected' : '' ?>>
                                    <?= $n ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium" style="font-size:14px;">
                                Mon CV (PDF uniquement)
                            </label>
                            <input type="file" name="cv" class="form-control" accept=".pdf">
                            <small class="text-muted">Laissez vide pour conserver le CV actuel.</small>
                        </div>
                        <div class="col-12 mt-2">
                            <button type="submit" class="btn btn-violet w-100 py-2 fw-medium">
                                Sauvegarder les modifications
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>