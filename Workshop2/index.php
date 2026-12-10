<?php 
include "Database.php"
?>
<?php 
include "function.php"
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

	 <div class="page">
    <main>
    	<section id="home" class="hero">
        <h2>Learn at your own pace</h2>
        <p>Himal Learn brings notes, video lessons, podcasts and practice material into one place. Pick a subject below, follow the guided modules and track what you have covered.</p>
        <ul class="stats">
          <li><strong><?php echo $subject ?></strong> subjects</li>
          <li><strong><?php echo $modules ?></strong> modules</li>
          <li><strong><?php echo $ques ?>+</strong> practice questions</li>
        </ul>
      </section>
      <section id="courses">
        <h2>Featured Courses</h2>
        <div class="card-grid">
          <?php displayCourses(); ?>
        </div>
      </section>
      <section class="Beginner">
        <h1>Beginner Course</h1>
       <?php beginner(); ?>
      </section>
      <section class="Beginner">
        <h1>Course Summary</h1>
       <?php courseSummary(); ?>
       <?php totalWeek(); ?>
      </section>
      <section>
        <?php 
        include "Database.php";
        getCoursesByLevel($courses, "Intermediate level"); ?>
      </section>
      
    </main>
  </div>
</body>
</html>