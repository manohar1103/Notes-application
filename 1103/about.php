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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - PharmaCare</title>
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
            max-width: 800px;
            margin: 0 auto;
        }

        /* About Content */
        .about-content {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 0 5%;
        }

        .about-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .about-section h2 {
            color: #0066cc;
            margin-bottom: 1.5rem;
            font-size: 2rem;
        }

        .about-section p {
            color: #666;
            line-height: 1.8;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        /* Mission Vision */
        .mission-vision {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .mission-card, .vision-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .mission-card:hover, .vision-card:hover {
            transform: translateY(-5px);
        }

        .mission-card {
            border-top: 4px solid #0066cc;
        }

        .vision-card {
            border-top: 4px solid #28a745;
        }

        .mission-card h3, .vision-card h3 {
            font-size: 1.8rem;
            margin-bottom: 1rem;
            color: #333;
        }

        .mission-card p, .vision-card p {
            color: #666;
            line-height: 1.8;
        }

        /* Values */
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .value-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s;
        }

        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,102,204,0.2);
        }

        .value-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .value-card h4 {
            color: #0066cc;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }

        .value-card p {
            color: #666;
            line-height: 1.6;
        }

        /* Team Section */
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .team-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .team-card:hover {
            transform: translateY(-5px);
        }

        .team-img {
            height: 250px;
            background: linear-gradient(135deg, #0066cc, #0052a3);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 5rem;
        }

        .team-info {
            padding: 1.5rem;
            text-align: center;
        }

        .team-info h4 {
            color: #333;
            margin-bottom: 0.5rem;
            font-size: 1.3rem;
        }

        .team-info p {
            color: #0066cc;
            margin-bottom: 1rem;
            font-weight: 500;
        }

        .team-info .bio {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        /* Stats Section */
        .stats-section {
            background: linear-gradient(135deg, #0066cc, #0052a3);
            color: white;
            padding: 3rem 5%;
            margin: 3rem 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }

        .stat-item h3 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .stat-item p {
            font-size: 1.1rem;
            opacity: 0.9;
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
            
            .mission-vision {
                grid-template-columns: 1fr;
            }
            
            .page-header h1 {
                font-size: 2rem;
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
            <li><a href="about.php" class="active">About Us</a></li>
            <li><a href="payment.php">Payment</a></li>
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
                <input type="text" name="q" placeholder="Search medicines..." class="search-input">
                <button type="submit" class="search-btn">Search</button>
            </form>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <h1>About PharmaCare</h1>
        <p>Your trusted partner in healthcare since 2020. We're committed to making quality healthcare accessible to everyone.</p>
    </section>

    <!-- About Content -->
    <div class="about-content">
        <!-- Mission & Vision -->
        <div class="mission-vision">
            <div class="mission-card">
                <h3>Our Mission</h3>
                <p>To provide authentic, affordable, and accessible healthcare products to every doorstep, ensuring the well-being of our community through innovative solutions and exceptional service.</p>
            </div>
            <div class="vision-card">
                <h3>Our Vision</h3>
                <p>To become India's most trusted online pharmacy platform, revolutionizing healthcare delivery through technology and compassion.</p>
            </div>
        </div>

        <!-- Our Story -->
        <div class="about-section">
            <h2>Our Story</h2>
            <p>Founded in 2020, PharmaCare began with a simple idea: making healthcare accessible to everyone. What started as a small pharmacy in Mumbai has now grown into a trusted online platform serving thousands of customers across India.</p>
            <p>Our journey has been driven by a passion for healthcare and a commitment to excellence. We've built strong relationships with licensed manufacturers and suppliers to ensure that every product we deliver is 100% authentic and safe.</p>
            <p>Today, we're proud to be one of the fastest-growing online pharmacy platforms, with a team of dedicated healthcare professionals working round the clock to serve you better.</p>
        </div>

        <!-- Our Values -->
        <div class="about-section">
            <h2>Our Core Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">💊</div>
                    <h4>Quality First</h4>
                    <p>We never compromise on quality. Every product is verified and sourced from licensed manufacturers.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">❤️</div>
                    <h4>Customer Centric</h4>
                    <p>Your health and satisfaction are at the heart of everything we do.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🔒</div>
                    <h4>Trust & Integrity</h4>
                    <p>We operate with complete transparency and maintain the highest ethical standards.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🚀</div>
                    <h4>Innovation</h4>
                    <p>Constantly evolving to provide you with the best healthcare solutions.</p>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="stats-section">
            <div class="stats-grid">
                <div class="stat-item">
                    <h3>50K+</h3>
                    <p>Happy Customers</p>
                </div>
                <div class="stat-item">
                    <h3>10K+</h3>
                    <p>Products</p>
                </div>
                <div class="stat-item">
                    <h3>500+</h3>
                    <p>Cities Served</p>
                </div>
                <div class="stat-item">
                    <h3>24/7</h3>
                    <p>Customer Support</p>
                </div>
            </div>
        </div>

        <!-- Our Team -->
        <div class="about-section">
            <h2>Meet Our Leadership Team</h2>
            <div class="team-grid">
                <div class="team-card">
                    <div class="team-img">👨‍⚕️</div>
                    <div class="team-info">
                        <h4>Dr. Rajesh Kumar</h4>
                        <p>Founder & CEO</p>
                        <p class="bio">20+ years in healthcare industry, passionate about making quality healthcare accessible.</p>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-img">👩‍⚕️</div>
                    <div class="team-info">
                        <h4>Dr. Priya Singh</h4>
                        <p>Chief Medical Officer</p>
                        <p class="bio">Leading our medical team to ensure all products meet the highest quality standards.</p>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-img">👨‍💻</div>
                    <div class="team-info">
                        <h4>Amit Patel</h4>
                        <p>Chief Technology Officer</p>
                        <p class="bio">Building innovative solutions to make healthcare more accessible through technology.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
                    <li><a href="terms.php">Terms & Conditions</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact</h3>
                <ul>
                    <li>📞 1-800-PHARMA</li>
                    <li>✉️ info@pharmacare.com</li>
                    <li>📍 Mumbai, India</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> PharmaCare. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
<?php mysqli_close($conn); ?>