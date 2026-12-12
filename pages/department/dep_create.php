<?php
	require_once "../../database/database.php"; // Loads and executes this file once, Note: this establishes MySQL server to boot
	
	$dep_number = $_POST["dep_number"] ?? ""; // if left evaluation is error return ""
	$dep_name = $_POST["dep_name"] ?? "";
	$dep_phone_number = $_POST["dep_phone_number"] ?? "";
	$dep_office_location = $_POST["dep_office_location"] ?? "";
	$dep_prof_ssn = $_POST["dep_prof_ssn"] ?? NULL;

	

	try
	{
		$sql = "INSERT INTO Departments (
			dep_number,
			dep_name,
			dep_phone_number,
			dep_office_location,
			dep_prof_ssn 
		) VALUES (
			:dep_number,
			:dep_name,
			:dep_phone_number,
			:dep_office_location,
			:dep_prof_ssn
		)";

		$statement = $connection->prepare($sql);

		$statement->execute([
			"dep_number" => $dep_number,
			"dep_name" => $dep_name,
			"dep_phone_number" => $dep_phone_number,
			"dep_office_location" => $dep_office_location,
			"dep_prof_ssn" => $dep_prof_ssn,
		]);

		header("Location: index.html");
		
	}
	catch(PDOException $e)
	{
		header("Location: ../error/error.html");
	}
?>



















