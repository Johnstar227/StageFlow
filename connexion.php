<?php
try {
    $pdo = new PDO(
        "mysql:host=sql301.infinityfree.com;dbname=if0_42225492_stageflow;charset=utf8",
        "if0_42225492",
        "mortherstar05"
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur connexion : " . $e->getMessage());
}
?>