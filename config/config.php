<?php

// session_start();

// if(!isset($_SERVER['HTTP_REFERER'])){
//     // redirect them to your desired location
//     header('location: http://localhost/freshcery/index.php');
//     exit;
// }

if (session_status() === PHP_SESSION_NONE) {
 session_start();
}

try {

 //host
 if (! defined('HOST')) {
  define("HOST", "localhost");
 }

 if (! defined('PORT')) {
  define("PORT", "3306"); // use your port number 
 }

 //dbname
 if (! defined('DBNAME')) {
  define("DBNAME", "freshcery"); // use your database name
 }

 //user
 if (! defined('USER')) {
  define("USER", "root"); // use your user name
 }

 //pass
 if (! defined('PASS')) {
  define("PASS", "");
 }

 $conn = new PDO("mysql:host=" . HOST . ";port=" . PORT . ";dbname=" . DBNAME . ";", USER, PASS);
 $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

 if (! defined('ADMINURL')) {
  define("ADMINURL", "http://localhost/freshcery/admin-panel");
 }

 // if($conn == true) {
 //     echo "connected successfully";
 // } else {
 //     echo "error";
 // }

} catch (PDOException $e) {
 echo $e->getMessage();
}
