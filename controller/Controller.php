<?php

date_default_timezone_set('Asia/Karachi');
require_once 'model/Model.php';
session_start();

class Controller extends Model
{

    function __construct()
    {
        parent::__construct();

        if (isset($_SERVER['PATH_INFO'])) {
            switch ($_SERVER['PATH_INFO']) {
                case '/index':
                    include('views/view.php');
                    break;
                case '/register':

                    if (isset($_POST['register'])) {

                        $path = 'uploads/';
                        $extension = pathinfo($_FILES['profile']['name'], PATHINFO_EXTENSION);
                        $file_name = $_POST['fname'] . '_' . date('YmdHis') . '.' . $extension;
                        $profile = (file_exists($_FILES['profile']['tmp_name'])) ? $file_name : '';



                        $insert = [
                            'fname' => $_POST['fname'],
                            'lname' => $_POST['lname'],
                            'email' => $_POST['email'],
                            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
                            'phone' => $_POST['phone'],
                            'gender' => $_POST['gender'],
                            'address' => $_POST['address'],
                            'city' => $_POST['city'],
                            'profile' =>  $profile,
                            'hobbies' => implode(',', $_POST['hobbies']),
                        ];

                        $insertExc = $this->insertData('users', $insert);
                        if ($insertExc) {
                            move_uploaded_file($_FILES['profile']['tmp_name'], $path . $file_name);
?>
                            <script>
                                alert("<?php echo $insertExc['Message']; ?>")
                                window.location.href = 'login';
                            </script>
                        <?php

                        } else {
                        ?>
                            <script>
                                alert("<?php echo $insertExc['Message']; ?>")
                                window.location.href = 'register';
                            </script>
                        <?php
                        }
                    }
                    include('views/header.php');
                    include('views/register.php');
                    include('views/footer.php');
                    break;
                case '/login':

                    if (isset($_SESSION['user_data'])) {
                        if ($_SESSION['user_data']->role_id == 0) {
                        ?>
                            <script>
                                window.location.href = 'userHome';
                            </script>
                        <?php
                        } elseif ($_SESSION['user_data']->role_id == 1) {
                        ?>
                            <script>
                                window.location.href = 'adminHome';
                            </script>
                            <?php
                        }
                    }


                    if (isset($_POST['login'])) {
                        $emial = mysqli_real_escape_string($this->connection, $_POST['email']);
                        $password = mysqli_real_escape_string($this->connection, $_POST['password']);
                        $loginEx = $this->loginData($emial, $password);

                        if ($loginEx['Code']) {
                            $_SESSION['user_data'] = $loginEx['Data'];
                            //      echo "<pre>";
                            // print_r($_SESSION['user_data']);
                            // exit;
                            if ($_SESSION['user_data']->role_id == 0) {
                            ?>
                                <script>
                                    alert("<?php echo $loginEx['Message']; ?>")
                                    window.location.href = 'userHome';
                                </script>
                            <?php
                            } elseif ($_SESSION['user_data']->role_id == 1) {
                            ?>
                                <script>
                                    alert("<?php echo $loginEx['Message']; ?>")
                                    window.location.href = 'adminHome';
                                </script>
                            <?php
                            }
                        } else {
                            ?>
                            <script>
                                alert("<?php echo $loginEx['Message']; ?>")
                                window.location.href = 'login';
                            </script>
                        <?php
                        }
                    }

                    include('views/header.php');
                    include('views/login.php');
                    include('views/footer.php');
                    break;
                case '/userHome':
                    if (!isset($_SESSION['user_data']) || $_SESSION['user_data']->role_id != 0) {
                        ?>
                        <script>
                            window.location.href = 'login';
                        </script>
                    <?php
                    }
                    $conditions = ['id' => $_SESSION['user_data']->id];
                    $userData  = $this->selectData('users', $conditions);
                    $user = $userData['Data'][0];




                    include('views/header.php');
                    include('views/user_dashboard.php');
                    include('views/footer.php');
                    break;
                case '/adminHome':
                    if (!isset($_SESSION['user_data']) || $_SESSION['user_data']->role_id != 1) {
                    ?>
                        <script>
                            window.location.href = 'login';
                        </script>
                        <?php
                    }
                    $userData  = $this->selectData('users');
                    $users = $userData['Data'];
                    $cities = [
                        'isl' => 'Islambad',
                        'lh' => 'Lahore',
                        'pesh' => 'Pehsawar',
                        'khr' => 'Karachi',
                        'qu' => 'Quatta',
                    ];

                    // delete recorde from the users table 

                    if (isset($_GET['user'])) {
                        $conditions = ['id' => $_GET['user']];
                        $deleteData = $this->deleteData('users', $conditions);
                        if ($deleteData) {
                        ?>
                            <script>
                                alert("Data Deleted Successfully")
                                window.location.href = 'adminHome';
                            </script>
                        <?php
                        } else {
                        ?>
                            <script>
                                alert("Something went wrong")
                                window.location.href = 'adminHome';
                            </script>
                        <?php
                        }
                    }



                    include('views/header.php');
                    include('views/admin_dashboard.php');
                    include('views/footer.php');
                    break;

                case '/update':
                    $conditions = ['id' => $_GET['user']];
                    $userData  = $this->selectData('users', $conditions);
                    $user = $userData['Data'][0];
                    if (isset($_POST['update'])) {

                        $path = 'uploads/';
                        $extension = pathinfo($_FILES['profile']['name'], PATHINFO_EXTENSION);
                        $file_name = $_POST['fname'] . '_' . date('YmdHis') . '.' . $extension;
                        $profile = (file_exists($_FILES['profile']['tmp_name'])) ? $file_name : $user->profile;

                        $updates = [
                            'fname' => mysqli_real_escape_string($this->connection, $_POST['fname']),
                            'lname' => mysqli_real_escape_string($this->connection, $_POST['lname']),
                            'email' => mysqli_real_escape_string($this->connection, $_POST['email']),
                            'password' => mysqli_real_escape_string($this->connection, $_POST['password']),
                            'phone' => mysqli_real_escape_string($this->connection, $_POST['phone']),
                            'gender' => mysqli_real_escape_string($this->connection, $_POST['gender']),
                            'address' => mysqli_real_escape_string($this->connection, $_POST['address']),
                            'city' => mysqli_real_escape_string($this->connection, $_POST['city']),
                            'profile' =>  mysqli_real_escape_string($this->connection, $profile),
                            'hobbies' => mysqli_real_escape_string($this->connection, implode(',', $_POST['hobbies'])),
                        ];
                        $result = $this->updateData('users', $updates, $conditions);

                        if ($result) {
                            move_uploaded_file($_FILES['profile']['tmp_name'], $path . $file_name);
                        ?>
                            <script>
                                alert("Data updated Successfully")
                                window.location.href = 'adminHome';
                            </script>
                        <?php
                        } else {
                        ?>
                            <script>
                                alert("Went something worng");
                                window.location.href = 'adminHome';
                            </script>
                    <?php
                        }
                    }

                    include('views/header.php');
                    include('views/update.php');
                    include('views/footer.php');
                    break;
                case '/logout':
                    unset($_SERVER['user_data']);
                    session_destroy();
                    ?>
                    <script>
                        window.location.href = 'login';
                    </script>
<?php
                    break;
                default:
                    echo "This is Default";
                    break;
            }
        }
    }
}

$obj = new Controller();
