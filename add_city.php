<?php
require "db.php";

// Guard: only the admin can enter
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

$name = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1) Check the CSRF token
    if (!csrf_ok()) {
        http_response_code(403);
        die("Invalid request (403 Forbidden)");
    }

    // 2) Take the data
    $name = trim($_POST["name"] ?? "");

    // 3) Check the data
    if (strlen($name) < 2) {
        $errors[] = "City name must be at least 2 letters.";
    } else {
        // Does this city already exist?
        $stmt = $conn->prepare("SELECT id FROM cities WHERE name = ?");
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $exists = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($exists) {
            $errors[] = "This city already exists.";
        }
    }

    // 4) No errors? Save the city
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO cities (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $stmt->close();

        header("Location: add_city.php?added=1");
        exit();
    }
}

// Show the cities we have now
$cities = $conn->query("SELECT name FROM cities ORDER BY id")->fetch_all(MYSQLI_ASSOC);

include "header.php";
?>

<h1>Add City</h1>
<p class="center">
    <a href="admin.php" class="btn">Back to admin</a>
    <a href="add_place.php" class="btn">Add a place</a>
</p>

<?php if (isset($_GET["added"])) { ?>
    <p class="success">City added. Now you can add places to it.</p>
<?php } ?>

<?php foreach ($errors as $err) { ?>
    <p class="error"><?= e($err) ?></p>
<?php } ?>

<form method="post" action="add_city.php">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

    <label for="name">City name</label>
    <input type="text" id="name" name="name" value="<?= e($name) ?>">

    <button type="submit">Add city</button>
</form>

<h3 class="center">Cities now (<?= count($cities) ?>)</h3>
<p class="center">
    <?php foreach ($cities as $c) { ?>
        <?= e($c["name"]) ?> |
    <?php } ?>
</p>

<?php include "footer.php"; ?>