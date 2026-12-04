<?php
require_once 'functions.php';


// One course = one associative array. All courses use the same keys.
// "category" is itself an array holding Level, Length (weeks) and BestTime.
$featuredCourses = [
  [
    "title" => "Web Development Basics",
    "description" => "Learn HTML, CSS and how a web page is built, one step at a time. Our most popular course for new students.",
    "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900",
    "alt" => "Laptop showing website code",
    "category" => ["Level" => "Beginner", "Length" => 6, "BestTime" => "Morning"]
  ],
  [
    "title" => "Python for Beginners",
    "description" => "Variables, loops and functions explained with simple examples.",
    "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600",
    "alt" => "Programming code on a computer screen",
    "category" => ["Level" => "Beginner", "Length" => 5, "BestTime" => "Afternoon"]
  ],
  [
    "title" => "Database Fundamentals",
    "description" => "Design tables, write queries and understand relationships.",
    "image" => "https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=600",
    "alt" => "Rows of servers in a data centre",
    "category" => ["Level" => "Intermediate", "Length" => 4, "BestTime" => "Evening"]
  ],
  [
    "title" => "JavaScript Essentials",
    "description" => "Add interactivity to your pages with events and the DOM.",
    "image" => "https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=600",
    "alt" => "Code on a monitor in a dark room",
    "category" => ["Level" => "Intermediate", "Length" => 6, "BestTime" => "Afternoon"]
  ],
  [
    "title" => "Server-Side PHP",
    "description" => "Arrays, functions and building dynamic pages with PHP.",
    "image" => "https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=600",
    "alt" => "Source code displayed on a dark background",
    "category" => ["Level" => "Advanced", "Length" => 8, "BestTime" => "Night"]
  ]
];

// Results from the reusable functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ALL DAY STUDY - Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
  <div class="brand">
    <h1>ALL DAY STUDY</h1>
    <p>Learn from sunrise to sunset</p>
  </div>
  <nav>
    <ul class="nav-links">
      <li><a href="#home">Home</a></li>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#beginner">Beginner</a></li>
      <li><a href="#planner">Daily Planner</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#media">Media</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </nav>
</header>

