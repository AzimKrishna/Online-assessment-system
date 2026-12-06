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

    $query = "DELETE FROM exm_list WHERE exid='$id' ";
    $query_run = mysqli_query($conn, $query);

    $exid=$_POST['exid'];
    $query = "DELETE FROM qstn_list WHERE exid='$id' ";
    $query_run = mysqli_query($conn, $query);

    $query = "DELETE FROM atmpt_list WHERE exid='$id' ";
    $query_run = mysqli_query($conn, $query);
    
    if($query_run)
    {
        header('Location: exams.php'); 
    }
    else
    {
        echo "<script>alert('Your Data is NOT DELETED');</script>";      
        header('Location: exams.php'); 
    }   


}
?>