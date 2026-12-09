<?php 

function hero(){
	include "Database.php";
	echo '<div class="hero-text">
          <h2>'.$hero_section["title"].'</h2>
          <p>'.$hero_section["desc"].'</p>
          <a class="button" href="#courses">Browse courses</a>
          <a class="button button-outline" href="#resources">Open the library</a>
        </div>
        <figure class="hero-figure">
          <img src='.$hero_section["src"].' alt='.$hero_section["alt"].'>
          <figcaption>'.$hero_section["cap"].'</figcaption>
        </figure>';
 };

 function featureCourses(){
 	include "Database.php";
 	foreach ($courses as $course) {
 		echo '<article class="card">
            <img src='.$course["src"].' alt='.$course["alt"].'>
            <div class="card-body">
              <h3>'.$course["name"].'</h3>
              <p>'.$course["desc"].'</p>
              <ul>
                <li>'.$course["l1"].'</li>
                <li>'.$course["l2"].'</li>
                <li>'.$course["l3"].'</li>
              </ul>
              <a href="#">View modules</a>
            </div>
          </article>';
    };
}
function learningResources(){
 	include "Database.php";
 	foreach ($resources as $resource) {
 		echo '<article class="resource">
            <h3>'.$resource["heading"].'</h3>
            <ol>
              <li><a href="#">'.$resource["l1"].'</a></li>
              <li><a href="#">'.$resource["l2"].'</a></li>
              <li><a href="#">'.$resource["l3"].'</a></li>
            </ol>
          </article>';
    };
 };
 ?>