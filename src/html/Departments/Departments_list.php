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
	$departments = [];

	try {
		$departments = Department::all();
	} catch (Error | Exception $e) {
		// Missatge amigable a l'usuari
		$errorMessage = "No s'han pogut carregar els departaments: " . $e->getMessage();
	} finally {
		// La connexió amb la base de dades ja la tanca el model
	}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Human Resource</title>
		<link rel="stylesheet" href="<?= BASE_URL ?>/src/css/estils.css">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
		<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
		<style>
			.wrapper {
				width: 600px;
				margin: 0 auto;
			}
			table tr td:last-child {
				width: 120px;
			}
		</style>
		<script>
			$(document).ready(function () {
				$('[data-toggle="tooltip"]').tooltip();
			});
		</script>
	</head>
	<body>
		<?php require_once BASE_PATH . '/src/html/includes/header.php'; ?>
		<div id="content">
			<?php require_once BASE_PATH . '/src/html/includes/nav.php'; ?>
			<main id="section">
				<h3>Departments</h3>
				<a href="<?= BASE_URL ?>/src/html/Departments/department_new.php" class="btn btn-primary">
					<span class="fa fa-plus" aria-hidden="true"></span> New Department
				</a>

				<?php if ($errorMessage !== null): ?>
					<p class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></p>
				<?php endif; ?>

				<table class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>#</th>
							<th>Name</th>
							<th>Manager</th>
							<th>Location</th>
							<th>Actions</th>
						</tr>
					</thead>
					<tbody>
						<?php
							foreach ($departments as $row) {
								echo
									"<tr>" .
									"<td>" . htmlspecialchars((string) $row->department_id) . "</td>" .
									"<td>" . htmlspecialchars((string) $row->department_name) . "</td>" .
									"<td>" . htmlspecialchars((string) $row->manager_id) . "</td>" .
									"<td>" . htmlspecialchars((string) $row->location_id) . "</td>" .
									"<td>" .
										'<a href="department_read.php?department_id='   . urlencode((string) $row->department_id) . '" class="mr-2" title="View File" data-toggle="tooltip"><span class="fa fa-eye"></span></a>' .
										'<a href="department_update.php?department_id=' . urlencode((string) $row->department_id) . '" class="mr-2" title="Update File" data-toggle="tooltip"><span class="fa fa-pencil"></span></a>' .
										'<a href="department_delete.php?department_id=' . urlencode((string) $row->department_id) . '" class="mr-2" title="Delete File" data-toggle="tooltip"><span class="fa fa-trash"></span></a>' .
									"</td>" .
								"</tr>";
							}
						?>
					</tbody>
				</table>
			</main>
		</div>
		<?php require_once BASE_PATH . '/src/html/includes/footer.php'; ?>
	</body>
</html>
