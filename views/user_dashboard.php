
    <div class="container mt-5 ml-5">
        <div class="row h-100 justify-content-center align-items-center p-3">
            <div class="card" style="max-width: 70%;">
                <h1>Registration Form user</h1>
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
                                <input class="form-control" type="text" name="lname" id="lname" value="<?php echo $user->lname?>" required>
                            </div>
                        </div>

                        <div class=" row mb-3">
                            <div class="col">
                                <label for="email">Email</label>
                                <input class="form-control" type="email" name="email" id="email" value="<?php echo $user->email; ?>" required>
                            </div>
                           

                        </div>
                        <div class=" row mb-3">
                            <div class="col">
                                <label for="email">Contact Number</label>
                                <input class="form-control" type="tel" name="phone" id="phone" value="<?php echo $user->phone; ?>" required>
                            </div>
                            <div class="col">
                                <div>
                                    <label for="password">Gender</label>
                                </div>

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender"
                                     <?php if($user->gender == 'male'){
                                        echo "checked";
                                     }?> id="male" value="male">
                                    <label class="form-check-label" for="male">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" <?php if($user->gender == 'female'){
                                        echo "checked";
                                     }?> name="gender" id="female" value="female">
                                    <label class="form-check-label" for="female">Female</label>
                                </div>
                            </div>

                        </div>
                        <div class=" row mb-3">
                            <div class="col">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control" id="address" name="address" rows="3"><?php echo $user->address; ?></textarea>
                            </div>
                            <div class="col">
                                <div>
                                    <label for="password">City</label>
                                </div>

                                <select class="form-select" name="city">
                                    <option >Select City</option>
                                    <option  <?php if($user->city == 'isl'){
                                        echo "selected";
                                     }?>value="isl">Islamabad</option>
                                    <option <?php if($user->city == 'lh'){
                                        echo "selected";
                                     }?> value="lh">Lahore</option>
                                    <option <?php if($user->city == 'pesh'){
                                        echo "selected";
                                     }?> value="pesh">Peshawar</option>
                                    <option <?php if($user->city == 'khr'){
                                        echo "selected";
                                     }?> value="khr">karachi</option>
                                    <option <?php if($user->city == 'qu'){
                                        echo "selected";
                                     }?> value="qu">Quatta</option>
                                </select>
                            </div>
                        </div>
                        <div class=" row mb-3">
                            <div class="col">
                                <label for="address" class="form-label">Profile</label>
                                <img src="<?php echo  'uploads/'.$user->profile;?>" alt="" width="30%" height="30%" srcset="">
                                <input class="form-control" type="file" name="profile" id="profile">
                            </div>
                            <div class="col">
                                <?php
                                $hobbies = explode(',',$user->hobbies);
                                
                                ?>
                                <div>
                                    <label for="password">Hobbies</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="running" <?php
                                    if(in_array('running', $hobbies)){
                                        echo "checked";
                                    }
                                    ?> name="hobbies[]" value="running">
                                    <label class="form-check-label" for="running">Running</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" <?php
                                    if(in_array('coding', $hobbies)){
                                        echo "checked";
                                    }
                                    ?> id="coding" name="hobbies[]" value="coding">
                                    <label class="form-check-label" for="coding">Coding</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="traveling" name="hobbies[]" <?php
                                    if(in_array('traveling', $hobbies)){
                                        echo "checked";
                                    }
                                    ?> value="traveling">
                                    <label class="form-check-label" for="traveling">Traveling</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="reading" name="hobbies[]" <?php
                                    if(in_array('reading', $hobbies)){
                                        echo "checked";
                                    }
                                    ?> value="reading">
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
    