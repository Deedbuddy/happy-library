<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/helpers.php";
require_once __DIR__ . "/includes/database.php";

if (!is_staff()) {
    $_SESSION["access_error"] = "You don't have permission to access this page.";
    header("Location: home.php");
    exit;
}

$pdo = library_database();
$error = "";
$success = "";
$first_name = "";
$last_name = "";
$email = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_csrf();

    $first_name = trim($_POST["first_name"]);
    $last_name = trim($_POST["last_name"]);
    $email = trim($_POST["email"]);
    $role = "member";
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];


    if (
        empty($first_name) ||
        empty($last_name) ||
        empty($email)   ||
        empty($password) ||
        empty($confirm_password)
    ) {
        $error = "please fill in all the required fields";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "please enter a valid email";
    } elseif ($password !== $confirm_password) {
        $error = "passwords dont match";
    } else {
        $sql = "SELECT user_id FROM users WHERE email = :email";

        $stmt = $pdo->prepare($sql);

        $stmt->execute(
            [
                "email" => $email
            ]
        );

        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existingUser) {
            $error = "Email is already registered";
            $email = "";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (first_name, last_name, email, role, password)
                        VALUES (:first_name, :last_name, :email, :role, :password)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute(
                [
                    "first_name" => $first_name,
                    "last_name" => $last_name,
                    "email" => $email,
                    "role" => $role,
                    "password" => $hashed_password
                ]
            );
            $success = "Member registered successfully.";
        }
    }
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
    <header>
        <h1>Register member</h1>
    </header>

    <main>
        <section class="register-content">
            <div class="error-message">
                <?php if (!empty($error)): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>
            </div>
            <form action="" method="POST">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                <label for="first_name">Firstname</label>
                <input type="text"
                    name="first_name"
                    id="first_name"
                    value="<?= htmlspecialchars($first_name) ?? "" ?>"
                    required>

                <label for="last_name">Last Name</label>
                <input type="text"
                    name="last_name"
                    id="last_name"
                    value="<?= htmlspecialchars($last_name) ?? "" ?>"
                    required>


                <label for="email">Email</label>
                <input type="email"
                    name="email"
                    id="email"
                    value="<?= htmlspecialchars($email) ?? "" ?>"
                    required>

                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>

                <label for="confirm_password">Confirm password</label>
                <input type="password" name="confirm_password" id="confirm_password" required>



                <div class="submit-button">
                    <button type="submit">Submit</button>
                </div>
            </form>
            <div class="success-message">
                <?php if (!empty($success)): ?>
                    <p><?= htmlspecialchars($success) ?></p>
                <?php endif; ?>
            </div>
        </section>

    </main>
</body>

</html>