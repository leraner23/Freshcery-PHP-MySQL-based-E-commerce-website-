<?php require "../includes/header.php"; ?>
<?php require "../config/config.php"; ?>

<?php 
$errors = [
    'fullname' => '',
    'username' => '',
    'email' => '',
    'password' => '',
    'confirm_password' => ''
];

if(isset($_SESSION['username'])) {
    echo "<script> window.location.href='".APPURL."'; </script>";
}

if(isset($_POST['submit'])) {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate Full Name
    if(strlen($fullname) < 3 || !preg_match("/^[a-zA-Z ]+$/", $fullname)) {
        $errors['fullname'] = "Full Name must be at least 3 letters and contain only letters.";
    }

    // Validate Username
    if(strlen($username) < 3 || !preg_match("/^[a-zA-Z]+$/", $username)) {
        $errors['username'] = "Username must be at least 3 letters and contain only letters.";
    }

    // Validate Email
    if(!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match("/@gmail\.com$/", $email)) {
        $errors['email'] = "Email must be a valid Gmail address.";
    }

    // Validate Password
    if(strlen($password) < 5 || strlen($password) > 9) {
        $errors['password'] = "Password must be between 5 and 9 characters.";
    }

    // Confirm Password
    if($password !== $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match.";
    }

    // Check if there are no errors
    $hasError = false;
    foreach($errors as $error) {
        if($error !== '') { $hasError = true; break; }
    }

    if(!$hasError) {
        $image = "user.png";
        $insert = $conn->prepare("INSERT INTO users(fullname, email, username, mypassword, image)
        VALUES(:fullname, :email, :username, :mypassword, :image)");

        $insert->execute([
            ":fullname" => $fullname,
            ":email" => $email,
            ":mypassword" => password_hash($password, PASSWORD_DEFAULT),
            ":username" => $username,
            ":image" => $image
        ]);

        echo "<script> window.location.href='login.php'; </script>";
    }
}
?>

    <div id="page-content" class="page-content">
        <div class="banner">
            <div class="jumbotron jumbotron-bg text-center rounded-0" style="background-image: url('<?php echo APPURL; ?>/assets/img/bg-header.jpg');">
                <div class="container">
                    <h1 class="pt-5">
                        Register Page
                    </h1>
                    <p class="lead">
                        Save time and leave the groceries to us.
                    </p>

                    <div class="card card-login mb-5">
                        <div class="card-body">
                            <form class="form-horizontal" method="POST" action="register.php">
                                <div class="form-group row mt-3">
                                    <div class="col-md-12">
                                        <input class="form-control" name="fullname" type="text" required="" placeholder="Full Name">
                                        <small class="text-danger"><?php echo $errors['fullname']; ?></small>
                                    </div>
                                </div>
                                <div class="form-group row mt-3">
                                    <div class="col-md-12">
                                        <input class="form-control" name="email" type="email" required="" placeholder="Email">
                                        <small class="text-danger"><?php echo $errors['email']; ?></small>
                                    </div>
                                </div>
                                
                                <div class="form-group row mt-3">
                                    <div class="col-md-12">
                                        <input class="form-control" name="username" type="text" required="" placeholder="Username">
                                         <small class="text-danger"><?php echo $errors['username']; ?></small>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <input class="form-control" name="password" type="password" required="" placeholder="Password">
                                        <small class="text-danger"><?php echo $errors['password']; ?></small>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <input class="form-control" name="confirm_password" type="password" required="" placeholder="Confirm Password">
                                        <small class="text-danger"><?php echo $errors['confirm_password']; ?></small>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <!-- <div class="col-md-12">
                                        <div class="checkbox">
                                            <input id="checkbox0" type="checkbox" name="terms">
                                            <label for="checkbox0" class="mb-0">I Agree with <a href="terms.html" class="text-light">Terms & Conditions</a> </label>
                                        </div>
                                    </div> -->
                                </div>
                                <div class="form-group row text-center mt-4">
                                    <div class="col-md-12">
                                        <button type="submit" name="submit" class="btn btn-primary btn-block text-uppercase">Register</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php require "../includes/footer.php"; ?>

