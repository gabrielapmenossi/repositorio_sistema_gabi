<?php
include 'config/database.php';


if(isset($_POST['btgo'])){

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios where email_usuario = '$email' and senha_usuario = '$senha'";
    $result = $mysqli->query($sql);

    if($result->num_rows > 0){
         header('Location: certo.php');
    } 
    else{
        header('Location: erro.php');
    }
    
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página de Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
    <main class="container mt-5 p-5">
        <div class="card" style="width: 400px; margin: auto; border: none; background-color: #ffa2ec;">
            <div class="card-body" >
                <div class="d-flex flex-direction-column justify-content-center">
                    <h5 class="card-title">Login</h5>
                </div>
                <br>
                <form method="POST" action="#">
                    
                    <p class="card-text">Por favor, entre com o seu email e senha.</p>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Senha</label>
                        <input type="password" class="form-control" id="senha" name="senha">
                    </div>
                    <button type="submit" class="btn" style="background-color: #ff00cc; color: white;" id="btgo" name="btgo">Entrar</button>
                    </form>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>