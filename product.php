<?php
include 'config/db.php';

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$product = $conn->query("
SELECT * FROM products 
WHERE id='$id'
")->fetch_assoc();

if(!$product){
    echo "Product not found";
    exit;
}

// ADD TO CART
if(isset($_POST['cart'])){

    if(!isset($_SESSION['user'])){
        header("Location: auth/login.php");
        exit;
    }

    $user_id = $_SESSION['user']['id'];
    $qty = (int)$_POST['qty'];

    if($qty <= 0){
        $qty = 1;
    }

    // check stock
    if($qty > $product['stock']){
        echo "<script>alert('Not enough stock available');</script>";
    } else {

        // check if already in cart
        $check = $conn->query("
            SELECT * FROM cart 
            WHERE user_id='$user_id' 
            AND product_id='$id'
        ");

        if($check->num_rows > 0){

            $conn->query("
                UPDATE cart 
                SET quantity = quantity + $qty
                WHERE user_id='$user_id' 
                AND product_id='$id'
            ");

        } else {

            $conn->query("
                INSERT INTO cart(user_id,product_id,quantity)
                VALUES('$user_id','$id','$qty')
            ");
        }

        echo "<script>
        alert('Added to cart');
        window.location='cart.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product</title>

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

        .product-box{
            display:flex;
            gap:30px;
            background:white;
            padding:25px;
            border-radius:15px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }

        .product-box img{
            width:350px;
            height:350px;
            object-fit:cover;
            border-radius:15px;
        }

        .btn{
            display:inline-block;
            padding:12px 18px;
            background:#2563eb;
            color:white;
            border:none;
            border-radius:8px;
            cursor:pointer;
            text-decoration:none;
        }

        input[type="number"]{
            padding:10px;
            width:80px;
            margin-top:10px;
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

    <div class="product-box">

        <img src="uploads/<?php echo $product['image']; ?>">

        <div>

            <h1><?php echo $product['name']; ?></h1>

            <p><?php echo $product['description']; ?></p>

            <h2>₱<?php echo $product['price']; ?></h2>

            <p>Stock: <?php echo $product['stock']; ?></p>

            <br>

            <form method="POST">

                <label>Quantity</label><br>

                <input type="number"
                name="qty"
                value="1"
                min="1"
                max="<?php echo $product['stock']; ?>">

                <br><br>

                <button class="btn" name="cart">
                    Add to Cart
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>