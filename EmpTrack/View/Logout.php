<?php
session_start();
$logout_time = date('Y-m-d H:i:s');
if (isset($_SESSION['user_id'])) {
    $employee_id = $_SESSION['user_id']; 
    $sql = "UPDATE employee_activity SET logout_time = ? WHERE employee_id = ? AND logout_time IS NULL";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $logout_time, $employee_id);
    $stmt->execute();
}
$_SESSION = array(); 
session_destroy();   
header("Location: /EmpTrack/index.php"); 
exit;
?>