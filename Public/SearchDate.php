<?php
require '../Models/connection.php';

$value = "SELECT *FROM client";
//Affichage
$views = $pdo->query($value);
$viewsExec = array_reverse($views->fetchAll());

if(isset($_POST['Actualiser'])){
    $views = $pdo->query($value);
    $viewsExec = array_reverse($views->fetchAll());
}
 //Recherche entre deux date
 if(isset($_POST['recherche'])){
    $query = $pdo->prepare('SELECT *FROM client where Inscription between :debut and :fin ');
    $query->execute(['debut' => $_POST['d'],
                     'fin' => $_POST['f']
                    ]);
    $viewsExec = $query->fetchAll();
 }





?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <title>Affichage</title>
</head>
<body>
 <?php require '../Models/dasbord.php' ?>

 <div class="container-fluid " style="overflow: scroll; height: 90vh;" >
        <div class="row">
    
            <div class="border border-light my-5 " style="height:100vh;  overflow: scroll;">
                <h2 class="text-center fw-bold text-primary my-4 border border-primary py-3">Liste des Membre</h2>
                <form action="" method="post">
                    <div class="d-flex mb-4 text-center justify-content-center">
                        <input type="date"  name="d" class="form-control w-25 mx-3" placeholder="Début">
                        <input type="date" name="f" class="form-control w-25 mx-3" placeholder="Fin">
                        <input type="submit" class="btn btn-primary w-25" value="Recherche" name="recherche">
                        <input type="submit" class="btn btn-success mx-3" value="Actualiser" name="Actualiser">
                    </div>
                </form>
                <?php foreach($viewsExec as $row): ?>
                    <?php if(empty($row['Photo'])){
                        $row['Photo'] = 'profil.jpg';
                    } ?>
                    <div class="d-flex  p-2 m-2   rounded-pill mb-3 w-50 mx-auto" style="background-color: rgb(175, 198, 233);">
                        <img src="../Views/Photo/<?= $row['Photo']?>" class="rounded-pill" alt="" style="height: 80px;">
                        <p class="mx-3">
                            <label class="fw-bold my-2" style="font-size: 18px;margin-right: 15px;"><?= $row['Nom']; ?> <?= $row['Prenom']; ?></label> 
                            <?= $row['Age']; ?> ans<br>
                            <label style="font-size: 15px; opacity: .9;">Date d'Embauche le <?= $row['Inscription']; ?></label>
                        </p>
                        <div class="mt-4 mx-2 ms-auto" style="opacity: .5;">
                            <a class="fw-bold" href="Modify.php?id=<?= $row['id'] ?>"><i class="fa fa-edit fa-2x" style="color: black;"></i></a>
                            <a class="fw-bold" href="delete.php?id=<?= $row['id'] ?>"><i class="fa fa-trash fa-2x" style="color: black;"></i></a>
                        </div>
                    </div>
                <?php endforeach ?>
        </div>
    </div>

 </main>
 </div>
</body>
</html>