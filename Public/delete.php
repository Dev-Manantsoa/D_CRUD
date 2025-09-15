<?php
require '../Models/connection.php';
require '../Models/Photo.php';

if(isset($_GET['id'])) {
    // Delete de photo
    $photo = new Photo(dirname(__DIR__) . DIRECTORY_SEPARATOR .'Views'. DIRECTORY_SEPARATOR. 'Photo');
    $sql = $pdo->prepare('SELECT *FROM client WHERE id = :id');
    $value = $sql->execute([
        'id' => $_GET['id']  
    ]);
    $row = $sql->fetch();
    $photo->deletePhoto($row['Photo']);
    $query = $pdo->prepare('DELETE FROM Client WHERE id = :id');
    $query->execute(array(
        'id'=> $_GET['id']
    ));
    header('Location: Affichage.php');
}