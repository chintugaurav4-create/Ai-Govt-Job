<?php
session_start();

// Optional: Add admin role authentication check here if your admin dashboard requires it
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include "db.php";

$result = mysqli_query($conn, "SELECT * FROM jobs ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Jobs - GovAI Match Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background-color: #f4f7fe;
    color: #1e293b;
    overflow-x: hidden;
}

/* SIDEBAR STYLE (Matches Main Application) */
.sidebar {
    width: 280px;
    height: 100vh;
    background: linear-gradient(180deg, #071333, #0b225c);
    position: fixed;
    left: 0;
    top: 0;
    padding: 30px 20px;
    display: flex;
    flex-direction: column;
    z-index: 100;
}

.logo {
    color: white;
    margin-bottom: 40px;
    padding-left: 10px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.logo-icon {
    background: white;
    color: #0b225c;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    font-size: 20px;
}

.logo h2 { font-size: 22px; font-weight: 600; }
.logo p { font-size: 11px; opacity: 0.7; margin-top: 2px; }

.nav-links { flex-grow: 1; }

.sidebar a {
    display: flex;
    align-items: center;
    gap: 15px;
    color: #a0aec0;
    text-decoration: none;
    padding: 14px 20px;
    border-radius: 12px;
    margin-bottom: 8px;
    transition: 0.3s;
    font-size: 15px;
    font-weight: 500;
}

.sidebar a:hover, .sidebar a.active {
    background: #2563eb;
    color: white;
}

/* MAIN CONTENT CONTAINER */
.main {
    margin-left: 280px;
    padding: 30px 40px;
    position: relative;
    min-height: 100vh;
}

/* HERO TEXT STYLE */
.hero-text {
    position: relative;
    z-index: 2;
    margin-bottom: 30px;
}

.tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #eef2ff;
    color: #2563eb;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 15px;
}

.hero-text h1 {
    font-size: 36px;
    color: #0f172a;
    font-weight: 700;
}

/* GLASSMORPHISM CARD TABLE HOLDER */
.glass-table-card {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 1);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.03);
    margin-bottom: 40px;
}

/* TABLE UPDATES */
.custom-table {
    border-radius: 12px;
    overflow: hidden;
    border-collapse: separate;
    border-spacing: 0;
    border: 1px solid #e2e8f0;
}

.custom-table thead th {
    background-color: #0b225c !important;
    color: #ffffff !important;
    font-weight: 500;
    font-size: 14px;
    padding: 16px;
    border: none;
}

.custom-table tbody td {
    padding: 16px;
    font-size: 14px;
    vertical-align: middle;
    color: #334155;
    border-bottom: 1px solid #e2e8f0;
    background-color: #ffffff;
}

.custom-table tbody tr:last-child td {
    border-bottom: none;
}

.custom-table tbody tr:hover td {
    background-color: #f8fafc;
}

/* MODERN RE-STYLED BUTTONS */
.btn-back {
    background: #ffffff;
    color: #334155;
    border: 1px solid #e2e8f0;
    padding: 10px 20px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 500;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}

.btn-back:hover {
    border-color: #2563eb;
    color: #2563eb;
    background-color: #f8fafc;
}

.btn-action-edit {
    background-color: #fef3c7;
    color: #d97706;
    border: none;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    transition: 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
}

.btn-action-edit:hover {
    background-color: #fde68a;
    color: #b45309;
}

.btn-action-delete {
    background-color: #fee2e2;
    color: #ef4444;
    border: none;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    transition: 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
}

.btn-action-delete:hover {
    background-color: #fecaca;
    color: #dc2626;
}

/* RESPONSIVE LAYOUT */
@media (max-width: 768px) {
    .sidebar { display: none; }
    .main { margin-left: 0; padding: 20px; }
}
</style>
</head>

<body>

<div class="sidebar">
    <div class="logo">
        <div class="logo-icon"><i class="fa-solid fa-building-columns"></i></div>
        <div>
            <h2>GovAI Match</h2>
            <p>Admin Control Panel</p>
        </div>
    </div>

    <div class="nav-links">
        <a href="admin.php"><i class="fa-solid fa-table-cells-large"></i> Admin Home</a>
        <a href="manage_jobs.php" class="active"><i class="fa-solid fa-briefcase"></i> Manage Jobs</a>
        <a href="add_job.php"><i class="fa-solid fa-plus"></i> Add New Job</a>
        <a href="logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
    </div>
</div>

<div class="main">

    <div class="hero-text">
        <div class="tag"><i class="fa-solid fa-screwdriver-wrench"></i> ADMINISTRATOR SYSTEM</div>
        <h1>Manage Listings</h1>
    </div>

    <div class="mb-4">
        <a href="admin.php" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="glass-table-card">
        <div class="table-responsive">
            <table class="table custom-table mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Job Name</th>
                        <th>Qualification</th>
                        <th>State</th>
                        <th>Last Date</th>
                        <th class="text-center">Edit</th>
                        <th class="text-center">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td class="fw-semibold">#<?= $row['id']; ?></td>
                        <td class="fw-medium text-dark"><?= htmlspecialchars($row['job_name']); ?></td>
                        <td><span class="badge bg-light text-dark px-2 py-2 border"><?= htmlspecialchars($row['qualification']); ?></span></td>
                        <td><i class="fa-solid fa-location-dot text-muted me-1"></i> <?= htmlspecialchars($row['state']); ?></td>
                        <td class="text-danger fw-medium"><i class="fa-regular fa-calendar-xmark me-1"></i> <?= htmlspecialchars($row['last_date']); ?></td>
                        <td class="text-center">
                            <a href="edit_job.php?id=<?= $row['id']; ?>" class="btn-action-edit">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </a>
                        </td>
                        <td class="text-center">
                            <a href="delete_job.php?id=<?= $row['id']; ?>" class="btn-action-delete" onclick="return confirm('Are you sure you want to delete this job listing permanently?')">
                                <i class="fa-solid fa-trash-can"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center text-muted fs-6 py-2">
        &copy; 2026 GovAI Match Admin System. All rights reserved.
    </div>

</div>

</body>
</html>