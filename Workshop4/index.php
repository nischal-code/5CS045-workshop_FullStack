<?php 
include "Database.php";
?>
<?php 
include "function.php";
 ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>FMC | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
	<?php 
	include "Header.php"
	 ?>

	 <div class="page-layout">
    <main>
    	<section id="welcome" class="hero">
        <div class="hero-text">
          <h2>Study smarter, one module at a time</h2>
          <p>Studyloft gathers lecture notes, practice exercises, video lessons and podcasts in one place, so you spend less time searching and more time learning.</p>
          <a class="button" href="#courses">Browse courses</a>
          <a class="button button-outline" href="#resources">Open the library</a>
        </div>
        <figure class="hero-figure">
          <img src="https://picsum.photos/seed/students-study/700/460" alt="Students studying together at a table with laptops and notebooks">
          <figcaption>Group study sessions are held every Friday in the library.</figcaption>
        </figure>
      </section>
      <section id="courses">
        <h2>Featured Courses</h2>
        <div class="card-grid">
          <?php displayCourses($Courses); ?>
        </div>
      </section>
      <section class="Beginner">
        <h1>Beginner Course</h1>
       <?php beginner($Courses); ?>
      </section>
      <section class="Beginner">
        <h1>Course Summary</h1>
       <?php courseSummary($Courses); ?>
       <?php totalWeek($Courses); ?>
      </section>
      <section>
        <?php 
        include "Database.php";
        getCoursesByLevel($Courses, "Intermediate level"); ?>
      </section>
      <section id="announcements">
        <h2>Announcements</h2>
        <?php 
        getAnnouncement($Announcement);
         ?>
      </section>
    </main>
    <aside class="sidebar" aria-label="Secondary information">
      <section class="side-box">
        <h2>Quick links</h2>
        <?php links($Links); ?>
      </section>

      <section class="side-box">
        <h2>Study tip</h2>
        <?php Tips($tips) ?>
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
    <footer id="contact" class="site-footer">
    <div class="footer-about">
      <h2>Studyloft</h2>
      <p>A free learning resource platform for students. Made for the Week 1 workshop.</p>
    </div>
    <div>
      <h3>Explore</h3>
      <ul>
        <li><a href="/">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="/add.php">Add Courses</a></li>
        <li><a href="/edit.php">Edit Courses</a></li>
        <li><a href="/delete.php">Delete Courses</a></li>
        <li><a href="#contact">Contact</a></li>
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