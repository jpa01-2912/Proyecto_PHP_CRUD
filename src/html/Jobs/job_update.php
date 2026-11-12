<?php
	use models\Job;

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
	$job = null;

	try {
		// 'find()' només admet claus enteres; el codi de job és text, així que es cerca a la llista
		$job = null;
		foreach (Job::all() as $row) {
			if ($row->job_id === (($_GET['job_id'] ?? $_POST['job_id'] ?? null) ?? '')) {
				$job = $row;
				break;
			}
		}
		if ($job === null) {
			throw new Exception("El treball no existeix.");
		}

		// Si el formulari ha estat enviat, es modifiquen els valors de l'objecte
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$job->job_title = $_POST['job_title'] ?? '';
			$job->min_salary = convertToNull($_POST['min_salary'] ?? '');
			$job->max_salary = convertToNull($_POST['max_salary'] ?? '');

			$job->save();  // INSERT / UPDATE
			$status = true;
		}
	} catch (Error | Exception $e) {
		// Missatge amigable a l'usuari
		$errorMessage = "El treball no es pot modificar: " . $e->getMessage();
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
		<title>Modificar treball</title>
		<link rel="stylesheet" href="<?= BASE_URL ?>/src/css/estils.css">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	</head>
	<body>
		<?php require_once BASE_PATH . '/src/html/includes/header.php'; ?>
		<div id="content">
			<?php require_once BASE_PATH . '/src/html/includes/nav.php'; ?>
			<main id="section">
				<h3>Modificar treball</h3>

				<?php if ($status): ?>
					<p class="alert alert-success">Treball modificat correctament.</p>
				<?php elseif ($errorMessage != null): ?>
					<p class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></p>
				<?php endif; ?>

				<?php if ($job !== null): ?>
					<form method="POST" action="">
						<div class="form-group">
							<label for="job_id">ID del Treball:</label>
							<input class="form-control" type="text" id="job_id" name="job_id" maxlength="10" value="<?= htmlspecialchars((string) $job->job_id) ?>" readonly required>
						</div>
						<div class="form-group">
							<label for="job_title">Títol:</label>
							<input class="form-control" type="text" id="job_title" name="job_title" maxlength="35" value="<?= htmlspecialchars((string) $job->job_title) ?>" required>
						</div>
						<div class="form-group">
							<label for="min_salary">Salari mínim:</label>
							<input class="form-control" type="number" id="min_salary" name="min_salary" step="1" value="<?= htmlspecialchars((string) $job->min_salary) ?>">
						</div>
						<div class="form-group">
							<label for="max_salary">Salari màxim:</label>
							<input class="form-control" type="number" id="max_salary" name="max_salary" step="1" value="<?= htmlspecialchars((string) $job->max_salary) ?>">
						</div>
						<button class="btn btn-primary" type="submit">Modificar treball</button>
						<a href="<?= BASE_URL ?>/src/html/Jobs/Jobs_list.php" class="btn btn-secondary">Tornar</a>
					</form>
				<?php else: ?>
					<p class="alert alert-danger">No s'ha trobat el treball.</p>
					<a href="<?= BASE_URL ?>/src/html/Jobs/Jobs_list.php" class="btn btn-secondary">Tornar</a>
				<?php endif; ?>
			</main>
		</div>
		<?php require_once BASE_PATH . '/src/html/includes/footer.php'; ?>
	</body>
</html>
