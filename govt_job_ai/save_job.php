<?php
session_start();

include "db.php";

$user = $_SESSION['user'];

$job_id = $_GET['id'];

// CHECK ALREADY SAVED
$check = mysqli_query($conn,
"SELECT * FROM saved_jobs
WHERE job_id='$job_id'
AND username='$user'");

if(mysqli_num_rows($check) == 0){

    mysqli_query($conn,
    "INSERT INTO saved_jobs(job_id, username)
    VALUES('$job_id','$user')");
}

header("Location: check_jobs.php");
?>