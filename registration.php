<!DOCTYPE html>
<html>
<head>
	<title>Auth</title>
</head>
<body>
	<div>
		<form action="php/signup.php" method="POST">
			<label for="login">Логин</label>
			<input type="text" name="login" required="">
			<label for="password">Пароль</label>
			<input type="password" name="password" required="">
			<label for="fullname">Полное имя</label>
			<input type="text" name="fullname" required="">
			<label for="phone">Номер телефона</label>
			<input type="tel" name="phone" required="">
			<label for="email">Электронная почта</label>
			<input type="email" name="email" required="">
			<button>Создать пользователя</button>
		</form>
		<p>Уже зарегистрированы?</p><a href="login.php">Вход</a>
	</div>
</body>
</html>