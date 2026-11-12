<?php
	require_once dirname(__DIR__, 2) . '/src/config/config.php';

	session_start();   // Inicia la sessió

	// Array d'usuaris possibles (usuari => contrasenya)
	$users = [ 'user1' => '12345678',
						 'admin1' => 'admin1234' ];

	$errorMessage = null;

	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		// Recollida de variables
		$username = $_POST['username'] ?? '';
		$password = $_POST['password'] ?? '';

		// Comprovació de l''username' i 'password'
		if (isset($users[$username]) && $users[$username] === $password) {
			// Credencials correctes
			session_regenerate_id(true);          // nou identificador de sessió
			$_SESSION['username'] = $username;    // Inclou dades de l'usuari a '$_SESSION'
			header("Location: " . BASE_URL . "/index.php");   // redirecció a 'index.php'
			exit();
		} else {
			// Credencials incorrectes
			$errorMessage = "Credencials incorrectes.";
		}
	}
?>
<!DOCTYPE html>
<html lang="ca">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Login</title>
		<link rel="stylesheet" href="<?= BASE_URL ?>/src/css/estils.css">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	</head>
	<body>
		<?php require_once BASE_PATH . '/src/html/includes/header.php'; ?>
		<div id="content">
			<main id="section">
				<h3>Iniciar Sessió</h3>

				<form method="POST" action="">
					<div class="form-group">
						<label for="username">Usuari:</label>
						<input class="form-control" type="text" id="username" name="username" required>
					</div>
					<div class="form-group">
						<label for="password">Contrasenya:</label>
						<input class="form-control" type="password" id="password" name="password" required>
					</div>
					<button class="btn btn-primary" type="submit">Iniciar Sessió</button>
				</form>

				<?php if ($errorMessage !== null): ?>
					<p class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></p>
				<?php endif; ?>
			</main>
		</div>
		<?php require_once BASE_PATH . '/src/html/includes/footer.php'; ?>
	</body>
</html>
