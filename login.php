<!DOCTYPE html>
<?php
require_once 'config.php';


if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields";
    } else {
        $conn = getDBConnection();
        
        $stmt = $conn->prepare("SELECT id, full_name, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid email or password";
            }
        } else {
            $error = "Invalid email or password";
        }
        
        $stmt->close();
        $conn->close();
    }
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Nepal E-Tax Payment System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="main-header">
        <div class="header-top">
            <div class="container">
                <div class="gov-branding">
                    <div class="gov-title">
                        <span class="country-name">Government of Nepal</span>
                        <h1>Nepal E-Tax Payment System</h1>
                    </div>
                </div>
                <nav class="main-nav">
                    <a href="index.php">Home</a>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                </nav>
            </div>
        </div>
        <div class="header-banner">
            <div class="container">
                <p class="tagline"> Transparent & Efficient</p>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <div class="form-container">
                <div class="form-header">
                    <h2>Login to Your Account</h2>
                    <p>Access your tax payment dashboard</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form id="loginForm" method="POST" action="" novalidate>
                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" value="<?php echo $email ?? ''; ?>" required>
                        <span class="error-message" id="email_error">Please enter a valid email address</span>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password <span class="required">*</span></label>
                        <input type="password" id="password" name="password" required>
                        <span class="error-message" id="password_error">Please enter your password</span>
                    </div>
                    
                    <button type="submit" class="btn btn-submit">Login</button>
                </form>
                
                <div class="form-footer">
                    <p>Don't have an account? <a href="register.php">Register here</a></p>
                </div>
            </div>
        </div>
    </main>

    <footer class="main-footer">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2025 Nepal E-Tax Payment System. All Rights Reserved.</p>
                <p>A Government of Nepal Initiative (Managed by Inland Revenue Department (IRD))</p>
            </div>
        </div>
    </footer>

    <script src="validation.js"></script>
</body>
</html>