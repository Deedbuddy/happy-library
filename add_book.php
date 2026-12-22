<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/helpers.php";
require_once __DIR__ . "/includes/database.php";
require_staff();
$pdo = library_database();
$error = ""; $name = ""; $author = ""; $date = ""; $location_id = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_csrf();
    $name = trim($_POST["book_name"] ?? "");
    $author = trim($_POST["book_author"] ?? "");
    $date = trim($_POST["date_release"] ?? "");
    $location_id = filter_input(INPUT_POST, "location_id", FILTER_VALIDATE_INT);
    $stmt = $pdo->prepare("SELECT location_id FROM location WHERE location_id = :id");
    $stmt->execute(["id" => $location_id ?: 0]);
    $valid_location = $stmt->fetchColumn();
    $d = DateTime::createFromFormat("!Y-m-d", $date);
    if ($name === "" || $author === "" || strlen($name) > 255 || strlen($author) > 255 || !$valid_location || ($date !== "" && (!$d || $d->format("Y-m-d") !== $date))) {
        $error = "Enter a valid book name, author, date and location.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO books (book_name, book_author, date_release, location_id, status) VALUES (:name, :author, :date, :location, 'available')");
            $stmt->execute(["name" => $name, "author" => $author, "date" => $date ?: null, "location" => $location_id]);
            flash("success", "Book added successfully!"); go("home.php");
        } catch (PDOException $e) { $error = "Unable to add book."; }
    }
}
$locations = $pdo->query("SELECT * FROM location ORDER BY section, shelf")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Add Book | Happy Library</title><link rel="stylesheet" href="css/style.css"></head><body>
<?php require __DIR__ . "/includes/nav.php"; ?>
<main><h1>Add book</h1>
<?php if ($error): ?><p class="error-message"><?= e($error) ?></p><?php endif; ?>
<form method="POST" class="entry-form">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label for="book_name">Book name</label><input id="book_name" name="book_name" required maxlength="255" value="<?= e($name) ?>">
<label for="book_author">Author</label><input id="book_author" name="book_author" required maxlength="255" value="<?= e($author) ?>">
<label for="date_release">Release date (optional)</label><input type="date" id="date_release" name="date_release" value="<?= e($date) ?>">
<label for="location_id">Location</label><select id="location_id" name="location_id" required><option value="">Select location</option>
<?php foreach ($locations as $loc): ?><option value="<?= e($loc["location_id"]) ?>" <?= (string)$location_id === (string)$loc["location_id"] ? "selected" : "" ?>><?= e($loc["section"] . " / " . $loc["shelf"]) ?></option><?php endforeach; ?>
</select><button type="submit">Add book</button></form><p><a href="add_location.php">Add a location</a></p></main></body></html>
