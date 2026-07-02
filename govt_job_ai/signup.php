<?php
include "db.php";

$msg = "";
$msg_type = ""; // Used to switch between red (error) and green (success) alerts

if(isset($_POST['signup'])){
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // ✅ SAFETY CHECK: Look in the database to see if the username already exists
    $check_query = "SELECT * FROM users WHERE username='$user'";
    $check_result = mysqli_query($conn, $check_query);

    if(mysqli_num_rows($check_result) > 0) {
        // The username exists! Show a warning message instead of crashing.
        $msg = "Username already taken! Please choose another.";
        $msg_type = "danger"; // Red alert
    } else {
        // The username is free! Go ahead and create the account.
        $sql = "INSERT INTO users (username, email, password) VALUES ('$user', '$email', '$pass')";
        
        if(mysqli_query($conn, $sql)){
            $msg = "Account created successfully! <a href='login.php' class='fw-bold' style='color: #0b225c; text-decoration: underline;'>Login here</a>";
            $msg_type = "success"; // Green alert
        } else {
            $msg = "Error: " . mysqli_error($conn);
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
    <title>GovAI Match - Create Account</title>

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

        /* HD Blur Overlay */
        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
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
            line-height: 1.6;
        }

        /* Glassmorphism Card */
        .signup-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            margin: 0 auto;
        }

        .signup-card h2 {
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

        .input-group-custom {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 5px 15px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            transition: 0.3s;
            position: relative;
        }

        .input-group-custom:focus-within {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .input-group-custom i {
            color: #94a3b8;
            font-size: 18px;
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }

        .input-group-custom input {
            border: none;
            padding: 12px 0;
            width: 100%;
            outline: none;
            font-size: 15px;
            background: transparent;
        }

        /* Eye Icon Style */
        .icon-right {
            position: absolute;
            right: 15px;
            color: #94a3b8;
            font-size: 16px;
            cursor: pointer;
            transition: 0.2s;
        }
        .icon-right:hover {
            color: #2563eb;
        }

        .password-note {
            color: #64748b;
            font-size: 12px;
            margin-top: -15px;
            margin-bottom: 20px;
            padding-left: 5px;
        }

        .btn-signup {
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

        .btn-signup:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.3);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #64748b;
        }

        .login-link a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }

        /* Features Section */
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
            .signup-card { padding: 30px 20px; }
        }
    </style>
</head>

<body>

    <div class="main-container">
        
        <div class="logo-section">
            <h1><i class="fa-solid fa-binoculars"></i> GovAI Match</h1>
            <p>Smart AI recommendations for government jobs <br class="d-none d-md-block"> tailored to your skills and aspirations.</p>
        </div>

        <div class="signup-card">
            <h2>Create Account</h2>
            <p class="subtitle">Join thousands of aspirants finding their dream career</p>

            <?php if($msg != ""){ ?>
                <div class="alert alert-<?php echo $msg_type; ?> py-2 text-center" style="border-radius: 10px; font-size: 14px;">
                    <i class="fa-solid <?php echo $msg_type == 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'; ?> me-2"></i> 
                    <?php echo $msg; ?>
                </div>
            <?php } ?>

            <form method="POST" action="">
                <div class="input-group-custom">
                    <i class="fa-regular fa-user"></i>
                    <input type="text" name="username" placeholder="Choose Username" required>
                </div>

                <div class="input-group-custom">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>

                <div class="input-group-custom" style="padding-right: 40px;">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" id="passwordField" placeholder="Strong Password" 
                           pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[@#$%^&+=!]).{8,}" required>
                    
                    <!-- ✅ EYE ICON FOR TOGGLE -->
                    <i class="fa-regular fa-eye-slash icon-right" id="toggleEye" onclick="togglePassword()"></i>
                </div>
                <div class="password-note">
                    Must include uppercase, lowercase, number & symbol (Min. 8 chars).
                </div>

                <button type="submit" name="signup" class="btn-signup">
                    Get Started <i class="fa-solid fa-arrow-right ms-2"></i>
                </button>
            </form>

            <div class="login-link">
                Already have an account? <a href="login.php">Sign In</a>
            </div>
        </div>

        <div class="features-row">
            <div class="feature-item">
                <i class="fa-solid fa-wand-magic-sparkles"></i>
                <h4>AI Matching</h4>
                <p>Personalized job alerts</p>
            </div>
            <div class="feature-item">
                <i class="fa-solid fa-shield-halved"></i>
                <h4>Secure</h4>
                <p>Encrypted data storage</p>
            </div>
            <div class="feature-item">
                <i class="fa-solid fa-building-columns"></i>
                <h4>Gov Opportunities</h4>
                <p>State & Central listings</p>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ✅ JAVASCRIPT TO TOGGLE PASSWORD VISIBILITY
        function togglePassword() {
            const passwordInput = document.getElementById("passwordField");
            const eyeIcon = document.getElementById("toggleEye");
            
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");
                eyeIcon.style.color = "#2563eb"; // Turn blue when visible
            } else {
                passwordInput.type = "password";
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");
                eyeIcon.style.color = "#94a3b8"; // Return to original color
            }
        }
    </script>
</body>
</html>