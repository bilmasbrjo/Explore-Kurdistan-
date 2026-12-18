<?php
require "db.php";

// Guard: only the admin can enter
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

// The cities for the drop-down list
$cities = $conn->query("SELECT name FROM cities ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$cityNames = array_column($cities, "name");

$city = $name = $description = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1) Check the CSRF token
    if (!csrf_ok()) {
        http_response_code(403);
        die("Invalid request (403 Forbidden)");
    }

    // 2) Take the text data
    $city        = trim($_POST["city"] ?? "");
    $name        = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");

    // 3) Check the text data
    if (!in_array($city, $cityNames)) {
        $errors[] = "Please choose a city from the list.";
    }
    if (strlen($name) < 2) {
        $errors[] = "Place name must be at least 2 letters.";
    }
    if (strlen($description) < 10) {
        $errors[] = "Description must be at least 10 letters.";
    }

    // 4) Check the picture (it is in $_FILES, not in $_POST)
    $file = $_FILES["image"] ?? null;
    $ext = "";

    if (!$file || $file["error"] === UPLOAD_ERR_NO_FILE) {
        $errors[] = "Please choose a picture.";
    } elseif ($file["error"] !== UPLOAD_ERR_OK) {
        $errors[] = "Upload failed. The picture may be too big.";
    } else {
        $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

        if (!in_array($ext, ["jpg", "jpeg", "png", "webp"])) {
            $errors[] = "Picture must be jpg, png or webp.";
        } elseif ($file["size"] > 2 * 1024 * 1024) {
            $errors[] = "Picture is too big (maximum 2 MB).";
        } elseif (!@getimagesize($file["tmp_name"])) {
            $errors[] = "This file is not a real picture.";
        }
    }

    // 5) No errors so far? Move the picture to the images folder
    $image = "";
    if (empty($errors)) {
        $image = bin2hex(random_bytes(8)) . "." . $ext;

        if (!move_uploaded_file($file["tmp_name"], "images/" . $image)) {
            $errors[] = "Could not save the picture. Check the images folder.";
        }
    }

    // 6) Still no errors? Save the place in the database
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO places (city, name, description, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $city, $name, $description, $image);
        $stmt->execute();
        $stmt->close();

        header("Location: add_place.php?added=1");
        exit();
    }
}

include "header.php";
?>

<h1>Add Place</h1>
<p class="center">
    <a href="admin.php" class="btn">Back to admin</a>
    <a href="add_city.php" class="btn">Add a city</a>
</p>

<?php if (isset($_GET["added"])) { ?>
    <p class="success">Place added. Open the Home page to see it.</p>
<?php } ?>

<?php foreach ($errors as $err) { ?>
    <p class="error"><?= e($err) ?></p>
<?php } ?>

<form method="post" action="add_place.php" enctype="multipart/form-data"> // 
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

    <label for="city">City</label>
    <select id="city" name="city">
        <?php foreach ($cities as $c) { ?>
            <option value="<?= e($c['name']) ?>" <?= ($c['name'] === $city) ? "selected" : "" ?>>
                <?= e($c['name']) ?>
            </option>
        <?php } ?>
    </select>

    <label for="name">Place name</label>
    <input type="text" id="name" name="name" value="<?= e($name) ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="5"><?= e($description) ?></textarea>

    <label for="image">Picture (jpg, png or webp, maximum 2 MB)</label>
    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">

    <button type="submit">Add place</button>
</form>

<?php include "footer.php"; ?>