<?
require_once 'php/db.php';
?>
<html>
<head>
	<title>Books</title>
</head>
<body>
	<div>
		<?
		$myorders = mysqli_query($db, "SELECT * FROM `book`");
		$orders_num = mysqli_num_rows($myorders);
		if ($orders_num = 0){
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
						if ($order[6] != '') {
							?>
							<p><?=$order[6]?></p>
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