<!DOCTYPE html>
<?php require_once 'config.php'; ?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nepal E-Tax Payment System</title>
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
                    <?php if (isLoggedIn()): ?>
                        <a href="dashboard.php">Dashboard</a>
                        <a href="logout.php">Logout</a>
                    <?php else: ?>
                        <a href="login.php">Login</a>
                        <a href="register.php">Register</a>
                    <?php endif; ?>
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
            <section class="hero-section">
                <div class="hero-content">
                    <h2>Welcome to the Nepal E-Tax Payment System</h2>
                    <p>Your trusted platform for convenient tax payments. File and pay your taxes online with confidence.</p>
                    <?php if (!isLoggedIn()): ?>
                        <div class="hero-actions">
                            <a href="register.php" class="btn btn-primary">Register Now</a>
                            <a href="login.php" class="btn btn-secondary">Login to Pay</a>
                        </div>
                    <?php else: ?>
                        <div class="hero-actions">
                            <a href="pay-tax.php" class="btn btn-primary">Pay Tax Now</a>
                            <a href="dashboard.php" class="btn btn-secondary">View Dashboard</a>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <section class="services-section">
                <h3>Our Services</h3>
                <div class="services-grid">
                    <div class="service-card">
                        <h4>Online Tax Payment</h4>
                        <p>Pay your taxes from anywhere, anytime using multiple payment methods.</p>
                    </div>
                    <div class="service-card">
                        <h4>Payment History</h4>
                        <p>Track all your tax payments and maintain complete records for your reference.</p>
                    </div>
                </div>
            </section>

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
</body>
</html>