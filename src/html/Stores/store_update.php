<?php
	use models\Store;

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
	$store = null;

	try {
		$store = Store::find((int) (($_GET['store_id'] ?? $_POST['store_id'] ?? null) ?? 0));
		if ($store === null) {
			throw new Exception("La botiga no existeix.");
		}

		// Si el formulari ha estat enviat, es modifiquen els valors de l'objecte
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$store->store_name = $_POST['store_name'] ?? '';
			$store->web_address = convertToNull($_POST['web_address'] ?? '');
			$store->address_line1 = convertToNull($_POST['address_line1'] ?? '');
			$store->city = convertToNull($_POST['city'] ?? '');
			$store->state_province = convertToNull($_POST['state_province'] ?? '');
			$store->postal_code = convertToNull($_POST['postal_code'] ?? '');
			$store->country = convertToNull($_POST['country'] ?? '');
			$store->latitude = convertToNull($_POST['latitude'] ?? '');
			$store->longitude = convertToNull($_POST['longitude'] ?? '');

			$store->save();  // INSERT / UPDATE
			$status = true;
		}
	} catch (Error | Exception $e) {
		// Missatge amigable a l'usuari
		$errorMessage = "La botiga no es pot modificar: " . $e->getMessage();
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
		<title>Modificar botiga</title>
		<link rel="stylesheet" href="<?= BASE_URL ?>/src/css/estils.css">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	</head>
	<body>
		<?php require_once BASE_PATH . '/src/html/includes/header.php'; ?>
		<div id="content">
			<?php require_once BASE_PATH . '/src/html/includes/nav.php'; ?>
			<main id="section">
				<h3>Modificar botiga</h3>

				<?php if ($status): ?>
					<p class="alert alert-success">Botiga modificada correctament.</p>
				<?php elseif ($errorMessage != null): ?>
					<p class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></p>
				<?php endif; ?>

				<?php if ($store !== null): ?>
					<form method="POST" action="">
						<div class="form-group">
							<label for="store_id">ID Botiga:</label>
							<input class="form-control" type="number" id="store_id" name="store_id" value="<?= htmlspecialchars((string) $store->store_id) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="store_id">ID Botiga:</label>
							<input class="form-control" type="number" id="store_id" name="store_id" value="<?= htmlspecialchars((string) $store->store_id) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="store_name">Nom:</label>
							<input class="form-control" type="text" id="store_name" name="store_name" maxlength="255" value="<?= htmlspecialchars((string) $store->store_name) ?>" required>
						</div>
						<div class="form-group">
							<label for="web_address">Adreça web:</label>
							<input class="form-control" type="text" id="web_address" name="web_address" maxlength="100" value="<?= htmlspecialchars((string) $store->web_address) ?>">
						</div>
						<div class="form-group">
							<label for="address_line1">Adreça:</label>
							<input class="form-control" type="text" id="address_line1" name="address_line1" maxlength="255" value="<?= htmlspecialchars((string) $store->address_line1) ?>">
						</div>
						<div class="form-group">
							<label for="city">Ciutat:</label>
							<input class="form-control" type="text" id="city" name="city" maxlength="100" value="<?= htmlspecialchars((string) $store->city) ?>">
						</div>
						<div class="form-group">
							<label for="state_province">Estat / Província:</label>
							<input class="form-control" type="text" id="state_province" name="state_province" maxlength="100" value="<?= htmlspecialchars((string) $store->state_province) ?>">
						</div>
						<div class="form-group">
							<label for="postal_code">Codi Postal:</label>
							<input class="form-control" type="text" id="postal_code" name="postal_code" maxlength="20" value="<?= htmlspecialchars((string) $store->postal_code) ?>">
						</div>
						<div class="form-group">
							<label for="country">País:</label>
							<input class="form-control" type="text" id="country" name="country" maxlength="100" value="<?= htmlspecialchars((string) $store->country) ?>">
						</div>
						<div class="form-group">
							<label for="latitude">Latitud:</label>
							<input class="form-control" type="number" id="latitude" name="latitude" step="any" value="<?= htmlspecialchars((string) $store->latitude) ?>">
						</div>
						<div class="form-group">
							<label for="longitude">Longitud:</label>
							<input class="form-control" type="number" id="longitude" name="longitude" step="any" value="<?= htmlspecialchars((string) $store->longitude) ?>">
						</div>
						<button class="btn btn-primary" type="submit">Modificar botiga</button>
						<a href="<?= BASE_URL ?>/src/html/Stores/Stores_list.php" class="btn btn-secondary">Tornar</a>
					</form>
				<?php else: ?>
					<p class="alert alert-danger">No s'ha trobat la botiga.</p>
					<a href="<?= BASE_URL ?>/src/html/Stores/Stores_list.php" class="btn btn-secondary">Tornar</a>
				<?php endif; ?>
			</main>
		</div>
		<?php require_once BASE_PATH . '/src/html/includes/footer.php'; ?>
	</body>
</html>
