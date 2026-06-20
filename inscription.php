<?php
require_once 'config/connexion.php';
$erreur = "";
$succes = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom    = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email  = trim($_POST['email']);
    $mdp    = $_POST['mot_de_passe'];
    $role   = $_POST['role'];
    $today  = date('Y-m-d');

    if (empty($nom) || empty($prenom) || empty($email) || empty($mdp) || empty($role)) {
        $erreur = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $erreur = "Cet email est déjà utilisé.";
        } else {
            $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilisateurs
                (nom, prenom, email, mot_de_passe, role, date_inscription)
                VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nom, $prenom, $email, $mdp_hash, $role, $today]);
            $user_id = $pdo->lastInsertId();

            if ($role === 'etudiant') {
                $stmt = $pdo->prepare("INSERT INTO etudiants (utilisateur_id) VALUES (?)");
                $stmt->execute([$user_id]);
            } elseif ($role === 'entreprise') {
                $nom_entreprise = trim($_POST['nom_entreprise'] ?? 'Mon entreprise');
                $stmt = $pdo->prepare("INSERT INTO entreprises (utilisateur_id, nom_entreprise) VALUES (?, ?)");
                $stmt->execute([$user_id, $nom_entreprise]);
            }

            $succes = "Compte créé avec succès !";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — StageFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family:'Segoe UI', sans-serif;
            min-height:100vh;
            background: linear-gradient(135deg, #534AB7 0%, #3C3489 50%, #185FA5 100%);
            display: flex; align-items: center; justify-content: center;
            padding: 2rem 1rem;
        }
        .page-wrapper {
            display: flex;
            width: 100%; max-width: 920px;
            border-radius: 20px; overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }

        /* Panneau gauche */
        .left-panel {
            width: 340px; flex-shrink: 0;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 3rem 2rem;
            color: white;
            display: flex; flex-direction: column;
            justify-content: center;
        }
        .left-panel .logo { font-size: 48px; margin-bottom: 20px; }
        .left-panel h2 { font-size: 28px; font-weight: 700; margin-bottom: 12px; }
        .left-panel p { font-size: 14px; opacity: 0.85; line-height: 1.7; margin-bottom: 24px; }
        .avantage {
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 12px; font-size: 14px;
        }
        .avantage-icon {
            width: 32px; height: 32px; border-radius: 8px;
            background: rgba(255,255,255,0.2);
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; flex-shrink: 0;
        }

        /* Panneau droit */
        .right-panel {
            flex: 1;
            background: white;
            padding: 2.5rem;
            overflow-y: auto;
        }
        .form-control, .form-select {
            border-radius: 10px !important;
            border: 1.5px solid #e0e0e0 !important;
            padding: 11px 14px !important;
            font-size: 14px !important;
            transition: border-color 0.2s !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: #534AB7 !important;
            box-shadow: 0 0 0 3px rgba(83,74,183,0.1) !important;
        }

        /* Sélecteur de rôle */
        .role-selector {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 10px; margin-bottom: 8px;
        }
        .role-btn {
            border: 2px solid #e0e0e0; border-radius: 12px;
            padding: 14px 12px; text-align: center;
            cursor: pointer; transition: all 0.2s;
            background: white;
        }
        .role-btn:hover { border-color: #534AB7; background: #EEEDFE; }
        .role-btn.active { border-color: #534AB7; background: #EEEDFE; }
        .role-btn .role-emoji { font-size: 28px; margin-bottom: 6px; }
        .role-btn .role-label { font-size: 13px; font-weight: 600; color: #534AB7; }
        .role-btn .role-desc { font-size: 11px; color: #888; margin-top: 2px; }

        .btn-register {
            background: linear-gradient(135deg, #534AB7, #185FA5);
            color: white; border: none; border-radius: 10px;
            padding: 13px; font-size: 15px; font-weight: 600;
            width: 100%; transition: opacity 0.2s;
        }
        .btn-register:hover { opacity: 0.9; color: white; }

        .step-indicator {
            display: flex; gap: 6px;
            margin-bottom: 24px;
        }
        .step { height: 4px; border-radius: 2px; flex: 1; background: #e0e0e0; transition: background 0.3s; }
        .step.active { background: #534AB7; }

        @media (max-width: 700px) {
            .left-panel { display: none; }
            .page-wrapper { border-radius: 16px; }
        }
    </style>
</head>
<body>

<div class="page-wrapper">

    <!-- Panneau gauche -->
    <div class="left-panel">
        <div class="logo">🎓</div>
        <h2>Rejoignez StageFlow</h2>
        <p>Créez votre compte en moins de 2 minutes et accédez à toutes les opportunités de stage.</p>

        <div class="avantage">
            <div class="avantage-icon">✅</div>
            <span>Inscription 100% gratuite</span>
        </div>
        <div class="avantage">
            <div class="avantage-icon">🔒</div>
            <span>Données sécurisées</span>
        </div>
        <div class="avantage">
            <div class="avantage-icon">⚡</div>
            <span>Accès immédiat aux offres</span>
        </div>
        <div class="avantage">
            <div class="avantage-icon">📊</div>
            <span>Suivi des candidatures en temps réel</span>
        </div>
        <div class="avantage">
            <div class="avantage-icon">🏢</div>
            <span>FlowTalents pour les entreprises</span>
        </div>

        <p style="margin-top:auto; padding-top:24px; font-size:12px; opacity:0.6;">
            © 2026 StageFlow 
        </p>
    </div>

    <!-- Panneau droit -->
    <div class="right-panel">

        <!-- En-tête -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-1">Créer un compte</h4>
                <p class="text-muted mb-0" style="font-size:14px;">
                    Rejoignez notre communauté StageFlow
                </p>
            </div>
            <a href="index.php" style="font-size:13px; color:#aaa; text-decoration:none;">
                ← Accueil
            </a>
        </div>

        <!-- Indicateur étapes -->
        <div class="step-indicator">
            <div class="step active" id="step1"></div>
            <div class="step active" id="step2"></div>
            <div class="step" id="step3"></div>
        </div>

        <?php if ($erreur): ?>
            <div class="alert d-flex align-items-center gap-2 mb-3 py-2"
                 style="background:#FEF2F2; border:1px solid #FECACA; border-radius:10px; font-size:14px; color:#991B1B;">
                ❌ <?= $erreur ?>
            </div>
        <?php endif; ?>

        <?php if ($succes): ?>
            <div class="alert d-flex flex-column align-items-center text-center p-4 mb-3"
                 style="background:#F0FDF4; border:1px solid #86EFAC; border-radius:12px;">
                <span style="font-size:40px; margin-bottom:12px;">🎉</span>
                <h6 class="fw-bold mb-2" style="color:#166534;">Compte créé avec succès !</h6>
                <p style="font-size:14px; color:#166534; margin:0;">
                    Votre compte StageFlow est prêt.
                </p>
                <a href="login.php" class="btn-register mt-3 d-inline-block text-decoration-none"
                   style="width:auto; padding:10px 28px;">
                    Se connecter →
                </a>
            </div>
        <?php else: ?>

        <form method="POST">

            <!-- Sélecteur de rôle -->
            <div class="mb-3">
                <label class="form-label fw-medium mb-2" style="font-size:14px;">
                    Je suis un(e) <span class="text-danger">*</span>
                </label>
                <div class="role-selector">
                    <div class="role-btn <?= (isset($_POST['role']) && $_POST['role']==='etudiant') ? 'active' : '' ?>"
                         onclick="selectRole('etudiant', this)">
                        <div class="role-emoji">🎓</div>
                        <div class="role-label">Étudiant(e)</div>
                        <div class="role-desc">Je cherche un stage</div>
                    </div>
                    <div class="role-btn <?= (isset($_POST['role']) && $_POST['role']==='entreprise') ? 'active' : '' ?>"
                         onclick="selectRole('entreprise', this)">
                        <div class="role-emoji">🏢</div>
                        <div class="role-label">Entreprise</div>
                        <div class="role-desc">Je propose des stages</div>
                    </div>
                </div>
                <input type="hidden" name="role" id="roleInput"
                       value="<?= htmlspecialchars($_POST['role'] ?? '') ?>" required>
            </div>

            <!-- Nom et prénom -->
            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="form-label fw-medium" style="font-size:14px;">Nom <span class="text-danger">*</span></label>
                    <input type="text" name="nom" class="form-control"
                           placeholder="DUPONT" required
                           value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                </div>
                <div class="col-6">
                    <label class="form-label fw-medium" style="font-size:14px;">Prénom <span class="text-danger">*</span></label>
                    <input type="text" name="prenom" class="form-control"
                           placeholder="John" required
                           value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
                </div>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label fw-medium" style="font-size:14px;">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control"
                       placeholder="john@email.com" required
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <!-- Mot de passe -->
            <div class="mb-3">
                <label class="form-label fw-medium" style="font-size:14px;">Mot de passe <span class="text-danger">*</span></label>
                <div style="position:relative;">
                    <input type="password" name="mot_de_passe" id="mdp"
                           class="form-control" placeholder="Minimum 6 caractères" required>
                    <button type="button"
                            style="position:absolute; right:14px; top:50%; transform:translateY(-50%); background:none; border:none; color:#888; cursor:pointer; font-size:16px;"
                            onclick="toggleMdp()">👁️</button>
                </div>
            </div>

            <!-- Nom entreprise (si entreprise) -->
            <div class="mb-3" id="champEntreprise" style="display:none;">
                <label class="form-label fw-medium" style="font-size:14px;">
                    Nom de l'entreprise <span class="text-danger">*</span>
                </label>
                <input type="text" name="nom_entreprise" class="form-control"
                       placeholder="Ex: TechCorp Bénin"
                       value="<?= htmlspecialchars($_POST['nom_entreprise'] ?? '') ?>">
            </div>

            <!-- Bouton -->
            <button type="submit" class="btn-register mt-2">
                Créer mon compte gratuitement →
            </button>

        </form>

        <?php endif; ?>

        <p class="text-center mt-3 mb-0" style="font-size:14px; color:#666;">
            Déjà un compte ?
            <a href="login.php" style="color:#534AB7; font-weight:600; text-decoration:none;">
                Se connecter
            </a>
        </p>

    </div>
</div>

<script>
function selectRole(role, el) {
    document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('roleInput').value = role;
    document.getElementById('champEntreprise').style.display =
        role === 'entreprise' ? 'block' : 'none';
    // Mettre à jour indicateur
    document.getElementById('step3').classList.add('active');
}

function toggleMdp() {
    const input = document.getElementById('mdp');
    input.type = input.type === 'password' ? 'text' : 'password';
}

// Restaurer l'état si erreur PHP
<?php if (isset($_POST['role']) && $_POST['role'] === 'entreprise'): ?>
document.getElementById('champEntreprise').style.display = 'block';
document.getElementById('step3').classList.add('active');
<?php endif; ?>
</script>

</body>
</html>