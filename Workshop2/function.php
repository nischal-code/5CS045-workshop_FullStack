<?php 

function displayCourses(){
	require "Database.php";
	foreach ($courses as $course) {
		echo '<article class="card">
            <img src="'.$course["src"].'" alt="'.$course["alt"].'"">
            <h3>'.$course["Name"].'</h3>
            <p>'.$course["desc"].'</p>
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
function beginner(){
    require "Database.php";

    $beginnerCourses = array_filter(
        $courses,
        fn($course) => $course["lvl"] === "Beginner level"
    );

    foreach ($beginnerCourses as $course) {
      echo '<article class="card">
            <img src="'.$course["src"].'" alt="'.$course["alt"].'"">
            <h3>'.$course["Name"].'</h3>
            <p>'.$course["desc"].'</p>
            <ul>
              <li>'.$course["modules"].'</li>
              <li>'.$course["lvl"].'</li>
              <li>'.formatDuration($course["durationHr"]).'</li>
            </ul>
            <a href="#tutorial" class="btn">View course</a>
          </article>';
    };
};

function courseSummary() {
  include "Database.php";

    $courseSummaries = array_map(
        fn($course) => $course["Name"] . " (" . $course["modules"] . ")",
        $courses
    );

    echo "<ul>";

    foreach ($courseSummaries as $summary) {
        echo "<li>$summary</li>";
    }

    echo "</ul>";
};
function totalWeek(){
  require "Database.php";
$totalDuration = array_reduce(
    $courses,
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
            <p>'.$course["desc"].'</p>
            <ul>
              <li>'.$course["modules"].'</li>
              <li>'.$course["lvl"].'</li>
              <li>'.formatDuration($course["durationHr"]).'</li>
            </ul>
            <a href="#tutorial" class="btn">View course</a>
          </article>';
    };
};
?>






