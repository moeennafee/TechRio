<?php
include 'includes/config.php';
include 'includes/header.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$error = "";
$success = "";
$user_id = $_SESSION['user_id'];

if(isset($_POST['change_password'])){
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $sql = "SELECT password FROM users WHERE user_id=$user_id";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if(!password_verify($current_password, $user['password'])){
        $error = "Current password is incorrect!";
    } elseif($new_password != $confirm_password){
        $error = "New passwords do not match!";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update = "UPDATE users SET password='$hashed_password' WHERE user_id=$user_id";
        mysqli_query($conn, $update);
        $success = "Password changed successfully!";
    }
}
?>

<div class="form-container">
    <form method="POST">
        <h2>Change Password</h2>

        <?php if($error != ""){ ?>
            <p style="color:red; text-align:center;"><?php echo $error; ?></p>
        <?php } ?>

        <?php if($success != ""){ ?>
            <p style="color:green; text-align:center;"><?php echo $success; ?></p>
        <?php } ?>

        <input type="password" name="current_password" placeholder="Current Password" required>
        <input type="password" name="new_password" placeholder="New Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm New Password" required>

        <button type="submit" name="change_password">Change Password</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>