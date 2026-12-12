<?php
	require_once "../../database/database.php"; // Loads and executes this file once, Note: this establishes MySQL server to boot
	
	$sec_number = $_POST["sec_number"] ?? ""; // if left evaluation is error return ""
	$sec_cour_number = $_POST["sec_cour_number"] ?? "";
	$sec_class_room = $_POST["sec_class_room"] ?? "";
	$sec_number_of_seats = $_POST["sec_number_of_seats"] ?? "";
	$sec_meet_days = $_POST["sec_meet_days"] ?? "";
	$sec_start_time = $_POST["sec_start_time"] ?? "";
	$sec_end_time = $_POST["sec_end_time"] ?? "";
	$sec_prof_ssn = $_POST["sec_prof_ssn"] ?? "";

	try
	{
		$sql = "INSERT INTO Sections (
			sec_number,
			sec_cour_number,
			sec_class_room,
			sec_number_of_seats,
			sec_meet_days,
			sec_start_time,
			sec_end_time,
			sec_prof_ssn
		) VALUES (
			:sec_number,
			:sec_cour_number,
			:sec_class_room,
			:sec_number_of_seats,
			:sec_meet_days,
			:sec_start_time,
			:sec_end_time,
			:sec_prof_ssn
		)";

		$statement = $connection->prepare($sql);

		$statement->execute([
			"sec_number" => $sec_number,
			"sec_cour_number" => $sec_cour_number,
			"sec_class_room" => $sec_class_room,
			"sec_number_of_seats" => $sec_number_of_seats,
			"sec_meet_days" => $sec_meet_days,
			"sec_start_time" => $sec_start_time,
			"sec_end_time" => $sec_end_time,
			"sec_prof_ssn" => $sec_prof_ssn	
		]);
		
		header("Location: ../index.html");
	}
	catch(PDOException $e)
	{
		header("Location: ../error/error.html");
	}
?>



















