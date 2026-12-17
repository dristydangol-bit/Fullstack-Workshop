<?php
require_once "functions.php";
require_once "connect.php";

// Get courses from the database
$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description, Image, Alt, Level, Length
     FROM Courses
     ORDER BY CourseID DESC'
);
$stmt->execute();
$rows = $stmt->fetchAll();

// Get beginner courses
$beginnerCourses = array_filter(
    $rows,
    fn($course) => $course['Level'] === 'Beginner'
);

// Create course summaries
$courseSummaries = array_map(
    fn($course) => $course['Title'] . ' (' .
        formatDuration((int)$course['Length']) . ')',
    $rows
);

// Calculate total study time
$totalWeeks = array_reduce(
    $rows,
    fn($total, $course) => $total + (int)$course['Length'],
    0
);

// Web links are used as they are; filenames come from uploads/
function imageSrc($image) {
    return preg_match('#^https?://#', $image) ? $image : 'uploads/' . rawurlencode($image);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Workshop 1</title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <header>
        <div class="brand">
            <h1> Student Learning Platform</h1>
            <p> Learn. Build. Grow </p>
        </div>
        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="add.php">Add Course</a></li>
            </ul>
        </nav>
    </header>

    <main id="home">
        <aside class="side-panel">
            <div class="side-card">
                <h2>Announcements</h2>
                <h3>Workshop 1 due Friday</h3>
                <p>Deploy your final site to the student server before the deadline.</p>
                <h3>New video lessons</h3>
                <p>Flexbox and Grid walkthroughs have been added to the Media Lab.</p>
            </div>
            <div class="side-card">
                <h2>Quick Links</h2>
                <ul>
                    <li><a href="#courses">All courses</a></li>
                    <li><a href="#video">Media Lab</a></li>
                    <li><a href="#">Reference guides</a></li>
                    <li><a href="#home">Back to top</a></li>
                </ul>
            </div>
        </aside>

        <section class="hero">
            <h2> A smart way to learn </h2>
            <p> Welcome to Learn Best where you get everything to study in one place. Learn today Lead tomorrow with
                out courses, study guides, and video lessons
            </p>
        </section>

        <!-- Courses -->
        <section id="courses">
            <h2 class="section title">Our Courses</h2>
            <p class="section intra">Pick a class you wanna explore</p>

            <?php if (!$rows): ?>
                <p>No records found.</p>
            <?php endif; ?>

            <?php foreach ($rows as $course): ?>
                <?php $class = htmlspecialchars(strtolower(strtok($course['Title'], ' '))); ?>
                <article class="<?= $class ?>">
                    <?php if (!empty($course['Image'])): ?>
                        <img src="<?= htmlspecialchars(imageSrc($course['Image'])) ?>" alt="<?= htmlspecialchars($course['Alt'] ?? '') ?>"> <br>
                    <?php endif; ?>
                    <h3 class="<?= $class ?> topic"><?= htmlspecialchars($course['Title']) ?></h3>
                    <p class="<?= $class ?> course"><?= htmlspecialchars($course['Description'] ?? '') ?></p>
                    <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
                    <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
                </article>
            <?php endforeach; ?>

            <h2>Beginner Courses</h2>
            <?php foreach ($beginnerCourses as $course): ?>
                <h3><?= htmlspecialchars($course['Title']) ?></h3>
                <p><?= htmlspecialchars($course['Description'] ?? '') ?></p>
            <?php endforeach; ?>

            <h2>Course at a glance</h2>
            <ul>
                <?php foreach ($courseSummaries as $line): ?>
                    <li><?= htmlspecialchars($line) ?></li>
                <?php endforeach; ?>
            </ul>

            <p>Total study time: <?= htmlspecialchars(formatDuration($totalWeeks)) ?></p>
        </section>

        <!-- Learning Resources -->
        <section class="resources" id="resources">
            <h2 class="topic"> Learning Resources </h2>
            <p class="topic intro"> Every thing you need in one place </p>
            <ul>
                <li> Study Notes </li>
                <li> Video Tutorials </li>
                <li> Practice Exercises </li>
                <li> Online Books </li>
            </ul>
        </section>

        <!-- Video and Audio -->
        <section class="media">
            <h2> Video Lessons </h2>
            <section id="video">
                <h2>Watch and Learn</h2>
                <video width="400" controls>
                    <source src="video.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </section>
        </section>

        <section id="audio">
            <h2>Audio Learning</h2>
            <p>Listen improve.</p>
            <audio controls>
                <source src="audio.mp3" type="audio/mpeg">
            </audio>
        </section>

        <!-- Footer -->
        <footer class="footer" id="contact">
            <div class="footer section">
                <div class="footer logo"> </div>
                <p> Providing high-quality solutions and templates </p>
            </div>
            <div class="footer link">
                <h3> Explore </h3>
                <ul>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#video">Media</a></li>
                    <li><a href="#resources">Resources</a></li>
                </ul>
            </div>
            <div class="footer link">
                <h3> Contact us </h3>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">Our Team</a></li>
                </ul>
            </div>
            <div class="footer-bottom">
                <p>© 2024 Your Company. Privacy Policy | Terms of Service</p>
                <div class="social-links">
                    <a href="#">Facebook</a>
                    <a href="#">Twitter</a>
                    <a href="#">LinkedIn</a>
                </div>
            </div>
        </footer>
    </main>
</body>
</html>