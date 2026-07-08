<!DOCTYPE html>
<?php
require_once 'config.php';
requireLogin();

$payment_id = intval($_GET['id'] ?? 0);

if (!$payment_id) {
    header("Location: dashboard.php");
    exit();
}

$conn = getDBConnection();


$stmt = $conn->prepare("SELECT p.*, u.full_name, u.email, u.tax_id, u.phone, u.address
                        FROM tax_payments p
                        JOIN users u ON p.user_id = u.id
                        WHERE p.id = ? AND p.user_id = ?");
$stmt->bind_param("ii", $payment_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: dashboard.php");
    exit();
}

$payment = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Confirmation - Nepal E-Tax Payment System</title>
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
                    <a href="dashboard.php">Dashboard</a>
                    <a href="logout.php">Logout</a>
                </nav>
            </div>
        </div>
        <div class="header-banner">
            <div class="container">
                <p class="tagline">Transparent & Efficient</p>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <div class="receipt-container">
                <div class="receipt-header">
                    <h2>Payment Confirmation</h2>
                    <p>Official Tax Payment Receipt</p>
                </div>
                
                <div class="receipt-body">
                    <div class="receipt-success">
                        
                        <h3>Payment Successful!</h3>
                        <p style="color: #666; margin-top: 5px;">Your tax payment has been processed successfully.</p>
                    </div>
                    
                    <div class="receipt-details">
                        <div class="receipt-row">
                            <span class="receipt-label">Transaction ID</span>
                            <span class="receipt-value"><?php echo htmlspecialchars($payment['transaction_id']); ?></span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label">Payment Date</span>
                            <span class="receipt-value"><?php echo date('F d, Y - h:i A', strtotime($payment['payment_date'])); ?></span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label">Taxpayer Name</span>
                            <span class="receipt-value"><?php echo htmlspecialchars($payment['full_name']); ?></span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label">PAN/VAT No.</span>
                            <span class="receipt-value"><?php echo htmlspecialchars($payment['tax_id']); ?></span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label">Email</span>
                            <span class="receipt-value"><?php echo htmlspecialchars($payment['email']); ?></span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label">Tax Type</span>
                            <span class="receipt-value"><?php echo htmlspecialchars($payment['tax_type']); ?></span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label">Tax Year</span>
                            <span class="receipt-value"><?php echo htmlspecialchars($payment['tax_year']); ?></span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label">Payment Method</span>
                            <span class="receipt-value"><?php echo htmlspecialchars($payment['payment_method']); ?></span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label">Status</span>
                            <span class="receipt-value"><span class="status-badge status-completed"><?php echo htmlspecialchars($payment['status']); ?></span></span>
                        </div>
                        <div class="receipt-row total">
                            <span class="receipt-label">Amount Paid</span>
                            <span class="receipt-value" style="font-size: 18px; color: #1a365d;"><?php echo formatCurrency($payment['amount']); ?></span>
                        </div>
                    </div>
                    
                    <div class="receipt-actions">
                        <a href="pay-tax.php" class="btn btn-primary">Make Another Payment</a>
                        <a href="dashboard.php" class="btn btn-secondary" style="border-color: #1a365d; color: #1a365d;">Go to Dashboard</a>
                    </div>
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
</body>
</html>