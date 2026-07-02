<?php
session_start();

// Redirect to login if session not found
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include "db.php";

// Check if Job ID is provided
if(isset($_GET['id'])){
    
    $job_id = mysqli_real_escape_string($conn, $_GET['id']);
    $user = $_SESSION['user'];

    // SQL to delete only the specific job for this specific user
    $sql = "DELETE FROM saved_jobs WHERE job_id = '$job_id' AND username = '$user'";

    if(mysqli_query($conn, $sql)){
        // Success! Redirect back to the saved jobs page
        header("Location: saved_jobs.php");
        exit();
    } else {
        // Error handling
        echo "Error removing job: " . mysqli_error($conn);
    }

} else {
    // If no ID is passed, go back
    header("Location: saved_jobs.php");
    exit();
}
?>