<?php
session_start();

require_once __DIR__ . "/includes/database.php";

$pdo = library_database();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Retrieve submitted information
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // 2. Find the user using their email
    $sql = "SELECT * FROM users WHERE email = :email";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        "email" => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // 3. Check whether the account exists and password is correct
    if ($user && password_verify($password, $user["password"])) {

        // 4. Regenerate session ID for security
        session_regenerate_id(true);

        // 5. Store user information in session
        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["first_name"] = $user["first_name"];
        $_SESSION["email"] = $user["email"];
        $_SESSION["role"] = $user["role"];

        // 6. Redirect to homepage
        header("Location: home.php");
        exit;
    } else {

        $error = "Invalid email or password.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Happy Library</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="login-page">
    <header>
        <h1>happy library</h1>
    </header>

    <section>
        <?php if (!empty($error)): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form action="" method="POST">
            <div class="login-content">
                <label for="email">Email</label>
                <input type="email" required name="email" id="email">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
                <button type="submit">Submit</button>
            </div>
        </form>
        <p>dont have an account yet?see our librarian!</p>
    </section>

    <footer>

    </footer>
</body>

</html>