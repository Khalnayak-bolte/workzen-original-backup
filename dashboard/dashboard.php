<?php
require "../config/config.php";

// Protect dashboard (session check)
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>WorkZen | Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }
        .container {
            width: 600px;
            margin: 100px auto;
            background: white;
            padding: 30px;
            border-radius: 6px;
            box-shadow: 0 0 10px #ccc;
            text-align: center;
        }
        h1 {
            margin-bottom: 10px;
        }
        .role {
            color: #4f46e5;
            font-weight: bold;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background: #ef4444;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
        }
        a:hover {
            background: #dc2626;
        }
    </style>
</head>

<body>

<div class="container">
    <h1>Welcome, <?php echo $_SESSION['user_name']; ?> 👋</h1>
    <p>Your Role: <span class="role"><?php echo $_SESSION['user_role']; ?></span></p>

    <a href="../auth/logout.php">Logout</a>
</div>

</body>
</html>
