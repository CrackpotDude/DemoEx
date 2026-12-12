<?
require_once 'db.php';

$uid = $_SESSION['user']['id'];
$car = $_POST['car'];
$date = $_POST['date'];
$take = $_POST['take'];
$payment = $_POST['payment'];

mysqli_query($db, "INSERT INTO `book` (`id`, `user_id`, `car_id`, `date`, `take`, `payment`, `review`, `status`) VALUES (NULL, '$uid', '$car', '$date', '$take', '$payment', '', 'Новая')");

header('Location: ../index.php');