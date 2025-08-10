
<?php
session_start();

require_once 'db_con.php';

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $sql ="SELECT * FROM users WHERE email ='$email' AND password='$password'";
    $query = $conn->query($sql);
   
    if($query->num_rows > 0){
        $_SESSION['user'] = $query->fetch_object();
            header("Refresh:2, url=index.php");
    }

}


?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>File uploads</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>

<body>
    <div style="background-color: black;" class="p-3">
    <div class="container">
        <div class="row align-items-center">
            <div class="text-light col-auto"><h2>Code With Abrar</h2></div>
            <div class="col-auto ms-auto">
                <a href="registration.php" class="btn btn-primary">Register</a>
            </div>
        </div>
    </div>
</div>
    <div class="container mt-5 ml-5">
        <div class="row h-100 justify-content-center align-items-center">

            <div class="card" style="max-width: 25rem;">
                
                <h1>Login Form</h1>
                <hr>
                <div class="card-body">
                    <?php
                if(isset($_SESSION['user'])){
                    echo '<div class="alert alert-success" role="alert">
                            Welcome '.$_SESSION['user']->fname.'
                                </div>';
                }elseif(isset($query) && $query->num_rows < 1){
                    echo '<div class="alert alert-success" role="alert">
                    Your email or password is invalid
                        </div>';
                }
                
                
                ?>
                    <form method="post">
                        <div class="mb-3">
                            <label for="email">Email</label>
                            <input class="form-control" type="email" name="email" id="email">
                        </div>
                        <div class="mb-3">
                            <label for="password">Password</label>
                            <input class="form-control" type="text" name="password" id="password">
                        </div>
                        <div class="mb-3">
                            <input type="submit" class="btn btn-primary" name="login" value="Submit">
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>

</html>