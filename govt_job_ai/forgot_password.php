<?php
include "db.php";

$msg = "";
$msg_type = ""; // To switch between success (green) and error (red) alerts

if(isset($_POST['reset']))
{
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $newPassword = $_POST['password'];

    // Password Validation
    if(
        strlen($newPassword) < 8 ||
        !preg_match('/[A-Z]/', $newPassword) ||
        !preg_match('/[a-z]/', $newPassword) ||
        !preg_match('/[0-9]/', $newPassword) ||
        !preg_match('/[\W]/', $newPassword)
    ){
        $msg = "Password must have 8+ characters, including uppercase, lowercase, number, and a special character.";
        $msg_type = "danger";
    }
    else
    {
        // ✅ FIXED LOGIC: Only run DB checks and updates IF validation passes
        $password = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $check_user = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

        if(mysqli_num_rows($check_user) > 0)
        {
            $sql = "UPDATE users SET password='$password' WHERE username='$username'";
            if(mysqli_query($conn, $sql))
            {
                $msg = "Password Updated Successfully! You can now login.";
                $msg_type = "success";
            }
            else
            {
                $msg = "Error updating password. Try again.";
                $msg_type = "danger";
            }
        }
        else
        {
            $msg = "Username Not Found!";
            $msg_type = "danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password - GovAI Match</title>

<!-- Google Fonts & Font Awesome Icons -->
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
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    overflow: hidden;
    position: relative;
}

/* BACKGROUND EFFECTS */
.bg-image {
    position: absolute;
    top: 0; left: 0; width: 100%; height: 100%;
    background: url('images/bg.jpg') no-repeat center center;
    background-size: cover;
    z-index: 0;
    opacity: 0.15;
}

.bg-gradient {
    position: absolute; top: 0; left: 0; width: 100%; height: 100%;
    background: linear-gradient(135deg, rgba(37, 99, 235, 0.1) 0%, rgba(15, 23, 42, 0.05) 100%);
    z-index: 1;
}

/* AUTH CARD (Glassmorphism) */
.auth-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.8);
    border-radius: 24px;
    padding: 40px;
    width: 100%;
    max-width: 450px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    position: relative;
    z-index: 2;
    text-align: center;
}

.logo-box {
    background: #eef2ff;
    color: #3454f5;
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    margin: 0 auto 20px;
}

.auth-card h3 {
    font-size: 24px;
    color: #0f172a;
    font-weight: 700;
    margin-bottom: 8px;
}

.auth-card p {
    color: #64748b;
    font-size: 14px;
    margin-bottom: 30px;
}

/* ALERT MESSAGES */
.alert {
    padding: 12px 15px;
    border-radius: 12px;
    margin-bottom: 25px;
    font-size: 13px;
    font-weight: 500;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    text-align: left;
}
.alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
.alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

/* INPUT STYLES */
.input-group {
    position: relative;
    margin-bottom: 20px;
    text-align: left;
}

.input-group label {
    display: block;
    font-size: 13px;
    font-weight: 500;
    color: #475569;
    margin-bottom: 8px;
}

.input-box {
    position: relative;
    display: flex;
    align-items: center;
}

.icon-left {
    position: absolute;
    left: 15px;
    color: #94a3b8;
    font-size: 16px;
}

.icon-right {
    position: absolute;
    right: 15px;
    color: #94a3b8;
    font-size: 16px;
    cursor: pointer;
    transition: 0.2s;
}

.icon-right:hover {
    color: #3454f5;
}

.input-box input {
    width: 100%;
    height: 50px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 0 45px; /* space for both icons */
    font-size: 14px;
    color: #1e293b;
    outline: none;
    font-family: 'Poppins', sans-serif;
    transition: 0.3s;
}

.input-box input:focus {
    border-color: #3454f5;
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(52, 84, 245, 0.1);
}

/* BUTTONS */
.btn-primary {
    width: 100%;
    background: #3454f5;
    color: white;
    border: none;
    padding: 14px;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.btn-primary:hover { background: #1e3a8a; }

.btn-secondary {
    display: block;
    width: 100%;
    background: transparent;
    color: #64748b;
    border: 1px solid #e2e8f0;
    padding: 14px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: 0.3s;
}
.btn-secondary:hover { background: #f8fafc; color: #0f172a; border-color: #cbd5e1; }
</style>
</head>

<body>

<div class="bg-image"></div>
<div class="bg-gradient"></div>

<div class="auth-card">
    
    <div class="logo-box">
        <i class="fa-solid fa-unlock-keyhole"></i>
    </div>
    
    <h3>Reset Password</h3>
    <p>Enter your username and create a new secure password to regain access.</p>

    <?php if($msg != "") { ?>
        <div class="alert alert-<?php echo $msg_type; ?>">
            <i class="fa-solid <?php echo $msg_type == 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>" style="margin-top: 3px;"></i>
            <div><?php echo $msg; ?></div>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="input-group">
            <label>Username</label>
            <div class="input-box">
                <i class="fa-solid fa-user icon-left"></i>
                <input type="text" name="username" placeholder="Enter your username" required>
            </div>
        </div>

        <div class="input-group">
            <label>New Password</label>
            <div class="input-box">
                <i class="fa-solid fa-lock icon-left"></i>
                
                <input type="password" name="password" id="passwordField" 
                       placeholder="Enter new password"
                       pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W]).{8,}$" 
                       title="Minimum 8 characters, one uppercase, one lowercase, one number and one special character" required>
                
                <!-- ✅ EYE ICON FOR TOGGLE -->
                <i class="fa-regular fa-eye-slash icon-right" id="toggleEye" onclick="togglePassword()"></i>
            </div>
        </div>

        <button type="submit" name="reset" class="btn-primary">
            Update Password <i class="fa-solid fa-arrow-right"></i>
        </button>
        
        <a href="login.php" class="btn-secondary">
            Back to Login
        </a>

    </form>

</div>

<script>
    // ✅ JAVASCRIPT TO TOGGLE PASSWORD VISIBILITY
    function togglePassword() {
        const passwordInput = document.getElementById("passwordField");
        const eyeIcon = document.getElementById("toggleEye");
        
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            eyeIcon.classList.remove("fa-eye-slash");
            eyeIcon.classList.add("fa-eye");
            eyeIcon.style.color = "#3454f5"; // Turn blue when visible
        } else {
            passwordInput.type = "password";
            eyeIcon.classList.remove("fa-eye");
            eyeIcon.classList.add("fa-eye-slash");
            eyeIcon.style.color = "#94a3b8"; // Return to gray
        }
    }
</script>

</body>
</html>