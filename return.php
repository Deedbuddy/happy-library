<!-- Part A — PHP backend
1. Require auth.php.
2. Require database.php.
3. Establish the database connection.
4. Check the user's role.
5. Check the request method.
6. Retrieve and validate history_id.
7. Create an SQL query using JOIN:
   - history
   - books
   - users
8. Filter using history_id.
9. Only retrieve records where return_date IS NULL.
10. Prepare the statement.
11. Execute the statement.
12. Use fetch(PDO::FETCH_ASSOC) because we're retrieving one specific record.
13. Check whether the record exists.
Part B — Confirmation page
14. Display the following information:
    - Book name
    - Member's full name
    - Member's email
    - Borrow date
    - Due date
15. Display a confirmation message.
16. Create a form that submits to process-return.php using POST.
17. Include the history_id and a CSRF token in the form.
18. Add a Confirm Return button.
19. Add a Cancel link back to adminHistory.php. -->



<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/helpers.php";
require_once __DIR__ . "/includes/database.php";

$pdo = library_database();

if (!is_staff()) {
    header("location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("location: adminHistory.php");
    exit;
}

$history_id = filter_input(INPUT_POST, "history_id", FILTER_VALIDATE_INT);

if (!$history_id || $history_id < 1) {
    header("location: adminHistory.php");
    exit;
}

$sql = "SELECT * FROM history
        JOIN books
        ON history.book_id = books.book_id
        JOIN users
        ON history.user_id = users.user_id
        WHERE history_id = :history_id
        AND history.return_date IS NULL";

$stmt = $pdo->prepare($sql);

$stmt->execute(
    [
        "history_id" => $history_id
    ]
);

$user_history = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user_history) {
    header("location: adminHistory.php");
    exit;
}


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
    <section>
        <header>
            <h1>
                RETURN BOOK
            </h1>
            <p>are you sure you want to return this book?</p>
        </header>

        <div class="return-details">
            <?= htmlspecialchars("book: " . $user_history["book_name"]) . "<br>" ?>
            <?= htmlspecialchars("member: " . $user_history["first_name"] . " " . $user_history["last_name"] . " (" . $user_history["email"] . ")") . "<br>" ?>
            <?= htmlspecialchars("author: " . $user_history["book_author"]) . "<br>" ?>
            <?= "borrowed date: " . date("F d, Y", strtotime($user_history["borrow_date"])) . "<br>" ?>
            <?= "due date: " . date("F d, Y", strtotime($user_history["due_date"])) . "<br>" ?>
        </div>

        <form action="process-return.php" method="POST">

            <input type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>">

            <input type="hidden"
                name="history_id"
                value="<?= htmlspecialchars($user_history["history_id"]) ?>">
            <button type="submit">Confirm return</button>
        </form>

        <a href="adminHistory.php">Cancel</a>
    </section>

</body>

</html>