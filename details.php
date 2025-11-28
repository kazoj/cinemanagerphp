<?php
session_start(); 
require 'includes/db_config.php';

$film = null;
$seances = [];

if (isset($_GET['id'])) {
    $film_id = $_GET['id'];

    try {
       
        $stmt_film = $pdo->prepare('SELECT id_film, titre, duree, studio, date_sortie, nationalite FROM Film WHERE id_film = :id');
        $stmt_film->execute([':id' => $film_id]);
        $film = $stmt_film->fetch(PDO::FETCH_ASSOC);

        if ($film) {
            
            $stmt_seances = $pdo->prepare('
                SELECT s.id_seance, s.date, s.heure, sa.nom_salle, s.places_disponibles
                FROM Seance s
                JOIN Salle sa ON s.id_salle = sa.id_salle
                WHERE s.id_film = :id_film 
                -- Tu peux décommenter la ligne suivante pour cacher les séances passées
                -- AND s.date >= CURRENT_DATE 
                ORDER BY s.date, s.heure;
            ');
            $stmt_seances->execute([':id_film' => $film_id]);
            $seances = $stmt_seances->fetchAll(PDO::FETCH_ASSOC);
        }

    } catch (PDOException $e) {
        die("Erreur de requête SQL : " . $e->getMessage());
    }
}
$pdo = null; 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $film ? htmlspecialchars($film['titre']) : 'Film Introuvable' ?> - Détails</title>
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

    <div class="container mt-5">
        <?php if ($film): ?>
            <div class="card shadow-lg mb-5" style="background-color: #1f1f1f; border: 1px solid #333;">
                <div class="row g-0">
                    <div class="col-md-4 movie-poster-placeholder">
                        <span>🎬</span>
                    </div>
                    
                    <div class="col-md-8">
                        <div class="card-body p-4 text-white">
                            <h1 class="card-title display-5 fw-bold mb-3" style="color: #E50914;">
                                <?= htmlspecialchars($film['titre']) ?>
                            </h1>
                            
                            <p class="card-text lead text-danger">
                                Sortie : <?= date('d/m/Y', strtotime($film['date_sortie'])) ?>
                            </p>

                            <p class="card-text mb-4">
                                <span class="badge bg-secondary me-2"><?= htmlspecialchars($film['nationalite']) ?></span>
                                <span class="badge bg-secondary"><?= $film['duree'] ?> min</span>
                            </p>
                            
                            <div class="mt-4 p-3 rounded" style="background-color: #141414;">
                                <h5 class="text-white m-0">Studio : <span class="text-info"><?= htmlspecialchars($film['studio']) ?></span></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <h2 class="mb-4 border-start border-4 border-danger ps-3 text-white">Séances disponibles</h2>
            
            <?php if (count($seances) > 0): ?>
                <?php foreach ($seances as $seance): ?>
                <div class="session-card">
                    <div class="d-flex align-items-center">
                        <div class="me-4 text-center">
                            <div class="session-time"><?= date('H:i', strtotime($seance['heure'])) ?></div>
                            <div class="session-date"><?= date('d/m/Y', strtotime($seance['date'])) ?></div>
                        </div>
                        <div>
                            <div class="session-room">Salle : <?= htmlspecialchars($seance['nom_salle']) ?></div>
                            <div class="session-places mt-1">
                                <?= $seance['places_disponibles'] ?> places restantes
                            </div>
                        </div>
                    </div>
                    <div>
                        <a href="reserver.php?id_seance=<?= $seance['id_seance'] ?>" class="btn btn-primary">Réserver</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-dark border-secondary text-center p-5" role="alert">
                    <h4 class="text-muted">😕 Aucune séance programmée.</h4>
                    <p class="text-muted mb-0">Revenez plus tard pour voir les nouveaux horaires.</p>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="alert alert-danger" role="alert">
                Désolé, ce film n'a pas été trouvé.
                <a href="index.php" class="alert-link">Retour à l'accueil</a>.
            </div>
        <?php endif; ?>
    </div>
    
    <div style="height: 100px;"></div> </body>
</html>