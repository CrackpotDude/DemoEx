<?
require_once 'php/db.php';
?>
<html>
<head>
	<title>Books</title>
</head>
<body>
	<a href="index.php">Оформить заявку</a>
	<div>
		<?
		$uid = $_SESSION["user"]["id"];
		$myorders = mysqli_query($db, "SELECT * FROM `book` WHERE `user_id` = '$uid'");
		$ordersnum = mysqli_num_rows($myorders);
		if ($ordersnum = 0){
			echo 'Здесь пока ничего нет';
		} else {
				$orders = mysqli_fetch_all($myorders);
				foreach($orders as $order){
					$cid = $order[2];
					$ordered_car = mysqli_query($db, "SELECT * FROM `car` WHERE `id` = '$cid'");
					$car = mysqli_fetch_assoc($ordered_car);
					?>
					<div>
						<p><?=$car['name']?></p>
						<p><?=$car['class']?>, <?=$car['type']?></p>
						<p><?=$order[7]?></p>
						<?
						if ($order[7] == 'Завершено') {
							?>
							<form action="php/review.php?id=<?=$order[0]?>" method="POST">
								<label>Оставьте отзыв</label>
								<input type="text" name="review">
								<button>Отправить</button>
							</form>
							<?
						}
						?>
					</div>
					<?
				}
		}
		?>
	</div>
</body>
</html>