<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GovAI Match Dashboard</title>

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

/* Sidebar Promo Card */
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
    position: absolute; top: 0; right: 0; width: 60%; height: 600px; background: url('images/bg.jpg') no-repeat right top; background-size: cover; z-index: 0; mask-image: linear-gradient(to left, rgba(0,0,0,1) 0%, rgba(0,0,0,0) 100%); -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,1) 0%, rgba(0,0,0,0) 100%); opacity: 0.8;
}

.bg-gradient-fade {
    position: absolute; top: 0; right: 0; width: 100%; height: 600px; background: linear-gradient(to bottom, transparent 40%, #f4f7fe 100%); z-index: 1;
}

/* HERO TEXT */
.hero-text { position: relative; z-index: 2; max-width: 600px; margin-bottom: 40px; }
.tag { display: inline-flex; align-items: center; gap: 6px; background: #eef2ff; color: #2563eb; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; margin-bottom: 20px; }
.hero-text h1 { font-size: 40px; color: #0f172a; line-height: 1.2; margin-bottom: 15px; }
.hero-text p { color: #475569; font-size: 16px; line-height: 1.6; }

/* MAIN FORM BOX */
.form-card {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,1);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.03);
    max-width: 750px;
    position: relative;
    z-index: 2;
    margin-bottom: 30px;
}

.form-header { display: flex; align-items: center; gap: 12px; margin-bottom: 25px; }
.form-header .icon-wrap { background: #eef2ff; color: #2563eb; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
.form-header h2 { font-size: 18px; color: #0f172a; }

.input-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
.input-box { display: flex; align-items: center; background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 0 15px; height: 55px; }
.input-box i { color: #94a3b8; margin-right: 10px; font-size: 18px; }
.input-box input, .input-box select { width: 100%; border: none; background: transparent; font-size: 14px; color: #333; outline: none; font-family: 'Poppins', sans-serif; }

.btn-primary { width: 100%; background: #3454f5; color: white; border: none; padding: 16px; border-radius: 12px; font-size: 15px; font-weight: 500; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; transition: 0.3s; }
.btn-primary:hover { background: #1e3a8a; }

/* AI ASSISTANT BOX */
.ai-card { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.03); position: relative; z-index: 2; margin-bottom: 30px; }
.ai-header { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; }
.ai-icon { background: #3454f5; color: white; width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
.ai-header h3 { font-size: 16px; color: #0f172a; margin-bottom: 2px; }
.ai-header p { font-size: 13px; color: #64748b; }

.ai-input-wrapper { position: relative; margin-bottom: 20px; }
.ai-input-wrapper input { width: 100%; height: 60px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 0 60px 0 20px; font-size: 14px; outline: none; font-family: 'Poppins', sans-serif; }
.btn-send { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: #3454f5; color: white; width: 40px; height: 40px; border-radius: 12px; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; }

.ai-chips { display: flex; gap: 12px; flex-wrap: wrap; }
.chip { background: white; border: 1px solid #e2e8f0; color: #475569; padding: 10px 16px; border-radius: 20px; font-size: 13px; display: flex; align-items: center; gap: 8px; cursor: pointer; transition: 0.2s; }
.chip i { color: #3454f5; }
.chip:hover { border-color: #3454f5; color: #3454f5; }

/* FEATURES CARDS */
.features-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; position: relative; z-index: 2; margin-bottom: 30px; }
.feature-card { background: white; border-radius: 16px; padding: 20px; display: flex; align-items: flex-start; gap: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
.f-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
.f-icon.blue { background: #eef2ff; color: #3454f5; }
.f-icon.green { background: #f0fdf4; color: #22c55e; }
.f-icon.purple { background: #faf5ff; color: #a855f7; }
.f-icon.yellow { background: #fefce8; color: #eab308; }
.feature-card h4 { font-size: 14px; color: #0f172a; margin-bottom: 4px; }
.feature-card p { font-size: 11px; color: #64748b; line-height: 1.5; }

/* MODAL LAYOUT */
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
.footer a { color: #94a3b8; text-decoration: none; margin: 0 10px; }

@media (max-width: 1024px) { .features-grid { grid-template-columns: repeat(2, 1fr); } .bg-image { width: 100%; } }
@media (max-width: 768px) { .sidebar { display: none; } .main { margin-left: 0; padding: 20px; } .input-grid { grid-template-columns: 1fr; } .features-grid { grid-template-columns: 1fr; } .topbar { flex-direction: column; align-items: flex-start; gap: 15px; } .top-actions { width: 100%; justify-content: space-between; } }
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
        <a href="index.php" class="active"><i class="fa-solid fa-table-cells-large"></i> Dashboard</a>
        <a href="view_jobs.php"><i class="fa-solid fa-magnifying-glass"></i> Find Jobs</a>
        <a href="saved_jobs.php"><i class="fa-solid fa-bookmark"></i> Saved Jobs</a>
        <a href="alerts.php"><i class="fa-solid fa-bell"></i> Alerts</a>
        <a href="profile.php"><i class="fa-regular fa-user"></i> My Profile</a>
        <a href="logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
    </div>

    <div class="sidebar-promo">
        <div class="icon-box"><i class="fa-solid fa-sparkles"></i></div>
        <h4>AI Powered Matching</h4>
        <p>Advanced AI algorithms to find the best government jobs for you.</p>
        <button onclick="openModal('aiModal')">Learn More &rarr;</button>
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
            <button class="btn-outline" onclick="openModal('aiModal')"><i class="fa-solid fa-sparkles"></i> Ask AI Assistant</button>
            <div class="notification"><i class="fa-regular fa-bell"></i></div>
            <div class="avatar"><?php echo strtoupper(substr($_SESSION['user'], 0, 1)); ?></div>
        </div>
    </div>

    <div class="hero-text">
        <div class="tag"><i class="fa-solid fa-sparkles"></i> AI POWERED</div>
        <h1>AI Government Job<br>Recommendation System</h1>
        <p>Find the best government job opportunities<br>that match your skills and aspirations.</p>
    </div>

    <div class="form-card">
        <div class="form-header">
            <div class="icon-wrap"><i class="fa-solid fa-magnifying-glass"></i></div>
            <h2>Find Government Jobs</h2>
        </div>

        <form action="check_jobs.php" method="POST">
            <div class="input-grid">
                
                <div class="input-box">
                    <i class="fa-regular fa-calendar"></i>
                    <input type="number" name="age" placeholder="Enter Your Age" min="18" max="60" required>
                </div>

                <div class="input-box">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <select name="qualification" required>
                        <option value="" disabled selected>Select Qualification</option>
                        <option value="PUC">PUC</option>
                        <option value="Degree">Degree</option>
                        <option value="BCA">BCA</option>
                    </select>
                </div>

                <div class="input-box">
                    <i class="fa-solid fa-border-all"></i>
                    <select name="category" required>
                        <option value="" disabled selected>Select Category</option>
                        <option value="General">General</option>
                        <option value="OBC">OBC</option>
                        <option value="SC">SC</option>
                        <option value="ST">ST</option>
                    </select>
                </div>

                <div class="input-box">
                    <i class="fa-solid fa-location-dot"></i>
                    <select name="state" required>
                        <option value="" disabled selected>Select State</option>
                        <option value="Karnataka">Karnataka</option>
                        <option value="Tamil Nadu">Tamil Nadu</option>
                        <option value="Kerala">Kerala</option>
                        <option value="Telangana">Telangana</option>
                        <option value="All India">All India</option>
                    </select>
                </div>

            </div>

            <button type="submit" class="btn-primary">
                Search Recommended Jobs &rarr;
            </button>
        </form>
    </div>

    <div class="ai-card">
        <div class="ai-header">
            <div class="ai-icon"><i class="fa-solid fa-robot"></i></div>
            <div>
                <h3>AI Assistant</h3>
                <p>Ask me anything about government jobs, exams, preparation and more.</p>
            </div>
        </div>

        <form action="groq_chat.php" method="POST" target="_blank">
            <div class="ai-input-wrapper">
                <input type="text" id="ai-input" name="question" placeholder="Type your question here..." required>
                <button type="submit" name="ask" class="btn-send"><i class="fa-solid fa-paper-plane"></i></button>
            </div>
        </form>

        <div class="ai-chips">
            <div class="chip" onclick="fillAI('Best jobs for graduates')"><i class="fa-solid fa-graduation-cap"></i> Best jobs for graduates</div>
            <div class="chip" onclick="fillAI('Upcoming SSC exams')"><i class="fa-regular fa-calendar"></i> Upcoming SSC exams</div>
            <div class="chip" onclick="fillAI('UPSC preparation tips')"><i class="fa-solid fa-book-open"></i> UPSC preparation tips</div>
            <div class="chip" onclick="fillAI('Top jobs in my state')"><i class="fa-solid fa-location-dot"></i> Top jobs in my state</div>
        </div>
    </div>

    <div class="features-grid">
        <div class="feature-card">
            <div class="f-icon blue"><i class="fa-solid fa-bullseye"></i></div>
            <div>
                <h4>Smart Matching</h4>
                <p>AI matches jobs based on your profile and preferences.</p>
            </div>
        </div>
        <div class="feature-card">
            <div class="f-icon green"><i class="fa-solid fa-shield-check"></i></div>
            <div>
                <h4>Secure & Reliable</h4>
                <p>Your data is secure with enterprise-grade security.</p>
            </div>
        </div>
        <div class="feature-card">
            <div class="f-icon purple"><i class="fa-solid fa-chart-column"></i></div>
            <div>
                <h4>Accurate Results</h4>
                <p>Get accurate job matches relevant to your goals.</p>
            </div>
        </div>
        <div class="feature-card">
            <div class="f-icon yellow"><i class="fa-solid fa-building-columns"></i></div>
            <div>
                <h4>All Government Jobs</h4>
                <p>Explore central & state government opportunities.</p>
            </div>
        </div>
    </div>

    <div class="footer">
        &copy; 2026 GovAI Match. All rights reserved. &middot; <a href="#">Privacy Policy</a> &middot; <a href="#">Terms of Service</a>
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
                <label>Do you have a question about upcoming exam procedures?</label>
                <textarea name="question" rows="4" placeholder="e.g., Provide a study plan for the KEA Senior Assistant exam..." required></textarea>
            </div>
            <button type="submit" name="ask" class="modal-btn">Ask AI</button>
        </form>
    </div>
</div>

<script>
    function fillAI(text) {
        document.getElementById('ai-input').value = text;
    }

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