<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <title>Acceuil</title>
</head>
<body>
    <?php require '../Models/dasbord.php'; ?>  
    <div class="row">
                    <!-- Cards -->
                    <div class="col-md-4">
                        <div class="card text-white bg-primary mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Effectifs Membre</h5>
                                <p class="card-text"><?= $count['count'] ?> Personne</p>
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card text-white bg-success mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Solde</h5>
                                <p class="card-text">25,000 Ariary</p>
                                <i class="fas fa-dollar-sign fa-2x"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card text-white bg-danger mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Absent</h5>
                                <p class="card-text">1 Personne</p>
                                <i class="fas fa-tasks fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card shadow mt-5">
                    <div class="card-header py-3">
                        <h6 class="m-0 fw-bold text-primary">Statistique</h6>
                    </div>
                    <div class="card-body">
                    <h4 class="small fw-bold">Stockage de Base donnée</h4>
                        <div class="progress mb-4">
                            <div class="progress-bar bg-danger"  style="width: 10%" ></div>
                        </div>
                    <h4 class="small fw-bold">Visibilité</h4>
                        <div class="progress mb-4">
                            <div class="progress-bar bg-warning"  style="width: 60%"></div>
                        </div>
                    <h4 class="small fw-bold">Flexibilité</h4>
                        <div class="progress mb-4">
                            <div class="progress-bar"  style="width: 60%"></div>
                        </div>
                    <h4 class="small fw-bold">Appreciation </h4>
                        <div class="progress mb-4">
                            <div class="progress-bar bg-info" role="progressbar" style="width: 80%" ></div>
                        </div>
                    <h4 class="small fw-bold">Note </h4>
                        <div class="progress">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                </div>
                </div>
            </main>
        </div>
</body>
</html>