<?php
 session_start();

 require_once 'db_con.php';

 if(isset($_GET['user'])){

    $uid = $_GET['user'];
    $select_sql = "SELECT * FROM users WHERE id=$uid";
    $select_query = $conn->query($select_sql);
    $user = $select_query->fetch_object();
   

 }else{
    header('Location:index.php');
 }

 if(isset($_POST['update'])){

    $path = 'uploads/';
    $extension = pathinfo($_FILES['profile']['name'], PATHINFO_EXTENSION);
    $file_name = $_POST['fname'].'_'. date('YmdHis').'.'.$extension;
    $profile = (file_exists($_FILES['profile']['tmp_name'])) ? $file_name: $user->profile;

    $updates =[
        'fname' => mysqli_real_escape_string($conn, $_POST['fname']) ,
        'lname' => mysqli_real_escape_string($conn,$_POST['lname']),
        'email' => mysqli_real_escape_string($conn,$_POST['email']),
        'password' => mysqli_real_escape_string($conn,$_POST['password']),
        'phone' => mysqli_real_escape_string($conn,$_POST['phone']),
        'gender' => mysqli_real_escape_string($conn,$_POST['gender']),
        'address' => mysqli_real_escape_string($conn,$_POST['address']),
        'city' =>mysqli_real_escape_string($conn, $_POST['city']),
        'profile' =>  mysqli_real_escape_string($conn,$profile),
        'hobbies' => mysqli_real_escape_string($conn,implode(',',$_POST['hobbies'])),
    ];
$sql ="UPDATE `users` SET ";
foreach($updates as $key=>$value){
    $sql .= "$key = '$value',";
}

$sql = rtrim($sql, ',');
$sql .=" WHERE id=".$uid;

  

    $result = $conn->query($sql);
    if($result){
        move_uploaded_file($_FILES['profile']['tmp_name'], $path.$file_name );
        echo '<div class="alert alert-success" role="alert">
  Data updated Successfully
</div>';
header("Location:index.php");
    }else{
        echo '<div class="alert alert-danger" role="alert">
 Something went wrong!
 header("Location:index.php");
</div>';
    }

 }



?>


<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update Form</title>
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
                <h1>Update Form</h1>
                <hr>
                <div class="card-body">
                    <form method="post" enctype="multipart/form-data">
                        <div class="row mb-3">
                            <div class="col">
                                <label for="email">First name</label>
                                <input class="form-control" type="text" name="fname" id="fname" value="<?php echo $user->fname?>" required>
                            </div>
                            <div class="col">
                                <label for="email">First name</label>
                                <input class="form-control" type="text" name="lname" id="lname"  value="<?php echo $user->lname?>" required>
                            </div>

                        </div>

                        <div class=" row mb-3">
                            <div class="col">
                                <label for="email">Email</label>
                                <input class="form-control" type="email" name="email" id="email" value="<?php echo $user->email?>" required>
                            </div>
                            <div class="col">
                                <label for="password">Password</label>
                                <input class="form-control" type="password" name="password" id="password" value="<?php echo $user->password?>" required>
                            </div>

                        </div>
                        <div class=" row mb-3">
                            <div class="col">
                                <label for="email">Contact Number</label>
                                <input class="form-control" type="tel" name="phone" id="phone" value="<?php echo $user->phone?>" required>
                            </div>
                            <div class="col">
                                <div>
                                    <label for="password">Gender</label>
                                </div>

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="male" <?php
                                    if($user->gender=="male"){
                                        echo "checked";
                                    }
                                    ?> value="male">
                                    <label class="form-check-label" for="male">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" <?php
                                    if($user->gender=="female"){
                                        echo "checked";
                                    }
                                    ?>  id="female" value="female">
                                    <label class="form-check-label" for="female">Female</label>
                                </div>
                            </div>

                        </div>
                        <div class=" row mb-3">
                            <div class="col">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control" id="address" name="address" rows="3"><?php echo $user->address?></textarea>
                            </div>
                            <div class="col">
                                <div>
                                    <label for="password">City</label>
                                </div>

                                <select class="form-select" name="city">
                                    <option selected>Select City</option>
                                    <option value="isl" <?php
                                    if($user->city=="isl"){
                                        echo "selected";
                                    }?> >Islamabad</option>
                                    <option value="lh" <?php
                                    if($user->city=="lh"){
                                        echo "selected";
                                    }?> >Lahore</option>
                                    <option value="pesh" <?php
                                    if($user->city=="pesh"){
                                        echo "selected";
                                    }?>>Peshawar</option>
                                    <option value="khr" <?php
                                    if($user->city=="khr"){
                                        echo "selected";
                                    }?>>karachi</option>
                                    <option value="qu" <?php
                                    if($user->city=="qu"){
                                        echo "selected";
                                    }?>>Quatta</option>
                                </select>
                            </div>
                        </div>
                        <div class=" row mb-3">
                            <div class="col">
                                <label for="address" class="form-label">Profile</label>
                                <img src="<?php echo 'uploads/'.$user->profile?>" alt="" srcset="" height="30px" width="30px">
                                <input class="form-control" type="file" name="profile" id="profile">
                            </div>
                            <div class="col">
                                <div>
                                    <label for="password">Hobbies</label>
                                </div>
                                <?php
                                $hobbies = explode(',', $user->hobbies);
                                ?>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" <?php if(in_array('running',  $hobbies)){
                                        echo "checked";
                                        }?> id="running" name="hobbies[]" value="running">
                                    <label class="form-check-label" for="running">Running</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="coding" <?php if(in_array('coding',  $hobbies)){
                                        echo "checked";
                                        }?>  name="hobbies[]" value="coding">
                                    <label class="form-check-label" for="coding">Coding</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="traveling" <?php if(in_array('traveling',  $hobbies)){
                                        echo "checked";
                                        }?> name="hobbies[]" value="traveling">
                                    <label class="form-check-label" for="traveling">Traveling</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" <?php if(in_array('reading',  $hobbies)){
                                        echo "checked";
                                        }?>  id="reading" name="hobbies[]" value="reading">
                                    <label class="form-check-label" for="reading">Reading</label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <input type="submit" class="btn btn-primary" name="update" value="Update">
                        </div>

                        <br>

                    </form>
                </div>
            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>

</html>