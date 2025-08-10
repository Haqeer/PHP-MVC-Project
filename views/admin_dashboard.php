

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
      <td> <a href="update?user=<?php echo $user->id; ?>"  class="btn btn-outline-success btn-sm">Edit</a>
      <a href="adminHome?user=<?php echo $user->id; ?>"  class="btn btn-outline-danger btn-sm">Delete</a>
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
  