<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/helpers.php";
require_once __DIR__ . "/includes/database.php";
require_staff(); $pdo = library_database(); $error = ""; $section = ""; $shelf = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_csrf(); $section = trim($_POST["section"] ?? ""); $shelf = trim($_POST["shelf"] ?? "");
    if ($section === "" || $shelf === "" || strlen($section) > 100 || strlen($shelf) > 100) $error = "Enter a valid section and shelf.";
    else {
        try { $stmt = $pdo->prepare("INSERT INTO location (section, shelf) VALUES (:section, :shelf)"); $stmt->execute(["section" => $section, "shelf" => $shelf]); flash("success", "Location added."); go("home.php"); }
        catch (PDOException $e) { $error = "Unable to add location; it may already exist."; }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Add Location | Happy Library</title><link rel="stylesheet" href="css/style.css"></head><body>
<?php require __DIR__ . "/includes/nav.php"; ?>
<main><h1>Add location</h1><?php if ($error): ?><p class="error-message"><?= e($error) ?></p><?php endif; ?>
<form method="POST" class="entry-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label for="section">Section</label><input id="section" name="section" maxlength="100" required value="<?= e($section) ?>">
<label for="shelf">Shelf</label><input id="shelf" name="shelf" maxlength="100" required value="<?= e($shelf) ?>"><button type="submit">Add location</button></form><p><a href="add_book.php">Back to add book</a></p></main></body></html>
