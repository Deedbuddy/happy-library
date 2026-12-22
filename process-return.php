Part A — Validation
1. Require auth.php.
2. Require database.php.
3. Establish the database connection.
4. Check if the role is admin or librarian.
5. Check if the request method is POST.
6. Retrieve and validate history_id.
7. Validate the CSRF token.
8. Retrieve the matching history record.
9. Check if return_date is still NULL.
Part B — Database transaction
10. Begin a transaction.
11. Update history.return_date.
12. Retrieve the corresponding book_id.
13. Update books.status to available.
14. Commit the transaction.
Part C — Completion
15. Handle errors using try-catch.
16. Roll back if something fails.
17. Set a success message using the session.
18. Redirect to adminHistory.php.

<?php

require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/helpers.php";
require_once __DIR__ . "/includes/database.php";

$pdo = library_database();


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("location: adminHistory.php");
    exit;
}

if (!is_staff()) {
    header("location: home.php");
    exit;
}

$history_id = filter_input(INPUT_POST, "history_id", FILTER_VALIDATE_INT);
if (!$history_id || $history_id < 1) {
    header("location: adminHistory.php");
    exit;
}

$csrf_token = $_POST["csrf_token"] ?? "";
if (
    empty($_SESSION["csrf_token"]) ||
    !is_string($csrf_token) ||
    !hash_equals($_SESSION["csrf_token"], $csrf_token)
) {
    http_response_code(403);
    exit("Invalid CSRF token.");
}

$sql = "SELECT history.history_id, history.book_id
        FROM history
        WHERE history.history_id = :history_id
        AND history.return_date IS NULL";

$stmt = $pdo->prepare($sql);

$stmt->execute(
    [
        "history_id" => $history_id
    ]
);

$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (empty($record)) {
    header("location: adminHistory.php");
    exit;
}

$book_id = $record["book_id"];

try {
    $pdo->beginTransaction();
    $sql = "UPDATE history
            SET return_date = NOW()
            WHERE history_id = :history_id
            AND return_date IS NULL";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        "history_id" => $history_id
    ]);

    if ($stmt->rowCount() === 0) {
        throw new Exception("This book has already been returned.");
    }
    $sql = "UPDATE books SET status = 'available' WHERE book_id = :book_id AND status = 'borrowed'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["book_id" => $book_id]);
    if ($stmt->rowCount() !== 1) throw new Exception("Book status could not be updated.");
    $pdo->commit();
    flash("success", "Book returned successfully!");
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash("error", "Unable to return the book. Check its current status.");
}
go("adminHistory.php");
