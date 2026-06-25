<?php
include 'includes/config.php';
include 'includes/header.php';

$success = "";

if(isset($_POST['send_message'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contacts(name, email, subject, message)
            VALUES('$name', '$email', '$subject', '$message')";

    if(mysqli_query($conn, $sql)){
        $success = "Message sent successfully!";
    }
}
?>

<div class="contact-container">

    <div class="contact-form">
        <form method="POST">
            <h2>Contact Us</h2>

            <?php if($success != ""){ ?>
                <p style="color:green; text-align:center;"><?php echo $success; ?></p>
            <?php } ?>

            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>

            <select name="subject" required>
                <option value="">Select Subject</option>
                <option value="Inquiry">Inquiry</option>
                <option value="Complaint">Complaint</option>
                <option value="Suggestion">Suggestion</option>
            </select>

            <textarea name="message" placeholder="Your Message" required></textarea>
            <button type="submit" name="send_message">Send Message</button>
        </form>
    </div>

    <div class="contact-info">
        <h2>Contact Information</h2>

        <p><strong>Address:</strong> Gaza, Palestine</p>
        <p><strong>Phone:</strong> +970 59 000 0000</p>
        <p><strong>Email:</strong> support@techrio.com</p>
        <p><strong>Working Hours:</strong> Saturday - Thursday, 9:00 AM - 5:00 PM</p>
    </div>

</div>

<?php include 'includes/footer.php'; ?>