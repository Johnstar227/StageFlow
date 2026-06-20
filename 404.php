<?php
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page introuvable</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .container-404 {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .code-404 {
            font-size: 120px;
            font-weight: 700;
            color: #534AB7;
            line-height: 1;
            margin-bottom: 16px;
        }
        .btn-home {
            background: #534AB7; color: white;
            border: none; border-radius: 10px;
            padding: 12px 32px; font-size: 15px;
            text-decoration: none; font-weight: 500;
        }
        .btn-home:hover { background: #3C3489; color: white; }
    </style>
</head>
<body>
<div class="container-404">
    <div class="code-404">404</div>
    <h4 class="fw-semibold mb-2">Page introuvable</h4>
    <p class="text-muted mb-4" style="font-size:16px;">
        La page que vous cherchez n'existe pas ou a été déplacée.
    </p>
    <a href="index.php" class="btn-home">Retour à l'accueil</a>
</div>
</body>
</html>