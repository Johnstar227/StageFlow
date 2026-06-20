<?php
require_once 'config/connexion.php';

$erreur = "";
$succes = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email      = trim($_POST['email']);
    $nouveau    = trim($_POST['nouveau_mdp']);
    $confirmer  = trim($_POST['confirmer_mdp']);

    if (empty($email) || empty($nouveau) || empty($confirmer)) {
        $erreur = "Veuillez remplir tous les champs.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Adresse email invalide.";
    } elseif (strlen($nouveau) < 6) {
        $erreur = "Le mot de passe doit avoir au moins 6 caractères.";
    } elseif ($nouveau !== $confirmer) {
        $erreur = "Les deux mots de passe ne correspondent pas.";
    } else {
        // Vérifier que l'email existe
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $erreur = "Aucun compte trouvé avec cet email.";
        } else {
            // Mettre à jour le mot de passe
            $hash = password_hash($nouveau, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE email = ?")
                ->execute([$hash, $email]);
            $succes = "Mot de passe réinitialisé avec succès !";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié — StageFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family:'Segoe UI', sans-serif;
            min-height:100vh;
            background: linear-gradient(135deg, #534AB7 0%, #3C3489 50%, #185FA5 100%);
            display:flex; align-items:center; justify-content:center;
            padding:2rem 1rem;
        }
        .card {
            background:white; border-radius:20px;
            padding:2.5rem; width:100%; max-width:440px;
            box-shadow:0 20px 60px rgba(0,0,0,0.2);
        }
        .form-control {
            border-radius:10px !important;
            border:1.5px solid #e0e0e0 !important;
            padding:12px 16px !important;
            font-size:14px !important;
        }
        .form-control:focus {
            border-color:#534AB7 !important;
            box-shadow:0 0 0 3px rgba(83,74,183,0.1) !important;
        }
        .btn-submit {
            background:linear-gradient(135deg,#534AB7,#185FA5);
            color:white; border:none; border-radius:10px;
            padding:13px; font-size:15px; font-weight:600;
            width:100%; transition:opacity 0.2s;
        }
        .btn-submit:hover { opacity:0.9; color:white; }
        .step-badge {
            background:#EEEDFE; color:#534AB7;
            border-radius:50px; padding:6px 16px;
            font-size:12px; font-weight:600;
            display:inline-block; margin-bottom:8px;
        }
    </style>
</head>
<body>

<div class="card">

    <!-- Logo -->
    <div class="text-center mb-4">
        <a href="index.php" style="font-size:28px; font-weight:800; color:#534AB7; text-decoration:none;">
            🎓 StageFlow
        </a>
        <p class="text-muted mt-1" style="font-size:14px;">Réinitialisation du mot de passe</p>
    </div>

    <?php if ($succes): ?>
        <!-- Succès -->
        <div class="text-center py-3">
            <div style="font-size:56px; margin-bottom:16px;">✅</div>
            <h5 class="fw-bold mb-2" style="color:#0A3622;">Mot de passe réinitialisé !</h5>
            <p class="text-muted mb-4" style="font-size:14px;">
                Vous pouvez maintenant vous connecter avec votre nouveau mot de passe.
            </p>
            <a href="login.php"
               style="display:block; background:linear-gradient(135deg,#534AB7,#185FA5);
                      color:white; border-radius:10px; padding:13px;
                      font-size:15px; font-weight:600; text-decoration:none;">
                Se connecter →
            </a>
        </div>

    <?php else: ?>

        <!-- Instructions -->
        <div style="background:#EEEDFE; border-radius:12px; padding:14px 16px; margin-bottom:24px;">
            <p style="font-size:13px; color:#534AB7; margin:0; line-height:1.6;">
                🔐 Entrez votre adresse email et choisissez un nouveau mot de passe.
                Votre identité sera vérifiée grâce à votre email enregistré.
            </p>
        </div>

        <?php if ($erreur): ?>
            <div class="alert py-2 mb-3"
                 style="background:#FEF2F2; border:1px solid #FECACA; border-radius:10px; font-size:14px; color:#991B1B;">
                ❌ <?= $erreur ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <!-- Étape 1 -->
            <div class="mb-3">
                <span class="step-badge">Étape 1</span>
                <label class="form-label fw-medium d-block" style="font-size:14px;">
                    Votre adresse email <span class="text-danger">*</span>
                </label>
                <input type="email" name="email" class="form-control"
                       placeholder="votre@email.com" required
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                <small class="text-muted">L'email avec lequel vous vous êtes inscrit sur StageFlow</small>
            </div>

            <!-- Étape 2 -->
            <div class="mb-3">
                <span class="step-badge">Étape 2</span>
                <label class="form-label fw-medium d-block" style="font-size:14px;">
                    Nouveau mot de passe <span class="text-danger">*</span>
                </label>
                <div style="position:relative;">
                    <input type="password" name="nouveau_mdp" id="mdp1"
                           class="form-control" placeholder="Minimum 6 caractères" required>
                    <button type="button"
                            onclick="toggleMdp('mdp1')"
                            style="position:absolute; right:14px; top:50%; transform:translateY(-50%);
                                   background:none; border:none; color:#888; cursor:pointer; font-size:16px;">
                        👁️
                    </button>
                </div>
            </div>

            <!-- Étape 3 -->
            <div class="mb-4">
                <span class="step-badge">Étape 3</span>
                <label class="form-label fw-medium d-block" style="font-size:14px;">
                    Confirmer le nouveau mot de passe <span class="text-danger">*</span>
                </label>
                <div style="position:relative;">
                    <input type="password" name="confirmer_mdp" id="mdp2"
                           class="form-control" placeholder="Répétez le mot de passe" required>
                    <button type="button"
                            onclick="toggleMdp('mdp2')"
                            style="position:absolute; right:14px; top:50%; transform:translateY(-50%);
                                   background:none; border:none; color:#888; cursor:pointer; font-size:16px;">
                        👁️
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                🔐 Réinitialiser mon mot de passe
            </button>

        </form>

    <?php endif; ?>

    <!-- Retour connexion -->
    <div class="text-center mt-4">
        <a href="login.php"
           style="font-size:14px; color:#534AB7; text-decoration:none; font-weight:500;">
            ← Retour à la connexion
        </a>
    </div>

</div>

<script>
function toggleMdp(id) {
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>

</body>
</html>