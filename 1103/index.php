<?php
// Start session at the very beginning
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

// Handle Logout
if (isset($_GET['logout'])) {
    // Clear all session data
    $_SESSION = array();
    
    // Destroy the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy the session
    session_destroy();
    
    // Redirect to home page
    header("Location: index.php?loggedout=1");
    exit();
}

// Close database connection at the end
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PharmaCare - Home</title>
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

        /* Welcome/Logout Banner */
        .welcome-banner {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 0.8rem 5%;
            text-align: center;
            font-weight: 500;
            animation: slideDown 0.5s ease;
        }

        .logout-banner {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            padding: 0.8rem 5%;
            text-align: center;
            font-weight: 500;
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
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

        .nav-links a:hover {
            color: #0066cc;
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

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #000000 0%, #0066cc 100%);
            color: white;
            padding: 4rem 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 2rem;
        }

        .hero-content {
            flex: 1;
            min-width: 300px;
        }

        .hero-content h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .hero-content p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-btn {
            background-color: white;
            color: #0066cc;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .cta-btn:hover {
            transform: translateY(-2px);
        }

        .hero-image {
            flex: 1;
            text-align: right;
            min-width: 300px;
        }

        .hero-image img {
            max-width: 80%;
            height: auto;
        }

        /* Categories Section */
        .categories {
            padding: 3rem 5%;
            background-color: white;
        }

        .section-title {
            text-align: center;
            margin-bottom: 2rem;
            color: #000000;
            font-size: 2rem;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .category-card {
            background-color: #f8f9fa;
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid #e0e0e0;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,102,204,0.2);
            border-color: #0066cc;
        }

        .category-img {
            height: 150px;
            background-color: #0066cc;
            opacity: 0.1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
        }

        .category-info {
            padding: 1.5rem;
            text-align: center;
        }

        .category-info h3 {
            color: #000000;
            margin-bottom: 0.5rem;
        }

        .category-info p {
            color: #666;
            margin-bottom: 1rem;
        }

        .category-btn {
            background-color: transparent;
            color: #0066cc;
            border: 2px solid #0066cc;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .category-btn:hover {
            background-color: #0066cc;
            color: white;
        }

        /* Footer */
        .footer {
            background-color: #000000;
            color: white;
            padding: 3rem 5% 1rem;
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
                gap: 1rem;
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
            
            .hero-content h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Welcome/Logout Banner -->
    <?php if(isset($_GET['loggedout'])): ?>
        <div class="logout-banner">
            👋 You have been successfully logged out. Thank you for visiting PharmaCare!
        </div>
    <?php endif; ?>

    <?php if($current_user): ?>
        <div class="welcome-banner">
            🎉 Welcome back, <strong><?php echo htmlspecialchars($current_user['full_name']); ?></strong>! Glad to see you again.
        </div>
    <?php endif; ?>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="logo"><a href="index.php">Pharma<span>Care</span></a></div>
        
        <ul class="nav-links">
            <li><a href="index.php" style="color: #0066cc; font-weight: 600;">Home</a></li>
            <li><a href="healthcare.php">Healthcare</a></li>
            <li><a href="medicines.php">Medicines</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="payment.php">Payment</a></li>
        </ul>
        
        <div class="user-menu">
            <?php if($current_user): ?>
                <span class="welcome-text">Hi, <strong><?php echo htmlspecialchars($current_user['full_name']); ?></strong></span>
                <a href="?logout=1" class="logout-btn">Logout</a>
            <?php else: ?>
                <a href="login.php" class="login-btn">Login</a>
                <a href="register.php" class="register-btn">Register</a>
            <?php endif; ?>
        </div>

        <div class="search-container">
            <form action="search.php" method="GET" style="display: flex; width: 100%;">
                <input type="text" name="q" placeholder="Search medicines..." class="search-input" required>
                <button type="submit" class="search-btn">Search</button>
            </form>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Your Health, Our Priority</h1>
            <p>Get all your medicines delivered at your doorstep with 24/7 customer support</p>
            <button class="cta-btn" onclick="window.location.href='medicines.php'">Shop Now</button>
        </div>
        <div class="hero-image">
            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='300' viewBox='0 0 400 300'%3E%3Crect width='400' height='300' fill='%23ffffff' opacity='0.1'/%3E%3Ctext x='50' y='150' font-family='Arial' font-size='24' fill='%23ffffff'%3EPharmacy Illustration%3C/text%3E%3C/svg%3E" alt="Pharmacy">
        </div>
    </section>

    <!-- Categories -->
    <section class="categories">
        <h2 class="section-title">Shop by Category</h2>
        <div class="category-grid">
            <div class="category-card">
                <div class="category-img">💊</div>
                <div class="category-info">
                    <h3>Prescription Medicines</h3>
                    <p>Safe & authentic medicines</p>
                    <button class="category-btn" onclick="window.location.href='medicines.php?category=prescription'">Browse</button>
                </div>
            </div>
            <div class="category-card">
                <div class="category-img">🌿</div>
                <div class="category-info">
                    <h3>Healthcare Products</h3>
                    <p>Vitamins & supplements</p>
                    <button class="category-btn" onclick="window.location.href='healthcare.php'">Browse</button>
                </div>
            </div>
            <div class="category-card">
                <div class="category-img">🏥</div>
                <div class="category-info">
                    <h3>Medical Devices</h3>
                    <p>Equipment & accessories</p>
                    <button class="category-btn" onclick="window.location.href='medicines.php?category=devices'">Browse</button>
                </div>
            </div>
        </div>
    </section>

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

    <?php mysqli_close($conn); ?>
</body>
</html>