<?php 
include('../config.php');
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "teacher") {
    header("Location: ../login_teacher.php");
    exit;
}

if(isset($_POST['delete_btn']))
{
    $id = mysqli_real_escape_string($conn, $_POST["delete_id"]);

    $query = "DELETE FROM student WHERE id='$id' ";
    $query_run = mysqli_query($conn, $query);

    if($query_run)
    {
        header('Location: records.php'); 
    }
    else
    {
        echo "<script>alert('Your Data is NOT DELETED');</script>";      
        header('Location: records.php'); 
    }   
}
?>