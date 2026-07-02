<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

// Fixed invisible space parsing issue here
$user = $_SESSION['user'];

$userQuery = mysqli_query($conn,"SELECT * FROM users WHERE username='$user'");
$userData = mysqli_fetch_assoc($userQuery);

$qualification = $userData['education'] ?? '';
$state = $userData['state'] ?? '';

// Fetching jobs based on eligibility matching criteria
$sql = "SELECT * FROM jobs
WHERE qualification='$qualification'
OR state='$state'
ORDER BY last_date ASC
LIMIT 4";

$jobs = mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Job Alerts - GovAI Match</title>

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

/* SIDEBAR */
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

.sidebar-promo {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 16px;
    padding: 20px;
    color: white;
    margin-top: auto;
}

.sidebar-promo .icon-box {
    background: rgba(255, 215, 0, 0.2);
    color: #ffd700;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 12px;
}

.sidebar-promo h4 { font-size: 14px; margin-bottom: 8px; }
.sidebar-promo p { font-size: 12px; color: #a0aec0; line-height: 1.5; margin-bottom: 15px; }
.sidebar-promo button {
    width: 100%;
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border: none;
    padding: 10px;
    border-radius: 8px;
    font-size: 13px;
    cursor: pointer;
    transition: 0.3s;
}
.sidebar-promo button:hover { background: rgba(255, 255, 255, 0.2); }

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

.notification {
    background: white;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
    border: 1px solid #e2e8f0;
    cursor: pointer;
    position: relative;
}
.notification::after {
    content: ''; position: absolute; top: 10px; right: 12px; width: 6px; height: 6px; background: #ef4444; border-radius: 50%;
}

.avatar {
    background: #2563eb; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; cursor: pointer;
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
.tag.yellow { background: #fefce8; color: #eab308; }
.hero-text h1 { font-size: 40px; color: #0f172a; line-height: 1.2; margin-bottom: 15px; }
.hero-text p { color: #475569; font-size: 16px; line-height: 1.6; }

/* ALERT GRID */
.alert-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; position: relative; z-index: 2; margin-bottom: 40px; }

/* ALERT CARD (Glassmorphism UI) */
.alert-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,1); border-radius: 20px; padding: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.03); transition: transform 0.2s, box-shadow 0.2s; display: flex; flex-direction: column; justify-content: space-between; }
.alert-card:hover { transform: translateY(-5px); box-shadow: 0 15px 45px rgba(0,0,0,0.06); }

.alert-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
.alert-icon { width: 55px; height: 55px; border-radius: 14px; background: #eef2ff; display: flex; align-items: center; justify-content: center; color: #3454f5; font-size: 24px; }

.badge { padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; }
.badge-new { background: #dcfce7; color: #166534; }
.badge-important { background: #fee2e2; color: #991b1b; }
.badge-ai { background: #f3e8ff; color: #6b21a8; }

.alert-card h2 { color: #0f172a; font-size: 20px; margin-bottom: 12px; }
.alert-card p { color: #475569; font-size: 14px; line-height: 1.6; margin-bottom: 10px; }
.alert-card .qualification { font-size: 13px; color: #64748b; display: flex; align-items: center; gap: 8px; margin-bottom: 15px; }
.alert-card .qualification i { color: #94a3b8; }

.alert-bottom { display: flex; align-items: center; justify-content: space-between; margin-top: 20px; padding-top: 20px; border-top: 1px solid #f1f5f9; }
.alert-time { color: #3454f5; font-weight: 600; font-size: 13px; display: flex; align-items: center; gap: 6px; }
.action-btn { background: transparent; border: 1px solid #e2e8f0; color: #475569; padding: 8px 16px; border-radius: 10px; font-size: 13px; font-weight: 500; cursor: pointer; transition: 0.2s; text-decoration: none; }
.action-btn:hover { background: #f8fafc; border-color: #cbd5e1; }

/* MODAL CSS */
.modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4); backdrop-filter: blur(4px); z-index: 1000; align-items: center; justify-content: center; }
.modal-box { background: white; width: 100%; max-width: 500px; border-radius: 24px; padding: 30px; position: relative; box-shadow: 0 20px 60px rgba(0,0,0,0.1); animation: modalFadeIn 0.3s ease; }
@keyframes modalFadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
.close-modal { position: absolute; top: 20px; right: 20px; background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer; transition: 0.2s; }
.close-modal:hover { color: #ef4444; }
.modal-header { margin-bottom: 25px; display: flex; align-items: center; gap: 12px; }
.modal-header i { background: #eef2ff; color: #3454f5; width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
.modal-header h2 { color: #0f172a; font-size: 20px; }
.input-group { margin-bottom: 20px; }
.input-group label { display: block; margin-bottom: 8px; color: #475569; font-size: 14px; font-weight: 500; }
.input-group textarea { width: 100%; padding: 14px; border: 1px solid #e2e8f0; border-radius: 12px; font-family: 'Poppins', sans-serif; font-size: 14px; outline: none; background: #f8fafc; transition: 0.2s; resize: none; }
.input-group textarea:focus { border-color: #3454f5; background: white; }
.modal-btn { width: 100%; padding: 14px; background: #3454f5; color: white; border: none; border-radius: 12px; font-weight: 600; font-size: 15px; cursor: pointer; transition: 0.3s; }
.modal-btn:hover { background: #1e3a8a; }

/* FOOTER */
.footer { text-align: center; color: #94a3b8; font-size: 12px; position: relative; z-index: 2; padding: 20px 0; }

/* RESPONSIVE */
@media(max-width: 1000px){ .alert-grid { grid-template-columns: 1fr; } }
@media(max-width: 850px){ .sidebar { display: none; } .main { margin-left: 0; padding: 20px; } .topbar { flex-direction: column; align-items: flex-start; gap: 15px; } .top-actions { width: 100%; justify-content: space-between; } .bg-image { width: 100%; } }
</style>
</head>

<body>

<div class="sidebar">
    <div class="logo">
        <div class="logo-icon"><i class="fa-solid fa-building-columns"></i></div>
        <div>
            <h2>GovAI Match</h2>
            <p>Smart. Accurate. Trusted.</p>
        </div>
    </div>

    <div class="nav-links">
        <a href="index.php"><i class="fa-solid fa-table-cells-large"></i> Dashboard</a>
        <a href="view_jobs.php"><i class="fa-solid fa-magnifying-glass"></i> Find Jobs</a>
        <a href="saved_jobs.php"><i class="fa-solid fa-bookmark"></i> Saved Jobs</a>
        <a href="alerts.php" class="active"><i class="fa-solid fa-bell"></i> Alerts</a>
        <a href="profile.php"><i class="fa-regular fa-user"></i> My Profile</a>
        <a href="logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
    </div>

    <div class="sidebar-promo">
        <div class="icon-box"><i class="fa-solid fa-sparkles"></i></div>
        <h4>AI Powered Matching</h4>
        <p>Advanced AI algorithms to find the best government jobs for you.</p>
        <button onclick="openModal('aiModal')">Try it now &rarr;</button>
    </div>
</div>

<div class="main">

    <div class="bg-image"></div>
    <div class="bg-gradient-fade"></div>

    <div class="topbar">
        <div class="greeting">
            👋 Welcome back, <?php echo htmlspecialchars($_SESSION['user']); ?>
        </div>
        <div class="top-actions">
            <button class="btn-outline" onclick="openModal('aiModal')">
                <i class="fa-solid fa-sparkles"></i> Ask AI Assistant
            </button>
            <div class="notification"><i class="fa-regular fa-bell"></i></div>
            <div class="avatar"><?php echo strtoupper(substr($_SESSION['user'], 0, 1)); ?></div>
        </div>
    </div>

    <div class="hero-text">
        <div class="tag yellow"><i class="fa-regular fa-bell"></i> JOB ALERTS</div>
        <h1>Latest Job Alerts</h1>
        <p>Stay updated with the latest government jobs, exams, application deadlines, and recruitment notifications.</p>
    </div>

    <div class="alert-grid">

        <?php 
        if ($jobs && mysqli_num_rows($jobs) > 0) {
            while ($row = mysqli_fetch_assoc($jobs)) {
                // Alternating design themes based on the loop sequence indices
                $is_critical = (strtotime($row['last_date']) - time()) < (7 * 24 * 60 * 60);
        ?>
        <div class="alert-card">
            <div>
                <div class="alert-top">
                    <div class="alert-icon" style="<?php echo $is_critical ? 'background: #fee2e2; color: #dc2626;' : 'background: #e0f2fe; color: #0284c7;'; ?>">
                        <i class="fa-solid fa-building-columns"></i>
                    </div>
                    <div>
                        <?php if ($is_critical) { ?>
                            <span class="badge badge-important">Urgent</span>
                        <?php } else { ?>
                            <span class="badge badge-new">Matching</span>
                        <?php } ?>
                    </div>
                </div>
                <h2><?php echo htmlspecialchars($row['job_name']); ?></h2>
                <p>New posting available matching your profile rules for <?php echo htmlspecialchars($row['state']); ?>.</p>
                <div class="qualification">
                    <i class="fa-solid fa-graduation-cap"></i> Qualification Required: <?php echo htmlspecialchars($row['qualification']); ?>
                </div>
            </div>
            <div class="alert-bottom">
                <div class="alert-time" style="<?php echo $is_critical ? 'color: #dc2626;' : 'color: #3454f5;'; ?>">
                    <i class="fa-regular fa-calendar-xmark"></i> Last Date: <?php echo htmlspecialchars($row['last_date']); ?>
                </div>
                <a href="apply.php?id=<?php echo $row['id']; ?>" target="_blank" class="action-btn">View Details</a>
            </div>
        </div>
        <?php 
            }
        } else {
        ?>
        <div class="alert-card" style="grid-column: 1 / -1; text-align: center; padding: 40px;">
            <div class="alert-icon" style="margin: 0 auto 20px; background: #f1f5f9; color: #64748b;"><i class="fa-regular fa-folder-open"></i></div>
            <h2>No Alerts Found</h2>
            <p>We couldn't find any current matches explicitly set for your state or qualification background. Try broadening your criteria inside your user profile setup.</p>
        </div>
        <?php } ?>

        <!-- Dedicated System AI Matching Status Section Card -->
        <div class="alert-card">
            <div>
                <div class="alert-top">
                    <div class="alert-icon" style="background: #f3e8ff; color: #9333ea;"><i class="fa-solid fa-robot"></i></div>
                    <div class="badge badge-ai"><i class="fa-solid fa-sparkles"></i> AI Status</div>
                </div>
                <h2>Recommended Profile Matches</h2>
                <p>Based on your structural profile filters, the optimization engine continuously streams vacancies directly aligned with your career goals.</p>
                <div class="qualification">
                    <i class="fa-solid fa-bullseye"></i> Sync engine online and healthy
                </div>
            </div>
            <div class="alert-bottom">
                <div class="alert-time" style="color: #9333ea;"><i class="fa-solid fa-clock-rotate-left"></i> Real-time Evaluation</div>
                <a href="view_jobs.php" class="action-btn" style="background: #9333ea; color: white; border: none;">View Jobs</a>
            </div>
        </div>

    </div>

    <div class="footer">
        &copy; 2026 GovAI Match. All rights reserved.
    </div>

</div>

<div class="modal-overlay" id="aiModal">
    <div class="modal-box">
        <button class="close-modal" onclick="closeModal('aiModal')"><i class="fa-solid fa-xmark"></i></button>
        
        <div class="modal-header">
            <i class="fa-solid fa-robot"></i>
            <h2>Ask AI Assistant</h2>
        </div>

        <form action="groq_chat.php" method="POST" target="_blank">
            <div class="input-group">
                <label>Ask a question about jobs, exams, or alerts:</label>
                <textarea name="question" rows="4" placeholder="e.g., What is the syllabus for the matching vacancies?" required></textarea>
            </div>
            <button type="submit" name="ask" class="modal-btn" onclick="closeModal('aiModal')">Send to AI</button>
        </form>
    </div>
</div>

<script>
    function openModal(modalId) {
        document.getElementById(modalId).style.display = 'flex';
    }

    function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }

    window.onclick = function(event) {
        let aiModal = document.getElementById('aiModal');
        if (event.target == aiModal) {
            aiModal.style.display = "none";
        }
    }
</script>

</body>
</html>