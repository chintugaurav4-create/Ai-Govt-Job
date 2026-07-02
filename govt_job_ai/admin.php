<?php
session_start();
include "db.php";
$page = $_GET['page'] ?? 'dashboard';

// TOTAL JOBS
$jobs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM jobs"));

// TOTAL USERS
$users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"));

// TOTAL VIEWS
$views = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(views) as total FROM jobs"));

// TOTAL APPLIES
$applies = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(applied) as total FROM jobs"));

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - GovAI Match</title>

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

/* SIDEBAR (Match exact UI) */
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
.top-actions { display: flex; align-items: center; gap: 20px; }

.btn-outline {
    background: white;
    color: #0f172a;
    border: 1px solid #e2e8f0;
    padding: 10px 20px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    transition: 0.3s;
}

.btn-outline:hover { border-color: #3454f5; color: #3454f5; }
.btn-outline i { color: #2563eb; }

.avatar {
    background: #0f172a; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; cursor: pointer;
}

/* HERO BACKGROUND FADE */
.bg-image {
    position: absolute; top: 0; right: 0; width: 60%; height: 600px; background: url('images/bg.jpg') no-repeat right top; background-size: cover; background-position: center; z-index: 0; mask-image: linear-gradient(to left, rgba(0,0,0,1) 0%, rgba(0,0,0,0) 100%); -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,1) 0%, rgba(0,0,0,0) 100%); opacity: 0.8;
}

