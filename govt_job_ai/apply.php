<?php
include "db.php";

// check id exists
if(isset($_GET['id'])){

    $id = $_GET['id'];

    // 1️⃣ Increase apply count
    mysqli_query($conn, "UPDATE jobs SET applied = applied + 1 WHERE id = $id");

    // 2️⃣ Get job link
    $result = mysqli_query($conn, "SELECT link FROM jobs WHERE id = $id");
    $row = mysqli_fetch_assoc($result);

    // 3️⃣ Redirect to actual job website
    header("Location: " . $row['link']);
    exit();
}
?>