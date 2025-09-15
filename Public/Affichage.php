<?php
require '../Models/connection.php';

$value = "SELECT *FROM client ";
//Affichage

 //Recherche
 $search = $_POST['q'] ?? '';
 if(!empty($search)){
     $value .= " WHERE Nom LIKE '%$search%' OR Prenom LIKE '%$search%' ";
     $query = $pdo->query($value);
     $viewsExec = $query->fetchAll();
 }

//Pagination
$limit_page=6;
$count  = $pdo->query("SELECT COUNT(*) as count FROM client")->fetch();
$count_inversion=(int)$count['count'];
$page = (int)($_GET['p'] ?? 1);
$offset = ($page -1 ) * $limit_page;
$number_page= ceil($count_inversion / $limit_page);


$value.= " LIMIT $limit_page OFFSET $offset";
$views = $pdo->query($value);
$viewsExec = array_reverse($views->fetchAll());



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
                        <input type="search" name="q" class="form-control w-25 mx-3" placeholder="Votre recherche">
                        <input type="submit" class="btn btn-primary w-25" value="Recherche" name="recherche">
                    </div>
                </form>
                <?php foreach($viewsExec as $row): ?> 
                    <?php if(empty($row['Photo'])){
                        $row['Photo'] = 'profil.jpg';
                    } ?>
                    <div class="d-flex  p-2 m-2 rounded-pill mb-3 w-50 mx-auto" style="background-color: rgb(175, 198, 233);">
                        <img src="../Views/Photo/<?= $row['Photo']?>" class="rounded-pill" alt="" style="height: 80px;width: 85px;">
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

                <!-- Pagination -->

                <div class="d-flex mt-5 justify-content-end">
                    <?php if($page > 1): ?>
                            <a href="?p=<?= $page-1 ?>" class="btn btn-danger p-3 mx-2">< Precedent</a>
                    <?php endif ?>
                         
                    <?php if($number_page > 1 && $page < $number_page): ?>
                         <a href="?p=<?= $page+1 ?>" class="btn btn-primary p-3 mx-2">Suivant ></a>
                    <?php endif ?>
                </div>
        </div>
    </div>

 </main>
 </div>
</body>
</html>