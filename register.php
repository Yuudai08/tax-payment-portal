<!DOCTYPE html>
<?php
require_once 'config.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $tax_id = sanitize($_POST['tax_id'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    
    if (empty($full_name)) {
        $errors[] = "Full name is required";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }
    
    if (empty($phone) || !preg_match('/^[0-9]{10,15}$/', $phone)) {
        $errors[] = "Valid phone number is required (10-15 digits)";
    }
    
    if (empty($address)) {
        $errors[] = "Address is required";
    }
    
    if (empty($tax_id) || !preg_match('/^[A-Z0-9]{8,12}$/', strtoupper($tax_id))) {
        $errors[] = "Valid PAN/VAT No. is required (8-12 alphanumeric characters)";
    }
    
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    if (empty($errors)) {
        $conn = getDBConnection();
        
        
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR tax_id = ?");
        $stmt->bind_param("ss", $email, $tax_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $errors[] = "An account with this email or PAN/VAT No. already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, address, tax_id, password) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $full_name, $email, $phone, $address, $tax_id, $hashed_password);
            
            if ($stmt->execute()) {
                $success = "Registration successful! You can now log in.";
            } else {
                $errors[] = "Registration failed. Please try again later.";
            }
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
    <title>Register - Nepal E-Tax Payment System</title>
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
                    <a href="index.php">Home</a> <a href="login.php">Login</a>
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
            <div class="form-container wide">
                <div class="form-header">
                    <h2>Create Taxpayer Account</h2>
                    <p>Register with your details to access online tax services</p>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo htmlspecialchars($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <p><?php echo htmlspecialchars($success); ?></p>
                        <p><a href="login.php">Click here to login</a></p>
                    </div>
                <?php else: ?>
                
                <form id="registerForm" method="POST" action="" novalidate>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name">Full Name <span class="required">*</span></label>
                            <input type="text" id="full_name" name="full_name" value="<?php echo $full_name ?? ''; ?>" required>
                            <span class="error-message" id="full_name_error">Full name is required</span>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address <span class="required">*</span></label>
                            <input type="email" id="email" name="email" value="<?php echo $email ?? ''; ?>" required>
                            <span class="error-message" id="email_error">Please enter a valid email address</span>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number <span class="required">*</span></label>
                            <input type="tel" id="phone" name="phone" value="<?php echo $phone ?? ''; ?>" placeholder="e.g. 98XXXXXXXX" required>
                            <span class="error-message" id="phone_error">Valid phone number is required (10-15 digits)</span>
                        </div>
                        <div class="form-group">
                            <label for="tax_id">PAN/VAT No. <span class="required">*</span></label>
                            <input type="text" id="tax_id" name="tax_id" value="<?php echo $tax_id ?? ''; ?>" placeholder="Enter PAN or VAT Registration Number" required>
                            <span class="error-message" id="tax_id_error">Valid PAN/VAT No. is required (8-12 alphanumeric characters)</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="address">Address <span class="required">*</span></label>
                        <input type="text" id="address" name="address" value="<?php echo $address ?? ''; ?>" required>
                        <span class="error-message" id="address_error">Address is required</span>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">Password <span class="required">*</span></label>
                            <input type="password" id="password" name="password" placeholder="Minimum 8 characters" required>
                            <span class="error-message" id="password_error">Password must be at least 8 characters</span>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">Confirm Password <span class="required">*</span></label>
                            <input type="password" id="confirm_password" name="confirm_password" required>
                            <span class="error-message" id="confirm_password_error">Passwords do not match</span>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-submit">Create Account</button>
                </form>
                
                <div class="form-footer">
                    <p>Already have an account? <a href="login.php">Login here</a></p>
                </div>
                
                <?php endif; ?>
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