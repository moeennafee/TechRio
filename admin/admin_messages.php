<?php
include '../includes/config.php';
include '../includes/header.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

if(isset($_GET['read_id'])){
    $message_id = $_GET['read_id'];
    mysqli_query($conn, "UPDATE contacts SET is_read=1 WHERE message_id=$message_id");
    header("Location: admin_messages.php");
    exit;
}

if(isset($_GET['delete_id'])){
    $message_id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM contacts WHERE message_id=$message_id");
    header("Location: admin_messages.php");
    exit;
}

$messages = mysqli_query($conn, "SELECT * FROM contacts ORDER BY submitted_at DESC");
?>

<div class="admin-dashboard">

    <h1>Contact Messages</h1>

    <table class="admin-table">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php while($msg = mysqli_fetch_assoc($messages)){ ?>
        <tr>
            <td><?php echo $msg['message_id']; ?></td>
            <td><?php echo htmlspecialchars($msg['name']); ?></td>
            <td><?php echo htmlspecialchars($msg['email']); ?></td>
            <td><?php echo htmlspecialchars($msg['subject']); ?></td>
            <td><?php echo htmlspecialchars($msg['message']); ?></td>
            <td><?php echo $msg['submitted_at']; ?></td>
            <td>
                <?php echo $msg['is_read'] ? 'Read' : 'Unread'; ?>
            </td>
            <td>
                <?php if(!$msg['is_read']){ ?>
                    <a href="admin_messages.php?read_id=<?php echo $msg['message_id'] ; ?>" class="edit-btn">Mark as Read</a>
                <?php } ?>

                <a href="admin_messages.php?delete_id=<?php echo $msg['message_id']; ?>"
                   onclick="return confirm('Delete this message?')">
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