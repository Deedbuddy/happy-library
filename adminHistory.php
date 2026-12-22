<?php

require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/helpers.php";
require_once __DIR__ . "/includes/database.php";

require_staff();
$pdo = library_database();

$search_holder =  trim($_GET["search"] ?? "");
$search = "%" . $search_holder . "%";
$filter = $_GET["filter"] ?? "all";

$sql = "SELECT * FROM history 
        JOIN books 
        ON history.book_id = books.book_id
        JOIN users 
        ON history.user_id = users.user_id
        WHERE book_name LIKE :search";

if ($filter === "borrowed") {
    $sql .= " AND history.return_date IS NULL";
}

$sql .= " ORDER BY history.borrow_date DESC";

$stmt = $pdo->prepare($sql);

$stmt->execute(
    [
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
        <?php foreach (["success", "error"] as $key): if (!empty($_SESSION[$key])): ?>
            <p class="<?= e($key) ?>-message"><?= e($_SESSION[$key]) ?></p>
            <?php unset($_SESSION[$key]); endif; endforeach; ?>
        <section>

            <h2>Borrow records</h2>
            <label for="filter">Filter records</label>


            <form action="" method="GET">

                <select name="filter" id="filter" onchange="this.form.submit()">

                    <option value="all"
                        <?= $filter === "all" ? "selected" : "" ?>>
                        All History
                    </option>

                    <option value="borrowed"
                        <?= $filter === "borrowed" ? "selected" : "" ?>>
                        Still Borrowed
                    </option>

                </select>

                <div class="search">

                    <label for="search">search for records</label>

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
                            <th>borrowed by</th>
                            <th>user id</th>
                            <th>email</th>
                            <th>borrow date</th>
                            <th>due date</th>
                            <th>action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($history)): ?>
                            <tr>
                                <td colspan="7">no borrowing records found</td>
                            </tr>

                        <?php else: ?>
                            <?php foreach ($history as $record): ?>
                                <tr>
                                    <td><?= htmlspecialchars($record["book_name"]) ?></td>
                                    <td><?= htmlspecialchars($record["first_name"] . " " . $record["last_name"]) ?></td>
                                    <td><?= htmlspecialchars($record["user_id"]) ?></td>
                                    <td><?= htmlspecialchars($record["email"]) ?></td>
                                    <td><?= date("F d, Y", strtotime($record["borrow_date"])) ?></td>
                                    <td><?= date("F d, Y", strtotime($record["due_date"])) ?></td>
                                    <td>
                                        <?php if ($record["return_date"] === null): ?>
                                        <form action="return.php" method="POST">

                                            <input
                                                type="hidden"
                                                name="history_id"
                                                value="<?= htmlspecialchars($record["history_id"]) ?>">
                                            <button type="submit">return book</button>
                                        </form>
                                        <?php else: ?>Returned<?php endif; ?>
                                    </td>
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