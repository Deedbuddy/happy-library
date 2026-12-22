<?php

require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/helpers.php";
require_once __DIR__ . "/includes/database.php";

$pdo = library_database();

$user_id = $_SESSION["user_id"];
$search_holder =  trim($_GET["search"] ?? "");
$search = "%" . $search_holder . "%";

$sql = "SELECT * FROM history 
        JOIN books 
        ON history.book_id = books.book_id
        WHERE user_id = :user_id
        AND book_name LIKE :search";

$stmt = $pdo->prepare($sql);

$stmt->execute(
    [
        "user_id" => $user_id,
        "search" => $search
    ]
);

$history = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

    <main>
        <section>

            <h2>Borrow records</h2>
            <form action="" method="GET">
                <div class="search">

                    <label for="search">search for books</label>

                    <div class="search-bar">
                        <input type="text" name="search" id="search" value="<?= htmlspecialchars($search_holder) ?>">
                        <button type="submit">Search</button>
                    </div>
                </div>
            </form>

            <div class="history-book-card">
                <table border="1">
                    <thead>
                        <tr>
                            <th>book</th>
                            <th>borrow date</th>
                            <th>due date</th><th>return date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($history)): ?>

                            <td colspan="4">no borrowing records found</td>

                        <?php else: ?>
                            <?php foreach ($history as $record): ?>
                                <tr>
                                    <td><?= htmlspecialchars($record["book_name"]) ?></td>
                                    <td><?= date("F d, Y", strtotime($record["borrow_date"])) ?></td>
                                    <td><?= date("F d, Y", strtotime($record["due_date"])) ?></td>
                                    <td><?= $record["return_date"] ? e($record["return_date"]) : "Still borrowed" ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

            </div>
        </section>
    </main>

</body>

</html>