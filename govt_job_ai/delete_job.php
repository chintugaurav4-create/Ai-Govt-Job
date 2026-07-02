<?php
include "db.php";

if(isset($_GET['id']))
{
    $id = intval($_GET['id']);

    mysqli_query($conn,"DELETE FROM jobs WHERE id='$id'");

    header("Location: manage_jobs.php");
    exit();
}
?>