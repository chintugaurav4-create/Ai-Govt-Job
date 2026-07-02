<?php
session_start();
include "db.php";

$error = "";

if(isset($_POST['login'])){
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");
    $row = mysqli_fetch_assoc($res);

    if($row && password_verify($pass, $row['password'])){
        
        $_SESSION['user'] = $user;
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GovAI Match Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
            min-height: 100vh;
            background: url('images/bg.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        /* Overlay to make text readable against background */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(3px);
            z-index: 1;
        }

        .main-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 1200px;
            padding: 20px;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-section h1 {
            font-size: 52px;
            color: #0b225c;
            font-weight: 700;
        }

        .logo-section p {
            color: #334155;
            font-size: 18px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            max-width: 480px;
            margin: 0 auto;
        }

        .login-card h2 {
            text-align: center;
            color: #0b225c;
            font-size: 36px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 30px;
            font-size: 15px;
        }

        .input-group {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 5px 15px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .input-group i {
            color: #94a3b8;
            font-size: 18px;
            margin-right: 12px;
        }

        .input-group input {
            border: none;
            padding: 12px 0;
            width: 100%;
            outline: none;
            font-size: 15px;
            background: transparent;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb, #0b225c);
            color: white;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.3);
        }

        .btn-gov {
            margin-top: 15px;
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: white;
            color: #475569;
            font-size: 15px;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .signup-link {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #64748b;
        }

        .signup-link a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }

        .features-row {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 50px;
            flex-wrap: wrap;
        }

        .feature-item {
            background: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 16px;
            width: 220px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .feature-item i {
            font-size: 24px;
            color: #2563eb;
            margin-bottom: 12px;
        }

        .feature-item h4 {
            font-size: 14px;
            color: #0b225c;
            margin-bottom: 5px;
        }

        .feature-item p {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 0;
        }

        @media (max-width: 768px) {
            .features-row { display: none; }
            .logo-section h1 { font-size: 38px; }
        }
    </style>
</head>

<body>

    <div class="main-container">
        
        <div class="logo-section">
            <h1><i class="fa-solid fa-binoculars"></i> GovAI Match</h1>
            <p>Smart AI recommendations for your future government career</p>
        </div>

        <div class="login-card">
            <h2>Welcome Back</h2>
            <p class="subtitle">Sign in to access personalized job alerts</p>

            <?php if($error != ""){ ?>
                <div class="alert alert-danger py-2 text-center" style="border-radius: 10px; font-size: 14px;">
                    <i class="fa-solid fa-circle-exclamation me-2"></i> <?php echo $error; ?>
                </div>
            <?php } ?>

            <form method="POST" action="" id="loginForm">
                <div class="input-group">
                    <i class="fa-regular fa-user"></i>
                    <!-- Ensure the inputs are EMPTY on load -->
                    <input type="text" id="username" name="username" placeholder="Username" required>
                </div>
                
                <div class="input-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Password" required>

                    <i class="fa-solid fa-eye"
                       id="togglePassword"
                       onclick="togglePassword()"
                       style="cursor:pointer;color:#94a3b8;">
                    </i>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mb-4 px-1" style="font-size: 13px;">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                        <label class="form-check-label text-secondary" for="remember">Remember me</label>
                    </div>
                    <a href="forgot_password.php" class="text-decoration-none" style="color: #2563eb;">
                        Forgot Password?
                    </a>                
                </div>

                <button type="submit" name="login" class="btn-login">
                    Sign In <i class="fa-solid fa-arrow-right ms-2"></i>
                </button>
            </form>

            <button class="btn-gov">
                <i class="fa-solid fa-shield-halved text-primary"></i>
                Continue with Government ID
            </button>

            <div class="signup-link">
                Don't have an account? <a href="signup.php">Create Account</a>
            </div>
        </div>

        <div class="features-row">
            <div class="feature-item">
                <i class="fa-solid fa-wand-magic-sparkles"></i>
                <h4>AI Matching</h4>
                <p>Tailored specifically for you</p>
            </div>
            <div class="feature-item">
                <i class="fa-solid fa-shield-check"></i>
                <h4>Secure</h4>
                <p>Protected user data</p>
            </div>
            <div class="feature-item">
                <i class="fa-solid fa-bullseye"></i>
                <h4>Accurate</h4>
                <p>Precise job recommendations</p>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Eye Toggle Logic
function togglePassword() {
    var password = document.getElementById("password");
    var eye = document.getElementById("togglePassword");
    if (password.type === "password") {
        password.type = "text";
        eye.classList.remove("fa-eye");
        eye.classList.add("fa-eye-slash");
    } else {
        password.type = "password";
        eye.classList.remove("fa-eye-slash");
        eye.classList.add("fa-eye");
    }
}

// Custom "Remember Me" Auto-Fill Logic
document.addEventListener("DOMContentLoaded", function() {
    const userField = document.getElementById('username');
    const passField = document.getElementById('password');
    const rememberCheck = document.getElementById('remember');
    const form = document.getElementById('loginForm');

    // 1. When the user types something in the username box
    userField.addEventListener('input', function() {
        // Check if what they typed matches the saved username
        if (this.value !== "" && this.value === localStorage.getItem('govai_saved_user')) {
            // If it matches, magically drop the saved password in!
            passField.value = localStorage.getItem('govai_saved_pass');
            rememberCheck.checked = true; // Check the box automatically
        }
    });

    // 2. When the user clicks "Sign In"
    form.addEventListener('submit', function() {
        if (rememberCheck.checked) {
            // Save the data to the browser storage
            localStorage.setItem('govai_saved_user', userField.value);
            localStorage.setItem('govai_saved_pass', passField.value);
        } else {
            // If unchecked, delete the saved data
            localStorage.removeItem('govai_saved_user');
            localStorage.removeItem('govai_saved_pass');
        }
    });
});
</script>
</body>
</html>