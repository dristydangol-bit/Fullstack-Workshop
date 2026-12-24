<?php
require __DIR__ . '/connect.php';
require 'auth_check.php'
require 'session_config.php';

$errors = [];
$title = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get title
    $title = trim($_POST['title'] ?? '');

    // Validate title
    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must fit the title column.';
    }

    // Image validation
    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';

        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';

        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // Save uploaded image
    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    // Insert course into database
    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'INSERT INTO Courses (Title, Image)
                 VALUES (:title, :image)'
            );

            $stmt->execute([
                'title' => $title,
                'image' => $imageFile,
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            // Remove uploaded image if database insert fails
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());

            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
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
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<main id="home">

    <section class="add-course">

        <h2>Add a New Course</h2>

        <?php if ($errors): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">

            <label for="title">Title</label>

            <input
                type="text"
                id="title"
                name="title"
                value="<?= htmlspecialchars($title) ?>"
            >

            <label for="file">
                Image (JPG, PNG or WEBP, maximum 2 MB)
            </label>

            <input
                type="file"
                id="file"
                name="file"
                accept="image/jpeg,image/png,image/webp"
            >

            <button type="submit">Add</button>

        </form>

    </section>

</main>

<footer>
    <p>&copy; Student Learning Platform</p>
</footer>

</body>
</html>
