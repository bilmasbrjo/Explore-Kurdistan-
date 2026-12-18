<?php
require "db.php";

// Already logged in? Go to admin page.
if (isset($_SESSION["admin_id"])) {
    header("Location: admin.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // NEW 1) Check the CSRF token
    if (!csrf_ok()) {
        http_response_code(403);
        die("Invalid request (403 Forbidden)");
    }

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // Find the admin by username (prepared statement)
    $stmt = $conn->prepare("SELECT id, password_hash FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $admin = $stmt->get_result() ->fetch_assoc();
    $stmt->close();

    // Check the password
    if ($admin && password_verify($password, $admin["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["admin_id"] = $admin["id"];
        header("Location: admin.php");
        exit();
    }

    $error = "Wrong username or password.";
}

include "header.php";
?>

<h1>Admin Login</h1>

<?php if ($error !== "") { ?>
    <p class="error"><?php echo e($error); ?></p>
<?php } ?>

<form method="post">
    <!-- NEW 2) The secret token -->
    <input type="hidden" name="csrf" value=
    "<?php echo csrf_token(); ?>">

    <label for="username">Username</label>
    <input type="text" id="username" name="username">

    <label for="password">Password</label>
    <input type="password" id="password" name="password">

    <button type="submit">Login</button>
</form>

<?php include "footer.php"; ?>