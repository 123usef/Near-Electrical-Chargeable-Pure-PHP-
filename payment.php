<?php
/**
 * SmartIOT - EV Charging Station Management System
 * Payment Processing Handler
 *
 * Handles payment form display and processing.
 */

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'db_connection.php';

// Get the charging amount and time from URL parameters
$amount = isset($_GET['amount']) ? number_format((float)$_GET['amount'], 2) : '0.00';
$time = isset($_GET['time']) ? (int)$_GET['time'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $user_id = $_SESSION['user_id'];
    $cardholder_name = $_POST['cardholdername'];
    $card_number = $_POST['cardnumber'];
    $expiry_date = $_POST['expiry_date'];
    $cvv = $_POST['cvv'];

    try {
        // Start transaction
        $conn->begin_transaction();

        // Insert payment details
        $stmt = $conn->prepare("INSERT INTO paymentdetails (user_id, cardholdername, cardnumber, ExpiryDate, cvv) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issis", $user_id, $cardholder_name, $card_number, $expiry_date, $cvv);
        $stmt->execute();

        // Create payment record
        $payment_stmt = $conn->prepare("INSERT INTO payments (session_id, user_id, amount, payment_status) VALUES (?, ?, ?, 'completed')");
        $session_id = uniqid('PAY');
        $payment_stmt->bind_param("sid", $session_id, $user_id, $amount);
        $payment_stmt->execute();

        // Commit transaction
        $conn->commit();

        // Set success message and redirect
        $_SESSION['payment_success'] = "Payment processed successfully! Amount paid: $" . $amount;
        header("Location: dashboard.php");
        exit;

    } catch (Exception $e) {
        $conn->rollback();
        $error_message = "Payment processing failed. Please try again.";
    }

    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment Page</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(to bottom, #0073e6, #003366);
      margin: 0;
      padding: 0;
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .payment-container {
      background: #fff;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
      width: 400px;
      color: #333;
    }

    .payment-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #0073e6;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }

    .form-group input {
      width: 100%;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 8px;
    }

    .form-group input:focus {
      outline: none;
      border-color: #0073e6;
      box-shadow: 0 0 5px rgba(0, 115, 230, 0.5);
    }

    .btn-submit {
      background: #0073e6;
      color: #fff;
      padding: 12px;
      border: none;
      border-radius: 8px;
      width: 100%;
      cursor: pointer;
      font-size: 16px;
      transition: background 0.3s ease-in-out;
    }

    .btn-submit:hover {
      background: #005bb5;
    }

    .icon-container {
      text-align: center;
      margin-bottom: 15px;
    }

    .icon-container i {
      font-size: 40px;
      margin: 0 10px;
      color: #0073e6;
    }

    .back-link {
      text-align: center;
      margin-top: 15px;
    }

    .back-link a {
      color: #0073e6;
      text-decoration: none;
      font-size: 14px;
    }

    .back-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
<div class="payment-container">
    <h2>Payment Details</h2>
    <div class="payment-summary">
        <p><strong>Charging Time:</strong> <?php echo $time; ?> minutes</p>
        <p><strong>Amount to Pay:</strong> $<?php echo $amount; ?></p>
    </div>
    <div class="icon-container">
        <i class="fab fa-cc-visa"></i>
        <i class="fab fa-cc-mastercard"></i>
        <i class="fab fa-cc-amex"></i>
    </div>
    <?php if (isset($error_message)): ?>
        <div class="error-message"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <form action="<?php echo $_SERVER['PHP_SELF'] . '?amount=' . $amount . '&time=' . $time; ?>" method="POST">
        <div class="form-group">
            <label for="cardholdername">Cardholder Name</label>
            <input type="text" id="cardholdername" name="cardholdername" placeholder="John Doe" required>
        </div>
        <div class="form-group">
            <label for="cardnumber">Card Number</label>
            <input type="text" id="cardnumber" name="cardnumber" placeholder="1234 5678 9012 3456" maxlength="16" required>
        </div>
        <div class="form-group">
            <label for="expiry_date">Expiry Date</label>
            <input type="month" id="expiry_date" name="expiry_date" required>
        </div>
        <div class="form-group">
            <label for="cvv">CVV</label>
            <input type="password" id="cvv" name="cvv" maxlength="3" required>
        </div>
        <button type="submit" class="btn-submit">Process Payment</button>
    </form>
    <div class="back-link">
        <a href="dashboard.php">Back to Dashboard</a>
    </div>
  </div>

  <style>
    /* Add these new styles to your existing CSS */
    .payment-summary {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .error-message {
        color: #dc3545;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #dc3545;
        border-radius: 4px;
        background-color: #f8d7da;
    }
  </style>
</body>
</html>