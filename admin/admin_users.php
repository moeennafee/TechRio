<?php
include '../includes/config.php';
include '../includes/header.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

if(isset($_POST['update_role'])){
    $user_id = $_POST['user_id'];
    $role = $_POST['role'];

    mysqli_query($conn, "UPDATE users SET role='$role' WHERE user_id=$user_id");
    header("Location: admin_users.php");
    exit;
}

if(isset($_GET['delete_id'])){
    $user_id = $_GET['delete_id'];

    $check_orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id=$user_id");

    if(mysqli_num_rows($check_orders) == 0){
        mysqli_query($conn, "DELETE FROM users WHERE user_id=$user_id");
    } else {
        echo "<script>alert('Cannot delete user because this user has orders.');</script>";
    }
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");
?>

<div class="admin-dashboard">

    <h1>Manage Users</h1>

    <table class="admin-table">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Update Role</th>
            <th>Delete</th>
        </tr>

        <?php while($user = mysqli_fetch_assoc($users)){ ?>
        <tr>
            <td><?php echo $user['user_id']; ?></td>
            <td><?php echo $user['full_name']; ?></td>
            <td><?php echo $user['email']; ?></td>

            <td>
                <form method="POST">
                    <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">

                    <select name="role">
                        <option value="customer" <?php if($user['role']=='customer') echo 'selected'; ?>>customer</option>
                        <option value="admin" <?php if($user['role']=='admin') echo 'selected'; ?>>admin</option>
                    </select>
            </td>

            <td>
                    <button type="submit" name="update_role">Update</button>
                </form>
            </td>

            <td>
                <a href="admin_users.php?delete_id=<?php echo $user['user_id']; ?>"
                   onclick="return confirm('Delete this user?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>
<div class="admin-links">
        <a href="admin_products.php">Manage Products</a>
        <a href="admin_orders.php">Manage Orders</a>
        <a href="admin_users.php">Manage Users</a>
        <a href="admin_messages.php">Messages</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>