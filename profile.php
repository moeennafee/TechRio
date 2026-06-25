<?php
include 'includes/config.php';
include 'includes/header.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['update_profile'])){
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $update = "UPDATE users 
               SET full_name='$full_name',
                   phone='$phone',
                   address='$address'
               WHERE user_id=$user_id";

    mysqli_query($conn, $update);

    $_SESSION['full_name'] = $full_name;

    header("Location: profile.php");
    exit;
}

$sql = "SELECT * FROM users WHERE user_id = $user_id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<div class="form-container">
    <form method="POST">
        <h2>My Profile</h2>

        <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
        <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
        <textarea name="address"><?php echo htmlspecialchars($user['address']); ?></textarea>
        <button type="submit" name="update_profile">Update Profile</button>
        <br><br>
        <a href="change_password.php" class="details-btn">Change Password</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>