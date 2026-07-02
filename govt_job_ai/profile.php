\<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include "db.php";

$user = $_SESSION['user'];

// Handle Profile Update
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['update_profile']))
{
    $newEmail=mysqli_real_escape_string($conn,$_POST['email']);
    $education=mysqli_real_escape_string($conn,$_POST['education']);
    $state=mysqli_real_escape_string($conn,$_POST['state']);
    $category=mysqli_real_escape_string($conn,$_POST['category']);
    $age=mysqli_real_escape_string($conn,$_POST['age']);

    mysqli_query($conn,"
    UPDATE users SET
    email='$newEmail',
    education='$education',
    state='$state',
    category='$category',
    age='$age'
    WHERE username='$user'
    ");

    $successMessage="Profile Updated Successfully!";
}
// Fetch User Data
$getUser = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");
$userData = mysqli_fetch_assoc($getUser);

// Fetch Saved Jobs Count
$totalSaved = mysqli_query($conn, "SELECT COUNT(*) as total FROM saved_jobs WHERE username='$user'");
$savedCount = mysqli_fetch_assoc($totalSaved);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile - GovAI Match</title>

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
.tag.purple { background: #faf5ff; color: #9333ea; }
.hero-text h1 { font-size: 40px; color: #0f172a; line-height: 1.2; margin-bottom: 15px; }

/* ALERT MESSAGE */
.alert-success {
    background: #dcfce7;
    color: #166534;
    padding: 15px 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 10px;
    border: 1px solid #bbf7d0;
}

/* GLASSMORPHISM CARDS */
.glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,1); border-radius: 20px; padding: 35px; box-shadow: 0 10px 40px rgba(0,0,0,0.03); position: relative; z-index: 2; }

/* PROFILE LAYOUT */
.profile-container { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 30px; }
.profile-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 30px; }
.profile-header h2 { color: #0f172a; font-size: 22px; }

.edit-btn { background: #3454f5; color: white; border: none; padding: 10px 20px; border-radius: 12px; font-size: 14px; font-weight: 500; cursor: pointer; transition: 0.3s; }
.edit-btn:hover { background: #1e3a8a; }

.user-box { display: flex; align-items: center; gap: 25px; margin-bottom: 35px; padding-bottom: 25px; border-bottom: 1px solid #f1f5f9; }
.user-avatar { width: 85px; height: 85px; border-radius: 50%; background: linear-gradient(135deg, #3454f5, #0ea5e9); color: white; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 600; box-shadow: 0 8px 20px rgba(52, 84, 245, 0.2); }
.user-details h3 { color: #0f172a; font-size: 24px; margin-bottom: 4px; }
.user-details p { color: #64748b; font-size: 15px; }

/* INFO ITEMS */
.info-list { display: flex; flex-direction: column; gap: 15px; }
.info-item { background: #f8fafc; border: 1px solid #f1f5f9; padding: 16px 20px; border-radius: 14px; display: flex; align-items: center; gap: 18px; transition: 0.2s; }
.info-item:hover { border-color: #cbd5e1; }
.info-item i { color: #3454f5; font-size: 18px; width: 20px; text-align: center; }
.info-item span { color: #475569; font-size: 15px; }
.info-item strong { color: #1e293b; font-weight: 500; }

/* PREFERENCES */
.preference-card h2 { margin-bottom: 30px; color: #0f172a; font-size: 22px; }
.pref-item { background: #f8fafc; border: 1px solid #f1f5f9; border-radius: 14px; padding: 18px 20px; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; transition: 0.2s; }
.pref-item:hover { background: white; border-color: #3454f5; box-shadow: 0 4px 12px rgba(52,84,245,0.05); }
.pref-item span { color: #475569; font-size: 15px; font-weight: 500; }
.pref-item i { color: #94a3b8; transition: 0.2s; }
.pref-item:hover i { color: #3454f5; transform: translateX(3px); }

/* STATS */
.stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 25px; margin-bottom: 40px; }
.stat-card { text-align: center; padding: 30px 20px; transition: transform 0.2s; }
.stat-card:hover { transform: translateY(-5px); }
.stat-icon { width: 60px; height: 60px; background: #eef2ff; border-radius: 16px; display: inline-flex; align-items: center; justify-content: center; color: #3454f5; font-size: 24px; margin-bottom: 15px; }
.stat-card h3 { color: #0f172a; font-size: 28px; margin-bottom: 4px; }
.stat-card p { color: #64748b; font-size: 14px; }

/* MODALS */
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
.input-group input, .input-group textarea { width: 100%; padding: 14px; border: 1px solid #e2e8f0; border-radius: 12px; font-family: 'Poppins', sans-serif; font-size: 14px; outline: none; background: #f8fafc; transition: 0.2s; }
.input-group input:focus, .input-group textarea:focus { border-color: #3454f5; background: white; }
.modal-btn { width: 100%; padding: 14px; background: #3454f5; color: white; border: none; border-radius: 12px; font-weight: 600; font-size: 15px; cursor: pointer; transition: 0.3s; }
.modal-btn:hover { background: #1e3a8a; }

/* FOOTER */
.footer { text-align: center; color: #94a3b8; font-size: 12px; position: relative; z-index: 2; padding: 20px 0; }

/* RESPONSIVE */
@media(max-width: 1100px){ .profile-container { grid-template-columns: 1fr; } }
@media(max-width: 850px){ .sidebar { display: none; } .main { margin-left: 0; padding: 20px; } .stats { grid-template-columns: 1fr; } .topbar { flex-direction: column; align-items: flex-start; gap: 15px; } .top-actions { width: 100%; justify-content: space-between; } .bg-image { width: 100%; } }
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
        <a href="alerts.php"><i class="fa-regular fa-bell"></i> Alerts</a>
        <a href="profile.php" class="active"><i class="fa-solid fa-user"></i> My Profile</a>
        <a href="logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
    </div>

    <div class="sidebar-promo">
        <div class="icon-box"><i class="fa-solid fa-sparkles"></i></div>
        <h4>AI Powered Matching</h4>
        <p>Advanced AI algorithms to find the best government jobs for you.</p>
        <button onclick="window.location.href='index.php'">Learn More &rarr;</button>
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

    <?php if(isset($successMessage)){ ?>
    <div class="alert-success">
        <i class="fa-solid fa-circle-check"></i> <?php echo $successMessage; ?>
    </div>
    <?php } ?>

    <div class="hero-text">
        <div class="tag purple"><i class="fa-solid fa-user-shield"></i> ACCOUNT</div>
        <h1>My Profile</h1>
    </div>

    <div class="profile-container">

        <div class="glass-card profile-card">
            <div class="profile-header">
                <h2>User Profile</h2>
                <button class="edit-btn" onclick="openModal('editModal')"><i class="fa-solid fa-pen-to-square"></i> Edit Profile</button>
            </div>

            <div class="user-box">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['user'], 0, 1)); ?>
                </div>
                <div class="user-details">
                    <h3><?php echo htmlspecialchars($_SESSION['user']); ?></h3>
                    <p>Government Job Aspirant</p>
                </div>
            </div>

            <div class="info-list">
                <div class="info-item">
                    <i class="fa-solid fa-at"></i>
                    <span><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['user']); ?></span>
                </div>
                <div class="info-item">
                    <i class="fa-regular fa-envelope"></i>
                    <span><strong>Email:</strong> <?php echo htmlspecialchars($userData['email'] ?? 'Not Added'); ?></span>
                </div>
                <div class="info-item">
                    <i class="fa-solid fa-location-dot"></i>
                    <span><strong>Location:</strong> Karnataka, India</span>
                </div>
            </div>
        </div>

        <div class="glass-card preference-card">
            <h2>Preferences</h2>

            <div class="pref-item" onclick="openModal('editModal')">
                <span>Preferred Job Category</span>
                <i class="fa-solid fa-angle-right"></i>
            </div>
            <div class="pref-item" onclick="openModal('editModal')">
                <span>Preferred Location</span>
                <i class="fa-solid fa-angle-right"></i>
            </div>
            <div class="pref-item" onclick="openModal('editModal')">
                <span>Education Qualification</span>
                <i class="fa-solid fa-angle-right"></i>
            </div>
            <div class="pref-item" onclick="openModal('editModal')">
                <span>Experience Level</span>
                <i class="fa-solid fa-angle-right"></i>
            </div>
            <div class="pref-item" onclick="openModal('editModal')">
                <span>Age / Category Details</span>
                <i class="fa-solid fa-angle-right"></i>
            </div>
        </div>

    </div>

    <div class="stats">
        <div class="glass-card stat-card">
            <div class="stat-icon"><i class="fa-solid fa-bookmark"></i></div>
            <h3><?php echo htmlspecialchars($savedCount['total'] ?? 0); ?></h3>
            <p>Saved Jobs</p>
        </div>

        <div class="glass-card stat-card">
            <div class="stat-icon" style="background: #fefce8; color: #eab308;"><i class="fa-solid fa-bell"></i></div>
            <h3>12</h3>
            <p>Active Job Alerts</p>
        </div>

        <div class="glass-card stat-card">
            <div class="stat-icon" style="background: #f3e8ff; color: #9333ea;"><i class="fa-solid fa-microchip"></i></div>
            <h3>Enabled</h3>
            <p>AI Smart Matching</p>
        </div>
    </div>

    <div class="footer">
        &copy; 2024 GovAI Match. All rights reserved.
    </div>

</div>

<div class="modal-overlay" id="editModal">
    <div class="modal-box">
        <button class="close-modal" onclick="closeModal('editModal')"><i class="fa-solid fa-xmark"></i></button>
        
        <div class="modal-header">
            <i class="fa-solid fa-user-pen"></i>
            <h2>Edit Profile & Preferences</h2>
        </div>

        <form method="POST" action="profile.php">
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($userData['email'] ?? ''); ?>" placeholder="Enter your email" required>
            </div>
            
       <div class="input-group">
    <label>Education Qualification</label>
    <input type="text" name="education"
           value="<?php echo $userData['education'] ?? ''; ?>">
</div>

<div class="input-group">
    <label>Preferred State</label>
    <input type="text" name="state"
           value="<?php echo $userData['state'] ?? ''; ?>">
</div>

<div class="input-group">
    <label>Category</label>
    <select name="category" class="form-control">

<option value="General" <?php if(($userData['category'] ?? '')=="General") echo "selected"; ?>>General</option>

<option value="OBC" <?php if(($userData['category'] ?? '')=="OBC") echo "selected"; ?>>OBC</option>

<option value="SC" <?php if(($userData['category'] ?? '')=="SC") echo "selected"; ?>>SC</option>

<option value="ST" <?php if(($userData['category'] ?? '')=="ST") echo "selected"; ?>>ST</option>

<option value="EWS" <?php if(($userData['category'] ?? '')=="EWS") echo "selected"; ?>>EWS</option>

</select></div>

<div class="input-group">
    <label>Age</label>
   <input type="number"
       name="age"
       min="18"
       max="60"
       onkeydown="return event.key !== '-'"
       value="<?php echo $userData['age'] ?? ''; ?>"
       placeholder="Enter Age"
       required></div>

<button type="submit" name="update_profile" class="modal-btn">
    Save Changes
</button>        </form>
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
                <label>How can I help you today?</label>
                <textarea name="question" rows="4" placeholder="Type your question about jobs, exams, or preparation here..." required></textarea>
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

    // Close modal if user clicks outside of the modal box
    window.onclick = function(event) {
        let editModal = document.getElementById('editModal');
        let aiModal = document.getElementById('aiModal');
        
        if (event.target == editModal) {
            editModal.style.display = "none";
        }
        if (event.target == aiModal) {
            aiModal.style.display = "none";
        }
    }
</script>

</body>
</html>