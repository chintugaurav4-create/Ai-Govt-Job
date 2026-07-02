<?php
session_start();

// Admin security check
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include "db.php";

// Check if ID exists in URL, if not send back to manage jobs
if(!isset($_GET['id'])) {
    header("Location: manage_jobs.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM jobs WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    // Escaping inputs for security
    $job_name = mysqli_real_escape_string($conn, $_POST['job_name']);
    $qualification = mysqli_real_escape_string($conn, $_POST['qualification']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $cutoff = mysqli_real_escape_string($conn, $_POST['cutoff']);
    $fees = mysqli_real_escape_string($conn, $_POST['fees']);
    $last_date = mysqli_real_escape_string($conn, $_POST['last_date']);
    $link = mysqli_real_escape_string($conn, $_POST['link']);
    $syllabus = mysqli_real_escape_string($conn, $_POST['syllabus']);
    $age_limit = mysqli_real_escape_string($conn, $_POST['age_limit']);
    $vacancy = mysqli_real_escape_string($conn, $_POST['vacancy']);

    mysqli_query($conn,"UPDATE jobs SET
        job_name='$job_name',
        qualification='$qualification',
        state='$state',
        category='$category',
        cutoff='$cutoff',
        fees='$fees',
        last_date='$last_date',
        link='$link',
        syllabus='$syllabus',
        age_limit='$age_limit',
        vacancy='$vacancy'
        WHERE id='$id'");

    // Redirect back to manage jobs upon success
    header("Location: manage_jobs.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Job - GovAI Match Admin</title>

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

/* SIDEBAR STYLE */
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

/* MAIN CONTENT */
.main {
    margin-left: 280px;
    padding: 30px 40px;
    position: relative;
    min-height: 100vh;
}

/* TOPBAR */
.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    position: relative;
    z-index: 10;
}

.greeting { display: flex; align-items: center; gap: 10px; font-weight: 500; color: #475569; }
.avatar { background: #2563eb; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; cursor: pointer; }

/* BACKGROUND EFFECTS */
.bg-image {
    position: absolute; top: 0; right: 0; width: 60%; height: 600px; background: url('images/bg.jpg') no-repeat right top; background-size: cover; z-index: 0; mask-image: linear-gradient(to left, rgba(0,0,0,1) 0%, rgba(0,0,0,0) 100%); -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,1) 0%, rgba(0,0,0,0) 100%); opacity: 0.8;
}

.bg-gradient-fade {
    position: absolute; top: 0; right: 0; width: 100%; height: 600px; background: linear-gradient(to bottom, transparent 40%, #f4f7fe 100%); z-index: 1;
}

/* HERO TEXT */
.hero-text { position: relative; z-index: 2; margin-bottom: 30px; }
.tag { display: inline-flex; align-items: center; gap: 6px; background: #fffbeb; color: #d97706; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; margin-bottom: 15px; }
.hero-text h1 { font-size: 36px; color: #0f172a; font-weight: 700; margin-bottom: 5px; }

/* FORM CARD */
.form-card {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,1);
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.03);
    max-width: 900px;
    position: relative;
    z-index: 2;
}

.input-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 25px;
}

.input-group label {
    display: block;
    font-size: 13px;
    color: #64748b;
    margin-bottom: 6px;
    font-weight: 500;
}

.input-box {
    display: flex;
    align-items: center;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 0 15px;
    height: 50px;
    transition: 0.3s;
}

.input-box:focus-within {
    border-color: #d97706;
    background: white;
}

.input-box i {
    color: #94a3b8;
    margin-right: 12px;
    font-size: 16px;
    width: 20px;
    text-align: center;
}

.input-box input, .input-box select {
    width: 100%;
    border: none;
    background: transparent;
    font-size: 14px;
    color: #0f172a;
    font-weight: 500;
    outline: none;
    font-family: 'Poppins', sans-serif;
}

.full-width {
    grid-column: 1 / -1;
}

/* BUTTONS */
.btn-group {
    display: flex;
    gap: 15px;
}

.btn-primary {
    background: #d97706;
    color: white;
    border: none;
    padding: 14px 28px;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 500;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: 0.3s;
}
.btn-primary:hover { background: #b45309; }

.btn-secondary {
    background: #ffffff;
    color: #475569;
    border: 1px solid #e2e8f0;
    padding: 14px 28px;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 500;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    transition: 0.3s;
}
.btn-secondary:hover { background: #f8fafc; border-color: #cbd5e1; color: #0f172a; }

/* RESPONSIVE */
@media (max-width: 768px) {
    .sidebar { display: none; }
    .main { margin-left: 0; padding: 20px; }
    .input-grid { grid-template-columns: 1fr; }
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
        <a href="manage_users.php"><i class="fa-solid fa-users"></i> Manage Users</a>
        <a href="logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
    </div>
</div>

<div class="main">
    
    <div class="bg-image"></div>
    <div class="bg-gradient-fade"></div>

    <div class="topbar">
        <div class="greeting">
            👋 Admin Panel, <?php echo htmlspecialchars($_SESSION['user']); ?>
        </div>
        <div class="top-actions">
            <div class="avatar"><?php echo strtoupper(substr($_SESSION['user'], 0, 1)); ?></div>
        </div>
    </div>

    <div class="hero-text">
        <div class="tag"><i class="fa-solid fa-pen-to-square"></i> EDIT MODE</div>
        <h1>Modify Job Listing</h1>
    </div>

    <div class="form-card">
        <form method="POST">
            
            <div class="input-grid">
                
                <div class="input-group full-width">
                    <label>Job Title / Name</label>
                    <div class="input-box">
                        <i class="fa-solid fa-briefcase"></i>
                        <input type="text" name="job_name" value="<?= htmlspecialchars($row['job_name']); ?>" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>Qualification Requirement</label>
                    <div class="input-box">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <input type="text" name="qualification" value="<?= htmlspecialchars($row['qualification']); ?>" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>State</label>
                    <div class="input-box">
                        <i class="fa-solid fa-location-dot"></i>
                        <input type="text" name="state" value="<?= htmlspecialchars($row['state']); ?>" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>Category</label>
                    <div class="input-box">
                        <i class="fa-solid fa-border-all"></i>
                        <input type="text" name="category" value="<?= htmlspecialchars($row['category']); ?>">
                    </div>
                </div>

                <div class="input-group">
                    <label>Minimum Cutoff %</label>
                    <div class="input-box">
                        <i class="fa-solid fa-percent"></i>
                        <input type="text" name="cutoff" value="<?= htmlspecialchars($row['cutoff']); ?>">
                    </div>
                </div>

                <div class="input-group">
                    <label>Maximum Age Limit</label>
                    <div class="input-box">
                        <i class="fa-solid fa-user"></i>
                        <input type="number" name="age_limit" value="<?= htmlspecialchars($row['age_limit']); ?>" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>Total Vacancies</label>
                    <div class="input-box">
                        <i class="fa-solid fa-chart-column"></i>
                        <input type="number" name="vacancy" value="<?= htmlspecialchars($row['vacancy']); ?>">
                    </div>
                </div>

                <div class="input-group">
                    <label>Application Fees</label>
                    <div class="input-box">
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                        <input type="text" name="fees" value="<?= htmlspecialchars($row['fees']); ?>">
                    </div>
                </div>

                <div class="input-group">
                    <label>Last Date to Apply</label>
                    <div class="input-box">
                        <i class="fa-regular fa-calendar"></i>
                        <input type="date" name="last_date" value="<?= htmlspecialchars($row['last_date']); ?>" required>
                    </div>
                </div>

                <div class="input-group full-width">
                    <label>Official Application Link (URL)</label>
                    <div class="input-box">
                        <i class="fa-solid fa-link"></i>
                        <input type="text" name="link" value="<?= htmlspecialchars($row['link']); ?>">
                    </div>
                </div>

                <div class="input-group full-width">
                    <label>Syllabus Details / Notification Link</label>
                    <div class="input-box">
                        <i class="fa-solid fa-book-open"></i>
                        <input type="text" name="syllabus" value="<?= htmlspecialchars($row['syllabus']); ?>">
                    </div>
                </div>

            </div>

            <div class="btn-group">
                <button type="submit" name="update" class="btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Save Changes
                </button>
                <a href="manage_jobs.php" class="btn-secondary">
                    Cancel
                </a>
            </div>

        </form>
    </div>

</div>

</body>
</html>