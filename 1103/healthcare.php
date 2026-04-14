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
$category = isset($_GET['category']) ? $_GET['category'] : 'all';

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
    <title>Healthcare Products - PharmaCare</title>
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

        /* Category Filter */
        .category-filter {
            background: white;
            padding: 1rem 5%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .filter-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 0.8rem 1.5rem;
            border: 2px solid #0066cc;
            background: transparent;
            color: #0066cc;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: #0066cc;
            color: white;
        }

        /* Products Grid */
        .products-container {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 0 5%;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,102,204,0.2);
        }

        .product-img {
            height: 200px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-info h3 {
            color: #333;
            margin-bottom: 0.5rem;
            font-size: 1.3rem;
        }

        .product-category {
            color: #0066cc;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .product-brand {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .product-stock {
            color: #28a745;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: bold;
            color: #0066cc;
            margin-bottom: 1rem;
        }

        .product-actions {
            display: flex;
            gap: 0.5rem;
        }

        .add-to-cart {
            flex: 2;
            background: #0066cc;
            color: white;
            border: none;
            padding: 0.8rem;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.3s;
        }

        .add-to-cart:hover {
            background: #0052a3;
        }

        .view-details {
            flex: 1;
            background: #f8f9fa;
            color: #333;
            border: 1px solid #ddd;
            padding: 0.8rem;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .view-details:hover {
            background: #e9ecef;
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
            
            .products-grid {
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
            <li><a href="healthcare.php" class="active">Healthcare</a></li>
            <li><a href="medicines.php">Medicines</a></li>
            <li><a href="about.php">About Us</a></li>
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
                <input type="text" name="q" placeholder="Search healthcare products..." class="search-input">
                <button type="submit" class="search-btn">Search</button>
            </form>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <h1>Healthcare Products</h1>
        <p>Discover our range of wellness products, vitamins, and supplements</p>
    </section>

    <!-- Category Filter -->
    <div class="category-filter">
        <div class="filter-container">
            <button class="filter-btn <?php echo $category == 'all' ? 'active' : ''; ?>" onclick="window.location.href='healthcare.php?category=all'">All Products</button>
            <button class="filter-btn <?php echo $category == 'vitamins' ? 'active' : ''; ?>" onclick="window.location.href='healthcare.php?category=vitamins'">Vitamins</button>
            <button class="filter-btn <?php echo $category == 'supplements' ? 'active' : ''; ?>" onclick="window.location.href='healthcare.php?category=supplements'">Supplements</button>
            <button class="filter-btn <?php echo $category == 'first-aid' ? 'active' : ''; ?>" onclick="window.location.href='healthcare.php?category=first-aid'">First Aid</button>
            <button class="filter-btn <?php echo $category == 'personal-care' ? 'active' : ''; ?>" onclick="window.location.href='healthcare.php?category=personal-care'">Personal Care</button>
            <button class="filter-btn <?php echo $category == 'devices' ? 'active' : ''; ?>" onclick="window.location.href='healthcare.php?category=devices'">Medical Devices</button>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="products-container">
        <div class="products-grid">
            <!-- Product Card 1 -->
            <div class="product-card">
                <div class="product-img">💊</div>
                <div class="product-info">
                    <span class="product-category">Vitamins</span>
                    <h3>Vitamin C 1000mg</h3>
                    <p class="product-brand">HealthPlus</p>
                    <p class="product-stock">In Stock</p>
                    <div class="product-price">₹299.99</div>
                    <div class="product-actions">
                        <button class="add-to-cart">Add to Cart</button>
                        <button class="view-details">View</button>
                    </div>
                </div>
            </div>

            <!-- Product Card 2 -->
            <div class="product-card">
                <div class="product-img">💊</div>
                <div class="product-info">
                    <span class="product-category">Supplements</span>
                    <h3>Omega-3 Fish Oil</h3>
                    <p class="product-brand">Nature's Bounty</p>
                    <p class="product-stock">In Stock</p>
                    <div class="product-price">₹449.99</div>
                    <div class="product-actions">
                        <button class="add-to-cart">Add to Cart</button>
                        <button class="view-details">View</button>
                    </div>
                </div>
            </div>

            <!-- Product Card 3 -->
            <div class="product-card">
                <div class="product-img">🩹</div>
                <div class="product-info">
                    <span class="product-category">First Aid</span>
                    <h3>First Aid Kit</h3>
                    <p class="product-brand">MediSafe</p>
                    <p class="product-stock">In Stock</p>
                    <div class="product-price">₹599.99</div>
                    <div class="product-actions">
                        <button class="add-to-cart">Add to Cart</button>
                        <button class="view-details">View</button>
                    </div>
                </div>
            </div>

            <!-- Product Card 4 -->
            <div class="product-card">
                <div class="product-img">🌡️</div>
                <div class="product-info">
                    <span class="product-category">Medical Devices</span>
                    <h3>Digital Thermometer</h3>
                    <p class="product-brand">Omron</p>
                    <p class="product-stock">In Stock</p>
                    <div class="product-price">₹399.99</div>
                    <div class="product-actions">
                        <button class="add-to-cart">Add to Cart</button>
                        <button class="view-details">View</button>
                    </div>
                </div>
            </div>

            <!-- Product Card 5 -->
            <div class="product-card">
                <div class="product-img">🧴</div>
                <div class="product-info">
                    <span class="product-category">Personal Care</span>
                    <h3>Hand Sanitizer</h3>
                    <p class="product-brand">Lifebuoy</p>
                    <p class="product-stock">In Stock</p>
                    <div class="product-price">₹99.99</div>
                    <div class="product-actions">
                        <button class="add-to-cart">Add to Cart</button>
                        <button class="view-details">View</button>
                    </div>
                </div>
            </div>

            <!-- Product Card 6 -->
            <div class="product-card">
                <div class="product-img">💊</div>
                <div class="product-info">
                    <span class="product-category">Vitamins</span>
                    <h3>Vitamin D3 60K IU</h3>
                    <p class="product-brand">HealthKap</p>
                    <p class="product-stock">In Stock</p>
                    <div class="product-price">₹199.99</div>
                    <div class="product-actions">
                        <button class="add-to-cart">Add to Cart</button>
                        <button class="view-details">View</button>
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
</body>
</html>
<?php mysqli_close($conn); ?>