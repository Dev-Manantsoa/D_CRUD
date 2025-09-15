<?php
require '../Models/connection.php';
require '../Models/Photo.php';
require '../Models/MiseCase.php';

$success = null;
$profil = '<i class="fa fa-user"></i>';

//Validation



    if(!empty($_POST['valider'])){
        $MiseCase = new MiseCase($_POST['nom'],$_POST['prenom'], $_POST['inscription']);
        if($MiseCase->isVerify()){
            $query = $pdo->prepare('INSERT INTO client VALUES (null ,:Nom ,:Prenom ,:Age , :Inscription ,:Photo)');
            $query->execute([
                'Nom'=> $_POST['nom'],
                'Prenom'=> $_POST['prenom'],
                'Age'=> $_POST['age'],
                'Inscription'=> $_POST['inscription'],
                'Photo'=> $_FILES['photo']['name']
            ]);
            $success = 'Action Valider';
            $_POST['valider'] = [];
        
        //  egistrement de photo
            $photo = new Photo(dirname(__DIR__) . DIRECTORY_SEPARATOR .'Views'. DIRECTORY_SEPARATOR. 'Photo');
            $photo->savePhoto($_FILES['photo']);
            header('Location: Affichage.php');

    }else{
        $erreur = $MiseCase->VerifyCase();
    }
}


?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <title>Enregistrement</title>
</head>
<body>
    
    <?php require '../Models/dasbord.php' ?>
    <?php if($success): ?>
        <script>alert("<?= $success ?>")</script>
    <?php endif; ?>
    <div class="container-fluid " style="overflow: scroll; height: 90vh;">
        <div class="row">
        <div class=" fw-bold my-5 border text-center">
                <h4 class="text-center fw-bold text-primary my-4 border border-primary py-3">Veuillez Remplir !!!</h4>
                <form action="" method="post" class="form-group w-50 mx-auto" enctype="multipart/form-data">
                   
                     <!-- //ModeAfficheModi -->
                        <!-- //Mode Standard -->

                        Photo   <div class="preview" id="preview" Class="border"></div>
                            <input type="file" id="photoInput" accept="img/*" class="w-50 mx-auto  my-2 form-control " name="photo">
                        
                        Nom <input type="text" value="<?= $_POST['nom'] ?? '' ?> " class="form-control mb-3 <?= isset($erreur['nom']) ? 'is-invalid' : '' ; ?>" name="nom" required>
                        <?php if(isset($erreur['nom'])): ?>
                            <div class="invalid-feedback text-center mb-3"><?= $erreur['nom'] ?></div>
                        <?php endif ?>
                        
                        Prenom <input type="text" value="<?= $_POST['prenom'] ?? '' ?> " class="form-control mb-3 <?= isset($erreur['prenom']) ? 'is-invalid' : '' ; ?>" name="prenom" required>
                        <?php if(isset($erreur['prenom'])): ?>
                            <div class="invalid-feedback text-center mb-3"><?= $erreur['prenom'] ?></div>
                        <?php endif ?>
                        
                        Age <input type="number" value="<?= $_POST['age'] ?? '' ?>" class="form-control mb-3 " name="age" required>
                        
                        Date Embauche <input type="date" value="<?= $_POST['inscription'] ?? '' ?> " class="form-control mb-3 <?= isset($erreur['date']) ? 'is-invalid' : '' ; ?>" name="inscription" required>
                        <?php if(isset($erreur['date'])): ?>
                            <div class="invalid-feedback text-center mb-3"><?= $erreur['date'] ?></div>
                        <?php endif ?>
                    
                    <input type="submit"  class="btn btn-primary  w-100" value="Valider" name="valider">
                    <input type="submit" class="btn btn-danger mt-2  w-100" value="Fermer">
                </form>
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
                    previewDiv.innerHTML = `<img src="${e.target.result}" class="rounded-pill my-3"  style="height: 100px;width: 120px;" alt="Photo Preview">`;
                };
                reader.readAsDataURL(file);
            }
        });
        </script>
</body>
</html>