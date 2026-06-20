<?php
session_start();
require_once '../../config/connexion.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'etudiant') {
    header("Location: ../../login.php");
    exit();
}

$user_id    = $_SESSION['user_id'];
$prenom_nom = $_SESSION['user_nom'];

$stmt = $pdo->prepare("SELECT id FROM etudiants WHERE utilisateur_id = ?");
$stmt->execute([$user_id]);
$etudiant    = $stmt->fetch(PDO::FETCH_ASSOC);
$etudiant_id = $etudiant['id'];

$stmt      = $pdo->query("SELECT COUNT(*) FROM offres_stage WHERE statut = 'disponible' AND validation = 'validee'");
$nb_offres = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM candidatures WHERE etudiant_id = ?");
$stmt->execute([$etudiant_id]);
$nb_candidatures = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM candidatures WHERE etudiant_id = ? AND statut = 'acceptee'");
$stmt->execute([$etudiant_id]);
$nb_acceptees = $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT c.statut, c.date_candidature, o.titre, e.nom_entreprise
    FROM candidatures c
    JOIN offres_stage o ON c.offre_id = o.id
    JOIN entreprises e ON o.entreprise_id = e.id
    WHERE c.etudiant_id = ?
    ORDER BY c.date_candidature DESC
    LIMIT 5
");
$stmt->execute([$etudiant_id]);
$dernieres_candidatures = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Marquer toutes les notifications comme lues
if (isset($_GET['marquer_lu'])) {
    $pdo->prepare("UPDATE notifications SET lue = 1 WHERE utilisateur_id = ?")
        ->execute([$user_id]);
    header("Location: tableau_bord.php");
    exit();
}

