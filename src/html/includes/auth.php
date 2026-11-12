<?php
	// Comprova que l'usuari ha iniciat la sessió
	session_start();   // si ja existeix sessió, associa la sessió a l'actual

	if (!isset($_SESSION['username'])) {
		// Si no es troba una sessió, cal treure l'usuari fora
		header("Location: " . BASE_URL . "/src/html/login.php");   // redirigeix a 'login'
		exit();   // garanteix que no s'executi més codi
	}
