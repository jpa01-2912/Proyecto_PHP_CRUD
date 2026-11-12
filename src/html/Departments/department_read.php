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
	$department = null;

	try {
		$department = Department::find((int) ($_GET['department_id'] ?? 0));
		if ($department === null) {
			throw new Exception("El departament no existeix.");
		}
	} catch (Error | Exception $e) {
		// Missatge amigable a l'usuari
		$errorMessage = "No s'ha pogut carregar el departament: " . $e->getMessage();
	} finally {
		// La connexió amb la base de dades ja la tanca el model
	}
?>
<!DOCTYPE html>
<html lang="ca">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Detall del departament</title>
		<link rel="stylesheet" href="<?= BASE_URL ?>/src/css/estils.css">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	</head>
	<body>
		<?php require_once BASE_PATH . '/src/html/includes/header.php'; ?>
		<div id="content">
			<?php require_once BASE_PATH . '/src/html/includes/nav.php'; ?>
			<main id="section">
				<h3>Detall del departament</h3>

				<?php if ($department !== null): ?>
					<form>
						<div class="form-group">
							<label for="department_id">ID del Departament:</label>
							<input class="form-control" type="text" id="department_id" value="<?= htmlspecialchars((string) $department->department_id) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="department_name">Nom:</label>
							<input class="form-control" type="text" id="department_name" value="<?= htmlspecialchars((string) $department->department_name) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="manager_id">ID del Gerent:</label>
							<input class="form-control" type="text" id="manager_id" value="<?= htmlspecialchars((string) $department->manager_id) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="location_id">ID de la Ubicació:</label>
							<input class="form-control" type="text" id="location_id" value="<?= htmlspecialchars((string) $department->location_id) ?>" readonly>
						</div>
						<a href="<?= BASE_URL ?>/src/html/Departments/Departments_list.php" class="btn btn-secondary">Tornar</a>
					</form>
				<?php else: ?>
					<p class="alert alert-danger"><?= htmlspecialchars((string) $errorMessage) ?></p>
					<a href="<?= BASE_URL ?>/src/html/Departments/Departments_list.php" class="btn btn-secondary">Tornar</a>
				<?php endif; ?>
			</main>
		</div>
		<?php require_once BASE_PATH . '/src/html/includes/footer.php'; ?>
	</body>
</html>
