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
    'SELECT CourseID, Title, Image FROM Courses WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$title = $record['Title'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required.';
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

    // Update course
    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'UPDATE Courses
                 SET Title = :title,
                     Image = COALESCE(:image, Image)
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'title' => $title,
                'image' => $imageFile,
                'id' => $id,
            ]);

            // Remove old image after successful update
            if ($imageFile !== null && !empty($record['Image'])) {

                $oldPath = __DIR__ . '/uploads/'
                    . basename($record['Image']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            // Remove new image if database update fails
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
    <title>Edit Course</title>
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

    <section class="edit-course">

        <h2>Edit Course</h2>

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

            <?php if (!empty($record['Image'])): ?>
                <p>Current image:</p>
                <img
                    src="uploads/<?= htmlspecialchars(basename($record['Image'])) ?>"
                    alt="Current course image"
                    width="150"
                >
            <?php endif; ?>

            <label for="file">
                New Image (JPG, PNG or WEBP, maximum 2 MB)
            </label>

            <input
                type="file"
                id="file"
                name="file"
                accept="image/jpeg,image/png,image/webp"
            >

            <button type="submit">Save changes</button>

        </form>

    </section>

</main>

<footer>
    <p>&copy; Student Learning Platform</p>
</footer>

</body>
</html>
