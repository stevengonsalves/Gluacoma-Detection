<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth_check.php';
// session_start();

$conn = mysqli_connect("127.0.0.1", "root", "", "student_only_ecommerce");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
if (!$user_id) {
    header("Location: login.php");
    exit();
}

// Handle checkout initiation from cart
if (isset($_POST['checkout'])) {
    $total_amount = floatval($_POST['total_amount']);
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Create order from cart
        $order_query = "INSERT INTO orders (user_id, total_amount, status, payment_status, is_direct_buy) 
                        VALUES ('$user_id', '$total_amount', 'pending', 'pending', 0)";
        mysqli_query($conn, $order_query);
        $order_id = mysqli_insert_id($conn);
        
        // Move cart items to order_items
        $cart_query = "SELECT * FROM cart WHERE user_id = '$user_id'";
        $cart_result = mysqli_query($conn, $cart_query);
        
        while ($item = mysqli_fetch_assoc($cart_result)) {
            $product_query = "SELECT price FROM products WHERE id = '{$item['product_id']}'";
            $product_result = mysqli_query($conn, $product_query);
            $product = mysqli_fetch_assoc($product_result);
            
            $order_item_query = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                               VALUES ('$order_id', '{$item['product_id']}', '{$item['quantity']}', '{$product['price']}')";
            mysqli_query($conn, $order_item_query);
        }
        
        // Clear only this user's cart
        $clear_cart = "DELETE FROM cart WHERE user_id = '$user_id'";
        mysqli_query($conn, $clear_cart);
        
        $conn->commit();
        
        // Redirect to checkout
        header("Location: checkout.php?order_id=$order_id");
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>alert('Error processing order. Please try again.');</script>";
    }
}

?>
<?php require_once 'includes/header.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
    <style>
        .cart-container {
            max-width: 1200px;
            margin: 3rem auto;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .cart-header {
            background: linear-gradient(135deg, #2a2e7e, #00c4cc);
            color: white;
            padding: 2rem;
            text-align: center;
            font-size: 1.8rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .cart-items {
            padding: 2rem;
        }

        .cart-item {
            display: grid;
            grid-template-columns: auto 1fr auto;
            gap: 2rem;
            padding: 1.5rem;
            border-bottom: 1px solid #edf2f7;
            transition: all 0.3s ease;
        }

        .cart-item:hover {
            background: #f8fafc;
            transform: translateY(-2px);
        }

        .item-image {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .item-details {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .item-name {
            font-size: 1.2rem;
            color: #1a202c;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .item-price {
            color: #2a2e7e;
            font-size: 1.1rem;
            font-weight: 700;
        }

        .quantity-controls {
            display: inline-flex;
            align-items: center;
            background: #f1f5f9;
            border-radius: 50px;
            padding: 0.25rem;
            margin-top: 1rem;
        }

        .quantity-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: none;
            background: white;
            color: #2a2e7e;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .quantity-btn:hover {
            background: #2a2e7e;
            color: white;
            transform: scale(1.05);
        }

        .quantity-controls span {
            padding: 0 1.5rem;
            font-weight: 600;
            color: #1a202c;
        }

        .remove-btn {
            background: #fee2e2;
            color: #ef4444;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .remove-btn:hover {
            background: #fecaca;
            transform: translateY(-2px);
        }

        .cart-footer {
            background: #f8fafc;
            padding: 2rem;
            border-top: 1px solid #edf2f7;
        }

        .total {
            font-size: 1.5rem;
            color: #1a202c;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-align: right;
        }

        .checkout-btn {
            background: linear-gradient(135deg, #2a2e7e, #00c4cc);
            color: white;
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            float: right;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .checkout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(42, 46, 126, 0.2);
        }

        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
            color: #64748b;
        }

        .empty-cart i {
            font-size: 4rem;
            color: #cbd5e1;
            margin-bottom: 1.5rem;
        }

        .empty-cart p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        .continue-shopping {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #2a2e7e;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .continue-shopping:hover {
            color: #00c4cc;
            transform: translateX(-4px);
        }

        @media (max-width: 768px) {
            .cart-container {
                margin: 1rem;
                border-radius: 12px;
            }

            .cart-item {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 1rem;
            }

            .item-image {
                margin: 0 auto;
            }

            .quantity-controls {
                justify-content: center;
            }

            .remove-btn {
                margin: 0 auto;
            }
        }
    </style>
</head>
<body>
    <div class="cart-container">
        <div class="cart-header">
            Your Shopping Cart
        </div>
        
        <div class="cart-items">
            <?php
            $total = 0;
            $query = "SELECT c.*, p.name, p.price, p.image 
                     FROM cart c 
                     JOIN products p ON c.product_id = p.id 
                     WHERE c.user_id = '$user_id'";
            $result = mysqli_query($conn, $query);
            
            if (mysqli_num_rows($result) > 0) {
                while ($item = mysqli_fetch_assoc($result)) {
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                    ?>
                    <div class="cart-item">
                        <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="item-image">
                        <div class="item-details">
                            <h3 class="item-name"><?php echo $item['name']; ?></h3>
                            <p class="item-price">$<?php echo number_format($item['price'], 2); ?> x <?php echo $item['quantity']; ?></p>
                            
                            <form method="POST" class="quantity-controls">
                                <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                <button type="submit" name="decrease" class="quantity-btn">-</button>
                                <span><?php echo $item['quantity']; ?></span>
                                <button type="submit" name="increase" class="quantity-btn">+</button>
                            </form>
                        </div>
                        <form method="POST">
                            <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                            <button type="submit" name="remove" class="remove-btn">Remove</button>
                        </form>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="empty-cart">Your cart is empty!</div>';
            }
            ?>
        </div>
        
        <?php if (mysqli_num_rows($result) > 0) { ?>
        <div class="cart-footer">
            <p class="total">Total: $<?php echo number_format($total, 2); ?></p>
            <form method="POST">
                <input type="hidden" name="total_amount" value="<?php echo $total; ?>">
                <button type="submit" name="checkout" class="checkout-btn">Proceed to Checkout</button>
            </form>
        </div>
        <?php } ?>
    </div>

    <?php
    // Handle quantity updates and removal
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['checkout'])) {
        $cart_id = $_POST['cart_id'];
        
        if (isset($_POST['increase'])) {
            $update_query = "UPDATE cart SET quantity = quantity + 1 WHERE id = '$cart_id' AND user_id = '$user_id'";
            mysqli_query($conn, $update_query);
        }
        
        if (isset($_POST['decrease'])) {
            $check_query = "SELECT quantity FROM cart WHERE id = '$cart_id'";
            $check_result = mysqli_query($conn, $check_query);
            $current = mysqli_fetch_assoc($check_result);
            
            if ($current['quantity'] > 1) {
                $update_query = "UPDATE cart SET quantity = quantity - 1 WHERE id = '$cart_id' AND user_id = '$user_id'";
                mysqli_query($conn, $update_query);
            } else {
                $delete_query = "DELETE FROM cart WHERE id = '$cart_id' AND user_id = '$user_id'";
                mysqli_query($conn, $delete_query);
            }
        }
        
        if (isset($_POST['remove'])) {
            $delete_query = "DELETE FROM cart WHERE id = '$cart_id' AND user_id = '$user_id'";
            mysqli_query($conn, $delete_query);
        }
        echo "<script>window.location.href='cart.php';</script>";
    }
    ?>
    
</body>
</html>
<?php require_once 'includes/footer.php'; ?>