<?php
include '../config/db.php';

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // GET USER BY EMAIL ONLY
    $result = $conn->query("
        SELECT * FROM users 
        WHERE email='$email'
    ");

    if($result && $result->num_rows > 0){

        $user = $result->fetch_assoc();

        // 🔐 VERIFY HASHED PASSWORD
        if(password_verify($password, $user['password'])){

            if($user['role'] == 'admin'){

                $_SESSION['admin'] = $user;
                header("Location: ../admin/dashboard.php");
                exit;

            } else {

                $_SESSION['user'] = $user;
                header("Location: ../index.php");
                exit;
            }

        } else {
            echo "<script>alert('Invalid password');</script>";
        }

    } else {
        echo "<script>alert('User not found');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#2563eb,#1e40af);
        }

        .form-box{
            width:380px;
            background:white;
            padding:30px;
            border-radius:18px;
            box-shadow:0 10px 30px rgba(0,0,0,0.25);
        }

        h2{
            text-align:center;
            margin-bottom:20px;
            color:#111827;
        }

        input{
            width:100%;
            padding:12px;
            border:1px solid #d1d5db;
            border-radius:10px;
            outline:none;
            font-size:14px;
        }

        input:focus{
            border-color:#2563eb;
            box-shadow:0 0 8px rgba(37,99,235,0.3);
        }

        .password-box{
            position:relative;
            margin-top:12px;
        }

        .password-box input{
            padding-right:40px;
        }

        .eye{
            position:absolute;
            right:12px;
            top:50%;
            transform:translateY(-50%);
            cursor:pointer;
            font-size:18px;
            opacity:0.7;
        }

        .eye:hover{
            opacity:1;
        }

        .btn{
            width:100%;
            padding:12px;
            margin-top:18px;
            background:linear-gradient(135deg,#2563eb,#1e40af);
            color:white;
            border:none;
            border-radius:10px;
            cursor:pointer;
            font-weight:bold;
        }

        .register-link{
            text-align:center;
            margin-top:18px;
            font-size:14px;
        }

        .register-link a{
            color:#2563eb;
            font-weight:bold;
            text-decoration:none;
        }

    </style>

</head>

<body>

<div class="form-box">

    <h2>User Login</h2>

    <form method="POST">

        <input type="email" name="email" placeholder="Email" required>

        <div class="password-box">

            <input type="password" name="password" id="password" placeholder="Password" required>

            <span class="eye" onclick="togglePassword()">👁️</span>

        </div>

        <button class="btn" name="login">Login</button>

    </form>

    <div class="register-link">
        No account? <a href="register.php">Register</a>
    </div>

</div>

<script>
function togglePassword(){
    var pass = document.getElementById("password");

    pass.type = (pass.type === "password") ? "text" : "password";
}
</script>

</body>
</html>