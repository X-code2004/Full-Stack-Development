<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Description, CourseType, Level, DurationWeeks, CourseImage
     FROM Course
     WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$courseName    = $record['CourseName'];
$description   = $record['Description'] ?? '';
$courseType    = $record['CourseType'] ?? '';
$level         = $record['Level'] ?? '';
$durationWeeks = $record['DurationWeeks'] !== null ? (string) $record['DurationWeeks'] : '';
$errors        = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseName    = trim($_POST['course_name'] ?? '');
    $description   = trim($_POST['description'] ?? '');
    $courseType    = trim($_POST['course_type'] ?? '');
    $level         = trim($_POST['level'] ?? '');
    $durationWeeks = trim($_POST['duration_weeks'] ?? '');

    if ($courseName === '' || mb_strlen($courseName) > 100) {
        $errors[] = 'Course name is required and must be 100 characters or fewer.';
    }

    if (mb_strlen($courseType) > 50) {
        $errors[] = 'Course type must be 50 characters or fewer.';
    }

    if (mb_strlen($level) > 30) {
        $errors[] = 'Level must be 30 characters or fewer.';
    }

    $durationValue = null;
    if ($durationWeeks !== '') {
        $validated = filter_var($durationWeeks, FILTER_VALIDATE_INT);
        if ($validated === false || $validated < 1) {
            $errors[] = 'Duration must be a positive whole number.';
        } else {
            $durationValue = $validated;
        }
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime      = null;
    $file      = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime  = $finfo->file($file['tmp_name']);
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
            $errors[]  = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET CourseName = :course_name,
                     Description = :description,
                     CourseType = :course_type,
                     Level = :level,
                     DurationWeeks = :duration_weeks,
                     CourseImage = COALESCE(:image, CourseImage)
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'course_name'    => $courseName,
                'description'    => $description !== '' ? $description : null,
                'course_type'    => $courseType !== '' ? $courseType : null,
                'level'          => $level !== '' ? $level : null,
                'duration_weeks' => $durationValue,
                'image'          => $imageFile,
                'id'             => $id,
            ]);

            if ($imageFile !== null && !empty($record['CourseImage'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['CourseImage']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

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
    <title>Edit Course - EduSphere</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <main>
        <div class="main-content">
            <h2>Edit Course</h2>

            <?php if ($errors): ?>
                <ul class="errors">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">
                <p>
                    <label for="course_name">Course Name</label><br>
                    <input type="text" id="course_name" name="course_name" value="<?= htmlspecialchars($courseName) ?>">
                </p>

                <p>
                    <label for="description">Description</label><br>
                    <textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea>
                </p>

                <p>
                    <label for="course_type">Course Type</label><br>
                    <input type="text" id="course_type" name="course_type" value="<?= htmlspecialchars($courseType) ?>">
                </p>

                <p>
                    <label for="level">Level</label><br>
                    <input type="text" id="level" name="level" value="<?= htmlspecialchars($level) ?>">
                </p>

                <p>
                    <label for="duration_weeks">Duration (Weeks)</label><br>
                    <input type="number" id="duration_weeks" name="duration_weeks" value="<?= htmlspecialchars($durationWeeks) ?>">
                </p>

                <p>
                    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label><br>
                    <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
                </p>

                <button type="submit" class="btn">Save changes</button>
                <a href="index.php">Cancel</a>
            </form>
        </div>
    </main>
</body>
</html>
