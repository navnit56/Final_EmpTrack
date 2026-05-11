<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../Module/connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: Login.php");
    exit();
}

if (isset($_POST["update"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $mobile = $_POST["mobile"];
    $password = $_POST["password"];


    $profile_img = $_SESSION['profile_img'];


    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../upload/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = time() . '_' . basename($_FILES['photo']['name']); 
        $destPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $destPath)) {
            $profile_img = $fileName; 
        }
    }


    $passQuery = !empty($password) ? ", password='" . password_hash($password, PASSWORD_DEFAULT) . "'" : "";

    $query = "UPDATE emp_table SET 
              full_name='$name', 
              email='$email', 
              mobile='$mobile', 
              profile_img='$profile_img' 
              $passQuery 
              WHERE id='" . $_SESSION['user_id'] . "'";

if (mysqli_query($conn, $query)) {
    $_SESSION['username'] = $name; 
    $_SESSION['email'] = $email;
    $_SESSION['mobile'] = $mobile;
    $_SESSION['profile_img'] = $profile_img; 
    
    header("Location: Details.php");
    exit();
} else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>
