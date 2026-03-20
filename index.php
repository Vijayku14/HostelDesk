<!-- <?php
session_start();

// If user already logged in, redirect to dashboard
if(isset($_SESSION['user_id'])){
    header("Location: users/dashboard.php");
    exit();
}
?> -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HostelDesk</title>

    <!-- CSS -->
    <link rel="stylesheet" href="Assets/css/index.css">
</head>

<body>

    <div class="loader-container">

        <div class="logo">
            <h1>HostelDesk</h1>
        </div>

        <div class="spinner"></div>

        <a href="Auth/register.php" class="register-link" id="registerLink">
            Register Here
        </a>

    </div>

    <!-- JavaScript -->
    <script src="Assets/js/index.js"></script>

</body>
</html>