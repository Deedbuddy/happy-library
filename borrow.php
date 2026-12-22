<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/helpers.php";
require_once __DIR__ . "/includes/database.php";

$pdo = library_database();


if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("location: home.php");
    exit;
}

check_csrf();
if (is_staff()) { go("home.php"); }
$book_id = filter_input(INPUT_POST, "book_id", FILTER_VALIDATE_INT);
$user_id = $_SESSION["user_id"];

if (!$book_id || $book_id < 1) {
    header("location: home.php");
    exit;
}

$sql = "SELECT * FROM books WHERE book_id = :book_id";

$stmt = $pdo->prepare($sql);

$stmt->execute(
    [
        "book_id" => $book_id
    ]
);

$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (empty($book)) {
    header("location: home.php");
    exit;
}

if ($book["status"] !== "available") {
    header("location: home.php");
    exit;
}

try {
    $pdo->beginTransaction();

    $borrow_date = date("Y-m-d H:i:s");
    $due_date = date("Y-m-d H:i:s", strtotime("+7 days"));

    $sql = "INSERT INTO history(user_id, book_id, borrow_date, due_date) 
            VALUES (:user_id, :book_id, :borrow_date, :due_date)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute(
        [
            "user_id" => $user_id,
            "book_id" => $book_id,
            "borrow_date" => $borrow_date,
            "due_date" => $due_date
        ]
    );

    $sql = "UPDATE books SET status = 'borrowed' WHERE book_id = :book_id AND status = 'available'";

    $stmt = $pdo->prepare($sql);

    $stmt->execute(
        [
            "book_id" => $book_id,
        ]
    );
    if ($stmt->rowCount() !== 1) {
        throw new Exception("Book is no longer available.");
    }

    $pdo->commit();

    $_SESSION["success"] = "Book borrowed successfully!";
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION["error"] = "Unable to borrow the book. Please try again.";
}

header("location: home.php");
exit;
