<?php
	require_once "../../database/database.php"; // Loads and executes this file once, Note: this establishes MySQL server to boot
	
	$prof_ssn = $_POST["prof_ssn"] ?? ""; // if left evaluation is error return ""
	$prof_name = $_POST["prof_name"] ?? "";
	$prof_street_address = $_POST["prof_street_address"] ?? "";
	$prof_city = $_POST["prof_city"] ?? "";
	$prof_area_code = $_POST["prof_area_code"] ?? "";
	$prof_digit_number = $_POST["prof_digit_number"] ?? "";
	$prof_sex = $_POST["prof_sex"] ?? "";
	$prof_title = $_POST["prof_title"] ?? "";
	$prof_salary = $_POST["prof_salary"] ?? "";

	

	try
	{
		$sql = "INSERT INTO Professors (
			prof_ssn,
			prof_name,
			prof_street_address,
			prof_city,
			prof_area_code,
			prof_digit_number,
			prof_sex,
			prof_title,
			prof_salary 
		) VALUES (
			:prof_ssn,
			:prof_name,
			:prof_street_address,
			:prof_city,
			:prof_area_code,
			:prof_digit_number,
			:prof_sex,
			:prof_title,
			:prof_salary
		)";

		$statement = $connection->prepare($sql);

		$statement->execute([
			"prof_ssn" => $prof_ssn,
			"prof_name" => $prof_name,
			"prof_street_address" => $prof_street_address,
			"prof_city" => $prof_city,
			"prof_area_code" => $prof_area_code,
			"prof_digit_number" => $prof_digit_number,
			"prof_sex" => $prof_sex,
			"prof_title" => $prof_title,
			"prof_salary" => $prof_salary
		]);

		header("Location: ../index.html");
	}
	catch(PDOException $e)
	{
		header("Location: ../error/error.html");
	}
?>




















