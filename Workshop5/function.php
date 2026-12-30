<?php 

require "config.php";

$stmt = $pdo->query('SELECT * FROM Courses ORDER BY id');
$Courses = $stmt->fetchAll();
$stmt_2 = $pdo->query('SELECT * FROM Announcements ORDER BY id');
$Announcement = $stmt_2->fetchAll();
$stmt_3 = $pdo->query('SELECT * FROM quickLinks ORDER BY id');
$Links = $stmt_3->fetchAll();
$stmt_1 = $pdo->query('SELECT * FROM StudyTips');
$tips = $stmt_1->fetchAll();
// var_dump($Announcement);

function displayCourses($Courses){
	foreach ($Courses as $course) {
		echo '<article class="card">
            <img src="'.($course["src"] ? $course["src"] : '/uploads/'.$course["MainImage"]).'" alt="'.$course["alt"].'">
            <h3>'.$course["Name"].'</h3>
            <p>'.$course["description"].'</p>
            <ul>
              <li>'.$course["modules"].'</li>
              <li>'.$course["lvl"].'</li>
            </ul>
            <p>Total Duration</p>
              <p>'.formatDuration($course["durationHr"]).'</p>
            <a href="#tutorial" class="btn">View course</a>
          </article>';
	}
}
function formatDuration($duration){
  return $duration ===1? $duration. ' week': $duration." weeks";
};
function beginner($Courses){
    $beginnerCourses = array_filter(
        $Courses,
        fn($course) => $course["lvl"] === "Beginner level"
    );

    foreach ($beginnerCourses as $course) {
      echo '<article class="card">
            <img src="'.$course["src"].'" alt="'.$course["alt"].'"">
            <h3>'.$course["Name"].'</h3>
            <p>'.$course["description"].'</p>
            <ul>
              <li>'.$course["modules"].'</li>
              <li>'.$course["lvl"].'</li>
              <li>'.formatDuration($course["durationHr"]).'</li>
            </ul>
            <a href="#tutorial" class="btn">View course</a>
          </article>';
    };
};

function courseSummary($Courses) {

    $courseSummaries = array_map(
        fn($course) => $course["Name"] . " (" . $course["modules"] . ")",
        $Courses
    );

    echo "<ul>";

    foreach ($courseSummaries as $summary) {
        echo "<li>$summary</li>";
    }

    echo "</ul>";
};
function totalWeek($Courses){
$totalDuration = array_reduce(
    $Courses,
    fn($carry, $course) => $carry + (int)$course["durationHr"],
    0
);

echo "Full course total duration: ". $totalDuration . " hours";
};

function getCoursesByLevel($courses, $level) {
  // require "Database.php";
    $SelectedCourse =  array_filter(
        $courses,
        fn($course) => $course["lvl"] === $level
    );
    foreach ($SelectedCourse as $course) {
      echo '<article class="card">
            <img src="'.$course["src"].'" alt="'.$course["alt"].'"">
            <h3>'.$course["Name"].'</h3>
            <p>'.$course["description"].'</p>
            <ul>
              <li>'.$course["modules"].'</li>
              <li>'.$course["lvl"].'</li>
              <li>'.formatDuration($course["durationHr"]).'</li>
            </ul>
            <a href="#tutorial" class="btn">View course</a>
          </article>';
    };
};
function getAnnouncement($Courses){
  foreach ($Courses as $course) {
    echo '<article class="notice">
          <h3>'.$course['head'].'</h3>
          <p>'.$course['desc'].'</p>
        </article>';
  };
};
function links($Links){
  foreach ($Links as $l) {
    echo '<ul>
          <li><a href="#courses">'.$l['links'].'</a></li>
        </ul>';
  };
}
function Tips($tips){
  foreach ($tips as $t) {
    echo '<p>'.$t['Tips'].'</p>';
  };
}

  ?>

