<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include "db.php";
$user = $_SESSION['user'];

// Get search values from the URL (if the search button was clicked)
$search_title = isset($_GET['search_title']) ? mysqli_real_escape_string($conn, $_GET['search_title']) : '';
$search_category = isset($_GET['search_category']) ? mysqli_real_escape_string($conn, $_GET['search_category']) : '';
$search_state = isset($_GET['search_state']) ? mysqli_real_escape_string($conn, $_GET['search_state']) : '';

// ✅ FIXED: Base query now selects ALL jobs so users can explore the database freely!
$query = "SELECT * FROM jobs WHERE 1=1"; 

// Apply filters ONLY if the user typed something into the search bar
if(!empty($search_title)) {
    $query .= " AND job_name LIKE '%$search_title%'";
}
if(!empty($search_category)) {
    $query .= " AND category = '$search_category'";
}
if(!empty($search_state)) {
    $query .= " AND state = '$search_state'";
}

$query .= " ORDER BY id DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Government Jobs - GovAI Match</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Poppins', sans-serif; background-color: #f4f7fe; color: #1e293b; overflow-x: hidden; }

/* SIDEBAR */
.sidebar { width: 280px; height: 100vh; background: linear-gradient(180deg, #071333, #0b225c); position: fixed; left: 0; top: 0; padding: 30px 20px; display: flex; flex-direction: column; z-index: 100; }
.logo { color: white; margin-bottom: 40px; padding-left: 10px; display: flex; align-items: center; gap: 12px; }
.logo-icon { background: white; color: #0b225c; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-size: 20px; }
.logo h2 { font-size: 22px; font-weight: 600; }
.logo p { font-size: 11px; opacity: 0.7; margin-top: 2px; }
.nav-links { flex-grow: 1; }
.sidebar a { display: flex; align-items: center; gap: 15px; color: #a0aec0; text-decoration: none; padding: 14px 20px; border-radius: 12px; margin-bottom: 8px; transition: 0.3s; font-size: 15px; font-weight: 500; }
.sidebar a:hover, .sidebar a.active { background: #2563eb; color: white; }

.sidebar-promo { background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 16px; padding: 20px; color: white; margin-top: auto; }
.sidebar-promo .icon-box { background: rgba(255, 215, 0, 0.2); color: #ffd700; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 12px; }
.sidebar-promo h4 { font-size: 14px; margin-bottom: 8px; }
.sidebar-promo p { font-size: 12px; color: #a0aec0; line-height: 1.5; margin-bottom: 15px; }
.sidebar-promo button { width: 100%; background: rgba(255, 255, 255, 0.1); color: white; border: none; padding: 10px; border-radius: 8px; font-size: 13px; cursor: pointer; transition: 0.3s; }
.sidebar-promo button:hover { background: rgba(255, 255, 255, 0.2); }

/* MAIN CONTENT */
.main { margin-left: 280px; padding: 30px 40px; position: relative; min-height: 100vh; }
.topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; position: relative; z-index: 10; }
.greeting { display: flex; align-items: center; gap: 10px; font-weight: 500; color: #475569; }
.top-actions { display: flex; align-items: center; gap: 20px; }
.btn-outline { background: white; color: #0f172a; border: 1px solid #e2e8f0; padding: 10px 20px; border-radius: 30px; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 8px; cursor: pointer; box-shadow: 0 2px 4px rgba(0,0,0,0.02); transition: 0.3s; }
.btn-outline:hover { border-color: #3454f5; color: #3454f5; }
.btn-outline i { color: #2563eb; }
.notification { background: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #64748b; border: 1px solid #e2e8f0; cursor: pointer; position: relative; }
.notification::after { content: ''; position: absolute; top: 10px; right: 12px; width: 6px; height: 6px; background: #ef4444; border-radius: 50%; }
.avatar { background: #2563eb; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; cursor: pointer; }

/* HERO BACKGROUND FADE */
.bg-image { position: absolute; top: 0; right: 0; width: 60%; height: 600px; background: url('images/bg.jpg') no-repeat right top; background-size: cover; background-position: center; z-index: 0; mask-image: linear-gradient(to left, rgba(0,0,0,1) 0%, rgba(0,0,0,0) 100%); -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,1) 0%, rgba(0,0,0,0) 100%); opacity: 0.8; }
.bg-gradient-fade { position: absolute; top: 0; right: 0; width: 100%; height: 600px; background: linear-gradient(to bottom, transparent 40%, #f4f7fe 100%); z-index: 1; }

.hero-text { position: relative; z-index: 2; max-width: 600px; margin-bottom: 30px; }
.tag { display: inline-flex; align-items: center; gap: 6px; background: #eef2ff; color: #2563eb; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; margin-bottom: 20px; }
.hero-text h1 { font-size: 40px; color: #0f172a; line-height: 1.2; margin-bottom: 15px; }

/* INLINE SEARCH BAR */
.search-container { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,1); border-radius: 16px; padding: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.03); margin-bottom: 40px; position: relative; z-index: 2; }
.inline-search-form { display: flex; gap: 15px; align-items: center; width: 100%; }
.search-input-group { flex: 1; display: flex; align-items: center; background: #f8fafc; border-radius: 12px; padding: 0 15px; border: 1px solid #e2e8f0; transition: 0.3s; }
.search-input-group:focus-within { border-color: #2563eb; background: white; }
.search-input-group i { color: #94a3b8; font-size: 16px; margin-right: 8px; }
.search-input-group input, .search-input-group select { width: 100%; padding: 14px 0; border: none; background: transparent; font-size: 14px; color: #333; outline: none; font-family: 'Poppins', sans-serif; cursor: pointer; }
.search-btn { padding: 14px 25px; border: none; border-radius: 12px; background: #3454f5; color: white; font-size: 15px; font-weight: 600; cursor: pointer; transition: 0.3s; white-space: nowrap; }
.search-btn:hover { background: #1e3a8a; }

/* JOBS GRID & CARDS */
.jobs-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; position: relative; z-index: 2; margin-bottom: 40px; }
.job-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,1); border-radius: 20px; padding: 25px; box-shadow: 0 10px 40px rgba(0,0,0,0.03); transition: transform 0.2s, box-shadow 0.2s; }
.job-card:hover { transform: translateY(-5px); box-shadow: 0 15px 45px rgba(0,0,0,0.06); }
.card-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px; }
.job-logo { width: 50px; height: 50px; border-radius: 12px; background: #eef2ff; color: #3454f5; display: flex; align-items: center; justify-content: center; font-size: 22px; }
.bookmark-icon a { color: #94a3b8; font-size: 20px; transition: 0.2s; text-decoration: none; }
.bookmark-icon a:hover { color: #3454f5; }
.job-card h2 { font-size: 20px; color: #0f172a; margin-bottom: 15px; line-height: 1.3; }
.job-details { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px; }
.detail-item { font-size: 13px; color: #475569; display: flex; align-items: center; gap: 8px; }
.detail-item i { color: #94a3b8; width: 14px; text-align: center; }
.apply-btn { width: 100%; background: #3454f5; color: white; border: none; padding: 14px; border-radius: 12px; font-size: 14px; font-weight: 500; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: 0.3s; }
.apply-btn:hover { background: #1e3a8a; }

/* EMPTY STATE */
.no-jobs { background: white; padding: 60px 30px; border-radius: 20px; text-align: center; color: #64748b; font-size: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); position: relative; z-index: 2; grid-column: 1 / -1; }
.no-jobs i { font-size: 40px; color: #cbd5e1; margin-bottom: 15px; display: block; }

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

.footer { text-align: center; color: #94a3b8; font-size: 12px; position: relative; z-index: 2; padding: 20px 0; }

@media(max-width: 1200px){ .jobs-grid { grid-template-columns: 1fr 1fr; } }
@media (max-width: 900px) { .inline-search-form { flex-wrap: wrap; } .search-input-group { flex: 1 1 45%; } .search-btn { flex: 1 1 100%; } }
@media (max-width: 768px) { .sidebar { display: none; } .main { margin-left: 0; padding: 20px; } .jobs-grid { grid-template-columns: 1fr; } .topbar { flex-direction: column; align-items: flex-start; gap: 15px; } .top-actions { width: 100%; justify-content: space-between; } .bg-image { width: 100%; } .inline-search-form { flex-direction: column; } .search-input-group { width: 100%; } }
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
        <a href="view_jobs.php" class="active"><i class="fa-solid fa-magnifying-glass"></i> Find Jobs</a>
        <a href="saved_jobs.php"><i class="fa-solid fa-bookmark"></i> Saved Jobs</a>
        <a href="alerts.php"><i class="fa-regular fa-bell"></i> Alerts</a>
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
        <div class="tag"><i class="fa-solid fa-magnifying-glass"></i> EXPLORE</div>
        <h1>All Government Jobs</h1>
        <p>Explore and apply for the latest central and state government job opportunities from across India.</p>
    </div>

    <div class="search-container">
        <form class="inline-search-form" action="" method="GET">
            
            <div class="search-input-group" style="flex: 2;">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search_title" placeholder="Search by Job Title (e.g., Assistant)..." value="<?php echo htmlspecialchars($search_title); ?>">
            </div>

            <div class="search-input-group">
                <i class="fa-solid fa-layer-group"></i>
                <select name="search_category">
                    <option value="" <?php if($search_category == '') echo 'selected'; ?>>All Categories</option>
                    <option value="General" <?php if($search_category == 'General') echo 'selected'; ?>>General</option>
                    <option value="OBC" <?php if($search_category == 'OBC') echo 'selected'; ?>>OBC</option>
                    <option value="SC" <?php if($search_category == 'SC') echo 'selected'; ?>>SC</option>
                    <option value="ST" <?php if($search_category == 'ST') echo 'selected'; ?>>ST</option>
                </select>
            </div>

            <div class="search-input-group">
                <i class="fa-solid fa-location-dot"></i>
                <select name="search_state">
                    <option value="" <?php if($search_state == '') echo 'selected'; ?>>All States</option>
                    <option value="Karnataka" <?php if($search_state == 'Karnataka') echo 'selected'; ?>>Karnataka</option>
                    <option value="Tamil Nadu" <?php if($search_state == 'Tamil Nadu') echo 'selected'; ?>>Tamil Nadu</option>
                    <option value="Kerala" <?php if($search_state == 'Kerala') echo 'selected'; ?>>Kerala</option>
                    <option value="All India" <?php if($search_state == 'All India') echo 'selected'; ?>>All India</option>
                </select>
            </div>

            <button type="submit" class="search-btn">
                Search Jobs
            </button>
            <a href="view_jobs.php" class="btn btn-outline" style="border:none; box-shadow:none; font-size:13px; text-decoration:none;">Clear</a>

        </form>
    </div>

    <?php if(mysqli_num_rows($result) > 0){ ?>
    <div class="jobs-grid">
        <?php while($row = mysqli_fetch_assoc($result)){ ?>
        
        <div class="job-card">
            <div class="card-header">
                <div class="job-logo">
                    <i class="fa-solid fa-building"></i>
                </div>
                <div class="bookmark-icon">
                    <a href="save_job.php?id=<?php echo urlencode($row['id']); ?>" title="Save Job">
                        <i class="fa-regular fa-bookmark"></i>
                    </a>
                </div>
            </div>

            <h2><?php echo htmlspecialchars($row['job_name']); ?></h2>

            <div class="job-details">
                <div class="detail-item">
                    <i class="fa-solid fa-location-dot"></i>
                    <?php echo htmlspecialchars($row['state']); ?>
                </div>
                <div class="detail-item">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <?php echo htmlspecialchars($row['qualification']); ?>
                </div>
                <div class="detail-item">
                    <i class="fa-solid fa-folder"></i>
                    <?php echo htmlspecialchars($row['category']); ?>
                </div>
                <div class="detail-item">
                    <i class="fa-solid fa-user"></i>
                    Max Age: <?php echo htmlspecialchars($row['age_limit']); ?>
                </div>
                <div class="detail-item">
                    <i class="fa-solid fa-chart-column"></i>
                    Vacancies: <?php echo htmlspecialchars($row['vacancy']); ?>
                </div>
                <div class="detail-item">
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                    Fees: <?php echo htmlspecialchars($row['fees']); ?>
                </div>
            </div>

            <div class="detail-item" style="margin-bottom: 20px; color: #3454f5; font-weight: 500;">
                <i class="fa-regular fa-calendar" style="color: #3454f5;"></i>
                Deadline: <?php echo htmlspecialchars($row['last_date']); ?>
            </div>

            <a href="<?php echo htmlspecialchars(!empty($row['link']) ? $row['link'] : '#'); ?>" target="_blank" style="text-decoration: none;">
                <button class="apply-btn">
                    Apply Now &rarr;
                </button>
            </a>
        </div>

        <?php } ?>
    </div>
    
    <?php } else { ?>
        
    <div class="no-jobs">
        <i class="fa-regular fa-folder-open"></i>
        <p>No jobs found matching your search. Please adjust your filters.</p>
        <a href="view_jobs.php" style="display:inline-block; margin-top:10px; color:#3454f5; text-decoration:none; font-weight:500;">Clear Filters</a>
    </div>

    <?php } ?>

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
                <label>Do you have a question about these job listings?</label>
                <textarea name="question" rows="4" placeholder="e.g., Which of these jobs are best for a BCA graduate?" required></textarea>
            </div>
            <button type="submit" name="ask" class="modal-btn" onclick="closeModal('aiModal')">Ask AI</button>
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
        let aiModal = document.getElementById('aiModal');
        if (event.target == aiModal) {
            aiModal.style.display = "none";
        }
    }
</script>

</body>
</html>