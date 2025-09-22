<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth_check.php';

// Change this line at the top of the file
$conn = mysqli_connect("127.0.0.1", "root", "", "student_only_ecommerce");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : null;

if (!$user_id || !$order_id) {
    header("Location: products.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            --primary-color: #2a2e7e;
            --secondary-color: #00c4cc;
            --accent-color: #ff6b6b;
            --bg-light: #f8fafc;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --shadow-hover: 0 20px 40px rgba(0, 0, 0, 0.12);
        }

        .checkout-container {
            max-width: 1200px;
            margin: 4rem auto;
            background: #ffffff;
            padding: 3rem;
            border-radius: 24px;
            box-shadow: var(--shadow);
            animation: fadeInUp 0.8s ease-out;
        }

        .checkout-header {
            text-align: center;
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 2px solid var(--border-color);
        }

        .checkout-header h1 {
            color: var(--primary-color);
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            /* -webkit-background-clip: text; */
            -webkit-text-fill-color: transparent;
        }

        .order-section {
            background: var(--bg-light);
            padding: 2.5rem;
            border-radius: 20px;
            margin-bottom: 2.5rem;
            border: 1px solid var(--border-color);
        }

        .section-title {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--border-color);
        }

        .section-title i {
            font-size: 2rem;
            color: var(--secondary-color);
            margin-right: 1.5rem;
        }

        .order-item {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            margin-bottom: 1.5rem;
            transition: all 0.4s ease;
            border: 1px solid var(--border-color);
            display: grid;
            grid-template-columns: 3fr 1fr 1fr 1fr;
            gap: 1.5rem;
            align-items: center;
        }

        .order-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
            border-color: var(--secondary-color);
        }

        .order-item p {
            margin: 0;
            color: var(--text-dark);
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .order-item .price {
            color: var(--accent-color);
            font-weight: 700;
            font-size: 1.3rem;
        }

        .total-amount {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 2rem;
            border-radius: 16px;
            text-align: right;
            margin-top: 2.5rem;
            box-shadow: 0 10px 20px rgba(42, 46, 126, 0.2);
        }

        .total-amount h4 {
            margin: 0;
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .checkout-form {
            margin-top: 3rem;
        }

        .form-group {
            margin-bottom: 2rem;
        }

        textarea, select {
            width: 100%;
            padding: 1.2rem;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            background: white;
            color: var(--text-dark);
        }

        textarea:focus, select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 4px rgba(0, 196, 204, 0.1);
            outline: none;
        }

        textarea::placeholder {
            color: var(--text-muted);
        }

        select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%232a2e7e' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1.5rem;
            padding-right: 3rem;
        }

        .btn-checkout {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1.5rem 3rem;
            border-radius: 100px;
            font-size: 1.2rem;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: all 0.4s ease;
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        .btn-checkout:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(42, 46, 126, 0.3);
        }

        .btn-checkout i {
            font-size: 1.4rem;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .order-status {
            background: var(--bg-light);
            padding: 2rem;
            border-radius: 16px;
            text-align: center;
            border: 2px solid var(--secondary-color);
        }

        .order-status p {
            font-size: 1.2rem;
            color: var(--text-dark);
            margin: 0;
        }

        .order-status strong {
            color: var(--primary-color);
            font-weight: 700;
        }

        @media (max-width: 992px) {
            .checkout-container {
                margin: 2rem;
                padding: 2rem;
            }

            .checkout-header h1 {
                font-size: 2.2rem;
            }
        }

        @media (max-width: 768px) {
            .order-item {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 1rem;
                padding: 1.5rem;
            }

            .section-title {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }

            .section-title i {
                margin: 0;
            }

            .btn-checkout {
                padding: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    <div class="checkout-container">
        <div class="checkout-header">
            <h1><i class="fas fa-shopping-cart"></i> Checkout</h1>
            <p>Complete your purchase securely</p>
        </div>

        <div class="order-section">
            <div class="section-title">
                <i class="fas fa-clipboard-list"></i>
                <h3>Order Details (Order ID: <?php echo $order_id; ?>)</h3>
            </div>

            <?php
            // Replace the existing order query section
            $query = "SELECT o.*, p.name, oi.quantity, oi.price, o.total_amount 
            FROM orders o 
            LEFT JOIN order_items oi ON o.id = oi.order_id 
            LEFT JOIN products p ON oi.product_id = p.id 
            WHERE o.id = ? AND o.user_id = ?";
            
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ii", $order_id, $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 0) {
                // Fallback query for direct buy orders
                $order_check = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ? AND is_direct_buy = 1");
                $order_check->bind_param("ii", $order_id, $user_id);
                $order_check->execute();
                $order_result = $order_check->get_result();
                
                if ($order_result->num_rows === 0) {
                    echo "<div class='alert alert-danger'>Order not found or access denied.</div>";
                    exit();
                }
                
                $order_data = $order_result->fetch_assoc();
                $total_amount = $order_data['total_amount'];
                ?>
                <div class="order-item">
                    <p><strong>Direct Purchase</strong></p>
                    <p>Qty: 1</p>
                    <p>$<?php echo number_format($total_amount, 2); ?></p>
                    <p class="price">$<?php echo number_format($total_amount, 2); ?></p>
                </div>
                <?php
            } else {
                $total_amount = 0;
                while ($item = $result->fetch_assoc()) {
                    $subtotal = $item['price'] * $item['quantity'];
                    $total_amount = $item['total_amount'];
                    ?>
                    <div class="order-item">
                        <p><strong><?php echo htmlspecialchars($item['name']); ?></strong></p>
                        <p>Qty: <?php echo $item['quantity']; ?></p>
                        <p>$<?php echo number_format($item['price'], 2); ?></p>
                        <p class="price">$<?php echo number_format($subtotal, 2); ?></p>
                    </div>
                    <?php 
                }
            }
            ?>

            <div class="total-amount">
                <h4>Total: $<?php echo number_format($total_amount, 2); ?></h4>
            </div>
        </div>

        <?php
        // Around line 322, modify the status query
        $status_query = "SELECT status FROM orders WHERE id = ? AND user_id = ?";
        $stmt = $conn->prepare($status_query);
        $stmt->bind_param("ii", $order_id, $user_id);
        $stmt->execute();
        $status_result = $stmt->get_result();
        $order_data = $status_result->fetch_assoc();
        
        // Add null check for order status
        $order_status = isset($order_data['status']) ? $order_data['status'] : 'pending';
        
        if ($order_status === 'pending') {
        ?>
            <form method="POST" action="process_payment.php" class="checkout-form">
                <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                <div class="form-group">
                    <div class="section-title">
                        <i class="fas fa-map-marker-alt"></i>
                        <h3>Shipping Address</h3>
                    </div>
                    <textarea name="shipping_address" required rows="4" placeholder="Enter your complete shipping address"></textarea>
                </div>

                <div class="form-group">
                    <div class="section-title">
                        <i class="fas fa-credit-card"></i>
                        <h3>Payment Method</h3>
                    </div>
                    <select name="payment_method" required>
                        <option value="">Select Payment Method</option>
                        <option value="credit_card">Credit Card</option>
                        <option value="paypal">PayPal</option>
                        <option value="cod">Cash on Delivery</option>
                    </select>
                </div>

                <button type="submit" name="complete_purchase" class="btn-checkout">
                    <i class="fas fa-lock"></i> Complete Purchase Securely
                </button>
            </form>
        <?php } else { ?>
            <div class="order-status">
                <p>Order Status: <strong><?php echo ucfirst(strval($order_status)); ?></strong></p>
            </div>
        <?php } ?>
    </div>
    <?php require_once 'includes/footer.php'; ?>
</body>
</html>