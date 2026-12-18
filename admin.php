<?php
require "db.php";

// Guard: only the admin can enter
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

// Did the admin press "Delete"? (POST)
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1) Check the CSRF token
    if (!csrf_ok()) {
        http_response_code(403);
        die("Invalid request (403 Forbidden)");
    }

    // 2) Take the id. (int) makes sure it is only a number.
    $id = (int) ($_POST["id"] ?? 0);

    // 3) Delete with a prepared statement
    $stmt = $conn->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin.php");
    exit();
}

$result = $conn->query("SELECT * FROM messages ORDER BY id DESC");
$messages = $result->fetch_all(MYSQLI_ASSOC);

$result = $conn->query("SELECT city, name, description FROM places ORDER BY id DESC");
$places = $result->fetch_all(MYSQLI_ASSOC);

include "header.php";
?>

<h1>Admin: Messages (<?php echo count($messages); ?>)</h1>

<p class="center">
    <a href="add_city.php" class="btn"> Add city</a>
    <a href="add_place.php" class="btn"> Add place</a>
    <a href="logout.php" class="btn">Logout</a>
</p>

<table>
    <tr>
        <th>Date</th>
        <th>Name</th>
        <th>Email</th>
        <th>Message</th>
        <th>Action</th>
    </tr>

    <?php foreach ($messages as $m) { ?>
        <tr>
            <td><?php echo e($m["created_at"]); ?></td>
            <td><?php echo e($m["name"]); ?></td>
            <td><?php echo e($m["email"]); ?></td>
            <td><?php echo e($m["message"]); ?></td>
            <td>
                <form method="post" onsubmit="return confirm('Delete this message?');">
                    <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
                    <input type="hidden" name="id" value="<?php echo $m['id']; ?>">
                    <button type="submit" class="danger">Delete</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>

<h2>Places (<?php echo count($places); ?>)</h2>

<table>
    <tr>
        <th>City</th>
        <th>Name</th>
        <th>Description</th>
    </tr>

    <?php foreach ($places as $place) { ?>
        <tr>
            <td><?php echo e($place["city"]); ?></td>
            <td><?php echo e($place["name"]); ?></td>
            <td><?php echo e($place["description"]); ?></td>
        </tr>
    <?php } ?>
</table>

<?php include "footer.php"; ?>