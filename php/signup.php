<?
require_once 'db.php';

$login = $_POST['login'];
$password = $_POST['password'];
$fullname = $_POST['fullname'];
$phone = $_POST['phone'];
$email = $_POST['email'];

$check_login = mysqli_query($db, "SELECT * FROM `user` WHERE `login` = '$login'");
if (mysqli_num_rows($check_login) > 0) {
	echo '<script>alert("Этот логин уже занят");</script>';
} else {
	mysqli_query($db, "INSERT INTO `user` (`id`, `login`, `password`, `name`, `phone`, `email`) VALUES (NULL, '$login', '$password', '$fullname', '$phone', '$email')");
}

header('Location: ../index.php');