<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth_check.php';

// Handle Buy Now before any output
// Replace the existing buy now handler at the top of products.php
if (isset($_POST['buy_now'])) {
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
    
    if (!$user_id) {
        echo "<script>alert('Please login to buy'); window.location.href='login.php';</script>";
        exit();
    }

    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Get product details with prepared statement
        $product_stmt = $conn->prepare("SELECT price, stock FROM products WHERE id = ? AND status = 1");
        $product_stmt->bind_param("i", $product_id);
        $product_stmt->execute();
        $product_result = $product_stmt->get_result();
        $product = $product_result->fetch_assoc();
        
        if (!$product) {
            throw new Exception("Product not found or unavailable");
        }

        if ($product['stock'] < 1) {
            throw new Exception("Product out of stock");
        }
        
        $total_amount = $product['price'];
        
        // Create order
        $order_stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, status, payment_status, is_direct_buy) VALUES (?, ?, 'pending', 'pending', 1)");
        $order_stmt->bind_param("id", $user_id, $total_amount);
        $order_stmt->execute();
        
        $order_id = $conn->insert_id;
        
        // Add order item
        $order_item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, 1, ?)");
        $order_item_stmt->bind_param("iid", $order_id, $product_id, $product['price']);
        $order_item_stmt->execute();
        
        // Update stock
        $update_stock = $conn->prepare("UPDATE products SET stock = stock - 1 WHERE id = ?");
        $update_stock->bind_param("i", $product_id);
        $update_stock->execute();
        
        $conn->commit();
        
        header("Location: checkout.php?order_id=" . $order_id);
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>alert('Error: " . $e->getMessage() . "'); window.location.href='products.php';</script>";
        exit();
    }
}

$conn = mysqli_connect("127.0.0.1", "root", "", "student_only_ecommerce");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Build product query with filters
$query = "SELECT p.*, pc.name as category_name FROM products p 
          LEFT JOIN product_categories pc ON p.category_id = pc.id 
          WHERE p.status = 1";

$conditions = [];
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $conditions[] = "(p.name LIKE '%$search%' OR p.description LIKE '%$search%')";
}
if (isset($_GET['category']) && !empty($_GET['category'])) {
    $category = intval($_GET['category']);
    $conditions[] = "p.category_id = '$category'";
}
if (isset($_GET['max_price']) && !empty($_GET['max_price'])) {
    $max_price = floatval($_GET['max_price']);
    $conditions[] = "p.price <= '$max_price'";
}

if (!empty($conditions)) {
    $query .= " AND " . implode(" AND ", $conditions);
}
$query .= " ORDER BY p.id DESC";
$result = mysqli_query($conn, $query);

