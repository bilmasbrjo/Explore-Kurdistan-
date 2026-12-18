<?php
require "db.php";

$name = $email = $message = "";
$errors = [];

// Did the visitor press "Send"? (POST)
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // NEW 1) Check the CSRF token
    if (!csrf_ok()) {
        http_response_code(403);
        die("Invalid request (403 Forbidden)");
    }

    // 1) Take the data and remove extra spaces
    $name    = trim($_POST["name"] ?? "");
    $email   = trim($_POST["email"] ?? "");
    $message = trim($_POST["message"] ?? "");

    // 2) Check the data (validation)
    if (strlen($name) < 2) {
        $errors[] = "Name must be at least 2 letters.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please write a correct email.";
    }
    if (strlen($message) < 10) {
        $errors[] = "Message must be at least 10 letters.";
    }

    // 3) No errors? Save in the database
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO messages (name, email, message)
         VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);
        $stmt->execute();
        $stmt->close();

        header("Location: contact.php?sent=1");
        exit();
    }
}

include "header.php";
?>

<h1>Contact Us</h1>

<?php if (isset($_GET["sent"])) { ?>
    <p class="success">Thank you! Your message was saved.</p>
<?php } ?>

<?php foreach ($errors as $err) { ?>
    <p class="error"><?php echo e($err); ?></p>
<?php } ?>

<form method="post" action="contact.php">
    <!-- NEW 2) The secret token -->
    <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">

    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="<?php echo e($name); ?>">

    <label for="email">Email</label>
    <input type="text" id="email" name="email" value="<?php echo e($email); ?>">

    <label for="message">Message</label>
    <textarea id="message" name="message" rows="5"><?php echo e($message); ?></textarea>

    <button type="submit">Send</button>
</form>

<?php include "footer.php"; ?>