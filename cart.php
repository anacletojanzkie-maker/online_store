<?php
include 'config/db.php';

if(!isset($_SESSION['user'])){
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

$result = $conn->query("
SELECT cart.*, products.name, products.price, products.image
FROM cart
JOIN products ON cart.product_id = products.id
WHERE cart.user_id='$user_id'
");

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Cart</title>

    <style>

        body{
            margin:0;
            font-family:Arial;
            background:#f1f5f9;
        }

        .sidebar{
            width:230px;
            height:100vh;
            background:#111827;
            position:fixed;
            left:0;
            top:0;
            padding-top:20px;
        }

        .sidebar h2{
            color:white;
            text-align:center;
            margin-bottom:30px;
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:15px 25px;
        }

        .sidebar a:hover{
            background:#2563eb;
        }

        .main{
            margin-left:230px;
            padding:30px;
        }

        .table{
            width:100%;
            background:white;
            border-collapse:collapse;
            border-radius:15px;
            overflow:hidden;
        }

        .table th,
        .table td{
            padding:15px;
            border-bottom:1px solid #ddd;
        }

        .table img{
            width:70px;
            border-radius:10px;
        }

        .btn{
            padding:10px 15px;
            background:#2563eb;
            color:white;
            text-decoration:none;
            border-radius:8px;
        }

        .total-box{
            background:white;
            padding:20px;
            margin-top:20px;
            border-radius:15px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }

    </style>

</head>

<body>

<div class="sidebar">

    <h2>ONLINE STORE</h2>

    <a href="index.php">Dashboard</a>
    <a href="cart.php">My Cart</a>
    <a href="my_orders.php">My Orders</a>
    <a href="auth/logout.php">Logout</a>

</div>

<div class="main">

    <h1>My Shopping Cart</h1>

    <br>

    <table class="table">

        <tr>
            <th>Image</th>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
        </tr>

        <?php while($row = $result->fetch_assoc()){

            $item_total = $row['price'] * $row['quantity'];
            $total += $item_total;
        ?>

        <tr>

            <td>
                <img src="uploads/<?php echo $row['image']; ?>">
            </td>

            <td>
                <?php echo $row['name']; ?>
            </td>

            <td>
                ₱<?php echo $row['price']; ?>
            </td>

            <td>
                <?php echo $row['quantity']; ?>
            </td>

            <td>
                ₱<?php echo $item_total; ?>
            </td>

        </tr>

        <?php } ?>

    </table>

    <div class="total-box">

        <h2>
            Grand Total: ₱<?php echo $total; ?>
        </h2>

        <br>

        <a class="btn" href="checkout.php">
            Proceed To Checkout
        </a>

    </div>

</div>

</body>
</html>