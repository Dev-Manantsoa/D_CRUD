<?php
require 'connection.php';


$count= $pdo->query(' SELECT COUNT(*) as count FROM client')->fetch();

function Title(string $lien , string $titre){
    $class = 'nav-link';

    //Nom de la page récent
    if(basename($_SERVER['SCRIPT_NAME']) === $lien){
        $class .= ' text-success';
    }else{
        $class .=' text-white';
    }

    //Icon
    if($titre === 'Dashbord'){
        $icon = ' fa-tachometer-alt';
    }else if($titre === 'Liste'){
        $icon = ' fa-list';
    }else if($titre === 'Membre'){
        $icon =' fa-user';
    }else{
        $icon = ' fa-calendar';
    }

    return <<<html
    <li class="nav-item">
        <a class="$class" href="../Public/$lien">
            <i class="fa $icon mx-2"></i> $titre
        </a>
    </li>
html;

}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
     <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-4 col-lg-2 d-md-block bg-dark sidebar text-white " style="height: 100vh;">
                <div class="position-sticky">
                    <h3 class="p-3">Fylma</h3>
                    <ul class="nav flex-column mt-4">
                        <?= Title('index.php', 'Dashbord') ?>
                        <?= Title('Ajout.php', 'Membre') ?>
                        <?= Title('Affichage.php', 'Liste') ?>
                        <?= Title('SearchDate.php', 'Recherche') ?>
                    </ul>
                    <div class="sidebar-card  text-center border border-success p-3 mt-5" >
                        <img class="sidebar-card-illustration mb-2 " style="height: 110px;" src="../Views/Photo/slider-dec.png" alt="...">
                        <p class="text-center"><strong>Fylma</strong> est une application qui vise la professionalisme dans votre secteur et prêt à vous aidez tous les jours </p>
                        <a class="btn btn-success" href="">Plus D'info</a>
                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-8 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h3 class="fw-bold">"Viser le professionalisme"</h3>
                        <div class="ms-auto">
                            <span class="  mx-2 text-gray-800 small">Dev Manantsoa</span>
                            <i class="fa fa-user fa-2x"></i>
                        </div>
                </div>

           

</body>
</html>