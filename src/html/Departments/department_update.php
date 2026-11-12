<?php
	use models\Department;

	require_once dirname(__DIR__, 3) . '/src/config/config.php';
	require_once BASE_PATH . '/vendor/autoload.php';

	function convertToNull($value) {
		return $value === '' ? null : $value;
	}

	// Definim el gestor d'errors personalitzat
	function gestorErrors($errno, $errstr, $errfile, $errline) {
		// Convertim l'error en una excepció
		throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
	}

	// Registrem el gestor d'errors
	set_error_handler("gestorErrors");

	$errorMessage = null;
	$status = null;
	$department = null;

	try {
		$department = Department::find((int) (($_GET['department_id'] ?? $_POST['department_id'] ?? null) ?? 0));
		if ($department === null) {
			throw new Exception("El departament no existeix.");
		}

		// Si el formulari ha estat enviat, es modifiquen els valors de l'objecte
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$department->department_name = $_POST['department_name'] ?? '';
			$department->manager_id = convertToNull($_POST['manager_id'] ?? '');
			$department->location_id = convertToNull($_POST['location_id'] ?? '');

			$department->save();  // INSERT / UPDATE
			$status = true;
		}
	} catch (Error | Exception $e) {
		// Missatge amigable a l'usuari
		$errorMessage = "El departament no es pot modificar: " . $e->getMessage();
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
		<title>Modificar departament</title>
		<link rel="stylesheet" href="<?= BASE_URL ?>/src/css/estils.css">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	</head>
	<body>
		<?php require_once BASE_PATH . '/src/html/includes/header.php'; ?>
		<div id="content">
			<?php require_once BASE_PATH . '/src/html/includes/nav.php'; ?>
			<main id="section">
				<h3>Modificar departament</h3>

				<?php if ($status): ?>
					<p class="alert alert-success">Departament modificat correctament.</p>
				<?php elseif ($errorMessage != null): ?>
					<p class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></p>
				<?php endif; ?>

				<?php if ($department !== null): ?>
					<form method="POST" action="">
						<div class="form-group">
							<label for="department_id">ID del Departament:</label>
							<input class="form-control" type="number" id="department_id" name="department_id" value="<?= htmlspecialchars((string) $department->department_id) ?>" readonly required>
						</div>
						<div class="form-group">
							<label for="department_name">Nom:</label>
							<input class="form-control" type="text" id="department_name" name="department_name" maxlength="30" value="<?= htmlspecialchars((string) $department->department_name) ?>" required>
						</div>
						<div class="form-group">
							<label for="manager_id">ID del Gerent:</label>
							<input class="form-control" type="number" id="manager_id" name="manager_id" value="<?= htmlspecialchars((string) $department->manager_id) ?>">
						</div>
						<div class="form-group">
							<label for="location_id">ID de la Ubicació:</label>
							<input class="form-control" type="number" id="location_id" name="location_id" value="<?= htmlspecialchars((string) $department->location_id) ?>">
						</div>
						<button class="btn btn-primary" type="submit">Modificar departament</button>
						<a href="<?= BASE_URL ?>/src/html/Departments/Departments_list.php" class="btn btn-secondary">Tornar</a>
					</form>
				<?php else: ?>
					<p class="alert alert-danger">No s'ha trobat el departament.</p>
					<a href="<?= BASE_URL ?>/src/html/Departments/Departments_list.php" class="btn btn-secondary">Tornar</a>
				<?php endif; ?>
			</main>
		</div>
		<?php require_once BASE_PATH . '/src/html/includes/footer.php'; ?>
	</body>
</html>
