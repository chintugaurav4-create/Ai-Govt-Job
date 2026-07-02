<?php
include "db.php";

if(isset($_GET['id']))
{
    $id = intval($_GET['id']);

    mysqli_query($conn,"DELETE FROM users WHERE id='$id'");

    header("Location: manage_users.php");
    exit();
}
?>