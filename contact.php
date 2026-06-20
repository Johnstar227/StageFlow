<?php
$succes = "";
$erreur = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom     = trim($_POST['nom'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $sujet   = trim($_POST['sujet'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($nom) || empty($email) || empty($sujet) || empty($message)) {
        $erreur = "Veuillez remplir tous les champs.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Adresse email invalide.";
    } else {
        // Pour une vraie plateforme on enverrait un email
        // Pour la soutenance on simule juste le succès
        $succes = "Votre message a été envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact — StageFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI', sans-serif; background:#f0f2f5; }
        .navbar { background:white; box-shadow:0 1px 10px rgba(0,0,0,0.08); }
        .navbar-brand { color:#534AB7 !important; font-weight:700; font-size:20px; }
        .btn-connexion { background:#534AB7; color:white; border:none; border-radius:8px; padding:8px 20px; font-size:14px; text-decoration:none; }
        .btn-connexion:hover { background:#3C3489; color:white; }
        .btn-inscription { background:white; color:#534AB7; border:1.5px solid #534AB7; border-radius:8px; padding:8px 20px; font-size:14px; text-decoration:none; }
        .btn-inscription:hover { background:#EEEDFE; color:#534AB7; }
        .hero-contact {
            background: linear-gradient(135deg, #534AB7 0%, #3C3489 100%);
            color: white; padding: 80px 0 60px; text-align: center;
        }
        .contact-card {
            background: white; border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .info-box {
            background: linear-gradient(135deg, #534AB7 0%, #185FA5 100%);
            padding: 2.5rem; color: white; height: 100%;
        }
        .info-item {
            display: flex; align-items: flex-start;
            gap: 16px; margin-bottom: 28px;
        }
        .info-icon {
            width: 44px; height: 44px; border-radius: 10px;
            background: rgba(255,255,255,0.15);
            display: flex; align-items: center;
            justify-content: center; font-size: 20px;
            flex-shrink: 0;
        }
        .btn-envoyer {
            background: #534AB7; color: white;
            border: none; border-radius: 10px;
            padding: 12px 32px; font-size:15px;
            font-weight: 500; width: 100%;
        }
        .btn-envoyer:hover { background: #3C3489; color: white; }
        footer { background:#2C2C2A; color:#B4B2A9; padding:40px 0; text-align:center; font-size:14px; }
        footer strong { color:white; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">🎓 StageFlow</a>
        <div class="ms-auto d-flex gap-2">
            <a href="inscription.php" class="btn-inscription">S'inscrire</a>
            <a href="login.php" class="btn-connexion">Se connecter</a>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero-contact">
    <div class="container">
        <h1 style="font-size:40px; font-weight:700; margin-bottom:16px;">Contactez-nous</h1>
        <p style="font-size:18px; opacity:0.9; margin:0;">
            Une question ? Une suggestion ? Notre équipe est là pour vous aider.
        </p>
    </div>
</section>

<div class="container py-5">
    <div class="contact-card">
        <div class="row g-0">

            <!-- Infos contact -->
            <div class="col-md-4">
                <div class="info-box">
                    <h5 class="fw-bold mb-4">Nos coordonnées</h5>

                    <div class="info-item">
                        <div class="info-icon">📍</div>
                        <div>
                            <div style="font-weight:600; margin-bottom:4px;">Adresse</div>
                            <div style="font-size:14px; opacity:0.85;">
                                IRGIB-Africa<br>
                                Cotonou, Bénin
                            </div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">📧</div>
                        <div>
                            <div style="font-weight:600; margin-bottom:4px;">Email</div>
                            <div style="font-size:14px; opacity:0.85;">
                                contact@stageflow.bj
                            </div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">📱</div>
                        <div>
                            <div style="font-weight:600; margin-bottom:4px;">Téléphone</div>
                            <div style="font-size:14px; opacity:0.85;">
                                +229 01 00 00 00 00
                            </div>
                        </div>
                    </div>

                    <div class="info-item" style="margin-bottom:0;">
                        <div class="info-icon">🕒</div>
                        <div>
                            <div style="font-weight:600; margin-bottom:4px;">Horaires</div>
                            <div style="font-size:14px; opacity:0.85;">
                                Lundi – Vendredi<br>
                                8h00 – 17h00
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Formulaire -->
            <div class="col-md-8">
                <div class="p-4 p-md-5">
                    <h5 class="fw-bold mb-4">Envoyez-nous un message</h5>

                    <?php if ($succes): ?>
                        <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
                            <span>✅</span> <?= $succes ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($erreur): ?>
                        <div class="alert alert-danger py-2 mb-4"><?= $erreur ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium" style="font-size:14px;">
                                    Nom complet <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="nom" class="form-control"
                                       placeholder="John DUPONT" required
                                       value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium" style="font-size:14px;">
                                    Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" name="email" class="form-control"
                                       placeholder="john@email.com" required
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium" style="font-size:14px;">
                                    Je suis un(e)
                                </label>
                                <select name="type" class="form-select">
                                    <option value="etudiant">Étudiant(e)</option>
                                    <option value="entreprise">Entreprise</option>
                                    <option value="autre">Autre</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium" style="font-size:14px;">
                                    Sujet <span class="text-danger">*</span>
                                </label>
                                <select name="sujet" class="form-select" required>
                                    <option value="">-- Choisir un sujet --</option>
                                    <option value="Problème technique">Problème technique</option>
                                    <option value="Question sur mon compte">Question sur mon compte</option>
                                    <option value="Question sur une offre">Question sur une offre</option>
                                    <option value="Partenariat entreprise">Partenariat entreprise</option>
                                    <option value="Suggestion d'amélioration">Suggestion d'amélioration</option>
                                    <option value="Autre">Autre</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium" style="font-size:14px;">
                                    Message <span class="text-danger">*</span>
                                </label>
                                <textarea name="message" class="form-control" rows="5"
                                          placeholder="Écrivez votre message ici..." required
                                          ><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                            </div>
                            <div class="col-12 mt-2">
                                <button type="submit" class="btn-envoyer">
                                    Envoyer le message ✉️
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Footer -->
<footer>
    <div class="container">
        <p><strong>StageFlow</strong> — Plateforme de gestion des stages</p>
        <p style="margin-top:8px;">
            <a href="index.php" style="color:#B4B2A9; text-decoration:none;">Accueil</a>
            &nbsp;·&nbsp;
            <a href="login.php" style="color:#B4B2A9; text-decoration:none;">Se connecter</a>
            &nbsp;·&nbsp;
            <a href="inscription.php" style="color:#B4B2A9; text-decoration:none;">S'inscrire</a>
            &nbsp;·&nbsp;
            <a href="contact.php" style="color:#B4B2A9; text-decoration:none;">Contact</a>
        </p>
        <p style="margin-top:12px; font-size:12px; opacity:0.6;">
            © 2026 StageFlow — IRGIB-Africa. Projet de soutenance Licence 3.
        </p>
    </div>
</footer>

</body>
</html>