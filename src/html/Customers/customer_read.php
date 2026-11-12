<?php
	use models\Customer;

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
	$customer = null;

	try {
		$customer = Customer::find((int) ($_GET['customer_id'] ?? 0));
		if ($customer === null) {
			throw new Exception("El client no existeix.");
		}
	} catch (Error | Exception $e) {
		// Missatge amigable a l'usuari
		$errorMessage = "No s'ha pogut carregar el client: " . $e->getMessage();
	} finally {
		// La connexió amb la base de dades ja la tanca el model
	}
?>
<!DOCTYPE html>
<html lang="ca">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Detall del client</title>
		<link rel="stylesheet" href="<?= BASE_URL ?>/src/css/estils.css">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	</head>
	<body>
		<?php require_once BASE_PATH . '/src/html/includes/header.php'; ?>
		<div id="content">
			<?php require_once BASE_PATH . '/src/html/includes/nav.php'; ?>
			<main id="section">
				<h3>Detall del client</h3>

				<?php if ($customer !== null): ?>
					<form>
						<div class="form-group">
							<label for="customer_id">ID Client:</label>
							<input class="form-control" type="text" id="customer_id" value="<?= htmlspecialchars((string) $customer->customer_id) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="email_address">Email:</label>
							<input class="form-control" type="text" id="email_address" value="<?= htmlspecialchars((string) $customer->email_address) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="first_name">Nom:</label>
							<input class="form-control" type="text" id="first_name" value="<?= htmlspecialchars((string) $customer->first_name) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="last_name">Llinatge:</label>
							<input class="form-control" type="text" id="last_name" value="<?= htmlspecialchars((string) $customer->last_name) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="phone_number">Número de Telèfon:</label>
							<input class="form-control" type="text" id="phone_number" value="<?= htmlspecialchars((string) $customer->phone_number) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="address_line1">Adreça:</label>
							<input class="form-control" type="text" id="address_line1" value="<?= htmlspecialchars((string) $customer->address_line1) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="city">Ciutat:</label>
							<input class="form-control" type="text" id="city" value="<?= htmlspecialchars((string) $customer->city) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="state_province">Estat / Província:</label>
							<input class="form-control" type="text" id="state_province" value="<?= htmlspecialchars((string) $customer->state_province) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="postal_code">Codi Postal:</label>
							<input class="form-control" type="text" id="postal_code" value="<?= htmlspecialchars((string) $customer->postal_code) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="country">País:</label>
							<input class="form-control" type="text" id="country" value="<?= htmlspecialchars((string) $customer->country) ?>" readonly>
						</div>
						<div class="form-group">
							<label for="created_at">Data de creació:</label>
							<input class="form-control" type="text" id="created_at" value="<?= htmlspecialchars((string) $customer->created_at) ?>" readonly>
						</div>
						<a href="<?= BASE_URL ?>/src/html/Customers/Customers_list.php" class="btn btn-secondary">Tornar</a>
					</form>
				<?php else: ?>
					<p class="alert alert-danger"><?= htmlspecialchars((string) $errorMessage) ?></p>
					<a href="<?= BASE_URL ?>/src/html/Customers/Customers_list.php" class="btn btn-secondary">Tornar</a>
				<?php endif; ?>
			</main>
		</div>
		<?php require_once BASE_PATH . '/src/html/includes/footer.php'; ?>
	</body>
</html>
