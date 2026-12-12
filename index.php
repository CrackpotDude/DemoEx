<?
if($_SESSION['user'] = NULL){
	header('Location: login.php');
}
require_once 'php/db.php';
?>
<html>
<head>
	<title>Book</title>
</head>
<body>
	<a href="mybook.php">Мои заявки</a><a href="php/logout.php">Выход</a>
	<?if ($_SESSION['user']['login'] == 'Auto2027'){?><a href="panel.php">Панель</a><?}?>
	<form action="php/order.php" method="POST">
		<label for="car">Автомобиль</label>
		<select name="car">
			<?
			$fetch_cars = mysqli_query($db, "SELECT * FROM `car`");
			$cars = mysqli_fetch_all($fetch_cars);
			foreach($cars as $car){
				?>
				<option value="<?=$car[0]?>"><?=$car[1]?>, <?=$car[2]?>, <?=$car[3]?></option>
				<?
			}
			?>
		</select>

		<label for="date">Дата</label>
		<input id="date" type="text" name="date">

		<label for="take">Способ получения</label>
		<input id="del" type="radio" name="take" value="Доставка">
		<label for="del">Доставка</label>
		<input id="tak" type="radio" name="take" value="Самовывоз">
		<label for="tak">Самовывоз</label>

		<label for="payment">Способ оплаты</label>
		<input id="sbp" type="radio" name="payment" value="СБП">
		<label for="sbp">СБП</label>
		<input id="intake" type="radio" name="payment" value="При получении">
		<label for="intake">При получении</label>
		<button>Отправить</button>
	</form>
</body>
</html>