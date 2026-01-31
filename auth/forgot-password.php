<?php
require "../config/db.php";
require "../config/config.php";

$message = "";

if (isset($_POST['submit'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Check if email exists
    $check = mysqli_query($conn, "SELECT user_id FROM users WHERE email='$email' AND status=1");

    if (mysqli_num_rows($check) === 1) {

        // Generate token and expiry (1 hour)
        $token  = bin2hex(random_bytes(32));
        $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

        // Remove old reset requests
        mysqli_query($conn, "DELETE FROM password_resets WHERE email='$email'");

        // Insert reset token
        mysqli_query($conn, "
            INSERT INTO password_resets (email, token, expiry)
            VALUES ('$email', '$token', '$expiry')
        ");

        // For now we show link (email integration later)
        $resetLink = BASE_URL . "auth/reset-password.php?token=" . urlencode($token);


        $message = "✅ Password reset link generated:<br><small>$resetLink</small>";
    } else {
        $message = "❌ Email not found or not verified.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password | WorkZen</title>
    <style>
        body { font-family: Arial; background: #f4f6f8; }
        .card {
            width: 400px; margin: 100px auto; padding: 25px;
            background: white; border-radius: 6px;
            box-shadow: 0 0 10px #ccc;
        }
        input, button { width: 100%; padding: 10px; margin: 8px 0; }
        button {
            background: #4f46e5; color: white;
            border: none; border-radius: 5px;
            font-weight: bold; cursor: pointer;
        }
        .msg { text-align: center; color: red; }
    </style>
</head>

<body>
<div class="card">
    <h2>Forgot Password</h2>

    <p class="msg"><?php echo $message; ?></p>

    <form method="POST">
        <input type="email" name="email" placeholder="Registered Email" required>
        <button type="submit" name="submit">Send Reset Link</button>
    </form>
</div>
</body>
</html>
