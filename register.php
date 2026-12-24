<?php
require_once 'session_config.php';
require __DIR__ . '/connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {

        $error = 'Please fill in all fields.';

    } else {

        // Check if username already exists
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );

        $stmt->execute([$username]);

        if ($stmt->fetch()) {

            $error = 'That username is already taken.';

        } else {

            // Hash the password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Insert user into database
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );

            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<header>
    <div class="brand">
        <h1>Student Learning Platform</h1>
        <p>Learn. Build. Grow</p>
    </div>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php#courses">Courses</a></li>
            <li><a href="add.php">Add Course</a></li>
        </ul>
    </nav>
</header>

<main id="home">

    <section class="add-course">

        <h2>Register</h2>

        <?php if ($error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">

            <label for="username">Username</label>

            <input
                type="text"
                id="username"
                name="username"
                placeholder="Enter username"
            >

            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter password"
            >

            <button type="submit">Register</button>

        </form>

    </section>

</main>

<footer>
    <p>&copy; Student Learning Platform</p>
</footer>

</body>
</html>
