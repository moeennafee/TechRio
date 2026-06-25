<?php
session_start();

include 'includes/config.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] == 'admin'){
                header("Location: admin/admin_dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $error = "Invalid Email Or Password";
        }
    } else {
        $error = "Invalid Email Or Password";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="form-container">
    <form method="POST">
        <h2>Login</h2>

        <?php
        if(isset($error)){
            echo "<p style='color:red;'>$error</p>";
        }
        ?>

        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>