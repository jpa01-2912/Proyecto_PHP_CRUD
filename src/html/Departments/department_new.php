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

	try {
		// Si el formulari ha estat enviat
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			// Crear una nova instància de Department amb els valors del formulari
			$department = new Department(
				department_id: $_POST['department_id'] ?? '',
				department_name: $_POST['department_name'] ?? '',
				manager_id: convertToNull($_POST['manager_id'] ?? ''),
				location_id: convertToNull($_POST['location_id'] ?? '')
			);

			// Guardar a la base de dades
			$department->save();  // INSERT / UPDATE
			$status = true;  // Indicar que l'operació ha estat exitosa
		}
	} catch (Error | Exception $e) {
		// Missatge amigable a l'usuari
		$errorMessage = "El departament no es pot afegir: " . $e->getMessage();
		$status = false;  // Indicar que hi ha hagut un error
	} finally {
		// La connexió amb la base de dades ja la tanca el model
	}

	// Si s'ha guardat bé, el formulari torna a quedar buit; si no, es conserven els valors escrits
	$old = $status ? [] : $_POST;
?>
<!DOCTYPE html>
<html lang="ca">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Formulari de Departament</title>
		<link rel="stylesheet" href="<?= BASE_URL ?>/src/css/estils.css">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	</head>
	<body>
		<?php require_once BASE_PATH . '/src/html/includes/header.php'; ?>
		<div id="content">
			<?php require_once BASE_PATH . '/src/html/includes/nav.php'; ?>
			<main id="section">
				<h3>Afegir un Nou Departament</h3>

				<form method="POST" action="">
						<div class="form-group">
							<label for="department_id">ID del Departament:</label>
							<input class="form-control" type="number" id="department_id" name="department_id" value="<?= htmlspecialchars((string) ($old['department_id'] ?? '')) ?>" required>
						</div>
						<div class="form-group">
							<label for="department_name">Nom:</label>
							<input class="form-control" type="text" id="department_name" name="department_name" maxlength="30" value="<?= htmlspecialchars((string) ($old['department_name'] ?? '')) ?>" required>
						</div>
						<div class="form-group">
							<label for="manager_id">ID del Gerent:</label>
							<input class="form-control" type="number" id="manager_id" name="manager_id" value="<?= htmlspecialchars((string) ($old['manager_id'] ?? '')) ?>">
						</div>
						<div class="form-group">
							<label for="location_id">ID de la Ubicació:</label>
							<input class="form-control" type="number" id="location_id" name="location_id" value="<?= htmlspecialchars((string) ($old['location_id'] ?? '')) ?>">
						</div>
					<button class="btn btn-primary" type="submit">Afegir departament</button>

					<a href="<?= BASE_URL ?>/src/html/Departments/Departments_list.php" class="btn btn-secondary">Tornar</a>
				</form>

				<?php if ($status): ?>
					<p class="alert alert-success">Departament afegit correctament.</p>
				<?php elseif ($errorMessage != null): ?>
					<p class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></p>
				<?php endif; ?>
			</main>
		</div>
		<?php require_once BASE_PATH . '/src/html/includes/footer.php'; ?>
	</body>
</html>
