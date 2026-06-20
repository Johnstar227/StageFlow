<?php
require_once 'config/connexion.php';

$nb_offres      = $pdo->query("SELECT COUNT(*) FROM offres_stage WHERE statut='disponible' AND validation='validee'")->fetchColumn();
$nb_etudiants   = $pdo->query("SELECT COUNT(*) FROM etudiants")->fetchColumn();
$nb_entreprises = $pdo->query("SELECT COUNT(*) FROM entreprises")->fetchColumn();

$dernieres_offres = $pdo->query("
    SELECT o.*, e.nom_entreprise, e.id as entreprise_id
    FROM offres_stage o
    JOIN entreprises e ON o.entreprise_id = e.id
    WHERE o.statut = 'disponible' AND o.validation = 'validee'
    ORDER BY o.date_publication DESC
    LIMIT 3
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StageFlow — Trouvez votre stage idéal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI', sans-serif; overflow-x:hidden; }

        /* ══ NAVBAR ══ */
        .navbar {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            box-shadow: 0 1px 20px rgba(83,74,183,0.1);
            padding: 14px 0;
            transition: all 0.3s;
        }
        .navbar-brand { color:#534AB7 !important; font-weight:800; font-size:22px; letter-spacing:-0.5px; }
        .btn-connexion {
            background: linear-gradient(135deg,#534AB7,#185FA5);
            color:white; border:none; border-radius:10px;
            padding:10px 24px; font-size:14px; font-weight:600;
            text-decoration:none; transition: all 0.2s;
            box-shadow: 0 4px 15px rgba(83,74,183,0.3);
        }
        .btn-connexion:hover { transform:translateY(-2px); color:white; box-shadow: 0 6px 20px rgba(83,74,183,0.4); }
        .btn-inscription {
            background:white; color:#534AB7;
            border:2px solid #534AB7; border-radius:10px;
            padding:9px 22px; font-size:14px; font-weight:600;
            text-decoration:none; transition: all 0.2s;
        }
        .btn-inscription:hover { background:#EEEDFE; color:#534AB7; transform:translateY(-2px); }

        /* ══ HERO ══ */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            text-align: center; color: white;
            overflow: hidden;
            padding: 120px 0 80px;
        }

        /* Image de fond */
        .hero-bg {
            position: absolute; inset: 0;
            background-image: url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1920&q=90');
            background-size: cover;
            background-position: center;
            transform: scale(1.05);
            animation: slowZoom 20s ease-in-out infinite alternate;
        }
        @keyframes slowZoom {
            from { transform: scale(1.05); }
            to   { transform: scale(1.12); }
        }

        /* Dégradé par-dessus l'image */
        .hero-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(
                135deg,
                rgba(83,74,183,0.92) 0%,
                rgba(24,95,165,0.85) 40%,
                rgba(60,52,137,0.90) 100%
            );
        }

        /* Motif de grille */
        .hero-grid {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        /* Cercles animés */
        .hero-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.3;
            animation: blobMove 8s ease-in-out infinite;
        }
        .blob-1 { width:500px; height:500px; background:#8B5CF6; top:-100px; right:-100px; animation-delay: 0s; }
        .blob-2 { width:400px; height:400px; background:#3B82F6; bottom:-100px; left:-100px; animation-delay: 3s; }
        .blob-3 { width:300px; height:300px; background:#06B6D4; top:50%; left:50%; animation-delay: 6s; }
        @keyframes blobMove {
            0%, 100% { transform: translate(0,0) scale(1); }
            33%       { transform: translate(30px,-30px) scale(1.05); }
            66%       { transform: translate(-20px,20px) scale(0.95); }
        }

        /* Contenu du hero */
        .hero-content { position: relative; z-index: 10; }

        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 50px; padding: 10px 24px;
            font-size: 14px; font-weight: 500; color: white;
            margin-bottom: 32px;
            animation: fadeInDown 0.8s ease both;
        }
        .hero-badge span.dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: #4ADE80;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity:1; transform:scale(1); }
            50%       { opacity:0.5; transform:scale(1.5); }
        }

        .hero h1 {
            font-size: 64px; font-weight: 900;
            line-height: 1.1; margin-bottom: 24px;
            letter-spacing: -2px;
            animation: fadeInUp 0.8s ease 0.2s both;
        }
        .hero h1 .highlight {
            background: linear-gradient(135deg, #A78BFA, #60A5FA, #34D399);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            background-size: 200% auto;
            animation: gradientShift 3s ease infinite;
        }
        @keyframes gradientShift {
            0%   { background-position: 0% center; }
            50%  { background-position: 100% center; }
            100% { background-position: 0% center; }
        }

        .hero p {
            font-size: 20px; opacity: 0.9; margin-bottom: 48px;
            line-height: 1.7; max-width: 600px; margin-left: auto; margin-right: auto;
            animation: fadeInUp 0.8s ease 0.4s both;
        }

        .hero-buttons {
            display: flex; gap: 16px; justify-content: center;
            flex-wrap: wrap; margin-bottom: 64px;
            animation: fadeInUp 0.8s ease 0.6s both;
        }

        .btn-hero-primary {
            background: white; color: #534AB7;
            border: none; border-radius: 14px;
            padding: 18px 40px; font-size: 16px;
            font-weight: 700; text-decoration: none;
            box-shadow: 0 8px 30px rgba(0,0,0,0.2);
            transition: all 0.3s; display: inline-flex;
            align-items: center; gap: 8px;
        }
        .btn-hero-primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 40px rgba(0,0,0,0.3);
            color: #534AB7; background: #EEEDFE;
        }

        .btn-hero-secondary {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            color: white; border: 2px solid rgba(255,255,255,0.4);
            border-radius: 14px; padding: 18px 40px;
            font-size: 16px; font-weight: 600;
            text-decoration: none; transition: all 0.3s;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-hero-secondary:hover {
            background: rgba(255,255,255,0.2); color: white;
            transform: translateY(-4px);
            border-color: rgba(255,255,255,0.6);
        }

        /* Stats */
        .hero-stats {
            display: flex; justify-content: center;
            gap: 20px; flex-wrap: wrap;
            animation: fadeInUp 0.8s ease 0.8s both;
        }
        .hero-stat {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px; padding: 20px 32px;
            text-align: center; color: white; min-width: 150px;
            transition: transform 0.2s;
        }
        .hero-stat:hover { transform: translateY(-4px); background: rgba(255,255,255,0.18); }
        .hero-stat-number { font-size: 38px; font-weight: 900; letter-spacing:-1px; }
        .hero-stat-label  { font-size: 13px; opacity: 0.8; margin-top: 4px; }

        /* Vague */
        .hero-wave { position: absolute; bottom: -2px; left:0; right:0; z-index:5; }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity:0; transform:translateY(30px); }
            to   { opacity:1; transform:translateY(0); }
        }
        @keyframes fadeInDown {
            from { opacity:0; transform:translateY(-20px); }
            to   { opacity:1; transform:translateY(0); }
        }

        /* ══ SECTIONS ══ */
        .section-badge {
            display: inline-block;
            background: #EEEDFE; color: #534AB7;
            border-radius: 50px; padding: 6px 18px;
            font-size: 13px; font-weight: 600;
            margin-bottom: 12px;
        }

        .step-card {
            text-align:center; padding:40px 28px;
            border-radius:20px; border:0.5px solid #e0e0e0;
            background:white; height:100%;
            transition: all 0.3s;
            position: relative; overflow: hidden;
        }
        .step-card::before {
            content: '';
            position: absolute; top:0; left:0; right:0; height:4px;
            background: linear-gradient(135deg, #534AB7, #185FA5);
            transform: scaleX(0); transform-origin: left;
            transition: transform 0.3s;
        }
        .step-card:hover { box-shadow: 0 20px 60px rgba(83,74,183,0.12); transform: translateY(-6px); }
        .step-card:hover::before { transform: scaleX(1); }

        .step-icon {
            width:72px; height:72px; border-radius:20px;
            background: linear-gradient(135deg, #EEEDFE, #E6F1FB);
            display:flex; align-items:center; justify-content:center;
            margin:0 auto 20px; font-size:32px;
            box-shadow: 0 8px 20px rgba(83,74,183,0.15);
        }

        .offre-card {
            background:white; border-radius:20px;
            padding:1.8rem; border:0.5px solid #e0e0e0;
            height:100%; transition: all 0.3s;
            position: relative; overflow: hidden;
        }
        .offre-card::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(83,74,183,0.03), rgba(24,95,165,0.03));
            opacity: 0; transition: opacity 0.3s;
        }
        .offre-card:hover { box-shadow: 0 20px 60px rgba(83,74,183,0.12); transform: translateY(-6px); }
        .offre-card:hover::after { opacity: 1; }

        .badge-domaine { background:#EEEDFE; color:#534AB7; padding:5px 14px; border-radius:20px; font-size:12px; font-weight:600; }
        .badge-ville   { background:#E1F5EE; color:#0F6E56; padding:5px 14px; border-radius:20px; font-size:12px; }
        .badge-duree   { background:#FFF3CD; color:#856404; padding:5px 14px; border-radius:20px; font-size:12px; }

        .why-card {
            padding:36px 28px; border-radius:20px;
            background:white; border:0.5px solid #e0e0e0;
            height:100%; transition: all 0.3s; text-align: center;
        }
        .why-card:hover { box-shadow: 0 20px 60px rgba(83,74,183,0.12); transform: translateY(-6px); }
        .why-icon {
            width: 64px; height: 64px; border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px; font-size: 28px;
        }

        .conseil-card {
            border-radius:20px; border:0.5px solid #e0e0e0;
            padding:1.8rem; height:100%; background:white;
            transition: all 0.3s;
        }
        .conseil-card:hover { box-shadow: 0 20px 60px rgba(0,0,0,0.08); transform: translateY(-6px); }
        .conseil-icon { width:56px; height:56px; border-radius:16px; display:flex; align-items:center; justify-content:center; font-size:26px; margin-bottom:16px; }

        .temoignage-card {
            background:white; border-radius:20px;
            padding:2rem; height:100%;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            border: 0.5px solid #f0f0f0;
            transition: all 0.3s; position: relative;
        }
        .temoignage-card:hover { transform: translateY(-6px); box-shadow: 0 20px 60px rgba(83,74,183,0.12); }
        .temoignage-card .quote-icon {
            font-size: 48px; line-height: 1;
            margin-bottom: 16px; display: block;
        }
        .stars { color: #F59E0B; font-size: 14px; margin-bottom: 12px; }

        /* CTA amélioré */
        .cta {
            position: relative; overflow: hidden;
            background: linear-gradient(135deg, #534AB7 0%, #185FA5 50%, #3C3489 100%);
            color:white; padding:100px 0; text-align:center;
        }
        .cta::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .cta-content { position: relative; z-index: 1; }
        .btn-cta {
            background:white; color:#534AB7;
            border:none; border-radius:14px;
            padding:18px 48px; font-size:17px;
            font-weight:800; text-decoration:none;
            display:inline-block;
            box-shadow: 0 8px 30px rgba(0,0,0,0.2);
            transition: all 0.3s;
        }
        .btn-cta:hover { background:#EEEDFE; color:#534AB7; transform:translateY(-4px); box-shadow: 0 16px 40px rgba(0,0,0,0.3); }

        footer {
            background:#1a1a2e; color:#B4B2A9;
            padding:48px 0; text-align:center; font-size:14px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }
        footer strong { color:white; }
        footer a:hover { color:white !important; }

        /* Scroll reveal */
        .reveal {
            opacity: 0; transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        .reveal.visible { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">🎓 StageFlow</a>
        <div class="ms-auto d-flex gap-2 align-items-center">
            <a href="contact.php" style="color:#534AB7; text-decoration:none; font-size:14px; font-weight:500; padding:0 12px;">Contact</a>
<a href="tarifs.php" style="color:#534AB7; text-decoration:none; font-size:14px; font-weight:500; padding:0 12px;">💎 Tarifs</a>
            <a href="inscription.php" class="btn-inscription">S'inscrire</a>
            <a href="login.php" class="btn-connexion">Se connecter</a>
        </div>
    </div>
</nav>

<!-- ══ HERO ══ -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>
    <div class="hero-grid"></div>
    <div class="hero-blob blob-1"></div>
    <div class="hero-blob blob-2"></div>
    <div class="hero-blob blob-3"></div>

    <div class="hero-content container">

        <!-- Badge animé -->
        <div class="hero-badge">
            <span class="dot"></span>
            ✨ La plateforme de stages au Bénin
        </div>

        <!-- Titre principal -->
        <h1>
            Trouvez votre<br>
            <span class="highlight">stage idéal</span>
        </h1>

        <!-- Sous-titre -->
        <p>
            StageFlow connecte les étudiants avec les meilleures entreprises<br>
            pour des opportunités de stage enrichissantes et professionnelles.
        </p>

        <!-- Boutons -->
        <div class="hero-buttons">
            <a href="inscription.php?role=etudiant" class="btn-hero-primary">
                🎓 Je cherche un stage
            </a>
            <a href="inscription.php?role=entreprise" class="btn-hero-secondary">
                🏢 Je propose un stage
            </a>
        </div>

        <!-- Stats -->
        <div class="hero-stats">
            <div class="hero-stat">
                <div class="hero-stat-number"><?= $nb_offres ?>+</div>
                <div class="hero-stat-label">Offres disponibles</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-number"><?= $nb_etudiants ?>+</div>
                <div class="hero-stat-label">Étudiants inscrits</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-number"><?= $nb_entreprises ?>+</div>
                <div class="hero-stat-label">Entreprises partenaires</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-number">100%</div>
                <div class="hero-stat-label">Gratuit</div>
            </div>
        </div>

    </div>

    <!-- Vague -->
    <div class="hero-wave">
        <svg viewBox="0 0 1440 100" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,60 C240,100 480,20 720,60 C960,100 1200,20 1440,60 L1440,100 L0,100 Z" fill="white"/>
        </svg>
    </div>
</section>

<!-- ══ COMMENT CA MARCHE ══ -->
<section style="padding:100px 0; background:white;">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-badge">🚀 Simple et rapide</span>
            <h2 class="fw-bold mt-2" style="font-size:38px;">Comment ça marche ?</h2>
            <p class="text-muted mt-2">En 3 étapes simples, trouvez ou publiez un stage</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4 reveal">
                <div class="step-card">
                    <div class="step-icon">📝</div>
                    <div style="background:#EEEDFE; color:#534AB7; border-radius:50px; padding:4px 14px; font-size:12px; font-weight:700; display:inline-block; margin-bottom:12px;">Étape 1</div>
                    <h5 class="fw-bold mb-2">Créez votre profil</h5>
                    <p style="color:#666; font-size:14px; line-height:1.7;">Inscrivez-vous gratuitement en tant qu'étudiant ou entreprise et complétez votre profil en quelques minutes.</p>
                </div>
            </div>
            <div class="col-md-4 reveal">
                <div class="step-card">
                    <div class="step-icon">🔍</div>
                    <div style="background:#E6F1FB; color:#185FA5; border-radius:50px; padding:4px 14px; font-size:12px; font-weight:700; display:inline-block; margin-bottom:12px;">Étape 2</div>
                    <h5 class="fw-bold mb-2">Trouvez votre match</h5>
                    <p style="color:#666; font-size:14px; line-height:1.7;">Parcourez les offres et filtrez par domaine, ville ou durée. Sauvegardez vos offres favorites en un clic.</p>
                </div>
            </div>
            <div class="col-md-4 reveal">
                <div class="step-card">
                    <div class="step-icon">🚀</div>
                    <div style="background:#D1E7DD; color:#0A3622; border-radius:50px; padding:4px 14px; font-size:12px; font-weight:700; display:inline-block; margin-bottom:12px;">Étape 3</div>
                    <h5 class="fw-bold mb-2">Postulez facilement</h5>
                    <p style="color:#666; font-size:14px; line-height:1.7;">Envoyez votre candidature avec votre lettre de motivation et suivez son statut en temps réel.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══ OFFRES RECENTES ══ -->
<?php if (!empty($dernieres_offres)): ?>
<section style="background:#f8f9fa; padding:100px 0;">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-badge">🔥 Nouvelles opportunités</span>
            <h2 class="fw-bold mt-2" style="font-size:38px;">Offres récentes</h2>
            <p class="text-muted mt-2">Les dernières opportunités publiées par nos entreprises partenaires</p>
        </div>
        <div class="row g-4">
            <?php foreach ($dernieres_offres as $offre): ?>
            <div class="col-md-4 reveal">
                <div class="offre-card">
                    <div style="display:flex; justify-content:space-between; align-items:start; margin-bottom:12px;">
                        <h6 class="fw-bold mb-0" style="font-size:16px; line-height:1.4;">
                            <?= htmlspecialchars($offre['titre']) ?>
                        </h6>
                        <span style="background:#D1E7DD; color:#0A3622; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; flex-shrink:0; margin-left:8px;">Ouvert</span>
                    </div>
                    <p style="color:#534AB7; font-size:13px; font-weight:600; margin-bottom:12px;">
                        🏢 <?= htmlspecialchars($offre['nom_entreprise']) ?>
                    </p>
                    <p style="font-size:13px; color:#666; line-height:1.6; margin-bottom:16px;">
                        <?= htmlspecialchars(substr($offre['description'], 0, 100)) ?>...
                    </p>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <?php if ($offre['domaine']): ?>
                            <span class="badge-domaine"><?= htmlspecialchars($offre['domaine']) ?></span>
                        <?php endif; ?>
                        <?php if ($offre['ville']): ?>
                            <span class="badge-ville">📍 <?= htmlspecialchars($offre['ville']) ?></span>
                        <?php endif; ?>
                        <?php if ($offre['duree_mois']): ?>
                            <span class="badge-duree">⏱ <?= $offre['duree_mois'] ?> mois</span>
                        <?php endif; ?>
                    </div>
                    <a href="login.php"
                       style="display:block; text-align:center; background:linear-gradient(135deg,#534AB7,#185FA5); color:white; border-radius:10px; padding:10px; font-size:14px; font-weight:600; text-decoration:none; transition:all 0.2s;">
                        Postuler maintenant →
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5 reveal">
            <a href="login.php"
               style="background:linear-gradient(135deg,#534AB7,#185FA5); color:white; border-radius:12px; padding:14px 40px; font-size:15px; font-weight:700; text-decoration:none; box-shadow:0 8px 24px rgba(83,74,183,0.3); display:inline-block; transition:all 0.3s;">
                Voir toutes les offres →
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ══ POURQUOI STAGEFLOW ══ -->
<section style="padding:100px 0; background:white;">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-badge">💎 Nos avantages</span>
            <h2 class="fw-bold mt-2" style="font-size:38px;">Pourquoi StageFlow ?</h2>
            <p class="text-muted mt-2">Une plateforme pensée pour vous, par des étudiants béninois</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3 reveal">
                <div class="why-card">
                    <div class="why-icon" style="background:linear-gradient(135deg,#EEEDFE,#E6F1FB);">⚡</div>
                    <h6 class="fw-bold mb-2">Rapide et simple</h6>
                    <p style="color:#666; font-size:14px; line-height:1.7; margin:0;">Postulez en quelques clics sans paperasse inutile.</p>
                </div>
            </div>
            <div class="col-md-3 reveal">
                <div class="why-card">
                    <div class="why-icon" style="background:linear-gradient(135deg,#D1E7DD,#E1F5EE);">🔒</div>
                    <h6 class="fw-bold mb-2">100% Sécurisé</h6>
                    <p style="color:#666; font-size:14px; line-height:1.7; margin:0;">Vos données sont protégées avec PDO et chiffrement.</p>
                </div>
            </div>
            <div class="col-md-3 reveal">
                <div class="why-card">
                    <div class="why-icon" style="background:linear-gradient(135deg,#FFF3CD,#FAECE7);">📊</div>
                    <h6 class="fw-bold mb-2">Suivi en temps réel</h6>
                    <p style="color:#666; font-size:14px; line-height:1.7; margin:0;">Notifications 🔔 dès que votre candidature change.</p>
                </div>
            </div>
            <div class="col-md-3 reveal">
                <div class="why-card">
                    <div class="why-icon" style="background:linear-gradient(135deg,#EEEDFE,#F8D7DA);">⚡</div>
                    <h6 class="fw-bold mb-2">FlowTalents</h6>
                    <p style="color:#666; font-size:14px; line-height:1.7; margin:0;">Les entreprises trouvent les meilleurs profils en un clic.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══ CONSEILS ══ -->
<section style="padding:100px 0; background:#f8f9fa;">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-badge">💡 Conseils pro</span>
            <h2 class="fw-bold mt-2" style="font-size:38px;">Réussissez votre stage</h2>
            <p class="text-muted mt-2">Des astuces pratiques pour maximiser vos chances</p>
        </div>
        <div class="row g-4">
            <?php
            $conseils = [
                ['icon'=>'📄','bg'=>'#EEEDFE','titre'=>'Soignez votre CV','desc'=>'Un CV clair est votre première impression. Uploadez-le en PDF sur StageFlow pour que les entreprises puissent le consulter directement.'],
                ['icon'=>'✍️','bg'=>'#E6F1FB','titre'=>'Rédigez une bonne lettre','desc'=>'Personnalisez votre lettre pour chaque offre. Montrez que vous connaissez l\'entreprise. Évitez les lettres génériques.'],
                ['icon'=>'🎯','bg'=>'#D1E7DD','titre'=>'Ciblez les bonnes offres','desc'=>'Utilisez les filtres StageFlow pour trouver des offres qui correspondent à votre filière et votre niveau.'],
                ['icon'=>'⏰','bg'=>'#FFF3CD','titre'=>'Postulez tôt','desc'=>'Les meilleures offres partent vite. Sauvegardez vos favoris ❤️ et postulez rapidement après publication.'],
                ['icon'=>'🤝','bg'=>'#F8D7DA','titre'=>'Préparez l\'entretien','desc'=>'Renseignez-vous sur l\'entreprise. La ponctualité et la tenue font partie de la première impression.'],
                ['icon'=>'📊','bg'=>'#EEEDFE','titre'=>'Suivez vos candidatures','desc'=>'Votre tableau de bord StageFlow affiche le statut en temps réel. La cloche 🔔 vous notifie dès une réponse.'],
            ];
            foreach ($conseils as $c): ?>
            <div class="col-md-4 reveal">
                <div class="conseil-card">
                    <div class="conseil-icon" style="background:<?= $c['bg'] ?>;">
                        <?= $c['icon'] ?>
                    </div>
                    <h6 class="fw-bold mb-2"><?= $c['titre'] ?></h6>
                    <p style="font-size:14px; color:#666; line-height:1.7; margin:0;"><?= $c['desc'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══ TEMOIGNAGES ══ -->
<section style="padding:100px 0; background:white;">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-badge">⭐ Ils nous font confiance</span>
            <h2 class="fw-bold mt-2" style="font-size:38px;">Ils ont réussi avec StageFlow</h2>
            <p class="text-muted mt-2">Témoignages de notre communauté</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4 reveal">
                <div class="temoignage-card">
                    <div class="stars">★★★★★</div>
                    <span class="quote-icon" style="color:#534AB7;">❝</span>
                    <p style="font-size:14px; color:#444; line-height:1.8; margin-bottom:24px; font-style:italic;">"Grâce à StageFlow, j'ai trouvé mon stage en Développement Web en moins d'une semaine. La plateforme est simple à utiliser et les offres sont de qualité. Je recommande !"</p>
                    <div style="display:flex; align-items:center; gap:12px;">
                        <div style="width:48px; height:48px; border-radius:50%; background:linear-gradient(135deg,#EEEDFE,#E6F1FB); display:flex; align-items:center; justify-content:center; font-weight:800; color:#534AB7; font-size:16px; box-shadow:0 4px 12px rgba(83,74,183,0.2);">AM</div>
                        <div>
                            <div style="font-weight:700; font-size:14px;">Ange MENSAH</div>
                            <div style="font-size:12px; color:#888;">Licence 3 Informatique — UAC</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 reveal">
                <div class="temoignage-card">
                    <div class="stars">★★★★★</div>
                    <span class="quote-icon" style="color:#185FA5;">❝</span>
                    <p style="font-size:14px; color:#444; line-height:1.8; margin-bottom:24px; font-style:italic;">"FlowTalents est une fonctionnalité révolutionnaire ! On voit tous les profils disponibles en un clic. Nous avons recruté 3 stagiaires qualifiés en une semaine seulement !"</p>
                    <div style="display:flex; align-items:center; gap:12px;">
                        <div style="width:48px; height:48px; border-radius:50%; background:linear-gradient(135deg,#E6F1FB,#D1E7DD); display:flex; align-items:center; justify-content:center; font-weight:800; color:#185FA5; font-size:16px; box-shadow:0 4px 12px rgba(24,95,165,0.2);">KD</div>
                        <div>
                            <div style="font-weight:700; font-size:14px;">Koffi DOSSOU</div>
                            <div style="font-size:12px; color:#888;">DRH — TechSolutions Bénin</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 reveal">
                <div class="temoignage-card">
                    <div class="stars">★★★★★</div>
                    <span class="quote-icon" style="color:#0F6E56;">❝</span>
                    <p style="font-size:14px; color:#444; line-height:1.8; margin-bottom:24px; font-style:italic;">"J'avais peur de ne pas trouver de stage dans mon domaine. Avec StageFlow, j'ai postulé à 3 offres et j'ai été acceptée en 2 jours. C'est vraiment une belle plateforme !"</p>
                    <div style="display:flex; align-items:center; gap:12px;">
                        <div style="width:48px; height:48px; border-radius:50%; background:linear-gradient(135deg,#D1E7DD,#E1F5EE); display:flex; align-items:center; justify-content:center; font-weight:800; color:#0F6E56; font-size:16px; box-shadow:0 4px 12px rgba(15,110,86,0.2);">FA</div>
                        <div>
                            <div style="font-weight:700; font-size:14px;">Fatoumata AGBO</div>
                            <div style="font-size:12px; color:#888;">Master 1 Marketing — IRGIB-Africa</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══ CTA ══ -->
<section class="cta">
    <div class="cta-content container">
        <span class="section-badge" style="background:rgba(255,255,255,0.2); color:white; margin-bottom:20px; display:inline-block;">
            🚀 Commencez maintenant
        </span>
        <h2 style="font-size:48px; font-weight:900; margin-bottom:16px; letter-spacing:-1px;">
            Prêt à trouver votre stage ?
        </h2>
        <p style="font-size:18px; opacity:0.9; margin-bottom:48px; max-width:500px; margin-left:auto; margin-right:auto;">
            Rejoignez des centaines d'étudiants et d'entreprises qui font confiance à StageFlow.
        </p>
        <div style="display:flex; gap:16px; justify-content:center; flex-wrap:wrap;">
            <a href="inscription.php?role=etudiant" class="btn-cta">
                🎓 Créer mon compte gratuitement
            </a>
            <a href="login.php"
               style="background:rgba(255,255,255,0.1); backdrop-filter:blur(10px); color:white; border:2px solid rgba(255,255,255,0.3); border-radius:14px; padding:18px 36px; font-size:16px; font-weight:600; text-decoration:none; display:inline-block; transition:all 0.3s;">
                Se connecter →
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="container">
        <p style="font-size:22px; font-weight:800; color:white; margin-bottom:8px;">🎓 StageFlow</p>
        <p style="margin-bottom:16px; opacity:0.7;">La plateforme de gestion des stages au Bénin</p>
        <p>
            <a href="login.php"      style="color:#B4B2A9; text-decoration:none;">Se connecter</a>
            &nbsp;·&nbsp;
            <a href="inscription.php" style="color:#B4B2A9; text-decoration:none;">S'inscrire</a>
            &nbsp;·&nbsp;
            <a href="contact.php"    style="color:#B4B2A9; text-decoration:none;">Contact</a>
        </p>
        <p style="margin-top:20px; font-size:12px; opacity:0.4;">
            © 2026 StageFlow — IRGIB-Africa · Projet de soutenance Licence 3
        </p>
    </div>
</footer>

<script>
// Scroll reveal
const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
        if (entry.isIntersecting) {
            setTimeout(() => {
                entry.target.classList.add('visible');
            }, i * 100);
        }
    });
}, { threshold: 0.1 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
</script>

</body>
</html>