<div class="page">
<main>

  <section id="home" class="hero">
    <h2>Study any time of the day</h2>
    <p>ALL DAY STUDY gives students courses, study materials, video lessons and audio tips, so you can learn in the morning, afternoon, evening or late at night.</p>
    <a class="button" href="#planner">Plan Your Day</a>
  </section>

  <!-- Featured courses: printed from the array with foreach -->
  <section id="courses">
    <h2>Featured Courses</h2>
    <p>Pick a course and study it at the time of day that suits you best.</p>
    <div class="cards">
      <?php foreach ($featuredCourses as $course): ?>
        <article class="card">
          <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
          <div class="card-body">
            <span class="badge"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
            <h3><?= htmlspecialchars($course["title"]) ?></h3>
            <p><?= htmlspecialchars($course["description"]) ?></p>
            <p class="meta">Duration: <?= formatDuration($course["category"]["Length"]) ?> | Best studied: <?= htmlspecialchars($course["category"]["BestTime"]) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>


  <section id="beginner">
    <h2>Beginner Courses</h2>
    <div class="cards">
      <?php foreach ($beginnerCourses as $course): ?>
        <article class="card">
          <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
          <div class="card-body">
            <span class="badge"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
            <h3><?= htmlspecialchars($course["title"]) ?></h3>
            <p><?= htmlspecialchars($course["description"]) ?></p>
            <p class="meta">Duration: <?= formatDuration($course["category"]["Length"]) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- array_map + array_reduce -->
  <section id="glance">
    <h2>Course at a glance</h2>
    <ul>
      <?php foreach ($courseSummaries as $summary): ?>
        <li><?= htmlspecialchars($summary) ?></li>
      <?php endforeach; ?>
    </ul>
    <p class="total"><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
  </section>

  <section id="planner">
    <h2>Your Daily Study Planner</h2>
    <p>A simple plan to make the most of every part of your day.</p>
    <div class="cards planner">
      <article class="card"><div class="card-body"><h3>Morning (6 AM - 10 AM)</h3><p>Learn new concepts while your mind is fresh. Best for theory and reading.</p></div></article>
      <article class="card"><div class="card-body"><h3>Afternoon (12 PM - 4 PM)</h3><p>Practise what you learned with coding exercises and tutorials.</p></div></article>
      <article class="card"><div class="card-body"><h3>Evening (5 PM - 8 PM)</h3><p>Work on projects and join the group study session.</p></div></article>
      <article class="card"><div class="card-body"><h3>Night (8 PM - 10 PM)</h3><p>Revise your notes, watch a short lesson and plan tomorrow.</p></div></article>
    </div>
  </section>

  <section id="resources">
    <h2>Learning Resources</h2>
    <figure>
      <img src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?w=1200" alt="Open books and notes on a study desk">
      <figcaption>A steady routine and the right resources make studying easier at any hour.</figcaption>
    </figure>
    <h3>Study Materials</h3>
    <ul>
      <li><a href="https://www.w3schools.com/html/">HTML Reference</a></li>
      <li><a href="https://www.w3schools.com/css/">CSS Layout Guide</a></li>
      <li><a href="https://flexboxfroggy.com/">Flexbox Froggy (practice)</a></li>
      <li><a href="https://cssgridgarden.com/">CSS Grid Garden (practice)</a></li>
      <li><a href="https://www.php.net/manual/en/">PHP Manual</a></li>
    </ul>
  </section>

  <section id="media">
    <h2>Video and Audio Lessons</h2>
    <div class="media-row">
      <article>
        <h3>Short Video Lesson</h3>
        <p>Watch a short sample video clip.</p>
        <video controls><source src="intro-lesson.mp4" type="video/mp4">Your browser does not support the video element.</video>
      </article>
      <article>
        <h3>Audio Lesson Sample</h3>
        <p>Listen to a short sample audio clip.</p>
        <audio controls><source src="welcome.mp3" type="audio/mpeg">Your browser does not support the audio element.</audio>
      </article>
    </div>
  </section>

</main>

<aside>
  <section>
    <h2>Today's Focus</h2>
    <ul>
      <li><strong>Morning:</strong> Read one new topic.</li>
      <li><strong>Afternoon:</strong> Finish one exercise.</li>
      <li><strong>Evening:</strong> Work on your project.</li>
      <li><strong>Night:</strong> Revise for 20 minutes.</li>
    </ul>
  </section>
  <section>
    <h2>Announcements</h2>
    <ul>
      <li><strong>New:</strong> Server-Side PHP course is open.</li>
      <li><strong>Reminder:</strong> Weekly workshops are due on Sunday.</li>
      <li><strong>Event:</strong> Group study every Friday evening.</li>
    </ul>
  </section>
  <?php
require_once 'functions.php';
op

// One course = one associative array. All courses use the same keys.
// "category" is itself an array holding Level, Length (weeks) and BestTime.
$featuredCourses = [
  [
    "title" => "Web Development Basics",
    "description" => "Learn HTML, CSS and how a web page is built, one step at a time. Our most popular course for new students.",
    "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900",
    "alt" => "Laptop showing website code",
    "category" => ["Level" => "Beginner", "Length" => 6, "BestTime" => "Morning"]
  ],
  [
    "title" => "Python for Beginners",
    "description" => "Variables, loops and functions explained with simple examples.",
    "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600",
    "alt" => "Programming code on a computer screen",
    "category" => ["Level" => "Beginner", "Length" => 5, "BestTime" => "Afternoon"]
  ],
  [
    "title" => "Database Fundamentals",
    "description" => "Design tables, write queries and understand relationships.",
    "image" => "https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=600",
    "alt" => "Rows of servers in a data centre",
    "category" => ["Level" => "Intermediate", "Length" => 4, "BestTime" => "Evening"]
  ],
  [
    "title" => "JavaScript Essentials",
    "description" => "Add interactivity to your pages with events and the DOM.",
    "image" => "https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=600",
    "alt" => "Code on a monitor in a dark room",
    "category" => ["Level" => "Intermediate", "Length" => 6, "BestTime" => "Afternoon"]
  ],
  [
    "title" => "Server-Side PHP",
    "description" => "Arrays, functions and building dynamic pages with PHP.",
    "image" => "https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=600",
    "alt" => "Source code displayed on a dark background",
    "category" => ["Level" => "Advanced", "Length" => 8, "BestTime" => "Night"]
  ]
];

