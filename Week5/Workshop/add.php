<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$levels = $pdo->query('SELECT level_id, level_name FROM levels ORDER BY level_id')->fetchAll();
$validLevelIds = array_map('intval', array_column($levels, 'level_id'));

$errors = [];
$title = '';
$description = '';
$durationWeeks = '';
$levelId = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $durationWeeks = trim($_POST['duration_weeks'] ?? '');
    $levelId = trim($_POST['level_id'] ?? '');

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Please enter a title (max 100 characters).';
    }

    if ($description === '') {
        $errors[] = 'Please enter a description.';
    }

    $durationVal = filter_var($durationWeeks, FILTER_VALIDATE_INT);
    if ($durationVal === false || $durationVal < 1) {
        $errors[] = 'Duration must be 1 week or more.';
    }

    $levelVal = filter_var($levelId, FILTER_VALIDATE_INT);
    if ($levelVal === false || !in_array($levelVal, $validLevelIds, true)) {
        $errors[] = 'Please select a valid level.';
    }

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

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO courses (title, description, image_path, duration_weeks, level_id)
                 VALUES (:title, :description, :image, :duration_weeks, :level_id)'
            );
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'duration_weeks' => $durationVal,
                'level_id' => $levelVal,
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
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
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course - Learnix</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <div class="logo">
            <img src="assets/images/learnix-logo.png" alt="Learnix Logo">
            <h1>Learnix</h1>
        </div>

        <nav>
            <a href="index.php">Home</a>
            <a href="index.php#courses">Courses</a>
            <a href="add.php">Add Course</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main>
        <section class="container">
            <h2>Add Course</h2>

            <?php if ($errors): ?>
                <ul class="errors">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form class="course-form" method="post" enctype="multipart/form-data">
                <label for="title">Course Title</label>
                <input type="text" id="title" name="title" maxlength="100"
                    value="<?= htmlspecialchars($title) ?>">

                <label for="level_id">Level</label>
                <select id="level_id" name="level_id">
                    <option value="">Select level</option>
                    <?php foreach ($levels as $level): ?>
                        <option value="<?= (int) $level['level_id'] ?>"
                            <?= ((string) $level['level_id'] === (string) $levelId) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($level['level_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="duration_weeks">Duration (Weeks)</label>
                <input type="number" id="duration_weeks" name="duration_weeks" min="1"
                    value="<?= htmlspecialchars($durationWeeks) ?>">

                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"><?= htmlspecialchars($description) ?></textarea>

                <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
                <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

                <div class="form-actions">
                    <button type="submit">Add</button>
                    <a href="index.php">Cancel</a>
                </div>
            </form>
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
