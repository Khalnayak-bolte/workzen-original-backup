<?php
require "../config/db.php";
require "../config/config.php";

$message = "";

// 1. Token must exist
if (!isset($_GET['token'])) {
    die("Invalid request.");
}

// 2. Read token safely (DO NOT escape it)
$token = urldecode($_GET['token']);

// 3. Validate token using prepared statement
$stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = ?");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("❌ Invalid or expired token.");
}

$row   = $result->fetch_assoc();
$email = $row['email'];

// 4. Handle password reset
if (isset($_POST['reset'])) {

    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $message = "❌ Passwords do not match.";
    } else {

        // Hash new password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Update user password
        $update = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $update->bind_param("ss", $hashedPassword, $email);
        $update->execute();

        // Delete reset token
        $delete = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
        $delete->bind_param("s", $email);
        $delete->execute();

        // Redirect to login
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password | WorkZen</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }
        .card {
            width: 400px;
            margin: 100px auto;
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
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Reset Password</h2>

    <p class="msg"><?php echo $message; ?></p>

    <form method="POST">
        <input type="password" name="password" placeholder="New Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit" name="reset">Reset Password</button>
    </form>
</div>

</body>
</html>
