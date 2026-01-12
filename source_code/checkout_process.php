<?php
session_start();
include("db/connection.php");

// Check if user is logged in
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$userId = $user['id'];

// Validate POST data
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $address1 = trim($_POST['address1']);
    $address2 = trim($_POST['address2']);
    $city = trim($_POST['city']);
    $state = trim($_POST['state']);
    $pincode = trim($_POST['pincode']);
    $alt_phone = trim($_POST['alt_phone']);
    $notes = trim($_POST['notes']);
    $payment_method = $_POST['payment_method'];

    // Fetch cart items
    $sql = "SELECT c.id as cart_id, p.p_id, p.p_price, c.quantity
            FROM cart c
            JOIN products p ON c.product_id = p.p_id
            WHERE c.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $cartItems = $result->fetch_all(MYSQLI_ASSOC);

    if(empty($cartItems)){
        echo "Your cart is empty!";
        exit;
    }

    // Checkout-process
    $subtotal = 0;
    foreach($cartItems as $item){
        $subtotal += $item['p_price'] * $item['quantity'];
    }
    $discount = 199; // if same as checkout page
    $grand_total = $subtotal - $discount;

    // Insert order
    $sqlOrder = "INSERT INTO orders (user_id, full_name, email, mobile, address1, address2, city, state, pincode, alt_phone, notes, payment_method, subtotal, discount, grand_total)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmtOrder = $conn->prepare($sqlOrder);
    $stmtOrder->bind_param("isssssssssssddd", 
        $userId, $full_name, $email, $mobile, $address1, $address2, $city, $state, $pincode, $alt_phone, $notes, $payment_method, $subtotal, $discount, $grand_total
    );
    $stmtOrder->execute();
    $orderId = $stmtOrder->insert_id; // get last inserted order id

    // Insert order items
    $sqlItem = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
    $stmtItem = $conn->prepare($sqlItem);
    foreach($cartItems as $item){
        $stmtItem->bind_param("iiid", $orderId, $item['p_id'], $item['quantity'], $item['p_price']);
        $stmtItem->execute();
    }

    // Clear user's cart
    $sqlClear = "DELETE FROM cart WHERE user_id = ?";
    $stmtClear = $conn->prepare($sqlClear);
    $stmtClear->bind_param("i", $userId);
    $stmtClear->execute();

    // Redirect to thank you page
    header("Location: thank_you.php?order_id=".$orderId);
    exit;
}
?>
