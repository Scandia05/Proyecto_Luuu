<?php
// config/db.php
// Configuración para la conexión a la base de datos.
// Estos son los valores predeterminados para una instalación estándar de XAMPP.

define('DB_HOST', 'localhost');
define('DB_NAME', 'gestion_educativa'); // Asegúrate de que tu base de datos se llame así.
define('DB_USER', 'root'); // Usuario por defecto en XAMPP.
define('DB_PASS', ''); // Contraseña vacía por defecto en XAMPP.
define('DB_CHARSET', 'utf8mb4');

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (\PDOException $e) {
    // En un entorno de producción, no mostrarías los detalles del error.
    // Lo registrarías en un archivo de log.
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>