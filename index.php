<?php
require "db.php";

// 1) Read the city from the URL (GET). If there is no city, use "".
$city = $_GET["city"] ?? "";
if (!is_string($city)) {
    $city = "";
}

// 2) Ask the database
if ($city !== "") {
    // Only one city: use a PREPARED statement (safe)
    $stmt = $conn->prepare("SELECT * FROM places WHERE city = ? ORDER BY id");
    $stmt->bind_param("s", $city);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // All places
    $result = $conn->query("SELECT * FROM places ORDER BY city, id");
}
$places = $result->fetch_all(MYSQLI_ASSOC);
if ($city !== "") {
    $stmt->close();
}

// 3) The city buttons come from the database (table cities)
$cities = $conn->query("SELECT name FROM cities ORDER BY id")
->fetch_all(MYSQLI_ASSOC);

include "header.php";
?>

<section class="hero">
    <div class="hero-content">
        <p class="eyebrow">Discover the heart of Mesopotamia</p>
        <h1>Explore Kurdistan</h1>
        <p class="hero-text">Find remarkable landscapes, ancient heritage, and unforgettable places across Kurdistan.</p>
        <a class="hero-button" href="#destinations">Explore destinations <span aria-hidden="true">↓</span></a>
    </div>
</section>

<section class="discover" id="destinations">
    <div class="section-heading">
        <div>
            <p class="eyebrow dark">Places worth discovering</p>
            <h2><?php echo $city !== "" ? "Discover " . e($city) : "Popular destinations"; ?></h2>
        </div>
        <span class="place-count"><?php echo count($places); ?> places</span>
    </div>

    <div class="toolbar">
        <div class="filter" aria-label="Filter by city">
            <a class="<?php echo $city === "" ? "active" : ""; ?>" href="index.php">All places</a>
            <?php foreach ($cities as $c) { ?>
                <?php $isActive = $city === $c["name"]; ?>
                <a class="<?php echo $isActive ? "active" : ""; ?>" href="index.php?city=<?php echo urlencode($c['name']); ?>#destinations">
                    <?php echo e($c['name']); ?>
                </a>
            <?php } ?>
        </div>

        <label class="search-box" for="search">
            <span aria-hidden="true">⌕</span>
            <input type="search" id="search" placeholder="Search destinations">
        </label>
    </div>

    <?php if (count($places) === 0) { ?>
        <div class="empty-state">
            <strong>No places found</strong>
            <p>There are no destinations in this city yet.</p>
        </div>
    <?php } ?>

    <div class="grid">
        <?php foreach ($places as $p) { ?>
            <article class="card">
                <div class="card-image">
                    <img src="images/<?php echo e($p['image']); ?>"
                         alt="<?php echo e($p['name']); ?>">
                    <span class="city"><?php echo e($p['city']); ?></span>
                </div>
                <div class="info">
                    <h3><?php echo e($p['name']); ?></h3>
                    <p><?php echo e($p['description']); ?></p>
                </div>
            </article>
        <?php } ?>
    </div>
</section>

<?php include "footer.php"; ?>