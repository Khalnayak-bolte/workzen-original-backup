<?php
require "../config/db.php";
require "../config/config.php";

$message = "";

if (isset($_POST['login'])) {

    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Fetch user by email
    $query = mysqli_query($conn, "
        SELECT * FROM users WHERE email='$email'
    ");

    if (mysqli_num_rows($query) === 1) {

        $user = mysqli_fetch_assoc($query);

        // Check if email verified
        if ($user['status'] != 1) {
            $message = "❌ Please verify your email first.";
        } 
        // Verify password
        else if (!password_verify($password, $user['password'])) {
            $message = "❌ Invalid email or password.";
        } 
        else {
            // Create session
            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_name'] = trim(
                $user['first_name'] . " " .
                $user['middle_name'] . " " .
                $user['last_name']
            );

            // Redirect to dashboard
            header("Location: ../dashboard/dashboard.php");
            exit();
        }

    } else {
        $message = "❌ Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>WorkZen | Login</title>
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
            background: #4f46e5;
            color: white;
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
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Login</h2>

    <p class="msg"><?php echo $message; ?></p>

    <form method="POST">

        <input type="email" name="email" placeholder="Email Address" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="login">Login</button>

    </form>
</div>

</body>
</html>
