<?php
 session_start();

 require_once 'db_con.php';

 if(isset($_POST['register'])){

    $path = 'uploads/';
    $extension = pathinfo($_FILES['profile']['name'], PATHINFO_EXTENSION);
    $file_name = $_POST['fname'].'_'. date('YmdHis').'.'.$extension;
    $profile = (file_exists($_FILES['profile']['tmp_name'])) ? $file_name: '';

   

    $insert =[
        'fname' => $_POST['fname'],
        'lname' => $_POST['lname'],
        'email' => $_POST['email'],
        'password' => $_POST['password'],
        'phone' => $_POST['phone'],
        'gender' => $_POST['gender'],
        'address' => $_POST['address'],
        'city' => $_POST['city'],
        'profile' =>  $profile,
        'hobbies' => implode(',',$_POST['hobbies']),
    ];
  $cols = implode(',', array_keys($insert));
  $vals = implode("','", array_values($insert));

    $sql = "INSERT INTO users ($cols) VALUES ('$vals')";

    $result = $conn->query($sql);
    if($result){
        move_uploaded_file($_FILES['profile']['tmp_name'], $path.$file_name );
        echo '<div class="alert alert-success" role="alert">
  Data save Successfully
</div>';
    }else{
        echo '<div class="alert alert-danger" role="alert">
 Something went wrong!
</div>';
    }

 }



?>


<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registartion Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>

<body>
    <div style="background-color: black;" class="p-3">
        <div class="container">
            <div class="row align-items-center">
                <div class="text-light col-auto">
                    <h2>Code With Abrar</h2>
                </div>
                <div class="col-auto ms-auto">
                    <a href="login.php" class="btn btn-primary">Login</a>
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-5 ml-5">
        <div class="row h-100 justify-content-center align-items-center p-3">
            <div class="card" style="max-width: 70%;">
                <h1>Registration Form</h1>
                <hr>
                <div class="card-body">
                    <form method="post" enctype="multipart/form-data">
                        <div class="row mb-3">
                            <div class="col">
                                <label for="email">First name</label>
                                <input class="form-control" type="text" name="fname" id="fname" required>
                            </div>
                            <div class="col">
                                <label for="email">First name</label>
                                <input class="form-control" type="text" name="lname" id="lname" required>
                            </div>

                        </div>

                        <div class=" row mb-3">
                            <div class="col">
                                <label for="email">Email</label>
                                <input class="form-control" type="email" name="email" id="email" required>
                            </div>
                            <div class="col">
                                <label for="password">Password</label>
                                <input class="form-control" type="password" name="password" id="password" required>
                            </div>

                        </div>
                        <div class=" row mb-3">
                            <div class="col">
                                <label for="email">Contact Number</label>
                                <input class="form-control" type="tel" name="phone" id="phone" required>
                            </div>
                            <div class="col">
                                <div>
                                    <label for="password">Gender</label>
                                </div>

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="male" value="male">
                                    <label class="form-check-label" for="male">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="female" value="female">
                                    <label class="form-check-label" for="female">Female</label>
                                </div>
                            </div>

                        </div>
                        <div class=" row mb-3">
                            <div class="col">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control" id="address" name="address" rows="3"></textarea>
                            </div>
                            <div class="col">
                                <div>
                                    <label for="password">City</label>
                                </div>

                                <select class="form-select" name="city">
                                    <option selected>Select City</option>
                                    <option value="isl">Islamabad</option>
                                    <option value="lh">Lahore</option>
                                    <option value="pesh">Peshawar</option>
                                    <option value="khr">karachi</option>
                                    <option value="qu">Quatta</option>
                                </select>
                            </div>
                        </div>
                        <div class=" row mb-3">
                            <div class="col">
                                <label for="address" class="form-label">Profie</label>
                                <input class="form-control" type="file" name="profile" id="profile">
                            </div>
                            <div class="col">
                                <div>
                                    <label for="password">Hobbies</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="running" name="hobbies[]" value="running">
                                    <label class="form-check-label" for="running">Running</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="coding" name="hobbies[]" value="coding">
                                    <label class="form-check-label" for="coding">Coding</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="traveling" name="hobbies[]" value="traveling">
                                    <label class="form-check-label" for="traveling">Traveling</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="reading" name="hobbies[]" value="reading">
                                    <label class="form-check-label" for="reading">Reading</label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <input type="submit" class="btn btn-primary" name="register" value="Submit">
                        </div>

                        <br>

                    </form>
                </div>
            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>
<div class="container">
  <footer class="d-flex flex-wrap justify-content-between align-items-center py-3 my-4 border-top">
    <div class="col-md-4 d-flex align-items-center">
      <a href="/" class="mb-3 me-2 mb-md-0 text-muted text-decoration-none lh-1">
        <svg class="bi" width="30" height="24"><use xlink:href="#bootstrap"></use></svg>
      </a>
      <span class="text-muted">© 2021 Company, Inc</span>
    </div>

    <ul class="nav col-md-4 justify-content-end list-unstyled d-flex">
      <li class="ms-3"><a class="text-muted" href="#"><svg class="bi" width="24" height="24"><use xlink:href="#twitter"></use></svg></a></li>
      <li class="ms-3"><a class="text-muted" href="#"><svg class="bi" width="24" height="24"><use xlink:href="#instagram"></use></svg></a></li>
      <li class="ms-3"><a class="text-muted" href="#"><svg class="bi" width="24" height="24"><use xlink:href="#facebook"></use></svg></a></li>
    </ul>
  </footer>
</div>
</html>