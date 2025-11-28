<?php
session_start();
require 'includes/db_config.php';


try {
    $stmt = $pdo->query('SELECT id_film, titre, duree, studio, nationalite FROM Film ORDER BY titre LIMIT 9;'); 
    $films = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de requête SQL : " . $e->getMessage());
}
$pdo = null; 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CinéManager - Accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="static/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary mb-4">
        <div class="container">
            <a class="navbar-brand text-danger fw-bold" href="index.php">🍿 CinéManager</a>
            
            <div class="d-flex align-items-center">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn-ticket me-3">
                        <span style="font-size: 1.2rem;">🎟️</span> Mes Billets
                    </a>

                    <span class="navbar-text text-white me-3 d-none d-sm-inline">
                        Bonjour, <strong><?= htmlspecialchars($_SESSION['user_prenom'] ?? 'Client') ?></strong>
                    </span>

                    <a href="logout.php" class="btn btn-sm btn-danger">Déconnexion</a>

                <?php else: ?>
                    <a href="login.php" class="btn btn-primary btn-sm">Se connecter</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="hero-section">
        <div class="container">
            <h1>Découvrez le meilleur du cinéma</h1>
            <p>Réservez vos places facilement et profitez du grand écran.</p>
        </div>
    </div>

    <div class="container mt-5">
        <h2 class="mb-4 border-start border-4 border-danger ps-3">À l'affiche cette semaine</h2>
        
        <div class="row">
            <?php if (count($films) > 0): ?>
                <?php foreach ($films as $film): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($film['titre']) ?></h5>
                            <p class="card-text mb-3">
                                <?= htmlspecialchars($film['studio']) ?> • <?= $film['duree'] ?> min
                            </p>
                            <a href="details.php?id=<?= $film['id_film'] ?>" class="btn btn-primary mt-auto">Voir les séances</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-info" role="alert">
                    Aucun film n'est actuellement à l'affiche.
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>