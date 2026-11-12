<?php
	use models\Customer;
	use models\Country;
	use Faker\Factory;

	require_once dirname(__DIR__, 3) . '/src/config/config.php';
	require_once BASE_PATH . '/vendor/autoload.php';

	// Telèfon per defecte (Faker): només es mostra quan s'obre el formulari
	$defaultPhone = Factory::create('es_ES')->phoneNumber();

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
	$countries = [];

	try {
		// Llista de valors per al camp 'state_province'
		$countries = Country::all();

		// Si el formulari ha estat enviat
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			// Crear una nova instància de Customer amb els valors del formulari
			$customer = new Customer(
				email_address: $_POST['email_address'] ?? '',
				first_name: $_POST['first_name'] ?? '',
				last_name: $_POST['last_name'] ?? '',
				phone_number: convertToNull($_POST['phone_number'] ?? ''),
				address_line1: convertToNull($_POST['address_line1'] ?? ''),
				city: convertToNull($_POST['city'] ?? ''),
				state_province: convertToNull($_POST['state_province'] ?? ''),
				postal_code: convertToNull($_POST['postal_code'] ?? ''),
				country: convertToNull($_POST['country'] ?? '')
			);

			if (filter_var($customer->email_address, FILTER_VALIDATE_EMAIL) === false) {
				throw new Exception("L'email no és vàlid.");
			}

			// Guardar a la base de dades
			$customer->save();  // INSERT / UPDATE
			$status = true;  // Indicar que l'operació ha estat exitosa
		}
	} catch (Error | Exception $e) {
		// Missatge amigable a l'usuari
		$errorMessage = "El client no es pot afegir: " . $e->getMessage();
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
		<title>Formulari de Client</title>
		<link rel="stylesheet" href="<?= BASE_URL ?>/src/css/estils.css">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	</head>
	<body>
		<?php require_once BASE_PATH . '/src/html/includes/header.php'; ?>
		<div id="content">
			<?php require_once BASE_PATH . '/src/html/includes/nav.php'; ?>
			<main id="section">
				<h3>Afegir un Nou Client</h3>

				<form method="POST" action="">
						<div class="form-group">
							<label for="email_address">Email:</label>
							<input class="form-control" type="email" id="email_address" name="email_address" maxlength="255" value="<?= htmlspecialchars((string) ($old['email_address'] ?? '')) ?>" required>
						</div>
						<div class="form-group">
							<label for="first_name">Nom:</label>
							<input class="form-control" type="text" id="first_name" name="first_name" maxlength="100" value="<?= htmlspecialchars((string) ($old['first_name'] ?? '')) ?>" required>
						</div>
						<div class="form-group">
							<label for="last_name">Llinatge:</label>
							<input class="form-control" type="text" id="last_name" name="last_name" maxlength="100" value="<?= htmlspecialchars((string) ($old['last_name'] ?? '')) ?>" required>
						</div>
						<div class="form-group">
							<label for="phone_number">Número de Telèfon:</label>
							<input class="form-control" type="text" id="phone_number" name="phone_number" maxlength="25" value="<?= htmlspecialchars((string) ($old['phone_number'] ?? $defaultPhone)) ?>">
						</div>
						<div class="form-group">
							<label for="address_line1">Adreça:</label>
							<input class="form-control" type="text" id="address_line1" name="address_line1" maxlength="255" value="<?= htmlspecialchars((string) ($old['address_line1'] ?? '')) ?>">
						</div>
						<div class="form-group">
							<label for="city">Ciutat:</label>
							<input class="form-control" type="text" id="city" name="city" maxlength="100" value="<?= htmlspecialchars((string) ($old['city'] ?? '')) ?>">
						</div>
						<div class="form-group">
							<label for="state_province">Estat / Província:</label>
							<select class="form-control" id="state_province" name="state_province">
								<option value="">-- Select --</option>
								<?php foreach ($countries as $c): ?>
									<option value="<?= htmlspecialchars((string) $c->state_code) ?>"<?= ((string) ($old['state_province'] ?? '') === $c->state_code) ? ' selected' : '' ?>><?= htmlspecialchars((string) $c->state_name) ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="form-group">
							<label for="postal_code">Codi Postal:</label>
							<input class="form-control" type="text" id="postal_code" name="postal_code" maxlength="20" value="<?= htmlspecialchars((string) ($old['postal_code'] ?? '')) ?>">
						</div>
						<div class="form-group">
							<label for="country">País:</label>
							<input class="form-control" type="text" id="country" name="country" maxlength="100" value="<?= htmlspecialchars((string) ($old['country'] ?? '')) ?>">
						</div>
					<button class="btn btn-primary" type="submit">Afegir client</button>

					<a href="<?= BASE_URL ?>/src/html/Customers/Customers_list.php" class="btn btn-secondary">Tornar</a>
				</form>

				<?php if ($status): ?>
					<p class="alert alert-success">Client afegit correctament.</p>
				<?php elseif ($errorMessage != null): ?>
					<p class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></p>
				<?php endif; ?>
			</main>
		</div>
		<?php require_once BASE_PATH . '/src/html/includes/footer.php'; ?>
	</body>
</html>
