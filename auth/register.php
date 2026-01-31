<?php
require "../config/db.php";
require "../config/config.php";

$message = "";

if (isset($_POST['register'])) {

    $first_name  = mysqli_real_escape_string($conn, $_POST['first_name']);
    $middle_name = mysqli_real_escape_string($conn, $_POST['middle_name']);
    $last_name   = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email       = mysqli_real_escape_string($conn, $_POST['email']);
    $password    = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 1. Password match check
    if ($password !== $confirm_password) {
        $message = "❌ Passwords do not match";
    } else {

        // 2. Email already exists check
        $check = mysqli_query($conn, "SELECT user_id FROM users WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $message = "❌ Email already registered";
        } else {

            // 3. Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // 4. Generate OTP
            $otp = rand(1000, 9999);

            // 5. Insert user (FIXED)
            $insert = mysqli_query($conn, "
                INSERT INTO users (first_name, middle_name, last_name, email, password, otp, status)
                VALUES ('$first_name', '$middle_name', '$last_name', '$email', '$hashedPassword', '$otp', 0)
            ");

            if ($insert) {
                $message = "✅ Registered successfully! Please verify your email.";
            } else {
                $message = "❌ Database error. Try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>WorkZen | Register</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }
        .card {
            width: 420px;
            margin: 80px auto;
            padding: 25px;
            background: #ffffff;
            border-radius: 6px;
            box-shadow: 0 0 10px #ccc;
        }
        h2 {
            text-align: center;
            margin-bottom: 15px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
        }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background: #4f46e5;
            color: #ffffff;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background: #4338ca;
        }
        .msg {
            text-align: center;
            margin-bottom: 10px;
            color: red;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Create Account</h2>

    <p class="msg"><?php echo $message; ?></p>

    <form method="POST">

        <input type="text" name="first_name" placeholder="First Name" required>

        <input type="text" name="middle_name" placeholder="Middle Name (optional)">

        <input type="text" name="last_name" placeholder="Last Name (optional)">

        <input type="email" name="email" placeholder="Email Address" required>

        <input type="password" name="password" placeholder="Password" required>

        <input type="password" name="confirm_password" placeholder="Confirm Password" required>

        <button type="submit" name="register">Register</button>

    </form>
</div>

</body>
</html>
