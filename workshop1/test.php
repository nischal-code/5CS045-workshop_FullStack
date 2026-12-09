<?php include "Database.php"; ?>
<?php include "function.php"; ?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Studyloft – Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  
  <header class="site-header">
    <div class="brand">
      <span class="brand-mark" aria-hidden="true">S</span>
      <div>
        <h1>StudyHelp</h1>
        <p class="tagline">Notes, courses and tools for every student</p>
      </div>
    </div>

    <!-- NAVIGATION (Flexbox) -->
    <nav class="main-nav" aria-label="Main navigation">
      <ul>
        <li><a href="#welcome">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#announcements">Announcements</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <!-- PAGE LAYOUT (Grid: main + sidebar) -->
  <div class="page-layout">

    <main>

      <!-- WELCOME -->
      <section id="welcome" class="hero">
        <?php hero(); ?>
      </section>

      <!-- COURSES (Grid cards) -->
      <section id="courses">
        <h2>Featured courses</h2>
        <p class="section-intro">Pick a course to see its modules, notes and exercises.</p>

        <div class="card-grid">
          <?php featureCourses(); ?>
        </div>
      </section>

      <!-- RESOURCES (Flexbox groups) -->
      <section id="resources">
        <h2>Learning resources</h2>
        <p class="section-intro">Download or open study materials grouped by type.</p>

        <div class="resource-groups">
          <?php learningResources(); ?>
        </div>
      </section>

      <!-- ANNOUNCEMENTS -->
      <section id="announcements">
        <h2>Announcements</h2>
        <article class="notice">
          <h3>Week 2 workshop released</h3>
          <p>Instructions for the JavaScript workshop are now available. Submit your work on your GitHub week2 branch.</p>
        </article>
        <article class="notice">
          <h3>Library hours extended</h3>
          <p>The study room stays open until 8 PM during assessment weeks.</p>
        </article>
      </section>
      <section style="display: flex; justify-content: space-between; gap: 30px;">
        <div>
          <div style="font-size: x-large; font-weight: 900;">Video</div>
          <video src="video.mp4" width="300" controls></video>
        </div>
        <div>
          <div style="font-size: x-large;">Audio</div>
          <audio src="music.mp3" controls></audio>
        </div>
      </section>

    </main>

    <!-- SIDEBAR -->
    <aside class="sidebar" aria-label="Secondary information">
      <section class="side-box">
        <h2>Quick links</h2>
        <ul>
          <li><a href="#courses">All courses</a></li>
          <li><a href="#resources">Download notes</a></li>
          <li><a href="#contact">Ask a tutor</a></li>
        </ul>
      </section>

      <section class="side-box">
        <h2>Study tip</h2>
        <p>Study in 25-minute blocks with a 5-minute break. Short, focused sessions are easier to repeat every day.</p>
      </section>

      <section class="side-box">
        <h2>Upcoming dates</h2>
        <ul>
          <li><strong>Mon:</strong> Workshop review</li>
          <li><strong>Wed:</strong> Guest lecture</li>
          <li><strong>Fri:</strong> Group study</li>
        </ul>
      </section>
    </aside>

  </div>

  <!-- FOOTER (Grid) -->
  <footer id="contact" class="site-footer">
    <div class="footer-about">
      <h2>Studyloft</h2>
      <p>A free learning resource platform for students. Made for the Week 1 workshop.</p>
    </div>
    <div>
      <h3>Explore</h3>
      <ul>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#media">Media</a></li>
      </ul>
    </div>
    <div>
      <h3>Contact</h3>
      <ul>
        <li>help@studyloft.example</li>
        <li>Sun – Fri, 9 AM – 5 PM</li>
      </ul>
    </div>
    <p class="copyright">&copy; 2026 Studyloft. All rights reserved.</p>
  </footer>

</body>
</html>