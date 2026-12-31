<?php

require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$search  = trim($_GET['q'] ?? '');
$filter  = trim($_GET['filter'] ?? '');
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where  = [];
$params = [];

if ($search !== '') {
    $where[]          = 'm.CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[]          = 'm.Level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Course m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page       = min($page, $totalPages);
$offset     = ($page - 1) * $perPage;

$sql = 'SELECT m.CourseID, m.CourseName, m.Description, m.CourseType, m.Level, m.DurationWeeks, m.CourseImage'
     . $fromSql . $whereSql
     . ' ORDER BY m.CourseID DESC LIMIT :limit OFFSET :offset';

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
    <title>EduSphere - Student Learning Hub</title>
    <link rel="stylesheet" href="index.css">
</head>

<body>

    <header>
        <div class="logo">Edu<span>Sphere</span></div>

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

    <main id="home">

        <div class="main-content">

            <section class="hero">
                <div>
                    <h1>Learn Today.<br>Lead Tomorrow.</h1>
                    <p>
                        Explore learning materials, tutorials and
                        educational resources to improve your skills.
                    </p>
                    <a href="#courses" class="btn">Explore Courses</a>
                </div>

                <figure>
                    <img
                        src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600"
                        alt="Student learning using a laptop"
                    >
                    <figcaption>Knowledge opens new opportunities.</figcaption>
                </figure>
            </section>

            <section id="courses">
                <h2>Popular Learning Categories</h2>
                <p class="subtitle">Choose a subject and start learning.</p>

                <form method="get" action="index.php" style="margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
                    <input
                        type="search"
                        name="q"
                        placeholder="Search courses..."
                        value="<?= htmlspecialchars($search) ?>"
                    >
                    <select name="filter">
                        <option value="">All Levels</option>
                        <option value="Beginner" <?= $filter === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                        <option value="Intermediate" <?= $filter === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                        <option value="Advanced" <?= $filter === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
                    </select>
                    <button type="submit" class="btn">Search</button>
                    <a href="index.php" style="align-self: center;">Reset</a>
                </form>

                <div class="course-grid">
                    <?php if (!$rows): ?>
                        <p>No records found.</p>
                    <?php endif; ?>

                    <?php foreach ($rows as $row): ?>
                        <article class="course-card">
                            <?php if (!empty($row['CourseImage'])): ?>
                                <img
                                    src="uploads/<?= rawurlencode($row['CourseImage']) ?>"
                                    alt="<?= htmlspecialchars($row['CourseName']) ?>"
                                >
                            <?php endif; ?>

                            <h3><?= htmlspecialchars($row['CourseName']) ?></h3>
                            <p><?= htmlspecialchars($row['Description'] ?? '') ?></p>

                            <?php if (!empty($row['CourseType'])): ?>
                                <p>
                                    <strong>Type:</strong>
                                    <?= htmlspecialchars($row['CourseType']) ?>
                                </p>
                            <?php endif; ?>

                            <?php if (!empty($row['Level'])): ?>
                                <p>
                                    <strong>Level:</strong>
                                    <?= htmlspecialchars($row['Level']) ?>
                                </p>
                            <?php endif; ?>

                            <?php if (!empty($row['DurationWeeks'])): ?>
                                <p>
                                    <strong>Duration:</strong>
                                    <?= htmlspecialchars(formatDuration((int) $row['DurationWeeks'])) ?>
                                </p>
                            <?php endif; ?>

                            <p>
                                <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a> |
                                <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
                            </p>
                        </article>
                    <?php endforeach; ?>
                </div>

                <?php if ($totalPages > 1): ?>
                    <nav class="pagination" style="margin-top: 20px; display: flex; gap: 10px;">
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
                            echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a>';
                        }
                        ?>
                    </nav>
                <?php endif; ?>
            </section>

            <section id="resources">
                <h2>Study Resources</h2>

                <div class="resource-list">
                    <article>
                        <h3>HTML &amp; CSS Notes</h3>
                        <p>Learn the basics of website development.</p>
                        <a
                            href="https://developer.mozilla.org/en-US/docs/Web/HTML"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Read Documentation
                        </a>
                    </article>

                    <article>
                        <h3>Java Programming</h3>
                        <p>Understand object-oriented programming concepts.</p>
                        <a
                            href="https://www.w3schools.com/java/"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Start Learning
                        </a>
                    </article>

                    <article>
                        <h3>Computer Science</h3>
                        <p>Explore algorithms, data structures and computing.</p>
                        <a
                            href="https://www.geeksforgeeks.org/"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Explore Topics
                        </a>
                    </article>
                </div>
            </section>

            <section id="media">
                <h2>Multimedia Learning</h2>
                <p class="subtitle">Learn through videos and audio materials.</p>

                <div class="media-box">
                    <article>
                        <h3>Video Tutorial</h3>
                        <video controls width="100%">
                            <source
                                src="https://www.w3schools.com/html/mov_bbb.mp4"
                                type="video/mp4"
                            >
                            Your browser does not support video.
                        </video>
                        <p>Watch educational video content.</p>
                    </article>

                    <article>
                        <h3>Audio Learning</h3>
                        <audio controls>
                            <source
                                src="https://www.w3schools.com/html/horse.mp3"
                                type="audio/mpeg"
                            >
                            Your browser does not support audio.
                        </audio>
                        <p>Listen to audio learning materials.</p>
                    </article>
                </div>
            </section>

        </div>

        <aside>
            <h2>Student Dashboard</h2>

            <div class="sidebar-card">
                <h3>Announcements</h3>
                <p>New learning resources are available this week.</p>
            </div>

            <div class="sidebar-card">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="https://www.w3schools.com/">W3Schools</a></li>
                    <li><a href="https://www.coursera.org/">Coursera</a></li>
                    <li><a href="https://www.khanacademy.org/">Khan Academy</a></li>
                    <li><a href="https://developer.mozilla.org/">MDN Docs</a></li>
                </ul>
            </div>

            <div class="sidebar-card">
                <h3>Study Tips</h3>
                <ul>
                    <li>Study every day.</li>
                    <li>Practice coding.</li>
                    <li>Take regular breaks.</li>
                    <li>Revise your notes.</li>
                </ul>
            </div>
        </aside>

    </main>

    <section id="about" class="about">
        <h2>About EduSphere</h2>
        <p>
            EduSphere is a student learning platform designed to provide
            easy access to educational materials, tutorials and academic
            resources. Our goal is to make learning simple and accessible
            for everyone.
        </p>
    </section>

    <footer>
        <h3>EduSphere</h3>
        <p>Learn. Explore. Grow.</p>
        <p>&copy; 2026 EduSphere. All Rights Reserved.</p>
    </footer>

</body>
</html>
