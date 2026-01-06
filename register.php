<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
	require "db.php";
	if($_SERVER["REQUEST_METHOD"]== "POST"){
		if(empty($_POST['student_id'])  || empty($_POST['password']) || empty($_POST['name'])){
			echo 'All form fields must be filled!';
		}else{

	// To check if student ID already exists
    $checkSql = "SELECT 1 FROM students WHERE student_id = :id";
    $checkStmt = $pdo->prepare($checkSql);
    $checkStmt->execute([
        ":id" => $_POST['student_id']
    ]);

    if ($checkStmt->fetch()) {
        echo "Student ID already exists";
        exit;
    }
			$sql = "INSERT into students (student_id, full_name, password_hash)
VALUES (:id,:name,:password_hash)";
			$stmt =  $pdo->prepare($sql);
			$stmt->execute([
				":id"=> $_POST['student_id'],
				":name" => $_POST['name'],
				":password_hash" => password_hash($_POST['password'],PASSWORD_BCRYPT)
			]);
			header('Location: login.php');
			exit;

		}
	}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<form method="POST">
		<input type = "text" placeholder="Student ID" name ="student_id" required>
		<input type = "text" placeholder="Name" name = "name" required>
		<input type = "password" placeholder="password" name = "password" required>
		<button type="submit"> Submit </button>
	</form>
</body>
</html>