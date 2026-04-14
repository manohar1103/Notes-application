<?php
// Start session
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'pharmacy_website');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8mb4");

// Initialize variables
$current_user = null;

// Check if user is logged in
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $query = "SELECT * FROM users WHERE id = '$user_id'";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $current_user = mysqli_fetch_assoc($result);
    }
}

// Handle payment submission
$payment_success = false;
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['make_payment'])) {
    // Process payment here
    $payment_success = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - PharmaCare</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f5f5;
        }

        /* Navigation Bar */
        .navbar {
            background-color: #000000;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #0066cc;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .logo {
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .logo span {
            color: #0066cc;
        }

        .logo a {
            text-decoration: none;
            color: white;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #0066cc;
        }

        .active {
            color: #0066cc !important;
            font-weight: 600;
        }

        /* User Menu */
        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .welcome-text {
            color: white;
            font-size: 0.9rem;
            background: rgba(255,255,255,0.1);
            padding: 0.5rem 1rem;
            border-radius: 20px;
        }

        .welcome-text strong {
            color: #0066cc;
        }

        .logout-btn {
            background-color: #dc3545;
            color: white;
            padding: 0.5rem 1.2rem;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background-color 0.3s;
        }

        .logout-btn:hover {
            background-color: #c82333;
        }

        .login-btn, .register-btn {
            color: white;
            padding: 0.5rem 1.2rem;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .login-btn {
            background-color: #0066cc;
        }

        .login-btn:hover {
            background-color: #0052a3;
        }

        .register-btn {
            background-color: transparent;
            border: 1px solid white;
        }

        .register-btn:hover {
            background-color: white;
            color: #000000;
        }

        /* Search Bar */
        .search-container {
            background: white;
            border-radius: 25px;
            overflow: hidden;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .search-input {
            padding: 0.5rem 1rem;
            border: none;
            width: 300px;
            outline: none;
            font-size: 0.9rem;
        }

        .search-btn {
            background-color: #0066cc;
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.3s;
        }

        .search-btn:hover {
            background-color: #0052a3;
        }

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, #000000 0%, #0066cc 100%);
            color: white;
            padding: 3rem 5%;
            text-align: center;
        }

        .page-header h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .page-header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Payment Container */
        .payment-container {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 0 5%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        /* Order Summary */
        .order-summary {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            height: fit-content;
        }

        .order-summary h2 {
            color: #333;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #0066cc;
        }

        .cart-items {
            margin-bottom: 1.5rem;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }

        .item-info h4 {
            color: #333;
            margin-bottom: 0.3rem;
        }

        .item-info p {
            color: #666;
            font-size: 0.9rem;
        }

        .item-price {
            font-weight: bold;
            color: #0066cc;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 0;
            color: #666;
        }

        .summary-row.total {
            border-top: 2px solid #333;
            margin-top: 0.5rem;
            padding-top: 1rem;
            font-size: 1.2rem;
            font-weight: bold;
            color: #333;
        }

        /* Payment Methods */
        .payment-methods {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .payment-methods h2 {
            color: #333;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #0066cc;
        }

        .method-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .method-tab {
            flex: 1;
            padding: 1rem;
            border: 2px solid #e0e0e0;
            background: white;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            min-width: 120px;
        }

        .method-tab:hover,
        .method-tab.active {
            border-color: #0066cc;
            background: #e3f2fd;
            color: #0066cc;
        }

        .payment-form {
            display: none;
        }

        .payment-form.active {
            display: block;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #555;
            font-weight: 500;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #0066cc;
            box-shadow: 0 0 0 3px rgba(0,102,204,0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .pay-btn {
            width: 100%;
            padding: 1rem;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 1rem;
        }

        .pay-btn:hover {
            background: #218838;
        }

        .secure-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #28a745;
            margin-top: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            font-size: 0.9rem;
        }

        /* Success Modal */
        .success-modal {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            text-align: center;
            max-width: 400px;
            animation: slideUp 0.5s ease;
        }

        .success-icon {
            font-size: 5rem;
            color: #28a745;
            margin-bottom: 1rem;
        }

        .modal-content h2 {
            color: #333;
            margin-bottom: 1rem;
        }

        .modal-content p {
            color: #666;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .modal-btn {
            background: #0066cc;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }

        .modal-btn:hover {
            background: #0052a3;
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Footer */
        .footer {
            background-color: #000000;
            color: white;
            padding: 3rem 5% 1rem;
            margin-top: 3rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            color: #0066cc;
            margin-bottom: 1rem;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 0.5rem;
        }

        .footer-section a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: #0066cc;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #333;
            color: #888;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                align-items: stretch;
            }
            
            .nav-links {
                justify-content: center;
            }
            
            .user-menu {
                justify-content: center;
            }
            
            .search-container {
                width: 100%;
            }
            
            .search-input {
                width: 100%;
            }
            
            .payment-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="logo"><a href="index.php">Pharma<span>Care</span></a></div>
        
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="healthcare.php">Healthcare</a></li>
            <li><a href="medicines.php">Medicines</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="payment.php" class="active">Payment</a></li>
        </ul>
        
        <div class="user-menu">
            <?php if($current_user): ?>
                <span class="welcome-text">Hi, <strong><?php echo htmlspecialchars($current_user['full_name']); ?></strong></span>
                <a href="logout.php" class="logout-btn">Logout</a>
            <?php else: ?>
                <a href="login.php" class="login-btn">Login</a>
                <a href="register.php" class="register-btn">Register</a>
            <?php endif; ?>
        </div>

        <div class="search-container">
            <form action="search.php" method="GET" style="display: flex; width: 100%;">
                <input type="text" name="q" placeholder="Search..." class="search-input">
                <button type="submit" class="search-btn">Search</button>
            </form>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <h1>Secure Checkout</h1>
        <p>Complete your payment safely and securely</p>
    </section>

    <!-- Payment Container -->
    <div class="payment-container">
        <!-- Order Summary -->
        <div class="order-summary">
            <h2>Order Summary</h2>
            <div class="cart-items">
                <div class="cart-item">
                    <div class="item-info">
                        <h4>Amoxicillin 500mg</h4>
                        <p>Quantity: 2</p>
                    </div>
                    <div class="item-price">₹259.98</div>
                </div>
                <div class="cart-item">
                    <div class="item-info">
                        <h4>Vitamin C 1000mg</h4>
                        <p>Quantity: 1</p>
                    </div>
                    <div class="item-price">₹299.99</div>
                </div>
                <div class="cart-item">
                    <div class="item-info">
                        <h4>First Aid Kit</h4>
                        <p>Quantity: 1</p>
                    </div>
                    <div class="item-price">₹599.99</div>
                </div>
            </div>
            
            <div class="summary-row">
                <span>Subtotal</span>
                <span>₹1,159.96</span>
            </div>
            <div class="summary-row">
                <span>Shipping</span>
                <span>₹40.00</span>
            </div>
            <div class="summary-row">
                <span>Tax (GST 12%)</span>
                <span>₹139.20</span>
            </div>
            <div class="summary-row total">
                <span>Total</span>
                <span>₹1,339.16</span>
            </div>
        </div>

        <!-- Payment Methods -->
        <div class="payment-methods">
            <h2>Payment Method</h2>
            
            <div class="method-tabs">
                <button class="method-tab active" onclick="showPaymentForm('card')">💳 Card</button>
                <button class="method-tab" onclick="showPaymentForm('upi')">📱 UPI</button>
                <button class="method-tab" onclick="showPaymentForm('netbanking')">🏦 Net Banking</button>
                <button class="method-tab" onclick="showPaymentForm('cod')">💵 Cash on Delivery</button>
            </div>

            <!-- Card Payment Form -->
            <form id="card-form" class="payment-form active" method="POST">
                <div class="form-group">
                    <label>Card Number</label>
                    <input type="text" placeholder="1234 5678 9012 3456" maxlength="19">
                </div>
                <div class="form-group">
                    <label>Card Holder Name</label>
                    <input type="text" placeholder="John Doe">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Expiry Date</label>
                        <input type="text" placeholder="MM/YY">
                    </div>
                    <div class="form-group">
                        <label>CVV</label>
                        <input type="password" placeholder="123" maxlength="3">
                    </div>
                </div>
                <button type="submit" name="make_payment" class="pay-btn">Pay ₹1,339.16</button>
            </form>

            <!-- UPI Payment Form -->
            <form id="upi-form" class="payment-form" method="POST">
                <div class="form-group">
                    <label>UPI ID</label>
                    <input type="text" placeholder="username@okhdfcbank">
                </div>
                <div class="form-group">
                    <label>Select UPI App</label>
                    <select>
                        <option>Google Pay</option>
                        <option>PhonePe</option>
                        <option>Paytm</option>
                        <option>BHIM</option>
                    </select>
                </div>
                <button type="submit" name="make_payment" class="pay-btn">Pay ₹1,339.16</button>
            </form>

            <!-- Net Banking Form -->
            <form id="netbanking-form" class="payment-form" method="POST">
                <div class="form-group">
                    <label>Select Bank</label>
                    <select>
                        <option>SBI</option>
                        <option>HDFC</option>
                        <option>ICICI</option>
                        <option>Axis</option>
                        <option>Kotak</option>
                    </select>
                </div>
                <button type="submit" name="make_payment" class="pay-btn">Pay ₹1,339.16</button>
            </form>

            <!-- Cash on Delivery Form -->
            <form id="cod-form" class="payment-form" method="POST">
                <div class="form-group">
                    <label>Delivery Address</label>
                    <textarea rows="3" style="width: 100%; padding: 0.8rem; border: 2px solid #e0e0e0; border-radius: 8px;"><?php echo $current_user ? htmlspecialchars($current_user['address']) : ''; ?></textarea>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" value="<?php echo $current_user ? htmlspecialchars($current_user['phone']) : ''; ?>">
                </div>
                <button type="submit" name="make_payment" class="pay-btn">Place Order (Pay on Delivery)</button>
            </form>

            <div class="secure-badge">
                <span>🔒</span>
                <span>Your payment information is secure and encrypted</span>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <?php if($payment_success): ?>
    <div class="success-modal">
        <div class="modal-content">
            <div class="success-icon">✅</div>
            <h2>Payment Successful!</h2>
            <p>Your order has been placed successfully. You will receive a confirmation shortly.</p>
            <button class="modal-btn" onclick="window.location.href='index.php'">Continue Shopping</button>
        </div>
    </div>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>PharmaCare</h3>
                <p>Your trusted online pharmacy partner</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="faq.php">FAQs</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact</h3>
                <ul>
                    <li>📞 1-800-PHARMA</li>
                    <li>✉️ info@pharmacare.com</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> PharmaCare. All rights reserved.</p>
        </div>
    </footer>

    <script>
        function showPaymentForm(method) {
            // Hide all forms
            document.getElementById('card-form').classList.remove('active');
            document.getElementById('upi-form').classList.remove('active');
            document.getElementById('netbanking-form').classList.remove('active');
            document.getElementById('cod-form').classList.remove('active');
            
            // Show selected form
            document.getElementById(method + '-form').classList.add('active');
            
            // Update active tab
            var tabs = document.getElementsByClassName('method-tab');
            for(var i = 0; i < tabs.length; i++) {
                tabs[i].classList.remove('active');
            }
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>