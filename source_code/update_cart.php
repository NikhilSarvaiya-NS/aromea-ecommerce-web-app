<?php
session_start();
header('Content-Type: application/json');
require_once 'db/connection.php';

if (!isset($_SESSION['user']['id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'not_logged_in']);
    exit;
}

$user_id = (int) $_SESSION['user']['id'];
$cart_id = filter_input(INPUT_POST, 'cart_id', FILTER_VALIDATE_INT);
$quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

if (!$cart_id || !$quantity || $quantity < 1) {
    http_response_code(400);
    echo json_encode(['error' => 'bad_params']);
    exit;
}

// Update only this user's cart row
$stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
$stmt->bind_param("iii", $quantity, $cart_id, $user_id);
$stmt->execute();
$stmt->close();

// Recalculate subtotal for this user
$sql = "SELECT SUM(p.p_price * c.quantity) AS subtotal
        FROM cart c
        JOIN products p ON p.p_id = c.product_id
        WHERE c.user_id = ?";
$stmt2 = $conn->prepare($sql);
$stmt2->bind_param("i", $user_id);
$stmt2->execute();
$stmt2->bind_result($subtotal);
$stmt2->fetch();
$stmt2->close();

$subtotal = (float) ($subtotal ?? 0);

$grandtotal = (float) ($subtotal ?? 0)-199;    
echo json_encode([
    'subtotal'    => $subtotal,
    'grand_total' => $grandtotal // adjust here if you add shipping/taxes
]);
