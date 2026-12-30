<?php 
require 'auth_check.php';
require "config.php";

if(isset($_POST['name'])){
	$name = $_POST['name'];

	if ( $name === '' || mb_strlen($name) > 150)  {
        $errors[] = 'Both names are required and must be under 150 characters.';
    }
    if (empty($errors)) {
        $sql = 'DELETE FROM Courses WHERE Name = :name';
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':name' => $name
    ]);

    echo "Success";
    }
	
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link rel="stylesheet" type="text/css" href="add.css">
</head>
<body>
	<?php require "Header.php"; ?>
	<form style="margin-top: 30px;" method="POST">
		<input type="text" name="name" placeholder="Enter Course Name">
		<button>Submit</button>
	</form>
</body>
</html>