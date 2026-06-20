<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarifs — StageFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI', sans-serif; background:#f8f9fa; }
        .navbar { background:white; box-shadow:0 1px 10px rgba(0,0,0,0.08); }
        .navbar-brand { color:#534AB7 !important; font-weight:700; font-size:20px; }
        .btn-connexion { background:#534AB7; color:white; border:none; border-radius:8px; padding:8px 20px; font-size:14px; text-decoration:none; }
        .btn-connexion:hover { background:#3C3489; color:white; }

        .hero-tarifs {
            background: linear-gradient(135deg, #534AB7 0%, #185FA5 100%);
            padding: 80px 0 60px; text-align: center; color: white;
            position: relative; overflow: hidden;
        }
        .hero-tarifs::before {
            content:''; position:absolute; inset:0;
            background-image: linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .hero-content { position:relative; z-index:1; }

        .plan-card {
            background: white; border-radius: 20px;
            padding: 2rem; border: 2px solid #e0e0e0;
            height: 100%; transition: all 0.3s;
            position: relative; overflow: hidden;
        }
        .plan-card:hover { transform: translateY(-8px); box-shadow: 0 20px 60px rgba(83,74,183,0.15); }
        .plan-card.popular {
            border-color: #534AB7;
            box-shadow: 0 8px 32px rgba(83,74,183,0.2);
        }
        .popular-badge {
            position: absolute; top: 20px; right: -30px;
            background: linear-gradient(135deg,#534AB7,#185FA5);
            color: white; font-size: 12px; font-weight: 700;
            padding: 6px 40px; transform: rotate(45deg);
        }
        .plan-icon {
            width: 64px; height: 64px; border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 28px; margin-bottom: 20px;
        }
        .plan-price {
            font-size: 42px; font-weight: 900;
            line-height: 1; margin-bottom: 4px;
        }
        .plan-period { font-size: 14px; color: #888; margin-bottom: 24px; }
        .plan-feature {
            display: flex; align-items: center; gap: 10px;
            padding: 8px 0; border-bottom: 0.5px solid #f0f0f0;
            font-size: 14px; color: #444;
        }
        .plan-feature:last-child { border-bottom: none; }
        .check { color: #0A3622; font-weight: 700; }
        .cross { color: #888; }

        .btn-plan {
            display: block; text-align: center;
            border-radius: 12px; padding: 14px;
            font-size: 15px; font-weight: 700;
            text-decoration: none; transition: all 0.2s;
            margin-top: 24px;
        }
        .btn-plan-primary {
            background: linear-gradient(135deg,#534AB7,#185FA5);
            color: white;
            box-shadow: 0 8px 24px rgba(83,74,183,0.3);
        }
        .btn-plan-primary:hover { transform:translateY(-2px); color:white; box-shadow: 0 12px 32px rgba(83,74,183,0.4); }
        .btn-plan-outline {
            background: white; color: #534AB7;
            border: 2px solid #534AB7;
        }
        .btn-plan-outline:hover { background:#EEEDFE; color:#534AB7; }

        .faq-item {
            background: white; border-radius: 14px;
            padding: 1.2rem 1.5rem; margin-bottom: 12px;
            border: 0.5px solid #e0e0e0; cursor: pointer;
            transition: all 0.2s;
        }
        .faq-item:hover { box-shadow: 0 4px 16px rgba(83,74,183,0.08); }

        .payment-badge {
            background: white; border-radius: 12px;
            padding: 12px 20px; display: inline-flex;
            align-items: center; gap: 10px;
            font-size: 14px; font-weight: 600; color: #444;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            margin: 8px;
        }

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
            <a href="inscription.php" style="color:#534AB7; text-decoration:none; font-weight:500; padding:10px 16px;">S'inscrire</a>
            <a href="login.php" class="btn-connexion">Se connecter</a>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero-tarifs">
    <div class="hero-content container">
        <div style="display:inline-block; background:rgba(255,255,255,0.15); border-radius:50px; padding:8px 20px; font-size:14px; margin-bottom:20px;">
            💎 Plans et tarifs
        </div>
        <h1 style="font-size:48px; font-weight:900; margin-bottom:16px; letter-spacing:-1px;">
            Choisissez votre plan
        </h1>
        <p style="font-size:18px; opacity:0.9; margin-bottom:8px;">
            Gratuit pour les étudiants. Payant pour les entreprises qui recrutent.
        </p>
        <p style="font-size:14px; opacity:0.7;">
            Tous les prix sont en Francs CFA (FCFA)
        </p>
    </div>
</section>

<!-- Plans -->
<section style="padding:60px 0; background:#f8f9fa;">
    <div class="container">

        <!-- Toggle Mensuel/Annuel -->
        <div class="text-center mb-5">
            <div style="display:inline-flex; background:white; border-radius:50px; padding:6px; border:0.5px solid #e0e0e0; gap:4px;">
                <button onclick="setFacturation('mensuel', this)"
                        id="btn-mensuel"
                        style="background:#534AB7; color:white; border:none; border-radius:50px; padding:8px 24px; font-size:14px; font-weight:600; cursor:pointer;">
                    Mensuel
                </button>
                <button onclick="setFacturation('annuel', this)"
                        id="btn-annuel"
                        style="background:transparent; color:#666; border:none; border-radius:50px; padding:8px 24px; font-size:14px; font-weight:600; cursor:pointer;">
                    Annuel <span style="background:#D1E7DD; color:#0A3622; border-radius:20px; padding:2px 8px; font-size:11px; margin-left:4px;">-20%</span>
                </button>
            </div>
        </div>

        <div class="row g-4 align-items-stretch">

            <!-- Plan Gratuit Étudiant -->
            <div class="col-md-3">
                <div class="plan-card">
                    <div class="plan-icon" style="background:#EEEDFE;">🎓</div>
                    <div style="font-size:13px; color:#888; font-weight:600; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">Étudiant</div>
                    <div class="plan-price" style="color:#534AB7;">Gratuit</div>
                    <div class="plan-period">Pour toujours</div>

                    <div class="plan-feature"><span class="check">✓</span> Créer son profil</div>
                    <div class="plan-feature"><span class="check">✓</span> Parcourir toutes les offres</div>
                    <div class="plan-feature"><span class="check">✓</span> Postuler avec lettre</div>
                    <div class="plan-feature"><span class="check">✓</span> Upload CV PDF</div>
                    <div class="plan-feature"><span class="check">✓</span> Favoris ❤️</div>
                    <div class="plan-feature"><span class="check">✓</span> Notifications 🔔</div>
                    <div class="plan-feature"><span class="check">✓</span> Suivi candidatures</div>

                    <a href="inscription.php?role=etudiant" class="btn-plan btn-plan-outline">
                        Créer mon compte →
                    </a>
                </div>
            </div>

            <!-- Plan Starter Entreprise -->
            <div class="col-md-3">
                <div class="plan-card">
                    <div class="plan-icon" style="background:#E6F1FB;">🏢</div>
                    <div style="font-size:13px; color:#888; font-weight:600; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">Starter</div>
                    <div class="plan-price" style="color:#185FA5;">
                        <span class="prix-mensuel">5 000</span>
                        <span class="prix-annuel" style="display:none;">4 000</span>
                    </div>
                    <div class="plan-period">FCFA / mois</div>

                    <div class="plan-feature"><span class="check">✓</span> 3 offres publiées/mois</div>
                    <div class="plan-feature"><span class="check">✓</span> Gestion des candidatures</div>
                    <div class="plan-feature"><span class="check">✓</span> Profil entreprise public</div>
                    <div class="plan-feature"><span class="check">✓</span> FlowTalents (10 profils)</div>
                    <div class="plan-feature"><span class="cross">✗</span> Offres sponsorisées</div>
                    <div class="plan-feature"><span class="cross">✗</span> Badge certifié ✅</div>
                    <div class="plan-feature"><span class="cross">✗</span> Support prioritaire</div>

                    <a href="inscription.php?role=entreprise" class="btn-plan btn-plan-outline">
                        Commencer →
                    </a>
                </div>
            </div>

            <!-- Plan Pro — Le plus populaire -->
            <div class="col-md-3">
                <div class="plan-card popular">
                    <div class="popular-badge">⭐ POPULAIRE</div>
                    <div class="plan-icon" style="background:linear-gradient(135deg,#EEEDFE,#E6F1FB);">🚀</div>
                    <div style="font-size:13px; color:#534AB7; font-weight:700; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">Pro</div>
                    <div class="plan-price" style="color:#534AB7;">
                        <span class="prix-mensuel">10 000</span>
                        <span class="prix-annuel" style="display:none;">8 000</span>
                    </div>
                    <div class="plan-period">FCFA / mois</div>

                    <div class="plan-feature"><span class="check">✓</span> Offres illimitées</div>
                    <div class="plan-feature"><span class="check">✓</span> Gestion des candidatures</div>
                    <div class="plan-feature"><span class="check">✓</span> Profil entreprise public</div>
                    <div class="plan-feature"><span class="check">✓</span> FlowTalents illimité ⚡</div>
                    <div class="plan-feature"><span class="check">✓</span> 2 offres sponsorisées/mois</div>
                    <div class="plan-feature"><span class="check">✓</span> Badge certifié ✅</div>
                    <div class="plan-feature"><span class="cross">✗</span> Support prioritaire</div>

                    <a href="inscription.php?role=entreprise" class="btn-plan btn-plan-primary">
                        Choisir Pro →
                    </a>
                </div>
            </div>

            <!-- Plan Enterprise -->
            <div class="col-md-3">
                <div class="plan-card">
                    <div class="plan-icon" style="background:#D1E7DD;">🏆</div>
                    <div style="font-size:13px; color:#888; font-weight:600; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">Enterprise</div>
                    <div class="plan-price" style="color:#0A3622;">
                        <span class="prix-mensuel">20 000</span>
                        <span class="prix-annuel" style="display:none;">16 000</span>
                    </div>
                    <div class="plan-period">FCFA / mois</div>

                    <div class="plan-feature"><span class="check">✓</span> Offres illimitées</div>
                    <div class="plan-feature"><span class="check">✓</span> Gestion des candidatures</div>
                    <div class="plan-feature"><span class="check">✓</span> Profil entreprise public</div>
                    <div class="plan-feature"><span class="check">✓</span> FlowTalents illimité ⚡</div>
                    <div class="plan-feature"><span class="check">✓</span> Offres sponsorisées illimitées</div>
                    <div class="plan-feature"><span class="check">✓</span> Badge certifié ✅</div>
                    <div class="plan-feature"><span class="check">✓</span> Support prioritaire 24h</div>

                    <a href="contact.php" class="btn-plan btn-plan-outline">
                        Nous contacter →
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Moyens de paiement -->
<section style="padding:60px 0; background:white;">
    <div class="container text-center">
        <h3 class="fw-bold mb-2">Moyens de paiement acceptés</h3>
        <p class="text-muted mb-4">Payez facilement avec votre mobile money ou carte bancaire</p>
        <div style="display:flex; justify-content:center; flex-wrap:wrap;">
            <div class="payment-badge">📱 MTN Mobile Money</div>
            <div class="payment-badge">📱 Moov Money</div>
            <div class="payment-badge">💳 Carte Visa/Mastercard</div>
            <div class="payment-badge">🏦 Virement bancaire</div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section style="padding:60px 0; background:#f8f9fa;">
    <div class="container" style="max-width:700px;">
        <h3 class="fw-bold text-center mb-2">Questions fréquentes</h3>
        <p class="text-muted text-center mb-5">Tout ce que vous devez savoir sur nos tarifs</p>

        <?php
        $faqs = [
            ["Q" => "Est-ce vraiment gratuit pour les étudiants ?",
             "R" => "Oui, totalement gratuit pour toujours ! Les étudiants peuvent créer leur profil, parcourir toutes les offres, postuler et utiliser toutes les fonctionnalités sans payer."],
            ["Q" => "Comment fonctionne l'offre sponsorisée ?",
             "R" => "Une offre sponsorisée apparaît en premier dans les résultats de recherche avec un badge 'Sponsorisé'. Elle est vue en moyenne 5x plus que les offres normales."],
            ["Q" => "Puis-je changer de plan à tout moment ?",
             "R" => "Oui ! Vous pouvez upgrader ou downgrader votre plan à tout moment. La différence est calculée au prorata."],
            ["Q" => "Qu'est-ce que le Badge Certifié ?",
             "R" => "Le badge ✅ apparaît sur votre profil public. Il indique aux étudiants que votre entreprise a été vérifiée par StageFlow et qu'elle est sérieuse."],
            ["Q" => "Puis-je essayer avant de payer ?",
             "R" => "Oui ! Nous offrons 30 jours d'essai gratuit sur tous les plans payants. Aucune carte bancaire requise pour commencer."],
        ];
        foreach ($faqs as $faq): ?>
        <div class="faq-item" onclick="toggleFaq(this)">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <span style="font-weight:600; font-size:15px; color:#333;"><?= $faq['Q'] ?></span>
                <span style="font-size:20px; color:#534AB7; transition:transform 0.2s;" class="faq-icon">+</span>
            </div>
            <div class="faq-answer" style="display:none; margin-top:12px; font-size:14px; color:#666; line-height:1.7;">
                <?= $faq['R'] ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- CTA -->
<section style="background:linear-gradient(135deg,#534AB7,#185FA5); padding:80px 0; text-align:center; color:white;">
    <div class="container">
        <h2 style="font-size:40px; font-weight:900; margin-bottom:16px;">Commencez gratuitement</h2>
        <p style="font-size:18px; opacity:0.9; margin-bottom:40px;">
            30 jours d'essai gratuit · Aucune carte bancaire requise
        </p>
        <div style="display:flex; gap:16px; justify-content:center; flex-wrap:wrap;">
            <a href="inscription.php?role=etudiant"
               style="background:white; color:#534AB7; border-radius:12px; padding:16px 36px; font-size:16px; font-weight:700; text-decoration:none; box-shadow:0 8px 24px rgba(0,0,0,0.2); display:inline-block; transition:all 0.2s;">
                🎓 Je suis étudiant
            </a>
            <a href="inscription.php?role=entreprise"
               style="background:rgba(255,255,255,0.15); color:white; border:2px solid rgba(255,255,255,0.4); border-radius:12px; padding:16px 36px; font-size:16px; font-weight:600; text-decoration:none; display:inline-block; transition:all 0.2s;">
                🏢 Je suis une entreprise
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="container">
        <p><strong>StageFlow</strong> — Plateforme de gestion des stages</p>
        <p style="margin-top:8px;">
            <a href="index.php"      style="color:#B4B2A9; text-decoration:none;">Accueil</a> &nbsp;·&nbsp;
            <a href="login.php"      style="color:#B4B2A9; text-decoration:none;">Se connecter</a> &nbsp;·&nbsp;
            <a href="inscription.php" style="color:#B4B2A9; text-decoration:none;">S'inscrire</a> &nbsp;·&nbsp;
            <a href="contact.php"    style="color:#B4B2A9; text-decoration:none;">Contact</a>
        </p>
        <p style="margin-top:12px; font-size:12px; opacity:0.6;">
            © 2026 StageFlow — IRGIB-Africa. Projet de soutenance Licence 3.
        </p>
    </div>
</footer>

<script>
// Toggle mensuel/annuel
function setFacturation(type, btn) {
    document.querySelectorAll('.prix-mensuel').forEach(el => {
        el.style.display = type === 'mensuel' ? 'inline' : 'none';
    });
    document.querySelectorAll('.prix-annuel').forEach(el => {
        el.style.display = type === 'annuel' ? 'inline' : 'none';
    });
    document.getElementById('btn-mensuel').style.background = type === 'mensuel' ? '#534AB7' : 'transparent';
    document.getElementById('btn-mensuel').style.color      = type === 'mensuel' ? 'white' : '#666';
    document.getElementById('btn-annuel').style.background  = type === 'annuel'  ? '#534AB7' : 'transparent';
    document.getElementById('btn-annuel').style.color       = type === 'annuel'  ? 'white' : '#666';
}

// FAQ accordion
function toggleFaq(el) {
    const answer = el.querySelector('.faq-answer');
    const icon   = el.querySelector('.faq-icon');
    const open   = answer.style.display === 'none';
    answer.style.display = open ? 'block' : 'none';
    icon.textContent     = open ? '−' : '+';
    icon.style.transform = open ? 'rotate(180deg)' : 'rotate(0deg)';
}
</script>

</body>
</html>