<?php
	use models\Customer;
	use models\Country;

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
	$customer = null;
	$countries = [];

	try {
		// Llista de valors per al camp 'state_province'
		$countries = Country::all();

		$customer = Customer::find((int) (($_GET['customer_id'] ?? $_POST['customer_id'] ?? null) ?? 0));
		if ($customer === null) {
			throw new Exception("El client no existeix.");
		}

		// Si el formulari ha estat enviat, es modifiquen els valors de l'objecte
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$customer->email_address = $_POST['email_address'] ?? '';
			$customer->first_name = $_POST['first_name'] ?? '';
			$customer->last_name = $_POST['last_name'] ?? '';
			$customer->phone_number = convertToNull($_POST['phone_number'] ?? '');
			$customer->address_line1 = convertToNull($_POST['address_line1'] ?? '');
			$customer->city = convertToNull($_POST['city'] ?? '');
			$customer->state_province = convertToNull($_POST['state_province'] ?? '');
			$customer->postal_code = convertToNull($_POST['postal_code'] ?? '');
			$customer->country = convertToNull($_POST['country'] ?? '');

			if (filter_var($customer->email_address, FILTER_VALIDATE_EMAIL) === false) {
				throw new Exception("L'email no és vàlid.");
			}

			$customer->save();  // INSERT / UPDATE
			$status = true;
		}
	} catch (Error | Exception $e) {
		// Missatge amigable a l'usuari
		$errorMessage = "El client no es pot modificar: " . $e->getMessage();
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
		<title>Modificar client</title>
		<link rel="stylesheet" href="<?= BASE_URL ?>/src/css/estils.css">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	</head>
	<body>
		<?php require_once BASE_PATH . '/src/html/includes/header.php'; ?>
		<div id="content">
			<?php require_once BASE_PATH . '/src/html/includes/nav.php'; ?>
			<main id="section">
				<h3>Modificar client</h3>

				<?php if ($status): ?>
					<p class="alert alert-success">Client modificat correctament.</p>
				<?php elseif ($errorMessage != null): ?>
					<p class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></p>
				<?php endif; ?>

				<?php if ($customer !== null): ?>
					<form method="POST" action="">
						<div class="form-group">
							<label for="customer_id">ID Client:</label>
							<input class="form-control" type="number" id="customer_id" name="customer_id" value="<?= htmlspecialchars((string) $customer->customer_id) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="customer_id">ID Client:</label>
							<input class="form-control" type="number" id="customer_id" name="customer_id" value="<?= htmlspecialchars((string) $customer->customer_id) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="email_address">Email:</label>
							<input class="form-control" type="email" id="email_address" name="email_address" maxlength="255" value="<?= htmlspecialchars((string) $customer->email_address) ?>" required>
						</div>
						<div class="form-group">
							<label for="first_name">Nom:</label>
							<input class="form-control" type="text" id="first_name" name="first_name" maxlength="100" value="<?= htmlspecialchars((string) $customer->first_name) ?>" required>
						</div>
						<div class="form-group">
							<label for="last_name">Llinatge:</label>
							<input class="form-control" type="text" id="last_name" name="last_name" maxlength="100" value="<?= htmlspecialchars((string) $customer->last_name) ?>" required>
						</div>
						<div class="form-group">
							<label for="phone_number">Número de Telèfon:</label>
							<input class="form-control" type="text" id="phone_number" name="phone_number" maxlength="25" value="<?= htmlspecialchars((string) $customer->phone_number) ?>">
						</div>
						<div class="form-group">
							<label for="address_line1">Adreça:</label>
							<input class="form-control" type="text" id="address_line1" name="address_line1" maxlength="255" value="<?= htmlspecialchars((string) $customer->address_line1) ?>">
						</div>
						<div class="form-group">
							<label for="city">Ciutat:</label>
							<input class="form-control" type="text" id="city" name="city" maxlength="100" value="<?= htmlspecialchars((string) $customer->city) ?>">
						</div>
						<div class="form-group">
							<label for="state_province">Estat / Província:</label>
							<select class="form-control" id="state_province" name="state_province">
								<option value="">-- Select --</option>
								<?php foreach ($countries as $c): ?>
									<option value="<?= htmlspecialchars((string) $c->state_code) ?>"<?= ((string) $customer->state_province === $c->state_code) ? ' selected' : '' ?>><?= htmlspecialchars((string) $c->state_name) ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="form-group">
							<label for="postal_code">Codi Postal:</label>
							<input class="form-control" type="text" id="postal_code" name="postal_code" maxlength="20" value="<?= htmlspecialchars((string) $customer->postal_code) ?>">
						</div>
						<div class="form-group">
							<label for="country">País:</label>
							<input class="form-control" type="text" id="country" name="country" maxlength="100" value="<?= htmlspecialchars((string) $customer->country) ?>">
						</div>
						<button class="btn btn-primary" type="submit">Modificar client</button>
						<a href="<?= BASE_URL ?>/src/html/Customers/Customers_list.php" class="btn btn-secondary">Tornar</a>
					</form>
				<?php else: ?>
					<p class="alert alert-danger">No s'ha trobat el client.</p>
					<a href="<?= BASE_URL ?>/src/html/Customers/Customers_list.php" class="btn btn-secondary">Tornar</a>
				<?php endif; ?>
			</main>
		</div>
		<?php require_once BASE_PATH . '/src/html/includes/footer.php'; ?>
	</body>
</html>
