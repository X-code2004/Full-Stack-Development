
<?php

require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [

    [
        "title" => "Programming",
        "description" => "Learn HTML, CSS, Java, Python and other programming languages.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=500",
        "alt" => "Computer programming code",
        "category" => [
            "Type" => "Technology",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "link" => "https://www.w3schools.com/"
    ],

    [
        "title" => "Mathematics",
        "description" => "Improve your mathematical knowledge and problem-solving skills.",
        "image" => "https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=500",
        "alt" => "Mathematics equations on a board",
        "category" => [
            "Type" => "Academic",
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ],
        "link" => "https://www.khanacademy.org/"
    ],

    [
        "title" => "Technology",
        "description" => "Discover computer science, AI, networking and modern technology.",
        "image" => "https://images.unsplash.com/photo-1518770660439-4636190af475?w=500",
        "alt" => "Computer hardware and technology",
        "category" => [
            "Type" => "Computer Science",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ],
        "link" => "https://www.geeksforgeeks.org/"
    ]

];


$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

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
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>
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

                    <figcaption>
                        Knowledge opens new opportunities.
                    </figcaption>

                </figure>

            </section>


            <section id="courses">

                <h2>Popular Learning Categories</h2>

                <p class="subtitle">
                    Choose a subject and start learning.
                </p>

                <div class="course-grid">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="course-card">

                            <img
                                src="<?= htmlspecialchars($course['image']) ?>"
                                alt="<?= htmlspecialchars($course['alt']) ?>"
                            >

                            <h3>
                                <?= htmlspecialchars($course['title']) ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($course['description']) ?>
                            </p>

                            <p>
                                <strong>Level:</strong>
                                <?= htmlspecialchars($course['category']['Level']) ?>
                            </p>

                            <p>
                                <strong>Duration:</strong>
                                <?= htmlspecialchars(formatDuration((int) $course['category']['Length'])) ?>
                            </p>

                            <a
                                href="<?= htmlspecialchars($course['link']) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Explore Resources →
                            </a>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <section id="beginner">

                <h2>Beginner Courses</h2>

                <p class="subtitle">
                    Start your learning journey with these beginner-friendly courses.
                </p>

                <div class="course-grid">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course-card">

                            <img
                                src="<?= htmlspecialchars($course['image']) ?>"
                                alt="<?= htmlspecialchars($course['alt']) ?>"
                            >

                            <h3>
                                <?= htmlspecialchars($course['title']) ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($course['description']) ?>
                            </p>

                            <p>
                                <strong>Category:</strong>
                                <?= htmlspecialchars($course['category']['Type']) ?>
                            </p>

                            <p>
                                <strong>Duration:</strong>
                                <?= htmlspecialchars(formatDuration((int) $course['category']['Length'])) ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <section>

                <h2>Course at a Glance</h2>

                <p class="subtitle">
                    A quick overview of all available courses.
                </p>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li><?= htmlspecialchars($summary) ?></li>

                    <?php endforeach; ?>

                </ul>

            </section>


            <section>

                <h2>Study Overview</h2>

                <p>
                    Total study time:
                    <strong><?= $totalWeeks ?> weeks</strong>
                </p>

            </section>


            <section id="resources">

                <h2>Study Resources</h2>

                <div class="resource-list">

                    <article>

                        <h3>HTML & CSS Notes</h3>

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

                <p class="subtitle">
                    Learn through videos and audio materials.
                </p>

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

                <p>
                    New learning resources are available this week.
                </p>

            </div>


            <div class="sidebar-card">

                <h3>Quick Links</h3>

                <ul>

                    <li>
                        <a href="https://www.w3schools.com/">W3Schools</a>
                    </li>

                    <li>
                        <a href="https://www.coursera.org/">Coursera</a>
                    </li>

                    <li>
                        <a href="https://www.khanacademy.org/">Khan Academy</a>
                    </li>

                    <li>
                        <a href="https://developer.mozilla.org/">MDN Docs</a>
                    </li>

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

        <p>© 2026 EduSphere. All Rights Reserved.</p>

    </footer>

</body>
</html>
