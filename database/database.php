<?php
// Create Connection from PHP to SQL

// Creating encoding variables for PDO string (php Data object)
$host = "localhost";
$port = 3306;
$dbname = "UniDB";
$username = "niko";
$password = "115";
$charset = "utf8mb4";


try {

	// Connecting PHP to MySQL server(note: local in this case)
	$connection = new PDO(
		"mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}", // DSN(Data Source Name)
		$username,	// Username
		$password  	// Password
	);

	// Attribute: set pdo to how it handles errors, Value: way to handle errors
	$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

	
}
catch (PDOException $e)	// Connection Failure
{
	
	die("Failed to Connect to DB". $e->getMessage());
	
}

?>
