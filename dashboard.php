<?php
session_start();
require 'includes/db_config.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$reservations = [];

try {
  
    $sql = "
        SELECT r.id_reservation, r.validite, r.date_reservation,
               f.titre, 
               s.date AS date_seance, s.heure AS heure_seance, 
               sa.nom_salle
        FROM Reservation r
        JOIN Seance s ON r.id_seance = s.id_seance
        JOIN Film f ON s.id_film = f.id_film
        JOIN Salle sa ON s.id_salle = sa.id_salle
        WHERE r.id_client = :uid
        ORDER BY s.date DESC, s.heure DESC
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':uid' => $user_id]);
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur technique : " . $e->getMessage());
}
$pdo = null;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Billets - CinéManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="static/style.css">
    <style>
       
        .ticket-container {
            background-color: #f8f9fa; 
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            position: relative;
            
            border-left: 8px solid #E50914; 
        }
        .ticket-info {
            padding: 20px;
            flex-grow: 1;
            color: #333;
        }
        .ticket-qr {
            background-color: #fff;
            padding: 15px;
            border-left: 2px dashed #ccc; 
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-width: 130px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">🍿 CinéManager</a>
            <div class="d-flex">
                <a href="index.php" class="btn btn-outline-light btn-sm me-2">Retour aux films</a>
                <a href="logout.php" class="btn btn-sm btn-danger">Déconnexion</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success border-0 bg-success text-white mb-4 shadow">
                ✅ <strong>Félicitations !</strong> Votre place est réservée. Retrouvez votre billet ci-dessous.
            </div>
        <?php endif; ?>

        <h2 class="mb-4 border-start border-4 border-danger ps-3">Mes Billets</h2>

        <?php if (count($reservations) > 0): ?>
            <div class="row">
                <?php foreach ($reservations as $ticket): ?>
                    <div class="col-lg-6 mb-4">
                        <div class="ticket-container shadow">
                            
                            <div class="ticket-info">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-dark">Billet #<?= $ticket['id_reservation'] ?></span>
                                    
                                    <?php if ($ticket['validite']): ?>
                                        <span class="badge bg-success">VALIDE</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">UTILISÉ / EXPIRÉ</span>
                                    <?php endif; ?>
                                </div>

                                <h4 class="mb-1 fw-bold"><?= htmlspecialchars($ticket['titre']) ?></h4>
                                
                                <div class="mt-3 text-muted">
                                    <p class="mb-0">
                                        📅 <strong><?= date('d/m/Y', strtotime($ticket['date_seance'])) ?></strong> 
                                        à <?= date('H:i', strtotime($ticket['heure_seance'])) ?>
                                    </p>
                                    <p class="mb-0 text-danger fw-bold">
                                        📍 Salle <?= htmlspecialchars($ticket['nom_salle']) ?>
                                    </p>
                                </div>
                            </div>

                            <div class="ticket-qr">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?= $ticket['id_reservation'] ?>" 
                                     alt="QR Code" width="80" height="80" class="mb-2">
                                
                                <small class="fw-bold text-dark fs-5"><?= $ticket['id_reservation'] ?></small>
                                <span class="text-muted" style="font-size: 0.7rem;">Scannez-moi</span>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5 rounded" style="background-color: #1f1f1f;">
                <h3 class="text-muted">Aucune réservation pour le moment.</h3>
                <p class="text-muted mb-4">Envie de voir un film ?</p>
                <a href="index.php" class="btn btn-primary">Voir les films à l'affiche</a>
            </div>
        <?php endif; ?>
        
        <div style="height: 50px;"></div>
    </div>

</body>
</html>