<?php
	use models\Job;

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
	$job = null;

	try {
		// 'find()' només admet claus enteres; el codi de job és text, així que es cerca a la llista
		$job = null;
		foreach (Job::all() as $row) {
			if ($row->job_id === ($_GET['job_id'] ?? '')) {
				$job = $row;
				break;
			}
		}
		if ($job === null) {
			throw new Exception("El treball no existeix.");
		}
	} catch (Error | Exception $e) {
		// Missatge amigable a l'usuari
		$errorMessage = "No s'ha pogut carregar el treball: " . $e->getMessage();
	} finally {
		// La connexió amb la base de dades ja la tanca el model
	}
?>
<!DOCTYPE html>
<html lang="ca">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Detall del treball</title>
		<link rel="stylesheet" href="<?= BASE_URL ?>/src/css/estils.css">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	</head>
	<body>
		<?php require_once BASE_PATH . '/src/html/includes/header.php'; ?>
		<div id="content">
			<?php require_once BASE_PATH . '/src/html/includes/nav.php'; ?>
			<main id="section">
				<h3>Detall del treball</h3>

				<?php if ($job !== null): ?>
					<form>
						<div class="form-group">
							<label for="job_id">ID del Treball:</label>
							<input class="form-control" type="text" id="job_id" value="<?= htmlspecialchars((string) $job->job_id) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="job_title">Títol:</label>
							<input class="form-control" type="text" id="job_title" value="<?= htmlspecialchars((string) $job->job_title) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="min_salary">Salari mínim:</label>
							<input class="form-control" type="text" id="min_salary" value="<?= htmlspecialchars((string) $job->min_salary) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="max_salary">Salari màxim:</label>
							<input class="form-control" type="text" id="max_salary" value="<?= htmlspecialchars((string) $job->max_salary) ?>" readonly>
						</div>
						<a href="<?= BASE_URL ?>/src/html/Jobs/Jobs_list.php" class="btn btn-secondary">Tornar</a>
					</form>
				<?php else: ?>
					<p class="alert alert-danger"><?= htmlspecialchars((string) $errorMessage) ?></p>
					<a href="<?= BASE_URL ?>/src/html/Jobs/Jobs_list.php" class="btn btn-secondary">Tornar</a>
				<?php endif; ?>
			</main>
		</div>
		<?php require_once BASE_PATH . '/src/html/includes/footer.php'; ?>
	</body>
</html>