// Results from the reusable functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ALL DAY STUDY - Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
  <div class="brand">
    <h1>ALL DAY STUDY</h1>
    <p>Learn from sunrise to sunset</p>
  </div>
  <nav>
    <ul class="nav-links">
      <li><a href="#home">Home</a></li>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#beginner">Beginner</a></li>
      <li><a href="#planner">Daily Planner</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#media">Media</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </nav>
</header>

<div class="page">
<main>

  <section id="home" class="hero">
    <h2>Study any time of the day</h2>
    <p>ALL DAY STUDY gives students courses, study materials, video lessons and audio tips, so you can learn in the morning, afternoon, evening or late at night.</p>
    <a class="button" href="#planner">Plan Your Day</a>
  </section>

  <!-- Featured courses: printed from the array with foreach -->
  <section id="courses">
    <h2>Featured Courses</h2>
    <p>Pick a course and study it at the time of day that suits you best.</p>
    <div class="cards">
      <?php foreach ($featuredCourses as $course): ?>
        <article class="card">
          <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
          <div class="card-body">
            <span class="badge"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
            <h3><?= htmlspecialchars($course["title"]) ?></h3>
            <p><?= htmlspecialchars($course["description"]) ?></p>
            <p class="meta">Duration: <?= formatDuration($course["category"]["Length"]) ?> | Best studied: <?= htmlspecialchars($course["category"]["BestTime"]) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- array_filter via getCoursesByLevel() -->
  <section id="beginner">
    <h2>Beginner Courses</h2>
    <div class="cards">
      <?php foreach ($beginnerCourses as $course): ?>
        <article class="card">
          <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
          <div class="card-body">
            <span class="badge"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
            <h3><?= htmlspecialchars($course["title"]) ?></h3>
            <p><?= htmlspecialchars($course["description"]) ?></p>
            <p class="meta">Duration: <?= formatDuration($course["category"]["Length"]) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- array_map + array_reduce -->
  <section id="glance">
    <h2>Course at a glance</h2>
    <ul>
      <?php foreach ($courseSummaries as $summary): ?>
        <li><?= htmlspecialchars($summary) ?></li>
      <?php endforeach; ?>
    </ul>
    <p class="total"><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
  </section>

  <section id="planner">
    <h2>Your Daily Study Planner</h2>
    <p>A simple plan to make the most of every part of your day.</p>
    <div class="cards planner">
      <article class="card"><div class="card-body"><h3>Morning (6 AM - 10 AM)</h3><p>Learn new concepts while your mind is fresh. Best for theory and reading.</p></div></article>
      <article class="card"><div class="card-body"><h3>Afternoon (12 PM - 4 PM)</h3><p>Practise what you learned with coding exercises and tutorials.</p></div></article>
      <article class="card"><div class="card-body"><h3>Evening (5 PM - 8 PM)</h3><p>Work on projects and join the group study session.</p></div></article>
      <article class="card"><div class="card-body"><h3>Night (8 PM - 10 PM)</h3><p>Revise your notes, watch a short lesson and plan tomorrow.</p></div></article>
    </div>
  </section>

  <section id="resources">
    <h2>Learning Resources</h2>
    <figure>
      <img src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?w=1200" alt="Open books and notes on a study desk">
      <figcaption>A steady routine and the right resources make studying easier at any hour.</figcaption>
    </figure>
    <h3>Study Materials</h3>
    <ul>
      <li><a href="https://www.w3schools.com/html/">HTML Reference</a></li>
      <li><a href="https://www.w3schools.com/css/">CSS Layout Guide</a></li>
      <li><a href="https://flexboxfroggy.com/">Flexbox Froggy (practice)</a></li>
      <li><a href="https://cssgridgarden.com/">CSS Grid Garden (practice)</a></li>
      <li><a href="https://www.php.net/manual/en/">PHP Manual</a></li>
    </ul>
  </section>

  <section id="media">
    <h2>Video and Audio Lessons</h2>
    <div class="media-row">
      <article>
        <h3>Short Video Lesson</h3>
        <p>Watch a short sample video clip.</p>
        <video controls><source src="intro-lesson.mp4" type="video/mp4">Your browser does not support the video element.</video>
      </article>
      <article>
        <h3>Audio Lesson Sample</h3>
        <p>Listen to a short sample audio clip.</p>
        <audio controls><source src="welcome.mp3" type="audio/mpeg">Your browser does not support the audio element.</audio>
      </article>
    </div>
  </section>

