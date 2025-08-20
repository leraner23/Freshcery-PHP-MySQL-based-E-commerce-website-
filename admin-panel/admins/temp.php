// for first admin password 

<?php
require "../../config/config.php";

$plainPassword = "admin123"; // your current admin password
$hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

// Update admin password in database
$update = $conn->prepare("UPDATE admins SET mypassword = :mypassword WHERE id = 1");
$update->execute([
    ':mypassword' => $hashedPassword
]);

echo "Password updated successfully!";
?>