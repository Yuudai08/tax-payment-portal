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

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tax_type = sanitize($_POST['tax_type'] ?? '');
    $tax_year = sanitize($_POST['tax_year'] ?? '');
    $amount = floatval($_POST['amount'] ?? 0);
    $payment_method = sanitize($_POST['payment_method'] ?? '');
    
    
    if (empty($tax_type)) {
        $errors[] = "Tax type is required";
    }
    
    if (empty($tax_year)) {
        $errors[] = "Tax year is required";
    }
    
    if ($amount <= 0) {
        $errors[] = "Amount must be greater than zero";
    }
    
    if (empty($payment_method)) {
        $errors[] = "Payment method is required";
    }
    
    if (empty($errors)) {
        $transaction_id = generateTransactionId();
        
        $stmt = $conn->prepare("INSERT INTO tax_payments (user_id, tax_type, tax_year, amount, payment_method, transaction_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issdss", $_SESSION['user_id'], $tax_type, $tax_year, $amount, $payment_method, $transaction_id);
        
        if ($stmt->execute()) {
            $last_id = $stmt->insert_id;
            $stmt->close();
            $conn->close();
            
            header("Location: confirmation.php?id=" . $last_id);
            exit();
        } else {
            $errors[] = "Payment submission failed. Please try again.";
        }
        
        $stmt->close();
    }
}

$conn->close();
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay Tax - Nepal E-Tax Payment System</title>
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
                <p class="tagline"> Transparent & Efficient</p>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <div class="form-container wide">
                <div class="form-header">
                    <h2>Tax Payment Form</h2>
                    <p>Please fill in the details for your tax payment</p>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo htmlspecialchars($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="user-info" style="margin-bottom: 30px;">
                    <h3>Taxpayer Information</h3>
                    <div class="user-details">
                        <p><strong>Name:</strong> <?php echo htmlspecialchars($user['full_name']); ?></p>
                        <p><strong>PAN/VAT No.:</strong> <?php echo htmlspecialchars($user['tax_id']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                </div>
                
                <form id="payTaxForm" method="POST" action="" novalidate>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="tax_type">Tax Type <span class="required">*</span></label>
                            <select id="tax_type" name="tax_type" required>
                                <option value="">Select Tax Type</option>
                                <option value="Income Tax" <?php echo (isset($tax_type) && $tax_type === 'Income Tax') ? 'selected' : ''; ?>>Income Tax</option>
                                <option value="Value Added Tax (VAT)" <?php echo (isset($tax_type) && $tax_type === 'Value Added Tax (VAT)') ? 'selected' : ''; ?>>Value Added Tax (VAT)</option>
                                <option value="Property Tax" <?php echo (isset($tax_type) && $tax_type === 'Property Tax') ? 'selected' : ''; ?>>Property Tax</option>
                                <option value="Excise Duty" <?php echo (isset($tax_type) && $tax_type === 'Excise Duty') ? 'selected' : ''; ?>>Excise Duty</option>
                            </select>
                            <span class="error-message" id="tax_type_error">Please select a tax type</span>
                        </div>
                        <div class="form-group">
                            <label for="tax_year">Tax Year (Fiscal Year) <span class="required">*</span></label>
                            <input type="text" id="tax_year" name="tax_year" value="<?php echo $tax_year ?? ''; ?>" placeholder="e.g., 2080/81" required>
                            <span class="error-message" id="tax_year_error">Please enter the tax year</span>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="amount">Amount (in NPR) <span class="required">*</span></label>
                            <input type="number" id="amount" name="amount" value="<?php echo $amount ?? ''; ?>" step="0.01" min="1" placeholder="Enter amount" required>
                            <span class="error-message" id="amount_error">Amount must be greater than 0</span>
                        </div>
                        <div class="form-group">
                            <label for="payment_method">Payment Method <span class="required">*</span></label>
                            <select id="payment_method" name="payment_method" required>
                                <option value="">Select Payment Method</option>
                                <option value="eSewa/Khalti" <?php echo (isset($payment_method) && $payment_method === 'eSewa/Khalti') ? 'selected' : ''; ?>>eSewa/Khalti</option>
                                <option value="Credit/Debit Card" <?php echo (isset($payment_method) && $payment_method === 'Credit/Debit Card') ? 'selected' : ''; ?>>Credit/Debit Card</option>
                                <option value="Net Banking" <?php echo (isset($payment_method) && $payment_method === 'Net Banking') ? 'selected' : ''; ?>>Net Banking</option>
                                <option value="Bank Transfer" <?php echo (isset($payment_method) && $payment_method === 'Bank Transfer') ? 'selected' : ''; ?>>Bank Transfer</option>
                            </select>
                            <span class="error-message" id="payment_method_error">Please select a payment method</span>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-submit">Proceed to Pay</button>
                </form>
                
                <div class="form-footer">
                    <p><a href="dashboard.php">← Back to Dashboard</a></p>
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