<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/db.php';


error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user_id']) || !isset($_POST['order_id'])) {
    header("Location: cart.php");
    exit();
}

$order_id = (int)$_POST['order_id'];
$shipping_address = mysqli_real_escape_string($conn, $_POST['shipping_address']);
$payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);

// Begin transaction
$conn->begin_transaction();

try {
    // Update order with shipping and payment details
    $stmt = $conn->prepare("
        UPDATE orders 
        SET status = 'processing',
            payment_status = ?,
            shipping_address = ?,
            payment_method = ?
        WHERE id = ? AND user_id = ?
    ");
    
    $payment_status = ($payment_method === 'cod') ? 'pending' : 'paid';
    $stmt->bind_param("sssii", $payment_status, $shipping_address, $payment_method, $order_id, $_SESSION['user_id']);
    $stmt->execute();

    // Check if this is a cart purchase (not a direct buy)
    $check_order = $conn->prepare("SELECT is_direct_buy FROM orders WHERE id = ?");
    $check_order->bind_param("i", $order_id);
    $check_order->execute();
    $result = $check_order->get_result();
    $order_data = $result->fetch_assoc();

    // Only clear cart if it's not a direct purchase
    if (!$order_data['is_direct_buy']) {
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
    }

    $conn->commit();
    
    // Clear session order data
    unset($_SESSION['order_id']);
    
    // Add exit after header redirect to ensure the script stops
    error_log("Processing payment for order: " . $order_id);
    header("Location: order_success.php?order_id=" . $order_id);
    exit();

} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['error'] = "Payment processing failed: " . $e->getMessage();
    header("Location: checkout.php");
    exit();
}
?> 
<?php require_once 'includes/footer.php'; ?>