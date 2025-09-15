<?php 
require '../Models/connection.php';
require '../Models/Photo.php';
require '../Models/MiseCase.php';

if(isset($_GET['id'])) {
    $prepare = $pdo->prepare('SELECT *FROM Client WHERE id = :id');
    $value = $prepare->execute([
        'id'=> $_GET['id']
    ]);
    $row = $prepare->fetch();
    $defaultphoto =  $row['Photo'];
}


if(empty($row['Photo'])){
    $defaultphoto = 'profil.jpg';
}

if (isset($_POST['Modifier'])) {
        $MiseCase = new MiseCase($_POST['nom'],$_POST['prenom'], $_POST['inscription']);
            $photo = new Photo(dirname(__DIR__) . DIRECTORY_SEPARATOR .'Views'. DIRECTORY_SEPARATOR. 'Photo');
            if(!empty($_FILES['photo']['name'])){
                $photo->deletePhoto($row['Photo']);
                $defaultphoto = $_FILES['photo']['name'];
            }
            $query=$pdo->prepare('UPDATE client SET  Nom = :Nom ,Prenom = :Prenom ,Age = :Age ,Inscription = :Inscription ,Photo = :Photo WHERE id = :id');
            $query->execute([
                'Nom'=> $_POST['nom'],
                'Prenom'=> $_POST['prenom'],
                'Age'=> $_POST['age'],
                'Inscription'=> $_POST['inscription'] ,
                'Photo'=> $defaultphoto,
                'id'=> $_GET['id']
            ]);
            $success = 'Action Valider';
            $photo->savePhoto($_FILES['photo']); 
            header('Location: Affichage.php');
    }



?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <title>Modify</title>
</head>
<body>
   <?php require '../Models/dasbord.php' ?>
    <!-- <?php if($success): ?>
        <script>alert("<?= $success ?>")</script>
    <?php endif; ?>  -->
    <div class="container-fluid text-center "  style="overflow: scroll; height: 90vh;" >
        <div class="row">
            <div class=" fw-bold my-5 border">
                <h4 class="text-center text-primary my-4 border border-primary py-4">Veuillez Modifier !!!</h4>
                <form action="" method="post" class="form-group w-50 mx-auto" enctype="multipart/form-data">
                    
                <!-- // Photo -->
                    <div><img src="../Views/Photo/<?= $defaultphoto ?>" class="img rounded-pill" style="height: 150px;"></div>
                    <div class="preview" id="preview" Class="border"></div>
                    <input type="file" accept="img/*" id="photoInput" class="w-50 mx-auto  my-2 form-control mb-2"  name="photo">
                    
                    Nom <input type="text" class="form-control mb-3 " name="nom" value="<?= $row['Nom'] ?>">
                    Prenom <input type="text" class="form-control mb-3 " name="prenom" value="<?= $row['Prenom'] ?>">
                    Age <input type="number" class="form-control mb-3 " name="age" value="<?= $row['Age'] ?>">
                    Date Embauche <input type="date" class="form-control mb-3 " name="inscription" value="<?= $row['Inscription'] ?>">
                    
                    
                    <input type="submit" class="btn btn-primary  w-100" value="Modifier" name="Modifier">
                    <input type="submit" class="btn btn-danger mt-2  w-100" value="Fermer">
                </form>
            </div>
        </div>
    </div>
   </main>
   </div>
   <script>
        document.getElementById('photoInput').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewDiv = document.getElementById('preview');
                    previewDiv.innerHTML = `Photo ancien(ne) <br> <img src="${e.target.result}" class="rounded-pill my-3"  style="height: 150px;" > <br> Photo Récent`;
                };
                reader.readAsDataURL(file);
            }
        });
        </script>
</body>