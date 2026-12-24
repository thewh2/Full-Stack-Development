<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$levels = $pdo->query('SELECT level_id, level_name FROM levels ORDER BY level_id')->fetchAll();

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $filterId = filter_var($filter, FILTER_VALIDATE_INT);
    if ($filterId !== false && $filterId > 0) {
        $where[] = 'c.level_id = :filter';
        $params['filter'] = $filterId;
    } else {
        $filter = '';
    }
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM courses c INNER JOIN levels l ON c.level_id = l.level_id';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT c.course_id, c.title, c.description, c.image_path, c.duration_weeks, l.level_name'
    . $fromSql . $whereSql
    . ' ORDER BY c.course_id DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learnix - Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <div class="logo">
            <img src="assets/images/learnix-logo.png" alt="Learnix Logo">
            <h1>Learnix</h1>
        </div>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="add.php">Add Course</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>

        <section class="hero" id="home">
            <h2>Welcome to Learnix</h2>
            <p>Your place to explore learning materials, tutorials and educational resources.</p>
            <a href="#courses">Explore Courses</a>
        </section>

        <section class="container" id="courses">
            <h2>Popular Courses</h2>
            <p>Explore our learning categories.</p>

            <form class="search-form" method="get" action="index.php">
                <input type="search" name="q" placeholder="Search courses..."
                    value="<?= htmlspecialchars($search) ?>">
                <select name="filter">
                    <option value="">All Levels</option>
                    <?php foreach ($levels as $level): ?>
                        <option value="<?= (int) $level['level_id'] ?>"
                            <?= ((string) $level['level_id'] === $filter) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($level['level_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Search</button>
                <a href="index.php">Reset</a>
            </form>

            <?php if (!$rows): ?>
                <p>No records found.</p>
            <?php else: ?>
                <div class="course-grid">
                    <?php foreach ($rows as $row): ?>
                        <article class="course-card">
                            <?php if (!empty($row['image_path'])): ?>
                                <?php
                                $imgSrc = strpos($row['image_path'], 'assets/') === 0
                                    ? $row['image_path']
                                    : 'uploads/' . rawurlencode($row['image_path']);
                                ?>
                                <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
                            <?php endif; ?>
                            <h3><?= htmlspecialchars($row['title']) ?></h3>
                            <p class="course-meta">
                                <?= htmlspecialchars($row['level_name']) ?> &bull;
                                <?= htmlspecialchars(formatDuration((int) $row['duration_weeks'])) ?>
                            </p>
                            <p><?= htmlspecialchars($row['description'] ?? '') ?></p>
                            <div class="card-actions">
                                <a href="edit.php?id=<?= (int) $row['course_id'] ?>">Edit</a>
                                <a href="delete.php?id=<?= (int) $row['course_id'] ?>">Delete</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="pagination">
                <?php
                for ($i = 1; $i <= $totalPages; $i++) {
                    $linkParams = ['page' => $i];
                    if ($search !== '') {
                        $linkParams['q'] = $search;
                    }
                    if ($filter !== '') {
                        $linkParams['filter'] = $filter;
                    }
                    $url = 'index.php?' . http_build_query($linkParams);
                    $activeClass = ($i === $page) ? ' class="active"' : '';
                    echo '<a' . $activeClass . ' href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
                }
                ?>
            </div>
        </section>

        <section class="container learning-layout" id="resources">

            <div>
                <h2>Learning Resources</h2>
                <p>Useful materials to support your studies.</p>

                <article class="resource-item">
                    <h3>HTML Study Notes</h3>
                    <p>Learn HTML structure, elements and basic tags.</p>
                    <a href="#media">Explore Material</a>
                </article>

                <article class="resource-item">
                    <h3>CSS Learning Guide</h3>
                    <p>Understand CSS selectors, properties, Flexbox and Grid.</p>
                    <a href="#media">Explore Material</a>
                </article>

                <article class="resource-item">
                    <h3>Programming Fundamentals</h3>
                    <p>Study variables, conditions, loops and functions.</p>
                    <a href="#media">Explore Material</a>
                </article>
            </div>

            <aside>
                <h2>Quick Information</h2>

                <h3>Announcements</h3>
                <ul>
                    <li>Week 1 workshop resources are available.</li>
                    <li>New learning materials added.</li>
                    <li>Check upcoming assignments.</li>
                </ul>

                <h3>Useful Links</h3>
                <ul>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#resources">Study Materials</a></li>
                    <li><a href="#media">Video Tutorials</a></li>
                </ul>

                <h3>Study Tip</h3>
                <p>Spend some time every day learning something new.</p>
            </aside>

        </section>

        <section class="container" id="media">
            <h2>Multimedia Learning</h2>
            <p>Learn using educational videos and audio.</p>

            <div class="media-grid">

                <article>
                    <h3>Video Tutorial</h3>

                    <figure>
                        <video controls>
                            <source src="assets/video/lesson-video.mp4" type="video/mp4">
                            Your browser does not support video.
                        </video>
                        <figcaption>Introduction to Web Development</figcaption>
                    </figure>
                </article>

                <article>
                    <h3>Audio Lesson</h3>
                    <p>Listen to an educational audio lesson.</p>

                    <audio controls>
                        <source src="assets/audio/study-audio.mp3" type="audio/mpeg">
                        Your browser does not support audio.
                    </audio>
                </article>

            </div>
        </section>

        <section class="container" id="about">
            <h2>About Learnix</h2>
            <p>
                Learnix is a student learning platform that provides educational
                resources, study materials and multimedia content to help students
                improve their knowledge and skills.
            </p>
        </section>

    </main>

    <footer>
        <p>&copy; 2026 Learnix.</p>

        <p>
            Developed by Chandan Kumar Thakur |
            <a href="https://chandankumarthakur.com.np" target="_blank" rel="noopener noreferrer">
                My Portfolio
            </a>
        </p>
    </footer>

</body>

</html>
