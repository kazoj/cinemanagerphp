<?php
session_start();
require 'includes/db_config.php';


if (!isset($_SESSION['user_id'])) {
   
    header("Location: login.php");
    exit();
}

if (isset($_GET['id_seance'])) {
    $id_seance = $_GET['id_seance'];
    $id_client = $_SESSION['user_id'];

    try {
        $pdo->beginTransaction(); 

        
        $stmt = $pdo->prepare("SELECT places_disponibles FROM Seance WHERE id_seance = :id FOR UPDATE");
        $stmt->execute([':id' => $id_seance]);
        $seance = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($seance && $seance['places_disponibles'] > 0) {
            
            
            $id_reservation = random_int(100000, 999999);
            $date_jour = date('Y-m-d');

            
            $insert = $pdo->prepare("
                INSERT INTO Reservation (id_reservation, date_reservation, validite, id_seance, id_client)
                VALUES (:id_res, :date_res, TRUE, :id_seance, :id_client)
            ");
            $insert->execute([
                ':id_res' => $id_reservation,
                ':date_res' => $date_jour,
                ':id_seance' => $id_seance,
                ':id_client' => $id_client
            ]);

            
            $update = $pdo->prepare("UPDATE Seance SET places_disponibles = places_disponibles - 1 WHERE id_seance = :id");
            $update->execute([':id' => $id_seance]);

            $pdo->commit(); 
            
           
            header("Location: dashboard.php?success=1");
            exit();

        } else {
            $pdo->rollBack(); 
            die("Désolé, cette séance est complète ! <a href='index.php'>Retour</a>");
        }

    } catch (PDOException $e) {
        $pdo->rollBack();
        die("Erreur technique : " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit();
}
?>