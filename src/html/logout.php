<?php
	require_once dirname(__DIR__, 2) . '/src/config/config.php';

	session_start();      // associa la sessió a l'actual
	session_destroy();    // Elimina la sessió
	header("Location: " . BASE_URL . "/src/html/login.php");   // Redirigeix a la pantalla de login
	exit();               // garanteix que no s'executi més codi
?>
