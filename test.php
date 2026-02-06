<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Tâches</title>
    <link rel="stylesheet" href="bootstrap.css">
</head>

<?php
$tache_a_modifier = null;
$tab_taches = [];

if(file_exists("test.json")){
    $content = file_get_contents("test.json");
    $tab_taches = json_decode($content, true);
}
if($tab_taches == null) $tab_taches = [];

if(isset($_POST['enreg'])){
    $tache =[
        'titre' => $_POST['titre'],
        'description' => $_POST['description'],
        'priorite' => $_POST['priorite'],
        'statut' => $_POST['statut'],
        'date_creation' => date('Y-m-d'),
        'date_limite' => $_POST['date_limite']
    ];

    if(isset($_GET['indiceM'])){
        $tab_taches[$_GET['indiceM']] = $tache;
    }else{
        $tab_taches[] = $tache;
    }

    file_put_contents("test.json", json_encode($tab_taches, JSON_PRETTY_PRINT));
    header('location:test.php');
}

if(isset($_GET['indice'])){
    array_splice($tab_taches, $_GET['indice'], 1);
    file_put_contents("test.json", json_encode($tab_taches, JSON_PRETTY_PRINT));
    header('location:test.php');
}

if(isset($_GET['indiceM'])){
    $tache_a_modifier = $tab_taches[$_GET['indiceM']];
}

$total = count($tab_taches);
$terminees = 0;
$retard = 0;

foreach($tab_taches as $t){
    if($t['statut'] == "Terminée") 
        $terminees++;
    if($t['statut'] != "Terminée" && $t['date_limite'] < date('Y-m-d')) 
        $retard++;
}
$pourcentage = $total > 0 ? round(($terminees/$total)*100) : 0;
?>

<body class="bg-light">

    <h1 class="text-center mt-4">Gestion des Tâches</h1>

    <div class="container mt-3">
        <div class="row text-center mb-4">
            <div class="col-md-3"><div class="alert alert-primary">Total : <?= $total ?></div></div>
            <div class="col-md-3"><div class="alert alert-success">Terminées : <?= $terminees ?></div></div>
            <div class="col-md-3"><div class="alert alert-info">Complétion : <?= $pourcentage ?>%</div></div>
            <div class="col-md-3"><div class="alert alert-danger">Retard : <?= $retard ?></div></div>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row justify-content-center mb-5">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <form method="post">
                        <div class="card-header bg-primary text-white">
                            <?= $tache_a_modifier ? "Modifier" : "Ajouter" ?> une tâche
                        </div>

                        <div class="card-body">

                            <div class="mb-3">
                                <label>Titre</label>
                                <input value="<?= $tache_a_modifier['titre'] ?? '' ?>" class="form-control" type="text" name="titre" required>
                            </div>

                            <div class="mb-3">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="3"><?= $tache_a_modifier['description'] ?? '' ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label>Priorité</label>
                                <select name="priorite" class="form-select">
                                    <option value="basse">Basse</option>
                                    <option value="moyenne">Moyenne</option>
                                    <option value="haute">Haute</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Date limite</label>
                                <input type="date" name="date_limite" class="form-control"
                                       value="<?= $tache_a_modifier['date_limite'] ?? '' ?>" required>
                            </div>

                            <div class="mb-3">
                                <label>Statut</label>
                                <select name="statut" class="form-select">
                                    <option>À faire</option>
                                    <option>En cours</option>
                                    <option>Terminée</option>
                                </select>
                            </div>

                            <button class="btn btn-success" name="enreg"
                                style="background-color: #004d00; border: none;">
                                <?= $tache_a_modifier ? "Enregistrer" : "Ajouter la tâche" ?>
                            </button>

                        </div>
                    </form>
                </div>
            </div>
        </div>

        <h2 class="mb-4">Liste des tâches</h2>

        <div class="row">
            <?php foreach($tab_taches as $key => $t){ 
                $retard_tache = ($t['statut'] != "Terminée" && $t['date_limite'] < date('Y-m-d'));
            ?>
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <h5 class="card-title"><?= $t["titre"] ?></h5>
                            <p class="card-text text-muted"><?= $t["description"] ?></p>

                            <span class="badge bg-secondary mb-2">
                                Priorité : <?= $t["priorite"] ?>
                            </span>

                            <br>

                            <span class="badge <?= $t['statut'] == 'Terminée' ? 'bg-success' : 'bg-warning text-dark' ?> mb-2">
                                <?= $t["statut"] ?>
                            </span>

                            <?php if($retard_tache): ?>
                                <span class="badge bg-danger">RETARD</span>
                            <?php endif; ?>

                            <p class="small mt-2">
                                Créée : <?= $t["date_creation"] ?><br>
                                Limite : <?= $t["date_limite"] ?>
                            </p>

                            <hr>

                            <div class="d-flex gap-2">
                                <a href="?indiceM=<?= $key ?>" class="btn btn-primary btn-sm">Modifier</a>
                                <a onclick="return confirm('Voulez-vous supprimer cette tâche ?')"
                                   href="?indice=<?= $key ?>" class="btn btn-danger btn-sm">Supprimer</a>
                            </div>

                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

    </div>
</body>
</html>