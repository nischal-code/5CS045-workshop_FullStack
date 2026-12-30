<?php 
require 'auth_check.php';
require "config.php";

if(isset($_POST['name'],$_POST['name2'])){
	$name = $_POST['name'];
	$name2 = $_POST['name2'];

	if ( $name === '' || mb_strlen($name) > 150 || $name2 === '' || mb_strlen($name2) > 150)  {
        $errors[] = 'Both names are required and must be under 150 characters.';
    }
    if (empty($errors)) {
        $sql = 'UPDATE Courses SET Name = :name2 WHERE Name = :name';
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':name' => $name,
        ':name2' => $name2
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
		<input type="text" name="name2" placeholder="Enter New Name">
		<button>Submit</button>
	</form>
</body>
</html>