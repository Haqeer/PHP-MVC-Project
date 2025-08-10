
   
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
    