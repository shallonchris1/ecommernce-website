<?php
// place-order.php - Order placement page with database + file backup

// Database configuration
$host = 'localhost';
$dbname = 'donstan_co';
$username = 'root';
$password = '';

// Try to connect to database
$db_error = '';
$pdo = null;

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $db_error = "Database connection failed: " . $e->getMessage();
    // Continue without database - we'll save to file as backup
}

// Initialize variables
$name = $email = $phone = $address = $city = $state = '';
$order_items = '';
$total_amount = 0;
$errors = [];
$success_message = '';
$delivery_option = '';
$payment_method = '';
$notes = '';
$uploaded_file = '';
$order_number = '';
$saved_to_db = false;
$saved_to_file = false;

// Generate random account numbers
function generateAccountNumber() {
    return str_pad(rand(1000000000, 9999999999), 10, '0', STR_PAD_LEFT);
}

$access_account = generateAccountNumber();
$uba_account = generateAccountNumber();

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate inputs
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $address = htmlspecialchars(trim($_POST['address'] ?? ''));
    $city = htmlspecialchars(trim($_POST['city'] ?? ''));
    $state = htmlspecialchars(trim($_POST['state'] ?? ''));
    $order_items = htmlspecialchars(trim($_POST['order_items'] ?? ''));
    $total_amount = floatval(trim($_POST['total_amount'] ?? '0'));
    $payment_method = htmlspecialchars(trim($_POST['payment_method'] ?? ''));
    $delivery_option = htmlspecialchars(trim($_POST['delivery_option'] ?? ''));
    $notes = htmlspecialchars(trim($_POST['notes'] ?? ''));

    // Validation
    if (empty($name)) {
        $errors[] = "Full name is required";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email address is required";
    }
    if (empty($phone)) {
        $errors[] = "Phone number is required";
    }
    if (empty($address)) {
        $errors[] = "Delivery address is required";
    }
    if (empty($city)) {
        $errors[] = "City is required";
    }
    if (empty($state)) {
        $errors[] = "State is required";
    }
    if (empty($payment_method)) {
        $errors[] = "Please select a payment method";
    }
    if (empty($delivery_option)) {
        $errors[] = "Please select a delivery option";
    }

    // File upload handling for Bank Transfer
    if ($payment_method == 'Bank Transfer') {
        if (isset($_FILES['payment_receipt']) && $_FILES['payment_receipt']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
            $filename = $_FILES['payment_receipt']['name'];
            $fileext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if (!in_array($fileext, $allowed)) {
                $errors[] = "Only JPG, PNG, GIF, and PDF files are allowed for receipt upload.";
            } else {
                $upload_dir = 'uploads/receipts/';
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                $new_filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);
                $upload_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['payment_receipt']['tmp_name'], $upload_path)) {
                    $uploaded_file = $upload_path;
                } else {
                    $errors[] = "Failed to upload receipt. Please try again.";
                }
            }
        } elseif ($payment_method == 'Bank Transfer') {
            $errors[] = "Please upload your payment receipt for Bank Transfer.";
        }
    }

    // If no errors, save order
    if (empty($errors)) {
        // Generate unique order number
        $order_number = 'DS-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        // First try: Save to database if connected
        if ($pdo !== null) {
            try {
                $stmt = $pdo->prepare("INSERT INTO orders (
                    order_number, customer_name, customer_email, customer_phone,
                    delivery_address, city, state, delivery_option, payment_method,
                    order_items, total_amount, payment_receipt, order_status, notes
                ) VALUES (
                    :order_number, :customer_name, :customer_email, :customer_phone,
                    :delivery_address, :city, :state, :delivery_option, :payment_method,
                    :order_items, :total_amount, :payment_receipt, 'pending', :notes
                )");
                
                $stmt->execute([
                    ':order_number' => $order_number,
                    ':customer_name' => $name,
                    ':customer_email' => $email,
                    ':customer_phone' => $phone,
                    ':delivery_address' => $address,
                    ':city' => $city,
                    ':state' => $state,
                    ':delivery_option' => $delivery_option,
                    ':payment_method' => $payment_method,
                    ':order_items' => $order_items,
                    ':total_amount' => $total_amount,
                    ':payment_receipt' => $uploaded_file,
                    ':notes' => $notes
                ]);
                $saved_to_db = true;
            } catch(PDOException $e) {
                $errors[] = "Database error: " . $e->getMessage();
            }
        }
        
        // Second try: Save to file as backup if database failed
        if (!$saved_to_db) {
            try {
                // Create orders directory if it doesn't exist
                $orders_dir = 'orders/';
                if (!file_exists($orders_dir)) {
                    mkdir($orders_dir, 0777, true);
                }
                
                // Build order data
                $order_data = "========================================\n";
                $order_data .= "        NEW ORDER RECEIVED\n";
                $order_data .= "========================================\n\n";
                $order_data .= "Order Number: $order_number\n";
                $order_data .= "Order Date: " . date("F j, Y, g:i a") . "\n\n";
                $order_data .= "-------- CUSTOMER DETAILS --------\n";
                $order_data .= "Full Name: $name\n";
                $order_data .= "Email: $email\n";
                $order_data .= "Phone: $phone\n\n";
                $order_data .= "-------- DELIVERY ADDRESS --------\n";
                $order_data .= "Address: $address\n";
                $order_data .= "City: $city\n";
                $order_data .= "State: $state\n";
                $order_data .= "Country: Nigeria\n\n";
                $order_data .= "-------- ORDER DETAILS --------\n";
                $order_data .= "$order_items\n\n";
                $order_data .= "Total Amount: ₦" . number_format($total_amount, 2) . "\n\n";
                $order_data .= "-------- DELIVERY & PAYMENT --------\n";
                $order_data .= "Delivery Option: $delivery_option\n";
                $order_data .= "Payment Method: $payment_method\n";
                if ($uploaded_file) {
                    $order_data .= "Payment Receipt: $uploaded_file\n";
                }
                $order_data .= "\n-------- ADDITIONAL NOTES --------\n";
                $order_data .= (!empty($notes) ? $notes : "None provided") . "\n\n";
                $order_data .= "========================================\n";
                $order_data .= "Order Status: PENDING\n";
                $order_data .= "========================================\n";
                
                // Save to file
                $filename = $orders_dir . $order_number . '.txt';
                if (file_put_contents($filename, $order_data)) {
                    $saved_to_file = true;
                }
            } catch(Exception $e) {
                // If both fail, show error
                $errors[] = "Sorry, there was an error saving your order. Please try again.";
            }
        }
        
        // Set success message
        if ($saved_to_db || $saved_to_file) {
            $success_message = "✅ Your order #$order_number has been placed successfully! We will contact you shortly via WhatsApp or email to confirm your order.";
            
            // Add note about where it was saved
            if ($saved_to_db && $saved_to_file) {
                $success_message .= " (Saved to database and file backup)";
            } elseif ($saved_to_db) {
                $success_message .= " (Saved to database)";
            } elseif ($saved_to_file) {
                $success_message .= " (Saved to file backup - database unavailable)";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DON STAN & CO. - Place Order</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        /* ---------- CUSTOM STYLES ---------- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f6f3;
            color: #1a1a1a;
            overflow-x: hidden;
            padding-top: 80px;
        }

        /* Brand Font */
        .brand-logo {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            letter-spacing: 2px;
        }

        /* ============================================================ */
        /* COLOR VARIABLES */
        /* ============================================================ */
        :root {
            --dark-red: #5C0000;
            --dark-red-hover: #3d0000;
            --gold: #C9A84C;
            --gold-hover: #b8963a;
        }

        .bg-dark-red {
            background-color: var(--dark-red) !important;
        }
        
        .text-dark-red {
            color: var(--dark-red) !important;
        }
        
        .text-gold {
            color: var(--gold) !important;
        }
        
        .bg-gold {
            background-color: var(--gold) !important;
        }

        /* ---------- BUTTONS ---------- */
        .btn-dark-red {
            background-color: var(--dark-red);
            border: 2px solid var(--dark-red);
            color: #fff;
            font-weight: 600;
            padding: 14px 40px;
            border-radius: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.4s ease;
            font-size: 0.9rem;
        }
        .btn-dark-red:hover {
            background-color: var(--dark-red-hover);
            border-color: var(--dark-red-hover);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(92, 0, 0, 0.3);
        }

        .btn-gold {
            background-color: var(--gold);
            border: 2px solid var(--gold);
            color: #fff;
            font-weight: 600;
            padding: 14px 40px;
            border-radius: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.4s ease;
            font-size: 0.9rem;
        }
        .btn-gold:hover {
            background-color: var(--gold-hover);
            border-color: var(--gold-hover);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(201, 168, 76, 0.3);
        }

        /* ============================================================ */
        /* NAVBAR */
        /* ============================================================ */
        .navbar {
            background-color: var(--dark-red) !important;
            padding: 10px 0;
            box-shadow: 0 4px 30px rgba(92, 0, 0, 0.3);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }
        .navbar .nav-link {
            color: #fff !important;
            font-weight: 500;
            font-size: 13px;
            letter-spacing: 1.5px;
            padding: 8px 22px !important;
            transition: all 0.3s ease;
            text-transform: uppercase;
            cursor: pointer;
            position: relative;
        }
        .navbar .nav-link i {
            margin-right: 8px;
        }
        .navbar .nav-link:hover {
            color: var(--gold) !important;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }
        .navbar .navbar-brand {
            padding: 0;
        }
        .navbar .navbar-brand img {
            max-height: 45px;
            width: auto;
        }
        .navbar .navbar-brand .brand-text {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.6rem;
            letter-spacing: 2px;
            color: #fff;
        }
        .navbar .navbar-brand .brand-text .text-gold {
            color: var(--gold);
        }
        .navbar .navbar-toggler {
            border-color: #fff;
            padding: 8px 12px;
        }
        .navbar .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='%23ffffff' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* ---------- CART BADGE ---------- */
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--gold);
            color: #0f0f0f;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 50%;
            min-width: 20px;
            text-align: center;
            transition: all 0.3s ease;
            border: 2px solid var(--dark-red);
            display: none !important;
            line-height: 1.4;
        }
        .cart-badge.show {
            display: block !important;
        }

        /* ============================================================ */
        /* ORDER PAGE HEADER */
        /* ============================================================ */
        .order-header {
            background:
                linear-gradient(115deg, rgba(61,0,0,0.91) 0%, rgba(92,0,0,0.78) 55%, rgba(61,0,0,0.82) 100%),
                url('https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=1920&h=700&fit=crop&q=85') center 42% / cover no-repeat;
            padding: 40px 0 35px;
            color: #fff;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .order-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gold);
        }
        .order-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            font-weight: 900;
        }
        .order-header h1 .text-gold {
            color: var(--gold);
        }
        .order-header p {
            font-size: 1rem;
            color: rgba(255,255,255,0.7);
            letter-spacing: 1px;
        }
        .order-header .breadcrumb {
            background: transparent;
            padding: 0;
            justify-content: center;
        }
        .order-header .breadcrumb-item a {
            color: var(--gold);
            text-decoration: none;
        }
        .order-header .breadcrumb-item.active {
            color: rgba(255,255,255,0.6);
        }
        .order-header .breadcrumb-item + .breadcrumb-item::before {
            color: rgba(255,255,255,0.4);
        }

        /* ============================================================ */
        /* ORDER FORM */
        /* ============================================================ */
        .order-form-section {
            background-color: #f8f6f3;
            padding: 50px 0;
        }

        .card,
        .order-form-card,
        .alert {
            border-radius: 12px;
        }

        .order-form-card {
            background: #fff;
            border: 1px solid #eee8df;
            box-shadow: 0 12px 36px rgba(92,0,0,0.08);
            padding: 40px;
        }

        .order-form-card .section-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 5px;
        }
        .order-form-card .section-title .text-gold {
            color: var(--gold);
        }
        .order-form-card .section-divider {
            width: 60px;
            height: 3px;
            background: var(--gold);
            margin: 10px auto 25px;
        }

        .form-control, .form-select {
            border-radius: 0;
            border: 2px solid #e8e4de;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: 0.3s;
            background: #faf8f5;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--dark-red);
            box-shadow: 0 0 0 0.2rem rgba(92, 0, 0, 0.15);
            background: #fff;
        }
        .form-label {
            font-weight: 600;
            color: #0f0f0f;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }
        .form-label .required {
            color: #dc3545;
            margin-left: 3px;
        }

        /* Account Details Box */
        .account-details {
            background: #f8f6f3;
            border: 2px solid var(--gold);
            padding: 20px;
            margin: 15px 0;
        }
        .account-details .bank-name {
            font-weight: 700;
            color: var(--dark-red);
            font-size: 1.1rem;
        }
        .account-details .account-number {
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--dark-red);
            letter-spacing: 2px;
            background: #fff;
            padding: 8px 15px;
            display: inline-block;
            border: 1px dashed var(--gold);
        }
        .account-details .copy-btn {
            background: var(--gold);
            color: #fff;
            border: none;
            padding: 4px 12px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: 0.3s;
            margin-left: 10px;
        }
        .account-details .copy-btn:hover {
            background: var(--gold-hover);
        }

        /* File Upload */
        .file-upload-wrapper {
            position: relative;
            border: 2px dashed #e8e4de;
            padding: 30px;
            text-align: center;
            transition: 0.3s;
            background: #faf8f5;
            cursor: pointer;
        }
        .file-upload-wrapper:hover {
            border-color: var(--gold);
        }
        .file-upload-wrapper input[type="file"] {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }
        .file-upload-wrapper .upload-icon {
            font-size: 3rem;
            color: var(--gold);
            margin-bottom: 10px;
        }
        .file-upload-wrapper .upload-text {
            color: #888;
        }
        .file-upload-wrapper .file-name {
            font-weight: 600;
            color: var(--dark-red);
            margin-top: 10px;
        }

        /* Order Summary */
        .order-summary {
            background: #f8f6f3;
            padding: 25px;
            border: 2px solid #e8e4de;
        }
        .order-summary h5 {
            font-weight: 700;
            color: var(--dark-red);
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid var(--gold);
            padding-bottom: 10px;
        }
        .order-summary .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #e8e4de;
            font-size: 0.9rem;
        }
        .order-summary .summary-item:last-child {
            border-bottom: none;
        }
        .order-summary .summary-total {
            display: flex;
            justify-content: space-between;
            padding: 12px 0 0;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--dark-red);
            border-top: 2px solid var(--dark-red);
            margin-top: 5px;
        }

        /* Payment Options */
        .payment-option {
            padding: 15px 20px;
            border: 2px solid #e8e4de;
            cursor: pointer;
            transition: 0.3s;
            margin-bottom: 10px;
            background: #faf8f5;
        }
        .payment-option:hover {
            border-color: var(--gold);
        }
        .payment-option.active {
            border-color: var(--dark-red);
            background: #fff;
        }
        .payment-option input[type="radio"] {
            margin-right: 10px;
            accent-color: var(--dark-red);
        }
        .payment-option label {
            cursor: pointer;
            font-weight: 500;
            margin: 0;
        }
        .payment-option .payment-icon {
            font-size: 1.5rem;
            margin-right: 10px;
            color: var(--dark-red);
        }

        /* Delivery Options */
        .delivery-option {
            padding: 15px 20px;
            border: 2px solid #e8e4de;
            cursor: pointer;
            transition: 0.3s;
            margin-bottom: 10px;
            background: #faf8f5;
        }
        .delivery-option:hover {
            border-color: var(--gold);
        }
        .delivery-option.active {
            border-color: var(--dark-red);
            background: #fff;
        }
        .delivery-option input[type="radio"] {
            margin-right: 10px;
            accent-color: var(--dark-red);
        }
        .delivery-option label {
            cursor: pointer;
            font-weight: 500;
            margin: 0;
        }
        .delivery-option .delivery-price {
            float: right;
            color: var(--dark-red);
            font-weight: 600;
        }

        /* Order Status Display */
        .order-status-box {
            background: #f8f6f3;
            border-left: 4px solid var(--gold);
            padding: 15px 20px;
            margin: 15px 0;
        }
        .order-status-box .status-pending {
            color: #f0ad4e;
            font-weight: 700;
            text-transform: uppercase;
        }
        .order-status-box .status-confirmed {
            color: #28a745;
            font-weight: 700;
            text-transform: uppercase;
        }

        /* ---------- FOOTER ---------- */
        footer {
            background-color: #0f0f0f;
            color: #aaa;
            padding: 60px 0 25px;
        }
        footer h5 {
            color: #fff;
            font-weight: 600;
            letter-spacing: 1.5px;
            margin-bottom: 20px;
        }
        footer a {
            color: #aaa;
            text-decoration: none;
            transition: 0.3s;
        }
        footer a:hover {
            color: var(--gold);
        }
        .footer-social i {
            font-size: 1.6rem;
            margin-right: 18px;
            color: #fff;
            transition: 0.3s;
        }
        .footer-social i:hover {
            color: var(--gold);
            transform: translateY(-4px);
        }

        /* ---------- WHATSAPP FLOAT ---------- */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #25d366;
            color: #fff;
            width: 62px;
            height: 62px;
            border-radius: 50%;
            text-align: center;
            font-size: 2.6rem;
            line-height: 62px;
            box-shadow: 0 4px 25px rgba(37, 211, 102, 0.4);
            z-index: 999;
            transition: 0.3s;
            animation: pulse 2s infinite;
        }
        .whatsapp-float:hover {
            transform: scale(1.1);
            color: #fff;
        }

        @keyframes pulse {
            0% { box-shadow: 0 4px 25px rgba(37, 211, 102, 0.4); }
            50% { box-shadow: 0 4px 40px rgba(37, 211, 102, 0.7); }
            100% { box-shadow: 0 4px 25px rgba(37, 211, 102, 0.4); }
        }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 768px) {
            body {
                padding-top: 70px;
            }
            .order-header h1 {
                font-size: 2rem;
            }
            .order-form-card {
                padding: 25px 20px;
            }
            .order-form-card .section-title {
                font-size: 1.5rem;
            }
            .payment-option, .delivery-option {
                padding: 12px 15px;
            }
            .order-summary {
                padding: 20px 15px;
            }
            .account-details .account-number {
                font-size: 1rem;
            }
        }

        @media (max-width: 576px) {
            .order-header h1 {
                font-size: 1.6rem;
            }
            .order-header p {
                font-size: 0.85rem;
            }
            .order-form-card {
                padding: 20px 15px;
            }
            .btn-dark-red, .btn-gold {
                padding: 12px 25px;
                font-size: 0.8rem;
            }
            .whatsapp-float {
                width: 50px;
                height: 50px;
                font-size: 2rem;
                line-height: 50px;
                bottom: 20px;
                right: 20px;
            }
            .account-details .account-number {
                font-size: 0.9rem;
                letter-spacing: 1px;
            }
        }
    </style>
