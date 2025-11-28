<?php

$host = 'postgresql-bdr.alwaysdata.net';
$dbname = 'bdr_2';
$user = 'bdr';
$password = '$password = "VOTRE_MOT_DE_PASSE"'; 

try {
   
    $dsn = "pgsql:host=$host;dbname=$dbname";
    
    
    $pdo = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    
} catch (PDOException $e) {
    
    die("Erreur de connexion a la base de donnees : " . $e->getMessage());
}
?>