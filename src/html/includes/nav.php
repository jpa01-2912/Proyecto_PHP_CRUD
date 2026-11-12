<?php require_once dirname(__DIR__, 3) . '/src/config/config.php'; ?>

<nav id="menu" aria-label="Main navigation">
	<ul>
		<!-- 'href' no abreviat -->
		<li><a href="<?php echo BASE_URL; ?>/index.php">Home</a></li>
		<li>
			HR
			<ul>
				<!-- 'href' abreviat -->
				<li><a href="<?= BASE_URL ?>/src/html/Departments/Departments_list.php">Departments</a></li>
				<li><a href="<?= BASE_URL ?>/src/html/Jobs/Jobs_list.php">Jobs</a></li>
			</ul>
		</li>
		<li>
			OE
			<ul>
				<li><a href="<?= BASE_URL ?>/src/html/Customers/Customers_list.php">Customers</a></li>
				<li><a href="<?= BASE_URL ?>/src/html/Stores/Stores_list.php">Stores</a></li>
			</ul>
		</li>
		<li>
			<?= htmlspecialchars($_SESSION['username'] ?? '') ?>
			<ul>
				<li><a href="<?= BASE_URL ?>/src/html/logout.php">Tancar Sessió</a></li>
			</ul>
		</li>
	</ul>
</nav>