.bg-gradient-fade {
    position: absolute; top: 0; right: 0; width: 100%; height: 600px; background: linear-gradient(to bottom, transparent 40%, #f4f7fe 100%); z-index: 1;
}

/* HERO TEXT */
.hero-text { position: relative; z-index: 2; max-width: 600px; margin-bottom: 40px; }
.tag { display: inline-flex; align-items: center; gap: 6px; background: #eef2ff; color: #2563eb; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; margin-bottom: 20px; }
.tag.dark { background: #1e293b; color: #f8fafc; }
.hero-text h1 { font-size: 40px; color: #0f172a; line-height: 1.2; margin-bottom: 15px; }
.hero-text p { color: #475569; font-size: 16px; line-height: 1.6; }

/* GLASSMORPHISM CARDS */
.glass-card {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,1);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.03);
    position: relative;
    z-index: 2;
    margin-bottom: 30px;
}

/* STATS GRID */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    position: relative;
    z-index: 2;
    margin-bottom: 40px;
}

.stat-box {
    display: flex;
    align-items: center;
    gap: 20px;
    transition: transform 0.2s;
}

.stat-box:hover { transform: translateY(-5px); }

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.icon-blue { background: #eef2ff; color: #2563eb; }
.icon-green { background: #dcfce7; color: #166534; }
.icon-purple { background: #f3e8ff; color: #9333ea; }
.icon-orange { background: #ffedd5; color: #c2410c; }

.stat-info h3 { color: #64748b; font-size: 14px; font-weight: 500; margin-bottom: 4px; }
.stat-info h1 { color: #0f172a; font-size: 28px; }

/* TABLES */
.table-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}

.table-header h2 { color: #0f172a; font-size: 20px; }

table { width: 100%; border-collapse: collapse; }
table th, table td { padding: 16px; border-bottom: 1px solid #f1f5f9; text-align: left; }
table th { color: #64748b; font-weight: 500; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; }
table td { color: #334155; font-size: 15px; }

.hash-text {
    font-family: monospace;
    color: #94a3b8;
    background: #f8fafc;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 12px;
}

.id-badge {
    background: #eef2ff;
    color: #2563eb;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

/* FOOTER */
.footer { text-align: center; color: #94a3b8; font-size: 12px; position: relative; z-index: 2; padding: 20px 0; }

/* RESPONSIVE */
@media(max-width: 1200px){ .stats-grid { grid-template-columns: repeat(2, 1fr); } }
@media(max-width: 850px){ .sidebar { display: none; } .main { margin-left: 0; padding: 20px; } .stats-grid { grid-template-columns: 1fr; } .topbar { flex-direction: column; align-items: flex-start; gap: 15px; } .top-actions { width: 100%; justify-content: space-between; } .bg-image { width: 100%; } }
</style>
</head>

<body>

<div class="sidebar">
    <div class="logo">
        <div class="logo-icon"><i class="fa-solid fa-user-shield"></i></div>
        <div>
            <h2>Admin Panel</h2>
            <p>System Management</p>
        </div>
    </div>

    <div class="nav-links">

<a href="admin.php" class="<?php if($page=='dashboard') echo 'active'; ?>">
    <i class="fa-solid fa-chart-pie"></i> Dashboard
</a>

<a href="add_job.php">
    <i class="fa-solid fa-plus"></i> Add Job
</a>

<a href="manage_jobs.php">
    <i class="fa-solid fa-briefcase"></i> Manage Jobs
</a>

<a href="manage_users.php">
    <i class="fa-solid fa-users"></i> Manage Users
</a>

<a href="view_jobs.php">
    <i class="fa-solid fa-globe"></i> View Live Site
</a>

<a href="logout.php">
    <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
</a>

</div> </div>
</div>

<div class="main">

    <div class="bg-image"></div>
    <div class="bg-gradient-fade"></div>

    <div class="topbar">
        <div class="greeting">
            👋 Welcome back, Administrator
        </div>
        <div class="top-actions">
            <button class="btn-outline">
                <i class="fa-solid fa-gear"></i> Settings
            </button>
            <div class="avatar">A</div>
        </div>
    </div>

    <div class="hero-text">
        <div class="tag dark"><i class="fa-solid fa-shield-halved"></i> ADMIN DASHBOARD</div>
        <h1>System Overview</h1>
        <p>Monitor your application's real-time statistics, track user signups, and manage job analytics.</p>
    </div>

    <div class="stats-grid">
        <div class="glass-card stat-box" style="margin-bottom: 0;">
            <div class="stat-icon icon-blue"><i class="fa-solid fa-briefcase"></i></div>
            <div class="stat-info">
                <h3>Total Jobs</h3>
                <h1><?php echo $jobs['total']; ?></h1>
            </div>
        </div>

        <div class="glass-card stat-box" style="margin-bottom: 0;">
            <div class="stat-icon icon-green"><i class="fa-solid fa-users"></i></div>
            <div class="stat-info">
                <h3>Total Users</h3>
                <h1><?php echo $users['total']; ?></h1>
            </div>
        </div>

        <div class="glass-card stat-box" style="margin-bottom: 0;">
            <div class="stat-icon icon-purple"><i class="fa-solid fa-eye"></i></div>
            <div class="stat-info">
                <h3>Total Views</h3>
                <h1><?php echo $views['total'] ?? 0; ?></h1>
            </div>
        </div>

        <div class="glass-card stat-box" style="margin-bottom: 0;">
            <div class="stat-icon icon-orange"><i class="fa-solid fa-file-signature"></i></div>
            <div class="stat-info">
                <h3>Total Applies</h3>
                <h1><?php echo $applies['total'] ?? 0; ?></h1>
            </div>
        </div>
    </div>

    <div class="glass-card">
        <div class="table-header">
            <h2><i class="fa-solid fa-user-plus" style="color:#2563eb; margin-right:8px;"></i> Registered Users</h2>
        </div>
        <table>
            <tr>
                <th>User ID</th>
                <th>Username</th>
                <th>Email Address</th>
                <th>Encrypted Password</th>
            </tr>
            
            <?php
            // Fetch users ordered by newest first (assuming you have an 'id' column)
            $userResult = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
            
            if(mysqli_num_rows($userResult) > 0) {
                while($userRow = mysqli_fetch_assoc($userResult)){
            ?>
            <tr>
                <td><span class="id-badge">#<?php echo $userRow['id'] ?? 'N/A'; ?></span></td>
                <td style="font-weight: 500; color: #0f172a;"><?php echo htmlspecialchars($userRow['username']); ?></td>
                <td><?php echo htmlspecialchars($userRow['email']); ?></td>
                <td>
                    <span class="hash-text"><?php echo substr($userRow['password'], 0, 25) . '...'; ?></span>
                </td>
            </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center;'>No users found.</td></tr>";
            }
            ?>
        </table>
    </div>

    <div class="glass-card">
        <div class="table-header">
            <h2><i class="fa-solid fa-chart-line" style="color:#2563eb; margin-right:8px;"></i> Job Analytics</h2>
        </div>
        <table>
            <tr>
                <th>Job Name</th>
                <th>Total Views</th>
                <th>Total Applied</th>
            </tr>
            
            <?php
            $result = mysqli_query($conn, "SELECT * FROM jobs");
            
            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)){
            ?>
            <tr>
                <td style="font-weight: 500; color: #0f172a;"><?php echo htmlspecialchars($row['job_name']); ?></td>
                <td><?php echo $row['views']; ?> <i class="fa-regular fa-eye" style="color:#94a3b8; font-size:12px; margin-left:4px;"></i></td>
                <td><?php echo $row['applied']; ?> <i class="fa-solid fa-check" style="color:#22c55e; font-size:12px; margin-left:4px;"></i></td>
            </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='3' style='text-align:center;'>No jobs found.</td></tr>";
            }
            ?>
        </table>
    </div>

    <div class="footer">
        &copy; 2024 GovAI Match. Admin Portal.
    </div>

</div>

</body>
</html>