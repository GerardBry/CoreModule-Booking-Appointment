<?php
session_start();
include_once("connection/connection.php");
$con = connection();

if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM clients WHERE email = '$email'";
    $user = $con->query($sql) or die ($con->error);
    $row = $user->fetch_assoc();
    $total = $user->num_rows;
    
    if($total > 0) {
        if(password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['user_name'];
            header("Location: index.php");
            exit;
        } else {
            echo "<script>alert('Wrong Password');</script>";
        }
    } else {
        echo "<script>alert('User Not Registered');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ENNO</title>
    <link rel="stylesheet" href="cssnew/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
 
</head>
<body>
    <div class="auth-container">
        <div class="auth-box" data-animate>
            <div class="auth-header">
                <h1>Welcome Back</h1>
                <p>Please sign in to continue</p>
            </div>
            
            <div class="form-message error" id="errorMessage"></div>
            
            <form action="" method="POST">
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" name="email" placeholder="Email address" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Password" required>
                </div>

                <button type="submit" name="login" class="auth-button">
                    Sign In
                </button>
                
                <div class="auth-links">
                    Don't have an account? <a href="register.php">Register here</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Show error message if PHP generates an alert
        <?php if(isset($error_message)): ?>
        document.getElementById('errorMessage').style.display = 'block';
        document.getElementById('errorMessage').textContent = '<?php echo $error_message; ?>';
        <?php endif; ?>
    </script>
</body>
</html>