<?php
require "../layouts/header.php";
require "../../config/config.php";

// Only logged-in admins can access
if (!isset($_SESSION['adminname'])) {
    header("Location: " . ADMINURL . "/admins/login-admins.php");
    exit;
}

if (isset($_POST['submit'])) {
    $email     = trim($_POST['email']);
    $adminname = trim($_POST['adminname']);
    $password  = trim($_POST['password']);

    if (empty($email) || empty($adminname) || empty($password)) {
        echo "<script>alert('One or more inputs are empty');</script>";
    } else {
        $stmt = $conn->prepare("INSERT INTO admins (email, adminname, mypassword) VALUES (:email, :adminname, :mypassword)");
        $stmt->execute([
            ':email'      => $email,
            ':adminname'  => $adminname,
            ':mypassword' => password_hash($password, PASSWORD_DEFAULT)
        ]);

        echo "<script>alert('Admin created successfully'); window.location.href='".ADMINURL."/admins/admins.php';</script>";
        exit;
    }
}
?>

       <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title mb-5 d-inline">Create Admins</h5>
              <form method="POST" action="create-admins.php">
                <!-- Email input -->
                <div class="form-outline mb-4 mt-4">
                  <input type="email" name="email" id="form2Example1" class="form-control" placeholder="email" />
                 
                </div>

                <div class="form-outline mb-4">
                  <input type="text" name="adminname" id="form2Example1" class="form-control" placeholder="adminname" />
                </div>
                <div class="form-outline mb-4">
                  <input type="password" name="password" id="form2Example1" class="form-control" placeholder="password" />
                </div>

               
            
                
              


                <!-- Submit button -->
                <button type="submit" name="submit" class="btn btn-primary  mb-4 text-center">Create</button>

          
              </form>

            </div>
          </div>
        </div>
      </div>
<?php require "../layouts/footer.php"; ?>
