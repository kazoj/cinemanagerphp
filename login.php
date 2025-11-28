<?php
session_start(); 
require 'includes/db_config.php';

$message = ''; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? ''; 

    if (!empty($email) && !empty($password)) {
        try {
           
            $stmt = $pdo->prepare("
                SELECT c.id_client, i.prenom 
                FROM Client c
                JOIN Individu i ON c.id_client = i.id_individu
                WHERE c.email = :email AND c.mot_de_passe = :password
            ");
            
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $password);
            $stmt->execute();
            
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                
                $_SESSION['user_id'] = $user['id_client'];
                $_SESSION['user_prenom'] = $user['prenom'];
                
                
                header("Location: index.php");
                exit();
            } else {
                $message = "Email ou mot de passe incorrect.";
            }

        } catch (PDOException $e) {
            $message = "Erreur de base de données. Veuillez réessayer.";
            
        }
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}
$pdo = null; 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="static/style.css">
</head>
<body class="bg-dark d-flex align-items-center justify-content-center" style="height: 100vh;">

    <div class="card shadow p-4 bg-dark-card" style="width: 400px; background-color: #1f1f1f;">
        <h2 class="text-center mb-4 text-danger">Connexion</h2>
        
        <?php if ($message): ?>
            <div class="alert alert-danger text-center"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="mb-3">
                <label for="email" class="form-label text-white">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label text-white">Mot de passe</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Se connecter</button>
        </form>
        
        <div class="mt-3 text-center">
            <a href="index.php" class="text-muted">Retour à l'accueil</a>
        </div>
    </div>

</body>
</html>