<?php
	use models\Department;

	require_once dirname(__DIR__, 3) . '/src/config/config.php';
	require_once BASE_PATH . '/vendor/autoload.php';

	// Definim el gestor d'errors personalitzat
	function gestorErrors($errno, $errstr, $errfile, $errline) {
		// Convertim l'error en una excepció
		throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
	}

	// Registrem el gestor d'errors
	set_error_handler("gestorErrors");

	$errorMessage = null;
	$status = null;
	$id = $_GET['department_id'] ?? $_POST['department_id'] ?? null;

	try {
		if ($id === null || $id === '') {
			throw new Exception("ID departament no informat.");
		}

		// L'eliminació només es fa quan es confirma el formulari (POST)
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$department = new Department((int) $id);
			$department->destroy();
			$status = true;
		}
	} catch (Error | Exception $e) {
		// Missatge amigable a l'usuari
		$errorMessage = "El departament no es pot eliminar: " . $e->getMessage();
		$status = false;
	} finally {
		// La connexió amb la base de dades ja la tanca el model
	}
?>
<!DOCTYPE html>
<html lang="ca">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Eliminar departament</title>
		<link rel="stylesheet" href="<?= BASE_URL ?>/src/css/estils.css">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	</head>
	<body>
		<?php require_once BASE_PATH . '/src/html/includes/header.php'; ?>
		<div id="content">
			<?php require_once BASE_PATH . '/src/html/includes/nav.php'; ?>
			<main id="section">
				<h3>Eliminar departament</h3>

				<?php if ($status): ?>
					<p class="alert alert-success">Departament eliminat correctament.</p>
				<?php elseif ($errorMessage != null): ?>
					<p class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></p>
				<?php else: ?>
					<form method="POST" action="">
						<input type="hidden" name="department_id" value="<?= htmlspecialchars((string) $id) ?>">
						<p class="alert alert-danger">Segur que vols eliminar el departament <strong><?= htmlspecialchars((string) $id) ?></strong>?</p>
						<button class="btn btn-danger" type="submit">Eliminar</button>
						<a href="<?= BASE_URL ?>/src/html/Departments/Departments_list.php" class="btn btn-secondary">Cancel·lar</a>
					</form>
				<?php endif; ?>

				<?php if ($status || $errorMessage != null): ?>
					<a href="<?= BASE_URL ?>/src/html/Departments/Departments_list.php" class="btn btn-secondary">Tornar</a>
				<?php endif; ?>
			</main>
		</div>
		<?php require_once BASE_PATH . '/src/html/includes/footer.php'; ?>
	</body>
</html>
