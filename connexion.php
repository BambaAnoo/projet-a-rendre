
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
require 'db.php';
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $email = $_POST['email'];
        $password = $_POST['password'];
        if($email != "" && $password != ""){
            $pass = md5($password);
                $req = $pdo->query("SELECT * FROM users WHERE email = '$email'  && password = '$pass'");
                $rep = $req->fetch();
                if($email == 'Ripperlo@gmail.com'){
                    header("Location: admin.php");
                    exit();
                }
                else if($rep['id'] != false){
                        header("Location: user.php");
                        exit();
                }else{
                        echo "Email ou password incorrect !";
                } 
        }
    }
?>
<body class="bg-light">
    <form action="connexion.php" method="POST" >
        <div class="container col-lg-4">
            <div class="card my-5">
                <div class="card-body  shadow bg-light border border-success rounded ">
                    <div class="bg-success rounded px-1 py-1 ">
                        <p class="text-center small fw-bold"> CONNEXION</p>
                    </div>
                    <hr>
                    <div class="mb-3 mx-2">
                        <label for="emailInput" class="form-label  fw-bold"> Email : </label>
                        <input type="email" name="email" class="form-control" placeholder="nom@exemple.com">
                    </div>
                    <div class="mb-3 mx-2">
                        <label for="passwordInput" class="form-label  fw-bold"> Password :</label>
                        <input type="password" name="password" class="form-control" placeholder="Password">
                    </div>
                    <div class="text-center fw-bold">
                        <button class="btn btn-outline-success fw-bold " type="submit">Se Connecter </button>
                        <p>Nouveau Utilisateur </p>
                        <a href="connexion.php" class="link-primary">S'Inscrire</a>  
                    </div>
                </div>
            </div>
        </div>
    </form>
</body>
</html>