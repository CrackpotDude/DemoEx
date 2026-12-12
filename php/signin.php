<?
require_once 'db.php';

$login = $_POST['login'];
$password = $_POST['password'];

$find_user = mysqli_query($db, "SELECT * FROM `user` WHERE `login` = '$login' AND `password` = '$password'");
if (mysqli_num_rows($find_user) > 0) {
	$user = mysqli_fetch_assoc($find_user);
	$_SESSION['user'] = [
		'id' => $user['id'],
		'login' => $user['login'],
		'name' => $user['name'],
		'phone' => $user['phone'],
		'email' => $user['email'],
	];
} else {
	echo '<script>alert("Неверно введён логин или пароль")</script>';
}

header('Location: ../index.php');