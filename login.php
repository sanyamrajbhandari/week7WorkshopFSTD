<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start(); 
	require "db.php";
	if($_SERVER["REQUEST_METHOD"]== "POST"){
		if(empty($_POST['entered_student_id'])  || empty($_POST['entered_password'])){
			echo 'All form fields must be filled!';
		}else{
			$sql = "SELECT password_hash FROM students WHERE student_id = :id ";
			$stmt =  $pdo->prepare($sql);
			$stmt->execute([
				":id"=> $_POST['entered_student_id'],
			]);
			$row = $stmt->fetch(PDO::FETCH_ASSOC);
			if(password_verify($_POST['entered_password'], $row['password_hash'])){
				$_SESSION['logged_in'] = true;
				header('Location: dashboard.php');
				exit;
			}else {
    			echo "Invalid username or password";
}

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
		<input type="text" placeholder="Student Id" name="entered_student_id" required>
		<input type="password" placeholder="Password" name="entered_password" required>
		<button type="submit">Login</button>
	</form>
</body>
</html>