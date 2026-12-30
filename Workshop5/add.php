<?php
require 'auth_check.php';
require "config.php";


$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $src         = trim($_POST['src'] ?? null);
    $alt         = trim($_POST['alt'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $modules     = trim($_POST['modules'] ?? '');
    $lvl         = trim($_POST['lvl'] ?? '');
    $durationHr  = trim($_POST['durationHr'] ?? '');

    $maxSize = 2 * 1024 * 1024;
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO Courses
                (Name, src, alt, description, modules, lvl, durationHr, MainImage)
                VALUES
                (:name, :src, :alt, :description, :modules, :lvl, :durationHr, :image)"
            );
            $stmt->execute([
                'name'        => $name,
                'src'         => $src,
                'alt'         => $alt,
                'description' => $description,
                'modules'     => $modules,
                'lvl'         => $lvl,
                'durationHr'  => $durationHr,
                'image'       => $imageFile
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Add Courses</title>
	<link rel="stylesheet" type="text/css" href="add.css">
</head>
<body>
	<?php 
	include "Header.php"
	 ?>
	 <?php foreach ($errors as $error): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endforeach; ?>
	<h1>Add items in courses</h1>
	<form method="POST" enctype="multipart/form-data">
		<input type="text" name="name" placeholder="Enter name" required>
		<input type="text" name="src" placeholder="Enter image source" >
		<input type="text" name="alt" placeholder="Enter alternative for image" required>
		<input type="text" name="description" placeholder="Enter course description" required>
		<input type="text" name="modules" placeholder="Enter no of modules" required>
		<input type="text" name="lvl" placeholder="Enter level" required>
		<input type="text" name="durationHr" placeholder="Enter duration of the course" required>
		<input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
		<button>Submit</button>
	</form>
</body>
</html>