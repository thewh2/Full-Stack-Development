<?php
require_once 'functions.php';
require_once 'functions.php';

$courses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML and CSS.",
        "image" => "assets/images/web-development.png",
        "alt" => "Web Development",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 Weeks"
        ]
    ],
    [
        "title" => "Programming",
        "description" => "Learn programming basics.",
        "image" => "assets/images/programming.png",
        "alt" => "Programming",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 Weeks"
        ]
    ],
    [
        "title" => "Cybersecurity",
        "description" => "Learn online security.",
        "image" => "assets/images/cybersecurity.png",
        "alt" => "Cybersecurity",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "6 Weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($courses, "Beginner");

$courseSummaries = getCourseSummaries($courses);

$totalWeeks = getTotalWeeks($courses);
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
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>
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

            <div class="course-grid">

                <!-- Previous HTML course cards

                <article class="course-card">
                    <img src="assets/images/web-development.png" alt="Web Development">
                    <h3>Web Development</h3>
                    <p>Learn HTML, CSS and the basics of website development.</p>
                    <a href="#resources">View Resources</a>
                </article>

                <article class="course-card">
                    <img src="assets/images/programming.png" alt="Programming">
                    <h3>Programming</h3>
                    <p>Learn programming concepts and problem-solving skills.</p>
                    <a href="#resources">View Resources</a>
                </article>

                <article class="course-card">
                    <img src="assets/images/cybersecurity.png" alt="Cybersecurity">
                    <h3>Cybersecurity</h3>
                    <p>Explore networking, online security and digital protection.</p>
                    <a href="#resources">View Resources</a>
                </article>

                -->

                <?php
                foreach ($courses as $course) {
                    ?>
                    <article class="course-card">
                        <img src="<?= $course['image'] ?>" alt="<?= $course['alt'] ?>">
                        <h3><?= $course['title'] ?></h3>
                        <p><?= $course['description'] ?></p>
                        <a href="#resources">View Resources</a>
                    </article>
                    <?php
                }
                ?>

            </div>
        </section>

        <section class="container">
            <h2>Beginner Courses</h2>

            <div class="course-grid">

                <?php
                foreach ($beginnerCourses as $course) {
                    ?>
                    <article class="course-card">
                        <img src="<?= $course['image'] ?>" alt="<?= $course['alt'] ?>">
                        <h3><?= $course['title'] ?></h3>
                        <p><?= $course['description'] ?></p>
                    </article>
                    <?php
                }
                ?>

            </div>
        </section>

        <section class="container">
            <h2>Course at a Glance</h2>

            <ul>
                <?php
                foreach ($courseSummaries as $summary) {
                    echo "<li>$summary</li>";
                }
                ?>
            </ul>
        </section>

        <section class="container">
            <h2>Total Study Time</h2>

            <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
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