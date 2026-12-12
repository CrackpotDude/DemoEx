<!DOCTYPE html>
<html>
<head>
	<title>Oauth</title>
</head>
<body>
	<div>
		<form action="php/signin.php" method="POST">
			<label for="login">Логин</label>
			<input type="text" name="login">
			<label for="password">Пароль</label>
			<input type="password" name="password">
			<button>Вход</button>
		</form>
		<p>Ещё не зарегистрированы?</p><a href="registration.php">Регистрация</a>
	</div>
</body>
</html>