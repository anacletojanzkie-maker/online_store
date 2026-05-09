<?php
include 'config/db.php';

if(!isset($_SESSION['user'])){
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

$cart = $conn->query("
SELECT cart.*, products.price, products.stock
FROM cart
JOIN products ON cart.product_id = products.id
WHERE user_id='$user_id'
");

$total = 0;

while($row = $cart->fetch_assoc()){
    $total += $row['price'] * $row['quantity'];
}

// insert order
$conn->query("
INSERT INTO orders(user_id,total,status)
VALUES('$user_id','$total','Pending')
");

$order_id = $conn->insert_id;

// reset pointer
$cart = $conn->query("
SELECT cart.*, products.price, products.stock
FROM cart
JOIN products ON cart.product_id = products.id
WHERE user_id='$user_id'
");

while($row = $cart->fetch_assoc()){

    $pid = $row['product_id'];
    $qty = $row['quantity'];
    $price = $row['price'];
    $stock = $row['stock'];

    // insert order items
    $conn->query("
        INSERT INTO order_items(order_id,product_id,quantity,price)
        VALUES('$order_id','$pid','$qty','$price')
    ");

    // update stock
    $new_stock = $stock - $qty;

    $conn->query("
        UPDATE products 
        SET stock='$new_stock'
        WHERE id='$pid'
    ");
}

// clear cart
$conn->query("DELETE FROM cart WHERE user_id='$user_id'");

echo "<script>
alert('Order Successful!');
window.location='my_orders.php';
</script>";
?>