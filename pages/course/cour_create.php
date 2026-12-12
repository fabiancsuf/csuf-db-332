<?php
	require_once "../../database/database.php"; // Loads and executes this file once, Note: this establishes MySQL server to boot
	
	$cour_number = $_POST["cour_number"] ?? ""; // if left evaluation is error return ""
	$cour_title = $_POST["cour_title"] ?? "";
	$cour_text_book = $_POST["cour_text_book"] ?? "";
	$cour_units = $_POST["cour_units"] ?? "";
	$cour_dep_number = $_POST["cour_dep_number"] ?? "";


	try
	{
		$sql = "INSERT INTO Courses(
			cour_number,
			cour_title,
			cour_text_book,
			cour_units,
			cour_dep_number
		) VALUES (
			:cour_number,
			:cour_title,
			:cour_text_book,
			:cour_units,
			:cour_dep_number
		)";

		$statement = $connection->prepare($sql);

		$statement->execute([
			"cour_number" => $cour_number,
			"cour_title" => $cour_title,
			"cour_text_book" => $cour_text_book,
			"cour_units" => $cour_units,
			"cour_dep_number" => $cour_dep_number	
		]);
		header("Location: ../index.html");
	}
	catch(PDOException $e)
	{
		header("Location: ../error/error.html");
	}
?>



















