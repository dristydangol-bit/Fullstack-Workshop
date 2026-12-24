<?php
require 'auth_check.php'
require 'session_config.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title FROM Courses WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $del = $pdo->prepare(
            'DELETE FROM Courses WHERE CourseID = :id'
        );

        $del->execute(['id' => $id]);

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Course</title>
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

<main>

    <section class="delete-course">

        <h2>Delete Course</h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <p>
            Are you sure you want to delete
            <strong><?= htmlspecialchars($record['Title']) ?></strong>?
        </p>

        <form method="post">
            <button type="submit">Yes, delete</button>
            <a href="index.php">Cancel</a>
        </form>

    </section>

</main>

<footer>
    <p>&copy; Student Learning Platform</p>
</footer>

</body>
</html>
