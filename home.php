<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/helpers.php";
require_once __DIR__ . "/includes/database.php";

$user_first_name = $_SESSION["first_name"];

$pdo = library_database();

$access_error = $_SESSION["access_error"] ?? "";
unset($_SESSION["access_error"]);

$search = trim($_GET["search"] ?? "");
$keyword = "%" . $search . "%";

$sql = "SELECT books.*, location.section, location.shelf FROM books LEFT JOIN location ON books.location_id = location.location_id 
WHERE books.status = 'available'
AND (
book_name LIKE :name
OR book_author LIKE :author
OR date_release LIKE :date
)";

$stmt = $pdo->prepare($sql);

$stmt->execute(
    [
        "name" => $keyword,
        "author" => $keyword,
        "date" => $keyword
    ]
);

$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Library</title>
        <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php require __DIR__ . "/includes/nav.php"; ?>

    <header>
        <h1>Welcome <?= htmlspecialchars($user_first_name) ?></h1>
        <form action="" method="GET">
            <input
                type="text"
                name="search"
                value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Search</button>
        </form>
    </header>
    <main>
        <?php if (!empty($access_error)): ?>
            <p class="error-message">
                <?= htmlspecialchars($access_error) ?>
            </p>
        <?php endif; ?>

        <?php if (isset($_SESSION["success"])): ?>

            <div class="success-message">
                <?= htmlspecialchars($_SESSION["success"]) ?>
            </div>

            <?php unset($_SESSION["success"]); ?>

        <?php endif; ?>

        <?php if (isset($_SESSION["error"])): ?>

            <div class="error-message">
                <?= htmlspecialchars($_SESSION["error"]) ?>
            </div>

            <?php unset($_SESSION["error"]); ?>

        <?php endif; ?>

        <?php if (is_staff()): ?>
        <h2 id="books">All books and locations</h2>
        <div class="table-wrap"><table><thead><tr><th>Book</th><th>Author</th><th>Section</th><th>Shelf</th><th>Status</th></tr></thead><tbody>
        <?php
        $all = $pdo->prepare("SELECT books.*, location.section, location.shelf FROM books LEFT JOIN location ON books.location_id = location.location_id WHERE books.book_name LIKE :name OR books.book_author LIKE :author OR books.date_release LIKE :date ORDER BY books.book_id DESC");
        $all->execute(["name" => $keyword, "author" => $keyword, "date" => $keyword]);
        foreach ($all->fetchAll(PDO::FETCH_ASSOC) as $item): ?>
        <tr><td><?= e($item["book_name"]) ?></td><td><?= e($item["book_author"]) ?></td><td><?= e($item["section"] ?? "Not assigned") ?></td><td><?= e($item["shelf"] ?? "—") ?></td><td><?= e($item["status"]) ?></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
        <?php else: ?>
        <h2 id="books">Available books</h2>

        <?php if (empty($books) && $search !== ""): ?>

            <p>No matching books</p>

        <?php elseif (empty($books)): ?>

            <p>There are no books available</p>

        <?php else: ?>
            <?php foreach ($books as $book): ?>

                <div class="book-card">

                    <div class="book-image">

                        <!-- I dont have any image yet -->

                    </div>

                    <div class="book-information">

                        <p>book name:<?= htmlspecialchars($book["book_name"]) ?> </p>

                        <p>Location: <?= e($book["section"] ?? "Not assigned") ?> / <?= e($book["shelf"] ?? "—") ?></p>
                        <p>book author:<?= htmlspecialchars($book["book_author"]) ?></p>

                        <p>book release date<?= htmlspecialchars($book["date_release"]) ?></p>

                    </div>

                    <form action="borrow.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                        <input type="hidden"
                            name="book_id"
                            value="<?= $book["book_id"] ?>">

                        <button type="submit">Borrow book</button>

                    </form>
                </div>

            <?php endforeach; ?>
        <?php endif; ?>

        <?php endif; ?>
    </main>
</body>

</html>