// Récupérer les notifications non lues
$stmt = $pdo->prepare("
    SELECT * FROM notifications
    WHERE utilisateur_id = ? AND lue = 0
    ORDER BY date_creation DESC
");
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
$nb_notifs     = count($notifications);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Tableau de Bord — StageFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .navbar { background: #534AB7 !important; }
        .navbar-brand, .navbar-text { color: white !important; }
        .card-stat { border:none; border-radius:14px; padding:1.2rem; }
        .badge-statut { padding:4px 10px; border-radius:20px; font-size:12px; font-weight:500; }
        .statut-en_attente { background:#FFF3CD; color:#856404; }
        .statut-acceptee   { background:#D1E7DD; color:#0A3622; }
        .statut-refusee    { background:#F8D7DA; color:#58151C; }
        .btn-violet { background:#534AB7; color:white; border:none; border-radius:10px; }
        .btn-violet:hover { background:#3C3489; color:white; }
        .btn-outline-violet { background:white; color:#534AB7; border:1px solid #534AB7; border-radius:10px; }
        .btn-outline-violet:hover { background:#EEEDFE; color:#534AB7; }
        .notif-btn {
            background: rgba(255,255,255,0.15);
            border: none; border-radius: 8px;
            padding: 6px 12px; color: white;
            cursor: pointer; font-size: 18px;
            position: relative;
        }
        .notif-btn:hover { background: rgba(255,255,255,0.25); }
        .notif-badge {
            position: absolute; top: -4px; right: -4px;
            background: #DC3545; color: white;
            border-radius: 50%; width: 18px; height: 18px;
            font-size: 11px; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
        }
        .notif-dropdown {
            display: none; position: absolute; right: 0; top: 46px;
            width: 320px; background: white; border-radius: 14px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.15);
            z-index: 9999; overflow: hidden;
        }
        .notif-item {
            padding: 12px 16px;
            border-bottom: 0.5px solid #f0f0f0;
            background: #FFFEF8;
            cursor: pointer;
            transition: background 0.2s;
        }
        .notif-item:hover { background: #EEEDFE; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a href="tableau_bord.php" class="navbar-brand fw-semibold">🎓 StageFlow</a>
        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="navbar-text" style="font-size:14px;">
                Bonjour, <?= htmlspecialchars($prenom_nom) ?> 👋
            </span>

            <!-- 🔔 Cloche notifications -->
            <div style="position:relative;">
                <button class="notif-btn" onclick="toggleNotifs()">
                    🔔
                    <?php if ($nb_notifs > 0): ?>
                    <span class="notif-badge"><?= $nb_notifs ?></span>
                    <?php endif; ?>
                </button>

                <div class="notif-dropdown" id="notifDropdown">
                    <!-- En-tête -->
                    <div style="padding:12px 16px; border-bottom:0.5px solid #e0e0e0;
                                display:flex; justify-content:space-between; align-items:center;
                                background:#f8f9fa;">
                        <span style="font-weight:600; font-size:14px; color:#333;">
                            Notifications
                            <?php if ($nb_notifs > 0): ?>
                            <span style="background:#DC3545; color:white; border-radius:20px;
                                         padding:1px 7px; font-size:11px; margin-left:4px;">
                                <?= $nb_notifs ?>
                            </span>
                            <?php endif; ?>
                        </span>
                        <?php if ($nb_notifs > 0): ?>
                        <a href="?marquer_lu=1"
                           style="font-size:12px; color:#534AB7; text-decoration:none; font-weight:500;">
                            Tout marquer lu ✓
                        </a>
                        <?php endif; ?>
                    </div>

                    <!-- Contenu -->
                    <?php if (empty($notifications)): ?>
                        <div style="padding:28px; text-align:center; color:#888;">
                            <div style="font-size:32px; margin-bottom:8px;">🔕</div>
                            <div style="font-size:14px;">Aucune nouvelle notification</div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($notifications as $n): ?>
                        <div class="notif-item">
                            <div style="font-size:13px; color:#333; line-height:1.6;">
                                <?= htmlspecialchars($n['message']) ?>
                            </div>
                            <div style="font-size:11px; color:#999; margin-top:4px;">
                                🕒 <?= $n['date_creation'] ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <a href="../../logout.php" class="btn btn-sm btn-outline-light">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container py-4">

    <h5 class="fw-semibold mb-4">Mon tableau de bord</h5>

    <?php if ($nb_acceptees > 0): ?>
    <div class="d-flex align-items-center gap-3 mb-4 p-3"
         style="background:#D1E7DD; border-radius:12px; color:#0A3622;">
        <span style="font-size:22px;">🎉</span>
        <div style="font-size:14px;">
            <strong>Félicitations !</strong> Vous avez
            <strong><?= $nb_acceptees ?></strong> stage(s) accepté(s).
            <a href="candidatures.php" style="color:#0A3622; font-weight:600; margin-left:6px;">
                Voir mes candidatures →
            </a>
        </div>
    </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card-stat" style="background:#EEEDFE;">
                <div style="font-size:28px; font-weight:600; color:#534AB7;"><?= $nb_offres ?></div>
                <div style="font-size:14px; color:#7F77DD; margin-top:4px;">Offres disponibles</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-stat" style="background:#E6F1FB;">
                <div style="font-size:28px; font-weight:600; color:#185FA5;"><?= $nb_candidatures ?></div>
                <div style="font-size:14px; color:#378ADD; margin-top:4px;">Mes candidatures</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-stat" style="background:#D1E7DD;">
                <div style="font-size:28px; font-weight:600; color:#0A3622;"><?= $nb_acceptees ?></div>
                <div style="font-size:14px; color:#198754; margin-top:4px;">Stages acceptés</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <a href="offres.php" class="btn btn-violet w-100 py-3 fw-medium">
                Voir les offres de stage
            </a>
        </div>
        <div class="col-md-4">
            <a href="candidatures.php" class="btn btn-outline-violet w-100 py-3 fw-medium">
                Mes candidatures
            </a>
        </div>
        <div class="col-md-4">
            <a href="profil.php" class="btn btn-outline-violet w-100 py-3 fw-medium">
                Mon profil
            </a>
        </div>
    </div>

    <div class="bg-white rounded-4 p-4 shadow-sm">
        <h6 class="fw-semibold mb-3">Mes dernières candidatures</h6>

        <?php if (empty($dernieres_candidatures)): ?>
            <p class="text-muted mb-0" style="font-size:14px;">
                Tu n'as pas encore postulé.
                <a href="offres.php">Voir les offres disponibles</a>
            </p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size:14px;">
                    <thead style="background:#f8f9fa;">
                        <tr>
                            <th class="fw-medium">Poste</th>
                            <th class="fw-medium">Entreprise</th>
                            <th class="fw-medium">Date</th>
                            <th class="fw-medium">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dernieres_candidatures as $c): ?>
                        <tr>
                            <td class="fw-medium"><?= htmlspecialchars($c['titre']) ?></td>
                            <td class="text-muted"><?= htmlspecialchars($c['nom_entreprise']) ?></td>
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

</div>

<script>
function toggleNotifs() {
    const d = document.getElementById('notifDropdown');
    d.style.display = d.style.display === 'none' ? 'block' : 'none';
}
document.addEventListener('click', function(e) {
    const dropdown = document.getElementById('notifDropdown');
    const btn      = document.querySelector('.notif-btn');
    if (dropdown && btn && !dropdown.contains(e.target) && !btn.contains(e.target)) {
        dropdown.style.display = 'none';
    }
});
</script>

</body>
</html>