require_once 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Products</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --accent: #4cc9f0;
            --background: #f8f9fa;
            --card-bg: #ffffff;
            --text-dark: #2b2d42;
            --text-light: #8d99ae;
            --success: #2ec4b6;
            --danger: #e71d36;
            --header-height: 80px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--background);
            color: var(--text-dark);
        }

        .page-wrapper {
            position: relative;
            min-height: 100vh;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            padding: 80px 0 120px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
            margin-bottom: -50px;
            clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1563453392212-326f5e854473?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') center/cover;
            opacity: 0.1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        /* Main Container */
        .container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Filters Section */
        .filters-section {
            background-color: var(--card-bg);
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 25px;
            margin-bottom: 40px;
            position: relative;
            z-index: 10;
        }

        .filters-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .filters-header h2 {
            font-size: 1.5rem;
            font-weight: 600;
            display: flex;
            align-items: center;
        }

        .filters-header h2 i {
            margin-right: 10px;
            color: var(--primary);
        }

        .filters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .filter-item {
            position: relative;
        }

        .filter-item label {
            display: block;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 8px;
            color: var(--text-light);
        }

        .filter-input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e1e5eb;
            border-radius: 8px;
            font-size: 1rem;
            background: white;
            transition: all 0.3s ease;
        }

        .filter-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
            outline: none;
        }

        .search-icon {
            position: absolute;
            right: 15px;
            top: 42px;
            color: var(--text-light);
        }

        .btn-apply {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-top: 24px;
        }

        .btn-apply:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 14px rgba(67, 97, 238, 0.25);
        }

        .btn-apply i {
            margin-right: 8px;
        }

        /* Products Layout */
        .products-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .products-count {
            font-size: 1.1rem;
            color: var(--text-light);
        }

        .products-count strong {
            color: var(--text-dark);
        }

        .products-sort select {
            padding: 8px 15px;
            border: 1px solid #e1e5eb;
            border-radius: 8px;
            background-color: white;
            font-size: 0.9rem;
            cursor: pointer;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }

        /* Product Card */
        .product-card {
            background-color: var(--card-bg);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        .product-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background-color: var(--accent);
            color: white;
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 1;
        }

        .product-image {
            position: relative;
            overflow: hidden;
            height: 220px;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.1);
        }

        .product-image::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 30%;
            background: linear-gradient(to top, rgba(0,0,0,0.05), transparent);
        }

        .product-actions {
            position: absolute;
            top: 15px;
            right: 15px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            opacity: 0;
            transform: translateX(10px);
            transition: all 0.3s ease;
        }

        .product-card:hover .product-actions {
            opacity: 1;
            transform: translateX(0);
        }

        .action-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .action-btn:hover {
            background: var(--primary);
            color: white;
        }

        .product-info {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-category {
            font-size: 0.85rem;
            color: var(--text-light);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .product-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--text-dark);
            line-height: 1.4;
        }

        .product-desc {
            font-size: 0.9rem;
            color: var(--text-light);
            margin-bottom: 15px;
            line-height: 1.6;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .product-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary);
        }

        .product-stock {
            display: flex;
            align-items: center;
            font-size: 0.9rem;
            color: var(--text-light);
        }

        .stock-indicator {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 6px;
        }

        .in-stock {
            background-color: var(--success);
        }

        .low-stock {
            background-color: #f9c74f;
        }

        .out-stock {
            background-color: var(--danger);
        }

        .product-buttons {
            margin-top: auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .btn-cart, .btn-buy {
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
        }

        .btn-cart {
            background-color: #f1f5f9;
            color: var(--text-dark);
        }

        .btn-cart:hover {
            background-color: #e9ecef;
        }

        .btn-buy {
            background: var(--primary);
            color: white;
        }

        .btn-buy:hover {
            background: var(--secondary);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        .btn-cart i, .btn-buy i {
            margin-right: 8px;
        }

        /* No Products Found */
        .no-products {
            text-align: center;
            padding: 60px 0;
        }

        .no-products i {
            font-size: 3rem;
            color: var(--text-light);
            margin-bottom: 20px;
        }

        .no-products h3 {
            font-size: 1.5rem;
            color: var(--text-dark);
            margin-bottom: 15px;
        }

        .no-products p {
            color: var(--text-light);
            max-width: 500px;
            margin: 0 auto;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            list-style: none;
            margin: 40px 0;
        }

        .pagination li {
            margin: 0 5px;
        }

        .pagination a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            text-decoration: none;
            color: var(--text-dark);
            background-color: white;
            border: 1px solid #e1e5eb;
            transition: all 0.3s ease;
        }

        .pagination a:hover, .pagination a.active {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        /* Media Queries */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 2.8rem;
            }
        }

        @media (max-width: 768px) {
            .hero {
                padding: 60px 0 100px;
            }
            .hero h1 {
                font-size: 2.2rem;
            }
            .products-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
                gap: 20px;
            }
        }

        @media (max-width: 576px) {
            .hero h1 {
                font-size: 1.8rem;
            }
            .filters-grid {
                grid-template-columns: 1fr;
            }
            .products-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <h1>Medical Products Collection</h1>
                <p>High-quality medical supplies for professionals and home care</p>
            </div>
        </section>

        <div class="container">
            <!-- Filters Section -->
            <section class="filters-section">
                <div class="filters-header">
                    <h2><i class="fas fa-sliders-h"></i> Filter Products</h2>
                </div>
                
                <div class="filters-grid">
                    <div class="filter-item">
                        <label for="search">Search Products</label>
                        <input type="text" id="search" class="filter-input" placeholder="Search by name or description..." 
                            value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                        <i class="fas fa-search search-icon"></i>
                    </div>
                    
                    <div class="filter-item">
                        <label for="category">Product Category</label>
                        <select id="category" class="filter-input">
                            <option value="">All Categories</option>
                            <?php
                            $categories_result = mysqli_query($conn, "SELECT * FROM product_categories WHERE status = 1");
                            while ($cat = mysqli_fetch_assoc($categories_result)) {
                                $selected = (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'selected' : '';
                                echo "<option value='{$cat['id']}' $selected>{$cat['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="filter-item">
                        <label for="max_price">Maximum Price</label>
                        <input type="number" id="max_price" class="filter-input" placeholder="Enter max price" 
                            min="0" step="1" value="<?php echo isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : ''; ?>">
                    </div>
                    
                    <div class="filter-item">
                        <button onclick="applyFilters()" class="btn-apply">
                            <i class="fas fa-filter"></i> Apply Filters
                        </button>
                    </div>
                </div>
            </section>

            <!-- Products Section -->
            <section class="products-section">
                <div class="products-header">
                    <div class="products-count">
                        <span>Showing <strong><?php echo mysqli_num_rows($result); ?></strong> products</span>
                    </div>
                    
                    <div class="products-sort">
                        <select id="sort-products">
                            <option value="newest">Newest First</option>
                            <option value="price-low">Price: Low to High</option>
                            <option value="price-high">Price: High to Low</option>
                            <option value="popular">Most Popular</option>
                        </select>
                    </div>
                </div>
                
                <div class="products-grid">
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($product = mysqli_fetch_assoc($result)) {
                            // Determine stock status
                            $stock_status = '';
                            $stock_class = '';
                            if ($product['stock'] > 10) {
                                $stock_status = 'In Stock';
                                $stock_class = 'in-stock';
                            } elseif ($product['stock'] > 0) {
                                $stock_status = 'Low Stock';
                                $stock_class = 'low-stock';
                            } else {
                                $stock_status = 'Out of Stock';
                                $stock_class = 'out-stock';
                            }
                            ?>
                            <div class="product-card">
                                <?php if ($product['stock'] <= 5 && $product['stock'] > 0): ?>
                                    <div class="product-badge">Limited Stock</div>
                                <?php endif; ?>
                                
                                <div class="product-image">
                                    <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                                    <div class="product-actions">
                                        <div class="action-btn"><i class="far fa-heart"></i></div>
                                        <div class="action-btn"><i class="fas fa-eye"></i></div>
                                        <div class="action-btn"><i class="fas fa-share-alt"></i></div>
                                    </div>
                                </div>
                                
                                <div class="product-info">
                                    <div class="product-category"><?php echo $product['category_name'] ?: 'Uncategorized'; ?></div>
                                    <h3 class="product-title"><?php echo $product['name']; ?></h3>
                                    <p class="product-desc"><?php echo $product['description']; ?></p>
                                    
                                    <div class="product-meta">
                                        <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                                        <div class="product-stock">
                                            <span class="stock-indicator <?php echo $stock_class; ?>"></span>
                                            <?php echo $stock_status; ?>
                                        </div>
                                    </div>
                                    
                                    <form method="POST" action="" class="product-buttons">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <button type="submit" name="add_to_cart" class="btn-cart">
                                            <i class="fas fa-shopping-cart"></i> Add to Cart
                                        </button>
                                        <button type="submit" name="buy_now" class="btn-buy">
                                            <i class="fas fa-bolt"></i> Buy Now
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        ?>
                        <div class="no-products">
                            <i class="fas fa-search"></i>
                            <h3>No Products Found</h3>
                            <p>We couldn't find any products matching your criteria. Try adjusting your filters or search terms.</p>
                        </div>
                        <?php
                    }
                    ?>
                </div>
                
                <!-- Simple Pagination (you can make this dynamic) -->
                <ul class="pagination">
                    <li><a href="#"><i class="fas fa-chevron-left"></i></a></li>
                    <li><a href="#" class="active">1</a></li>
                    <li><a href="#">2</a></li>
                    <li><a href="#">3</a></li>
                    <li><a href="#"><i class="fas fa-ellipsis-h"></i></a></li>
                    <li><a href="#">10</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i></a></li>
                </ul>
            </section>
        </div>
    </div>

    <?php
    // Add to Cart functionality
    if (isset($_POST['add_to_cart'])) {
        $product_id = $_POST['product_id'];
        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        
        if (!$user_id) {
            echo "<script>alert('Please login to add items to cart'); window.location.href='login.php';</script>";
        } else {
            $check_query = "SELECT * FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
            $check_result = mysqli_query($conn, $check_query);
            
            if (mysqli_num_rows($check_result) > 0) {
                $update_query = "UPDATE cart SET quantity = quantity + 1 WHERE user_id = '$user_id' AND product_id = '$product_id'";
                mysqli_query($conn, $update_query);
            } else {
                $insert_query = "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', 1)";
                mysqli_query($conn, $insert_query);
            }
            echo "<script>alert('Product added to cart!');</script>";
        }
    }
    ?>

    <?php require_once 'includes/footer.php'; ?>

    <script>
        function applyFilters() {
            const search = document.getElementById('search').value;
            const category = document.getElementById('category').value;
            const maxPrice = document.getElementById('max_price').value;
            
            let url = 'products.php?';
            if (search) url += 'search=' + encodeURIComponent(search) + '&';
            if (category) url += 'category=' + category + '&';
            if (maxPrice) url += 'max_price=' + maxPrice + '&';
            
            window.location.href = url;
        }

        document.getElementById('search').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                applyFilters();
            }
        });

        // Sort functionality - this would need backend integration to work fully
        document.getElementById('sort-products').addEventListener('change', function() {
            // You can implement sorting here or add it to your filter function
            console.log('Sort changed to: ' + this.value);
        });
    </script>
</body>
</html>