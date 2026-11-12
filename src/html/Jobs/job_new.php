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

	try {
		// Si el formulari ha estat enviat
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			// Crear una nova instància de Job amb els valors del formulari
			$job = new Job(
				job_id: $_POST['job_id'] ?? '',
				job_title: $_POST['job_title'] ?? '',
				min_salary: convertToNull($_POST['min_salary'] ?? ''),
				max_salary: convertToNull($_POST['max_salary'] ?? '')
			);

			// Guardar a la base de dades
			$job->save();  // INSERT / UPDATE
			$status = true;  // Indicar que l'operació ha estat exitosa
		}
	} catch (Error | Exception $e) {
		// Missatge amigable a l'usuari
		$errorMessage = "El treball no es pot afegir: " . $e->getMessage();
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
		<title>Formulari de Treball</title>
		<link rel="stylesheet" href="<?= BASE_URL ?>/src/css/estils.css">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	</head>
	<body>
		<?php require_once BASE_PATH . '/src/html/includes/header.php'; ?>
		<div id="content">
			<?php require_once BASE_PATH . '/src/html/includes/nav.php'; ?>
			<main id="section">
				<h3>Afegir un Nou Treball</h3>

				<form method="POST" action="">
						<div class="form-group">
							<label for="job_id">ID del Treball:</label>
							<input class="form-control" type="text" id="job_id" name="job_id" maxlength="10" value="<?= htmlspecialchars((string) ($old['job_id'] ?? '')) ?>" required>
						</div>
						<div class="form-group">
							<label for="job_title">Títol:</label>
							<input class="form-control" type="text" id="job_title" name="job_title" maxlength="35" value="<?= htmlspecialchars((string) ($old['job_title'] ?? '')) ?>" required>
						</div>
						<div class="form-group">
							<label for="min_salary">Salari mínim:</label>
							<input class="form-control" type="number" id="min_salary" name="min_salary" step="1" value="<?= htmlspecialchars((string) ($old['min_salary'] ?? '')) ?>">
						</div>
						<div class="form-group">
							<label for="max_salary">Salari màxim:</label>
							<input class="form-control" type="number" id="max_salary" name="max_salary" step="1" value="<?= htmlspecialchars((string) ($old['max_salary'] ?? '')) ?>">
						</div>
					<button class="btn btn-primary" type="submit">Afegir treball</button>

					<a href="<?= BASE_URL ?>/src/html/Jobs/Jobs_list.php" class="btn btn-secondary">Tornar</a>
				</form>

				<?php if ($status): ?>
					<p class="alert alert-success">Treball afegit correctament.</p>
				<?php elseif ($errorMessage != null): ?>
					<p class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></p>
				<?php endif; ?>
			</main>
		</div>
		<?php require_once BASE_PATH . '/src/html/includes/footer.php'; ?>
	</body>
</html>
