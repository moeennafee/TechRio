<?php
include 'includes/config.php';

$error = "";

if(isset($_POST['register'])){
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    if($password != $confirm_password){
        $error = "Passwords do not match!";
    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $check_email = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $check_email);

        if(mysqli_num_rows($result) > 0){
            $error = "Email already exists!";
        } else {

            $sql = "INSERT INTO users(full_name,email,password,phone,address)
                    VALUES('$full_name','$email','$hashed_password','$phone','$address')";

            if(mysqli_query($conn, $sql)){
                header("Location: login.php");
                exit;
            } else {
                $error = "Registration failed!";
            }
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="form-container">
    <form method="POST">

        <h2>Register</h2>

        <?php
        if($error != ""){
            echo "<p style='color:red; text-align:center;'>$error</p>";
        }
        ?>

        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <input type="text" name="phone" placeholder="Phone">
        <textarea name="address" placeholder="Address"></textarea>
        <button type="submit" name="register">Register</button>
        
    </form>
</div>

<?php include 'includes/footer.php'; ?>