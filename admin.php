<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="js/bootstrap.bundle.min.js"></script>
</head>
    <?php 
include 'db.php';


    $requete = $pdo->query("SELECT * FROM users WHERE email != 'Ripperlo@gmail.com' ORDER BY id ASC");
    $users = $requete->fetchAll(PDO::FETCH_ASSOC);

    if(isset($_POST['ajouteruser'])){
        header("Location: ajoutuser.php");
        exit();
        }

    if(isset($_POST['supprimer'])){
    $id = $_POST['supprimer'];
    $requete = $pdo->prepare('DELETE FROM users WHERE id = :id');
    $requete->bindValue(':id', $id, PDO::PARAM_INT);
    $requete->execute();

    header("Location: admin.php?");
    exit();
    }
    if(isset($GET['supprimer'])){
        $id = $GET['supprimer'];

        $supprimer = $pdo->prepare("DELETE FROM users WHERE id = :id");
        $supprimer->execute([':id' => $id]);

        header("Location: admin.php");
        exit();
    }
    
?>
    
<body>
    <form action="" method="post">
        <div class="container">
                <div class="text-right mx-3 my-4">
                    <button class="btn btn-outline-primary" type="submit" name="ajouteruser" >Ajouter User</button>
                </div> 
                <hr>
                <div class="text-center my-3 fw-bold border col-sm-4 rounded shadow bg-info">
                    <p>Liste des Utilisateurs </p>
                </div>
                <table class="table table-striped my-5 border-1 shadow table-hover  ">
                    <thead class="table table-warning ">
                        <tr >
                            <th >#</th>
                            <th >Prenom</th>
                            <th >Nom</th>
                            <th >Email</th>
                            <th >Action</th>
                        </tr>
                    </thead>
                    <tbody class="table table-light table-group-divider table-bordered border-dark">
                        <?php if (!empty($users)): ?>
                            <?php foreach ($users as $user ) :?>
                                <tr>
                                    <td><?= htmlspecialchars($user['id']) ?></td>
                                    <td><?= htmlspecialchars($user['prenom']) ?></td>
                                    <td><?= htmlspecialchars($user['nom']) ?></td>
                                    <td><?= htmlspecialchars($user['email']) ?></td>
                                    <td><a href="index.php?modifier=<?= $tache['id'] ?>" class="btn btn-sm btn-primary">
                                    Modifier
                                    </a>
                                    <a href="actions.php?supprimer=<?= $tache['id'] ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Supprimer cette tâche ?');">
                                        Supprimer
                                    </a></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
            </table>
        </div>        
    </form>
    
</body>
</html>