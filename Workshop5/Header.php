<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title></title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
  <header class="site-header" style="width: 100vw">
    <div class="brand">
      <img src="https://picsum.photos/seed/himal-logo/80/80" alt="Himal Learn logo, a small mountain peak" class="logo">
      <div>
        <h1>Fishtail Mountain College</h1>
        <p class="tagline">Study resources for every student, from first week to final exam.</p>
      </div>
    </div>

    <nav class="main-nav" aria-label="Main navigation">
      <ul>
        <li><a href="/~np06cs4s260007/workshops/week5/">Home</a></li>
        <li><a href="/~np06cs4s260007/workshops/week5/add.php">Add Courses</a></li>
        <li><a href="/~np06cs4s260007/workshops/week5/courses.php">Filter Courses</a></li>
        <li><a href="/~np06cs4s260007/workshops/week5/edit.php">Edit Courses</a></li>
        <li><a href="/~np06cs4s260007/workshops/week5/delete.php">Delete Courses</a></li>
        <?php 
        if (!isset($_SESSION['user_id'])) {
          echo "<li><a href='/~np06cs4s260007/workshops/week5/login.php'>LogIn</a></li>
        <li><a href='/~np06cs4s260007/workshops/week5/register.php'>Sign Up</a></li>";
        }else{
          echo "<li><a href='/~np06cs4s260007/workshops/week5/logout.php'>Logout</a></li>";
        }
        ?>
        
      </ul>
    </nav>
  </header>
</body>
</html>