<?
require_once 'db.php';

$uid = $_SESSION['user']['id'];
$oid = $_GET['id'];
$review = $_POST['review'];

mysqli_query($db, "UPDATE `book` SET `review` = '$review' WHERE `id` = '$oid' AND `user_id` = '$uid'");

header('Location: ../mybook.php');