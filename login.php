<?php
session_start();
require_once 'config/connexion.php';

$erreur = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $mdp   = $_POST['mot_de_passe'];

    if (empty($email) || empty($mdp)) {
        $erreur = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($mdp, $user['mot_de_passe'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_nom']  = $user['prenom'] . ' ' . $user['nom'];
            $_SESSION['user_role'] = $user['role'];

            if ($user['role'] === 'etudiant') {
                header("Location: pages/etudiant/tableau_bord.php");
            } elseif ($user['role'] === 'entreprise') {
                header("Location: pages/entreprise/tableau_bord.php");
            } elseif ($user['role'] === 'admin') {
                header("Location: pages/admin/tableau_bord.php");
            }
            exit();
        } else {
            $erreur = "Email ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — StageFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            background: linear-gradient(135deg, #534AB7 0%, #3C3489 50%, #185FA5 100%);
        }
        .left-panel {
            flex: 1; display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 3rem; color: white;
        }
        .left-panel .logo { font-size: 56px; margin-bottom: 24px; }
        .left-panel h1 { font-size: 36px; font-weight: 700; margin-bottom: 16px; }
        .left-panel p { font-size: 16px; opacity: 0.85; line-height: 1.7; text-align: center; max-width: 340px; }
        .feature-item {
            display: flex; align-items: center; gap: 12px;
            margin-top: 20px; background: rgba(255,255,255,0.12);
            border-radius: 10px; padding: 12px 16px;
            width: 100%; max-width: 340px; font-size: 14px;
        }
        .feature-icon {
            width: 36px; height: 36px; border-radius: 8px;
            background: rgba(255,255,255,0.2);
            display: flex; align-items: center;
            justify-content: center; font-size: 18px; flex-shrink: 0;
        }
        .right-panel {
            width: 480px; background: white;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 3rem; min-height: 100vh;
        }
        .form-container { width: 100%; max-width: 380px; }
        .form-control {
            border-radius: 10px !important;
            border: 1.5px solid #e0e0e0 !important;
            padding: 12px 16px !important;
            font-size: 14px !important;
            transition: border-color 0.2s !important;
        }
        .form-control:focus {
            border-color: #534AB7 !important;
            box-shadow: 0 0 0 3px rgba(83,74,183,0.1) !important;
        }
        .btn-login {
            background: linear-gradient(135deg, #534AB7, #185FA5);
            color: white; border: none; border-radius: 10px;
            padding: 13px; font-size: 15px; font-weight: 600;
            width: 100%; transition: opacity 0.2s;
        }
        .btn-login:hover { opacity: 0.9; color: white; }
        .divider {
            display: flex; align-items: center;
            gap: 12px; margin: 20px 0;
            color: #aaa; font-size: 13px;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1;
            height: 1px; background: #e0e0e0;
        }
        .role-badge {
            display: inline-flex; align-items: center;
            gap: 6px; padding: 6px 14px;
            border-radius: 20px; font-size: 12px;
            font-weight: 500; cursor: default;
        }
        .password-wrapper { position: relative; }
        .toggle-password {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            color: #888; cursor: pointer; font-size: 16px;
        }
        @media (max-width: 768px) {
            body { flex-direction: column; }
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>

<!-- Panneau gauche -->
<div class="left-panel">
    <div class="logo">🎓</div>
    <h1>StageFlow</h1>
    <p>La plateforme qui connecte les étudiants avec les entreprises pour des opportunités de stage enrichissantes.</p>

    <div class="feature-item">
        <div class="feature-icon">⚡</div>
        <div>Postulez en quelques clics</div>
    </div>
    <div class="feature-item">
        <div class="feature-icon">📊</div>
        <div>Suivez vos candidatures en temps réel</div>
    </div>
    <div class="feature-item">
        <div class="feature-icon">🏢</div>
        <div>Accédez aux profils des entreprises</div>
    </div>
    <div class="feature-item">
        <div class="feature-icon">⚡</div>
        <div>FlowTalents — Trouvez les meilleurs profils</div>
    </div>

    <p style="margin-top:32px; font-size:13px; opacity:0.6;">
        © 2026 StageFlow — IRGIB-Africa
    </p>
</div>

<!-- Panneau droit -->
<div class="right-panel">
    <div class="form-container">

        <div class="text-center mb-4 d-md-none">
            <span style="font-size:40px;">🎓</span>
        </div>

        <h4 class="fw-bold mb-1">Bon retour ! 👋</h4>
        <p class="text-muted mb-4" style="font-size:14px;">
            Connectez-vous à votre espace StageFlow
        </p>

        <!-- Badges rôles -->
        <div class="d-flex gap-2 mb-4 flex-wrap">
            <span class="role-badge" style="background:#EEEDFE; color:#534AB7;">🎓 Étudiant</span>
            <span class="role-badge" style="background:#E6F1FB; color:#185FA5;">🏢 Entreprise</span>
            <span class="role-badge" style="background:#FFF3CD; color:#856404;">⚙️ Admin</span>
        </div>

        <?php if ($erreur): ?>
            <div class="alert d-flex align-items-center gap-2 mb-4 py-2"
                 style="background:#FEF2F2; border:1px solid #FECACA; border-radius:10px; font-size:14px; color:#991B1B;">
                ❌ <?= $erreur ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-medium" style="font-size:14px;">Adresse email</label>
                <input type="email" name="email" class="form-control"
                       placeholder="votre@email.com" required
                       value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
            </div>
            <div class="mb-2">
                <label class="form-label fw-medium" style="font-size:14px;">Mot de passe</label>
                <div class="password-wrapper">
                    <input type="password" name="mot_de_passe" id="mdp"
                           class="form-control" placeholder="••••••••" required>
                    <button type="button" class="toggle-password"
                            onclick="toggleMdp()">👁️</button>
                </div>
            </div>

            <!-- Lien mot de passe oublié -->
            <div class="text-end mb-4">
                <a href="mot_de_passe_oublie.php"
                   style="font-size:13px; color:#534AB7; text-decoration:none; font-weight:500;">
                    🔑 Mot de passe oublié ?
                </a>
            </div>

            <button type="submit" class="btn-login">
                Se connecter →
            </button>
        </form>

        <div class="divider">ou</div>

        <div class="text-center">
            <p style="font-size:14px; color:#666; margin:0;">
                Pas encore de compte ?
                <a href="inscription.php"
                   style="color:#534AB7; font-weight:600; text-decoration:none;">
                    Créer un compte gratuitement
                </a>
            </p>
        </div>

        <div class="text-center mt-3">
            <a href="index.php"
               style="font-size:13px; color:#aaa; text-decoration:none;">
                ← Retour à l'accueil
            </a>
        </div>

    </div>
</div>

<script>
function toggleMdp() {
    const input = document.getElementById('mdp');
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>

</body>
</html>