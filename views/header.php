<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registartion Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>
 <div style="background-color: black;" class="p-3">
        <div class="container">
            <div class="row align-items-center">
                <div class="text-light col-auto">
                    <h2>Code With Abrar</h2>
                </div>
                <div class="col-auto ms-auto">
                    <?php
                    if(isset($_SESSION['user_data'])){
                         echo '<a href="logout" class="btn btn-primary">Logout</a>';
                    }else{
                        if($_SERVER['PATH_INFO'] == '/login'){
                         echo '<a href="register" class="btn btn-primary">Register</a>';
                    }else{
                         echo '<a href="login" class="btn btn-primary">Login</a>';
                    }

                    }
                   
                        

                    
                   
                    
                         
                    ?>
                    
                </div>
            </div>
        </div>
    </div>

<body></body>