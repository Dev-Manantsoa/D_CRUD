<?php 
$host = 'mysql:dbname=formulaire;host=localhost';
$user = 'root';
$password = '';

try{
    $pdo = new PDO($host, $user, $password,[
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, 
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
}catch(PDOException $e){
    echo 'Connection erreur'. $e->getMessage();
}
?>