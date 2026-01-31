<?php
require "../config/db.php";
require "../config/config.php";

$message = "";

if (isset($_POST['verify'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $otp   = mysqli_real_escape_string($conn, $_POST['otp']);

    // Check user with matching OTP and unverified status
    $query = mysqli_query($conn, "
        SELECT user_id 
        FROM users 
        WHERE email='$email' 
        AND otp='$otp' 
        AND status=0
    ");

    if (mysqli_num_rows($query) === 1) {

        // Verify user
        mysqli_query($conn, "
            UPDATE users 
            SET status=1, otp=NULL 
            WHERE email='$email'
        ");

        $message = "✅ Email verified successfully. You can login now.";
    } else {
        $message = "❌ Invalid OTP or Email.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify Email | WorkZen</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
        }
        .card {
            width: 400px;
            margin: 80px auto;
            padding: 25px;
            background: white;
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
            background: #16a34a;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background: #15803d;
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
    <h2>Email Verification</h2>

    <p class="msg"><?php echo $message; ?></p>

    <form method="POST">

        <input type="email" name="email" placeholder="Registered Email" required>

        <input type="text" name="otp" placeholder="4-digit OTP" required>

        <button type="submit" name="verify">Verify Email</button>

    </form>
</div>

</body>
</html>