</main>

<aside>
  <section>
    <h2>Today's Focus</h2>
    <ul>
      <li><strong>Morning:</strong> Read one new topic.</li>
      <li><strong>Afternoon:</strong> Finish one exercise.</li>
      <li><strong>Evening:</strong> Work on your project.</li>
      <li><strong>Night:</strong> Revise for 20 minutes.</li>
    </ul>
  </section>
  <section>
    <h2>Announcements</h2>
    <ul>
      <li><strong>New:</strong> Server-Side PHP course is open.</li>
      <li><strong>Reminder:</strong> Weekly workshops are due on Sunday.</li>
      <li><strong>Event:</strong> Group study every Friday evening.</li>
    </ul>
  </section>
  <section>
    <h2>Quick Links</h2>
    <ul>
      <li><a href="#courses">All Courses</a></li>
      <li><a href="#planner">Daily Planner</a></li>
      <li><a href="#resources">Study Materials</a></li>
      <li><a href="#media">Video and Audio</a></li>
    </ul>
  </section>
</aside>
</div>

<footer id="contact" class="site-footer">
  <div>
    <h2>ALL DAY STUDY</h2>
    <p>A student learning resource platform for every hour of the day.</p>
  </div>
  <div>
    <h3>Explore</h3>
    <p><a href="#courses">Courses</a></p>
    <p><a href="#planner">Daily Planner</a></p>
    <p><a href="#resources">Resources</a></p>
  </div>
  <div>
    <h3>Contact</h3>
    <p>Email: hello@alldaystudy.example</p>
    <p>Kathmandu, Nepal</p>
  </div>
  <p class="copyright">&copy; 2026 ALL DAY STUDY. Created for Full Stack Web Development - Week 2.</p>
</footer>

</body>
</html>
</aside>
</div>

<footer id="contact" class="site-footer">
  <div>
    <h2>ALL DAY STUDY</h2>
    <p>A student learning resource platform for every hour of the day.</p>
  </div>
  <div>
    <h3>Explore</h3>
    <p><a href="#courses">Courses</a></p>
    <p><a href="#planner">Daily Planner</a></p>
    <p><a href="#resources">Resources</a></p>
  </div>
  <div>
    <h3>Contact</h3>
    <p>Email: hello@alldaystudy.example</p>
    <p>Kathmandu, Nepal</p>
  </div>
  <p class="copyright">&copy; 2026 ALL DAY STUDY. Created for Full Stack Web Development - Week 2.</p>
</footer>

</body>
</html>