</head>
<body>

    <!-- ============================================================ -->
    <!-- NAVBAR -->
    <!-- ============================================================ -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="logo.png" alt="DON STAN & CO." height="45" 
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <span class="brand-text" style="display: none;">
                    <span class="text-gold">DON</span> STAN <span class="text-gold">&</span> CO.
                </span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="collection.php">
                            <i class="fas fa-tshirt"></i> Collection
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#contact">
                            <i class="fas fa-phone"></i> Contact
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="cartToggle" style="position: relative;">
                            <i class="fas fa-shopping-cart"></i> Cart
                            <span class="cart-badge" id="cartBadge">0</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ============================================================ -->
    <!-- ORDER PAGE HEADER -->
    <!-- ============================================================ -->
    <section class="order-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="index.php#contact">Contact</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Place Order</li>
                </ol>
            </nav>
            <h1>Place Your <span class="text-gold">Order</span></h1>
            <p>Fill in your details and we'll confirm your order</p>
        </div>
    </section>

    <!-- ============================================================ -->
    <!-- ORDER FORM -->
    <!-- ============================================================ -->
    <section class="order-form-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="order-form-card">

                        <!-- Database Connection Error (if any) -->
                        <?php if (!empty($db_error)): ?>
                            <div class="alert alert-warning text-center" style="border-radius: 0;">
                                <i class="fas fa-database fa-2x mb-2" style="color: #f0ad4e;"></i>
                                <p><strong>Database Connection Notice:</strong></p>
                                <p><?php echo $db_error; ?></p>
                                <p class="text-muted small">Your order will still be saved as a file backup.</p>
                            </div>
                        <?php endif; ?>

                        <!-- Success Message -->
                        <?php if (!empty($success_message)): ?>
                            <div class="alert alert-success text-center" style="border-radius: 0;">
                                <i class="fas fa-check-circle fa-2x mb-2" style="color: #28a745;"></i>
                                <p style="font-size: 1.1rem;"><?php echo $success_message; ?></p>
                                <div class="order-status-box mt-3 text-left">
                                    <p><strong>Order Number:</strong> <?php echo $order_number; ?></p>
                                    <p><strong>Status:</strong> <span class="status-pending"><i class="fas fa-clock"></i> Pending (Awaiting Admin Confirmation)</span></p>
                                    <p><strong>Payment Method:</strong> <?php echo $payment_method; ?></p>
                                    <?php if ($saved_to_db): ?>
                                        <p class="text-muted small">✅ Saved to database</p>
                                    <?php endif; ?>
                                    <?php if ($saved_to_file): ?>
                                        <p class="text-muted small">✅ Saved to file backup</p>
                                    <?php endif; ?>
                                </div>
                                <a href="index.php" class="btn btn-dark-red mt-2">
                                    <i class="fas fa-home me-2"></i>Return to Home
                                </a>
                            </div>
                        <?php endif; ?>

                        <!-- Error Messages -->
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger" style="border-radius: 0;">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <strong>Please fix the following errors:</strong>
                                <ul class="mb-0 mt-2">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <?php if (empty($success_message)): ?>
                        <form action="place-order.php" method="POST" id="orderForm" enctype="multipart/form-data">
                            
                            <!-- Order Summary -->
                            <div class="order-summary mb-4" id="orderSummary">
                                <h5><i class="fas fa-shopping-bag me-2"></i> Order Summary</h5>
                                <div id="summaryItems">
                                    <!-- Items will be loaded by JavaScript -->
                                </div>
                                <div class="summary-total">
                                    <span>Total:</span>
                                    <span id="summaryTotal">₦0.00</span>
                                </div>
                            </div>

                            <!-- Personal Information -->
                            <h5 class="section-title text-center">Personal <span class="text-gold">Information</span></h5>
                            <div class="section-divider"></div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name <span class="required">*</span></label>
                                    <input type="text" name="name" class="form-control" placeholder="John Doe" value="<?php echo $name; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address <span class="required">*</span></label>
                                    <input type="email" name="email" class="form-control" placeholder="john@example.com" value="<?php echo $email; ?>" required>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Phone Number <span class="required">*</span></label>
                                    <input type="tel" name="phone" class="form-control" placeholder="+234 800 000 0000" value="<?php echo $phone; ?>" required>
                                </div>
                            </div>

                            <!-- Delivery Address -->
                            <h5 class="section-title text-center mt-4">Delivery <span class="text-gold">Address</span></h5>
                            <div class="section-divider"></div>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Street Address <span class="required">*</span></label>
                                    <input type="text" name="address" class="form-control" placeholder="123 Main Street, Building Name" value="<?php echo $address; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">City <span class="required">*</span></label>
                                    <input type="text" name="city" class="form-control" placeholder="Lagos" value="<?php echo $city; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">State <span class="required">*</span></label>
                                    <select name="state" class="form-select" required>
                                        <option value="">Select State</option>
                                        <option value="Abia" <?php echo ($state == 'Abia') ? 'selected' : ''; ?>>Abia</option>
                                        <option value="Adamawa" <?php echo ($state == 'Adamawa') ? 'selected' : ''; ?>>Adamawa</option>
                                        <option value="Akwa Ibom" <?php echo ($state == 'Akwa Ibom') ? 'selected' : ''; ?>>Akwa Ibom</option>
                                        <option value="Anambra" <?php echo ($state == 'Anambra') ? 'selected' : ''; ?>>Anambra</option>
                                        <option value="Bauchi" <?php echo ($state == 'Bauchi') ? 'selected' : ''; ?>>Bauchi</option>
                                        <option value="Bayelsa" <?php echo ($state == 'Bayelsa') ? 'selected' : ''; ?>>Bayelsa</option>
                                        <option value="Benue" <?php echo ($state == 'Benue') ? 'selected' : ''; ?>>Benue</option>
                                        <option value="Borno" <?php echo ($state == 'Borno') ? 'selected' : ''; ?>>Borno</option>
                                        <option value="Cross River" <?php echo ($state == 'Cross River') ? 'selected' : ''; ?>>Cross River</option>
                                        <option value="Delta" <?php echo ($state == 'Delta') ? 'selected' : ''; ?>>Delta</option>
                                        <option value="Ebonyi" <?php echo ($state == 'Ebonyi') ? 'selected' : ''; ?>>Ebonyi</option>
                                        <option value="Edo" <?php echo ($state == 'Edo') ? 'selected' : ''; ?>>Edo</option>
                                        <option value="Ekiti" <?php echo ($state == 'Ekiti') ? 'selected' : ''; ?>>Ekiti</option>
                                        <option value="Enugu" <?php echo ($state == 'Enugu') ? 'selected' : ''; ?>>Enugu</option>
                                        <option value="Federal Capital Territory" <?php echo ($state == 'Federal Capital Territory') ? 'selected' : ''; ?>>FCT - Abuja</option>
                                        <option value="Gombe" <?php echo ($state == 'Gombe') ? 'selected' : ''; ?>>Gombe</option>
                                        <option value="Imo" <?php echo ($state == 'Imo') ? 'selected' : ''; ?>>Imo</option>
                                        <option value="Jigawa" <?php echo ($state == 'Jigawa') ? 'selected' : ''; ?>>Jigawa</option>
                                        <option value="Kaduna" <?php echo ($state == 'Kaduna') ? 'selected' : ''; ?>>Kaduna</option>
                                        <option value="Kano" <?php echo ($state == 'Kano') ? 'selected' : ''; ?>>Kano</option>
                                        <option value="Katsina" <?php echo ($state == 'Katsina') ? 'selected' : ''; ?>>Katsina</option>
                                        <option value="Kebbi" <?php echo ($state == 'Kebbi') ? 'selected' : ''; ?>>Kebbi</option>
                                        <option value="Kogi" <?php echo ($state == 'Kogi') ? 'selected' : ''; ?>>Kogi</option>
                                        <option value="Kwara" <?php echo ($state == 'Kwara') ? 'selected' : ''; ?>>Kwara</option>
                                        <option value="Lagos" <?php echo ($state == 'Lagos') ? 'selected' : ''; ?>>Lagos</option>
                                        <option value="Nasarawa" <?php echo ($state == 'Nasarawa') ? 'selected' : ''; ?>>Nasarawa</option>
                                        <option value="Niger" <?php echo ($state == 'Niger') ? 'selected' : ''; ?>>Niger</option>
                                        <option value="Ogun" <?php echo ($state == 'Ogun') ? 'selected' : ''; ?>>Ogun</option>
                                        <option value="Ondo" <?php echo ($state == 'Ondo') ? 'selected' : ''; ?>>Ondo</option>
                                        <option value="Osun" <?php echo ($state == 'Osun') ? 'selected' : ''; ?>>Osun</option>
                                        <option value="Oyo" <?php echo ($state == 'Oyo') ? 'selected' : ''; ?>>Oyo</option>
                                        <option value="Plateau" <?php echo ($state == 'Plateau') ? 'selected' : ''; ?>>Plateau</option>
                                        <option value="Rivers" <?php echo ($state == 'Rivers') ? 'selected' : ''; ?>>Rivers</option>
                                        <option value="Sokoto" <?php echo ($state == 'Sokoto') ? 'selected' : ''; ?>>Sokoto</option>
                                        <option value="Taraba" <?php echo ($state == 'Taraba') ? 'selected' : ''; ?>>Taraba</option>
                                        <option value="Yobe" <?php echo ($state == 'Yobe') ? 'selected' : ''; ?>>Yobe</option>
                                        <option value="Zamfara" <?php echo ($state == 'Zamfara') ? 'selected' : ''; ?>>Zamfara</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Delivery Option -->
                            <h5 class="section-title text-center mt-4">Delivery <span class="text-gold">Options</span></h5>
                            <div class="section-divider"></div>

                            <div class="mb-3">
                                <div class="delivery-option <?php echo ($delivery_option == 'Standard Delivery' || empty($delivery_option)) ? 'active' : ''; ?>">
                                    <input type="radio" name="delivery_option" value="Standard Delivery" id="delivery1" <?php echo ($delivery_option == 'Standard Delivery' || empty($delivery_option)) ? 'checked' : ''; ?>>
                                    <label for="delivery1">
                                        <i class="fas fa-truck" style="color: var(--dark-red); margin-right: 8px;"></i>
                                        Standard Delivery (3-5 business days)
                                        <span class="delivery-price">₦2,500</span>
                                    </label>
                                </div>
                                <div class="delivery-option <?php echo ($delivery_option == 'Express Delivery') ? 'active' : ''; ?>">
                                    <input type="radio" name="delivery_option" value="Express Delivery" id="delivery2" <?php echo ($delivery_option == 'Express Delivery') ? 'checked' : ''; ?>>
                                    <label for="delivery2">
                                        <i class="fas fa-rocket" style="color: var(--dark-red); margin-right: 8px;"></i>
                                        Express Delivery (1-2 business days)
                                        <span class="delivery-price">₦5,000</span>
                                    </label>
                                </div>
                                <div class="delivery-option <?php echo ($delivery_option == 'Pickup In-Store') ? 'active' : ''; ?>">
                                    <input type="radio" name="delivery_option" value="Pickup In-Store" id="delivery3" <?php echo ($delivery_option == 'Pickup In-Store') ? 'checked' : ''; ?>>
                                    <label for="delivery3">
                                        <i class="fas fa-store" style="color: var(--dark-red); margin-right: 8px;"></i>
                                        Pickup In-Store (Free)
                                        <span class="delivery-price">Free</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Payment Method -->
                            <h5 class="section-title text-center mt-4">Payment <span class="text-gold">Method</span></h5>
                            <div class="section-divider"></div>

                            <div class="mb-3">
                                <div class="payment-option <?php echo ($payment_method == 'Bank Transfer' || empty($payment_method)) ? 'active' : ''; ?>" id="bankTransferOption">
                                    <input type="radio" name="payment_method" value="Bank Transfer" id="payment1" <?php echo ($payment_method == 'Bank Transfer' || empty($payment_method)) ? 'checked' : ''; ?>>
                                    <label for="payment1">
                                        <i class="fas fa-university payment-icon"></i>
                                        Bank Transfer
                                        <small class="text-muted d-block">(You'll receive account details below)</small>
                                    </label>
                                </div>
                                <div class="payment-option <?php echo ($payment_method == 'Pay on Delivery') ? 'active' : ''; ?>" id="payOnDeliveryOption">
                                    <input type="radio" name="payment_method" value="Pay on Delivery" id="payment2" <?php echo ($payment_method == 'Pay on Delivery') ? 'checked' : ''; ?>>
                                    <label for="payment2">
                                        <i class="fas fa-money-bill-wave payment-icon"></i>
                                        Pay on Delivery
                                        <small class="text-muted d-block">(Pay when you receive your order)</small>
                                    </label>
                                </div>
                            </div>

                            <!-- Bank Transfer Details (shown only when Bank Transfer is selected) -->
                            <div id="bankTransferDetails" style="<?php echo ($payment_method == 'Bank Transfer' || empty($payment_method)) ? 'display:block;' : 'display:none;'; ?>">
                                <div class="account-details">
                                    <h6 class="text-center mb-3"><i class="fas fa-university text-gold"></i> Transfer to any of these accounts:</h6>
                                    
                                    <div class="mb-3">
                                        <div class="bank-name">Access Bank</div>
                                        <div class="account-number">
                                            <?php echo $access_account; ?>
                                            <button class="copy-btn" onclick="copyToClipboard('<?php echo $access_account; ?>')">
                                                <i class="fas fa-copy"></i> Copy
                                            </button>
                                        </div>
                                        <small class="text-muted">Account Name: DON STAN & CO.</small>
                                    </div>
                                    
                                    <div>
                                        <div class="bank-name">UBA Bank</div>
                                        <div class="account-number">
                                            <?php echo $uba_account; ?>
                                            <button class="copy-btn" onclick="copyToClipboard('<?php echo $uba_account; ?>')">
                                                <i class="fas fa-copy"></i> Copy
                                            </button>
                                        </div>
                                        <small class="text-muted">Account Name: DON STAN & CO.</small>
                                    </div>
                                </div>

                                <!-- File Upload for Receipt -->
                                <div class="mb-3">
                                    <label class="form-label">Upload Payment Receipt <span class="required">*</span></label>
                                    <div class="file-upload-wrapper" id="fileUploadWrapper">
                                        <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                        <div class="upload-text">
                                            <strong>Click to upload</strong> or drag and drop<br>
                                            <small>JPG, PNG, GIF, PDF (Max 5MB)</small>
                                        </div>
                                        <div class="file-name" id="fileName"></div>
                                        <input type="file" name="payment_receipt" id="paymentReceipt" accept=".jpg,.jpeg,.png,.gif,.pdf">
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Notes -->
                            <h5 class="section-title text-center mt-4">Additional <span class="text-gold">Notes</span></h5>
                            <div class="section-divider"></div>

                            <div class="mb-3">
                                <label class="form-label">Order Notes (Optional)</label>
                                <textarea name="notes" class="form-control" rows="3" placeholder="Any special instructions or requests..."><?php echo $notes; ?></textarea>
                            </div>

                            <!-- Hidden Fields for Cart Data -->
                            <input type="hidden" name="order_items" id="orderItemsHidden" value="">
                            <input type="hidden" name="total_amount" id="totalAmountHidden" value="0">

                            <!-- Submit Button -->
                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-gold px-5 py-3" style="font-size: 1.1rem; letter-spacing: 2px;">
                                    <i class="fas fa-check-circle me-2"></i>Place Order
                                </button>
                                <p class="text-muted mt-3 small">
                                    <i class="fas fa-lock me-1"></i> Your information is secure and will only be used for order processing.
                                </p>
                            </div>

                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================ -->
    <!-- FOOTER -->
    <!-- ============================================================ -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="brand-logo"><span class="text-gold">DON</span> STAN <span class="text-gold">&</span> CO.</h5>
                    <p class="small">Luxury Look. Affordable Price.<br>Dress Well. Feel Powerful.</p>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled small">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="collection.php">Collection</a></li>
                        <li><a href="index.php#contact">Contact Us</a></li>
                        <li><a href="https://wa.me/message/SVIBROEUNUC6N1" target="_blank">Order on WhatsApp</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Contact Info</h5>
                    <ul class="list-unstyled small">
                        <li><i class="fas fa-phone text-gold me-2"></i> <a href="tel:+6287811559905">+62878-1155-9905</a></li>
                        <li><i class="fas fa-envelope text-gold me-2"></i> <a href="mailto:info@donstanco.com">info@donstanco.com</a></li>
                        <li><i class="fab fa-whatsapp text-gold me-2"></i> <a href="https://wa.me/message/SVIBROEUNUC6N1" target="_blank">WhatsApp</a></li>
                        <li><i class="fas fa-clock text-gold me-2"></i> Fast Response</li>
                        <li><i class="fas fa-shield-alt text-gold me-2"></i> 100% Safe & Secure</li>
                    </ul>
                    <p class="small mt-2">
                        <a href="https://wa.me/message/SVIBROEUNUC6N1" target="_blank" class="text-gold">
                            <i class="fas fa-qrcode me-1"></i> Scan to Chat on WhatsApp
                        </a>
                    </p>
                </div>
            </div>
            <hr class="bg-secondary">
            <p class="text-center small mb-0">&copy; 2026 DON STAN & CO. All rights reserved.</p>
        </div>
    </footer>

    <!-- ============================================================ -->
    <!-- WHATSAPP FLOATING BUTTON -->
    <!-- ============================================================ -->
    <a href="https://wa.me/message/SVIBROEUNUC6N1" target="_blank" class="whatsapp-float">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- ============================================================ -->
    <!-- JAVASCRIPT -->
    <!-- ============================================================ -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Load cart data from localStorage
            const cart = JSON.parse(localStorage.getItem('donstan_cart')) || [];
            
            // Get DOM elements
            const summaryItems = document.getElementById('summaryItems');
            const summaryTotal = document.getElementById('summaryTotal');
            const orderItemsHidden = document.getElementById('orderItemsHidden');
            const totalAmountHidden = document.getElementById('totalAmountHidden');
            const cartBadge = document.getElementById('cartBadge');

            // Payment method toggle
            const bankTransferRadio = document.getElementById('payment1');
            const payOnDeliveryRadio = document.getElementById('payment2');
            const bankTransferDetails = document.getElementById('bankTransferDetails');

            if (bankTransferRadio && payOnDeliveryRadio) {
                bankTransferRadio.addEventListener('change', function() {
                    if (this.checked) {
                        bankTransferDetails.style.display = 'block';
                        document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('active'));
                        document.getElementById('bankTransferOption').classList.add('active');
                    }
                });

                payOnDeliveryRadio.addEventListener('change', function() {
                    if (this.checked) {
                        bankTransferDetails.style.display = 'none';
                        document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('active'));
                        document.getElementById('payOnDeliveryOption').classList.add('active');
                    }
                });
            }

            // File upload display
            const fileInput = document.getElementById('paymentReceipt');
            const fileName = document.getElementById('fileName');

            if (fileInput) {
                fileInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        fileName.textContent = '📎 ' + this.files[0].name;
                        fileName.style.color = '#28a745';
                    } else {
                        fileName.textContent = '';
                    }
                });
            }

            // Update cart badge
            function updateCartBadge() {
                const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
                if (totalItems > 0) {
                    cartBadge.textContent = totalItems;
                    cartBadge.classList.add('show');
                } else {
                    cartBadge.classList.remove('show');
                    cartBadge.textContent = '0';
                }
            }

            // Render order summary
            function renderSummary() {
                if (cart.length === 0) {
                    summaryItems.innerHTML = `
                        <div class="text-center py-3">
                            <i class="fas fa-shopping-cart fa-2x mb-2" style="color: #ddd;"></i>
                            <p class="text-muted">Your cart is empty. Please add items before placing an order.</p>
                            <a href="collection.php" class="btn btn-dark-red btn-sm mt-2">
                                <i class="fas fa-tshirt me-2"></i>Browse Collection
                            </a>
                        </div>
                    `;
                    summaryTotal.textContent = '₦0.00';
                    // Disable form submission
                    const submitBtn = document.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.style.opacity = '0.5';
                        submitBtn.style.cursor = 'not-allowed';
                    }
                    return;
                }

                let html = '';
                let total = 0;

                cart.forEach((item) => {
                    const itemTotal = item.price * item.quantity;
                    total += itemTotal;
                    
                    html += `
                        <div class="summary-item">
                            <span>${item.name} <span class="text-muted">(x${item.quantity})</span></span>
                            <span>₦${itemTotal.toLocaleString()}</span>
                        </div>
                    `;
                });

                summaryItems.innerHTML = html;
                summaryTotal.textContent = `₦${total.toLocaleString()}`;

                // Update hidden fields
                const orderItemsText = cart.map(item => 
                    `${item.name} (Qty: ${item.quantity}) - ₦${(item.price * item.quantity).toLocaleString()}`
                ).join('\n');
                orderItemsHidden.value = orderItemsText;
                totalAmountHidden.value = total;

                // Enable submit button
                const submitBtn = document.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.style.opacity = '1';
                    submitBtn.style.cursor = 'pointer';
                }
            }

            // Payment option click handler
            document.querySelectorAll('.payment-option').forEach(option => {
                option.addEventListener('click', function() {
                    const radio = this.querySelector('input[type="radio"]');
                    radio.checked = true;
                    document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Trigger change event for bank transfer details
                    if (radio.id === 'payment1') {
                        bankTransferDetails.style.display = 'block';
                    } else if (radio.id === 'payment2') {
                        bankTransferDetails.style.display = 'none';
                    }
                });
            });

            // Delivery option click handler
            document.querySelectorAll('.delivery-option').forEach(option => {
                option.addEventListener('click', function() {
                    const radio = this.querySelector('input[type="radio"]');
                    radio.checked = true;
                    document.querySelectorAll('.delivery-option').forEach(o => o.classList.remove('active'));
                    this.classList.add('active');
                });
            });

            // Copy account number to clipboard
            window.copyToClipboard = function(text) {
                navigator.clipboard.writeText(text).then(function() {
                    // Show feedback
                    const btns = document.querySelectorAll('.copy-btn');
                    btns.forEach(btn => {
                        if (btn.textContent.includes('Copy')) {
                            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
                            setTimeout(() => {
                                btn.innerHTML = '<i class="fas fa-copy"></i> Copy';
                            }, 2000);
                        }
                    });
                });
            };

            // Clear cart after successful order
            <?php if (!empty($success_message)): ?>
                localStorage.removeItem('donstan_cart');
            <?php endif; ?>

            // Initial render
            renderSummary();
            updateCartBadge();
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>