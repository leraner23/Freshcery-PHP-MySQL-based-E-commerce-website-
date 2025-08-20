<?php require "../layouts/header.php"; ?>
<?php require "../../config/config.php"; ?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['adminname'])) {
    header("Location: " . ADMINURL . "/admins/admins.php");
    exit;
}

if (isset($_POST['submit'])) {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // Secure query
    $login = $conn->prepare("SELECT * FROM admins WHERE email = :email LIMIT 1");
    $login->execute([":email" => $email]);
    $fetch = $login->fetch(PDO::FETCH_ASSOC);

    if ($fetch && password_verify($password, $fetch['mypassword'])) {
        // Save session
        $_SESSION['adminname'] = $fetch['adminname'];
        $_SESSION['email']     = $fetch['email'];
        $_SESSION['admin_id']  = $fetch['id'];

        header("Location: " . ADMINURL . "/admins/admins.php");
        exit;
    } else {
        echo "<script>alert('Invalid credentials')</script>";
    }
}
?>

<!-- Normal login form -->
<div class="row">
    <div class="col">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mt-5">Admin Login</h5>
                <form method="POST" class="p-auto" action="login-admins.php">
                    <div class="form-outline mb-4">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="form-outline mb-4">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary mb-4">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require "../layouts/footer.php"; ?>