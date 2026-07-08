<!DOCTYPE html>
<?php
require_once 'config.php';
requireLogin();

$conn = getDBConnection();


$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();


$stmt = $conn->prepare("SELECT COUNT(*) as total_payments, COALESCE(SUM(amount), 0) as total_amount FROM tax_payments WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();
$stmt->close();


$stmt = $conn->prepare("SELECT * FROM tax_payments WHERE user_id = ? ORDER BY payment_date DESC LIMIT 10");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$payments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$conn->close();
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Nepal E-Tax Payment System</title>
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
                    <a href="pay-tax.php">Pay Tax</a>
                    <a href="logout.php">Logout</a>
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
            <div class="dashboard-header">
                <h2>Welcome, <?php echo htmlspecialchars($user['full_name']); ?></h2>
                <a href="pay-tax.php" class="btn btn-primary">+ Pay New Tax</a>
            </div>
            
            <div class="user-info">
                <h3>Your Profile Information</h3>
                <div class="user-details">
                    <p><strong>PAN/VAT No.:</strong> <?php echo htmlspecialchars($user['tax_id']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
                </div>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h4>Total Payments</h4>
                    <div class="stat-value"><?php echo $stats['total_payments']; ?></div>
                </div>
                <div class="stat-card highlight">
                    <h4>Total Amount Paid</h4>
                    <div class="stat-value"><?php echo formatCurrency($stats['total_amount']); ?></div>
                </div>
                <div class="stat-card">
                    <h4>Account Status</h4>
                    <div class="stat-value" style="color: #2d7d46; font-size: 20px;">Active</div>
                </div>
            </div>
            
            <div class="table-container">
                <div class="table-header">
                    <h3>Recent Payment History</h3>
                </div>
                
                <?php if (count($payments) > 0): ?>
                <div style="overflow-x: auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Transaction ID</th>
                                <th>Tax Type</th>
                                <th>Tax Year</th>
                                <th>Amount</th>
                                <th>Payment Method</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($payments as $payment): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($payment['transaction_id']); ?></td>
                                <td><?php echo htmlspecialchars($payment['tax_type']); ?></td>
                                <td><?php echo htmlspecialchars($payment['tax_year']); ?></td>
                                <td><?php echo formatCurrency($payment['amount']); ?></td>
                                <td><?php echo htmlspecialchars($payment['payment_method']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($payment['payment_date'])); ?></td>
                                <td><span class="status-badge status-completed"><?php echo htmlspecialchars($payment['status']); ?></span></td>
                                <td><a href="receipt.php?id=<?php echo $payment['id']; ?>" class="action-link">View Receipt</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="no-data">
                    <p>No payment records found. <a href="pay-tax.php">Make your first payment</a></p>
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
</body>
</html>