<?php 
include 'includes/header.php';

// Set vars to empty
$full_name = $email = $subject = $message = '';
$nameErr = $emailErr = $messageErr = '';

// If form submitted
if (isset($_POST['submit'])) 
{
    // Validate name
    if (empty($_POST['full_name'])) {
        $nameErr = 'Name is required';
    } else {
        $full_name = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }

    // Validate email
    if (empty($_POST['email'])) {
        $emailErr = 'Email is required';
    } else {
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    }

    // Subject (optional)
    $subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    // Validate message
    if (empty($_POST['message'])) {
        $messageErr = 'Message is required';
    } else {
        $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }

    // If no errors → insert in DB
    if (empty($nameErr) && empty($emailErr) && empty($messageErr)) {

        $sql = "INSERT INTO contact_messages (full_name, email, subject, message)
                VALUES ('$full_name', '$email', '$subject', '$message')";

        if (mysqli_query($con, $sql)) {
            header('Location: contact.php?success=1');
            exit;
        } else {
            echo "Database error: " . mysqli_error($con);
        }
    }
}
?>

<h1>Contact Us</h1>
<p>Please fill out the form below.</p>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">Message sent successfully!</div>
<?php endif; ?>

<form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">

<table class="table table-bordered" style="max-width:700px; background:white;">
    <tr>
        <td>Full Name *</td>
        <td>
            <input type="text" class="form-control <?php echo !$nameErr ?: 'is-invalid'; ?>" 
                   name="full_name" 
                   placeholder="Enter your name" 
                   value="<?php echo $full_name; ?>">
            <small class="text-danger"><?php echo $nameErr; ?></small>
        </td>
    </tr>

    <tr>
        <td>Email *</td>
        <td>
            <input type="email" class="form-control <?php echo !$emailErr ?: 'is-invalid'; ?>" 
                   name="email" 
                   placeholder="Enter your email" 
                   value="<?php echo $email; ?>">
            <small class="text-danger"><?php echo $emailErr; ?></small>
        </td>
    </tr>

    <tr>
        <td>Subject</td>
        <td>
            <input type="text" class="form-control" 
                   name="subject" 
                   placeholder="Enter subject" 
                   value="<?php echo $subject; ?>">
        </td>
    </tr>

    <tr>
        <td>Message *</td>
        <td>
            <textarea class="form-control <?php echo !$messageErr ?: 'is-invalid'; ?>" 
                      name="message" rows="4" 
                      placeholder="Enter your message"><?php echo $message; ?></textarea>
            <small class="text-danger"><?php echo $messageErr; ?></small>
        </td>
    </tr>

    <tr>
        <td><input type="submit" name="submit" class="btn btn-primary" value="Send"></td>
        <td></td>
    </tr>
</table>

</form>

<?php include 'includes/footer.php'; ?>