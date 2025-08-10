<?php
session_start();
if(!isset($_SESSION['user'])){
    header('Location:login.php');
}

require_once 'db_con.php';
$sql = "SELECT * FROM users";
$query = $conn->query($sql);
while($data = $query->fetch_object()){
    $users[]=$data;
}
// echo "<pre>";
// print_r($users);
// echo "</pre>";

$cities = [
    'isl'=>'Islambad',
    'lh'=> 'Lahore',
    'pesh'=> 'Pehsawar',
    'khr'=> 'Karachi',
    'qu'=> 'Quatta',
]

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>index</title>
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
                    <?php
                    if($_SESSION['user']){
                        echo '<a href="logout.php" class="btn btn-primary">Logout</a>';
                    }else{
                        echo '<a href="login.php" class="btn btn-primary">Login</a>';
                        header('Location:login.php');
                    }
                    
                    ?>
                    
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-5 ml-5">
        <div class="row h-100 justify-content-center align-items-center p-3">
            <div class="card">
                <h1>All Users</h1>
                <hr>
                <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">First</th>
      <th scope="col">Last</th>
      <th scope="col">Email</th>
      <th scope="col">Contact</th>
      <th scope="col">Gender</th>
      <th scope="col">Address</th>
      <th scope="col">City</th>
      <th scope="col">Profile</th>
      <th scope="col">Hobbies</th>

      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $i = 1;
    foreach($users as $user){
//         echo "<pre>";
// print_r($users);
// echo "</pre>";
    ?>
    <tr>
      <th scope="row"><?php echo $i; ?></th>
      <td><?php echo $user->fname; ?></td>
      <td><?php echo $user->lname; ?></td>
      <td><?php echo $user->email; ?></td>
      <td><?php echo $user->phone; ?></td>
      <td><?php echo $user->gender; ?></td>
      <td><?php echo $user->address; ?></td>
      <td><?php echo isset($cities[$user->city])? $cities[$user->city]: ''; ?></td>
      <td><img src="<?php echo 'uploads/'.$user->profile; ?>" alt="" srcset="" width="50px"></td>
      <td><?php echo $user->hobbies; ?></td>
      <td> <a href="update.php?user=<?php echo $user->id; ?>"  class="btn btn-outline-success btn-sm">Edit</a>
      <a href="delete.php?user=<?php echo $user->id; ?>"  class="btn btn-outline-danger btn-sm">Delete</a>
     </td>
    </tr>
     <?php
    $i++;
        
    }
   
    
    ?>
    
  </tbody>
</table>
            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>

</html>