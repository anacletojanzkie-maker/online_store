<?php
include '../config/db.php';

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // VALIDATION
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        die("<script>alert('Invalid email format');</script>");
    }

    if(strlen($password) < 6){
        die("<script>alert('Password must be at least 6 characters');</script>");
    }

    if($password !== $confirm){
        die("<script>alert('Passwords do not match');</script>");
    }

    // CHECK EMAIL EXISTS
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($check->num_rows > 0){
        die("<script>alert('Email already exists');</script>");
    }

    // 🔐 HASH PASSWORD (IMPORTANT FIX)
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // SAVE USER
    $conn->query("
        INSERT INTO users(name,email,password,role)
        VALUES('$name','$email','$hashedPassword','user')
    ");

    echo "<script>
    alert('Registered Successfully');
    window.location='login.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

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
        }

        input{
            width:100%;
            padding:12px;
            border:1px solid #d1d5db;
            border-radius:10px;
            margin-top:12px;
            outline:none;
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

        .login-link{
            text-align:center;
            margin-top:15px;
            font-size:14px;
        }

        .login-link a{
            color:#2563eb;
            font-weight:bold;
            text-decoration:none;
        }

    </style>

</head>

<body>

<div class="form-box">

    <h2>Create Account</h2>

    <form method="POST">

        <input type="text" name="name" placeholder="Full Name" required>

        <input type="email" name="email" placeholder="Email" required>

        <!-- PASSWORD -->
        <div class="password-box">

            <input type="password" name="password" id="password" placeholder="Password" required>

            <span class="eye" onclick="togglePassword('password')">👁️</span>

        </div>

        <!-- CONFIRM PASSWORD -->
        <div class="password-box">

            <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>

            <span class="eye" onclick="togglePassword('confirm_password')">👁️</span>

        </div>

        <button class="btn" name="register">Register</button>

    </form>

    <div class="login-link">
        Already have account? <a href="login.php">Login</a>
    </div>

</div>

<script>
function togglePassword(id){
    var pass = document.getElementById(id);
    pass.type = (pass.type === "password") ? "text" : "password";
}
</script>

</body>
</html>