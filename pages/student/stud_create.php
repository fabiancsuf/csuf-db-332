<?php
	require_once "../../database/database.php"; // Loads and executes this file once, Note: this establishes MySQL server to boot
	
	$stud_cwid = $_POST["stud_cwid"] ?? ""; // if left evaluation is error return ""
	$stud_first_name = $_POST["stud_first_name"] ?? "";
	$stud_last_name = $_POST["stud_last_name"] ?? "";
	$stud_address = $_POST["stud_address"] ?? "";
	$stud_phone_number = $_POST["stud_phone_number"] ?? "";
	$stud_major = $_POST["stud_major"] ?? "";
	$stud_dep_number = $_POST["stud_dep_number"] ?? NULL;

	try
	{
		$sql = "INSERT INTO Students (
			stud_cwid,
			stud_first_name,
			stud_last_name,
			stud_address,
			stud_phone_number,
			stud_major,
			stud_dep_number
		) VALUES (
			:stud_cwid,
			:stud_first_name,
			:stud_last_name,
			:stud_address,
			:stud_phone_number,
			:stud_major,
			:stud_dep_number
		)";

		$statement = $connection->prepare($sql);

		$statement->execute([
			"stud_cwid" => $stud_cwid,
			"stud_first_name" => $stud_first_name,
			"stud_last_name" => $stud_last_name,
			"stud_address" => $stud_address,
			"stud_phone_number" => $stud_phone_number,
			"stud_major" => $stud_major,
			"stud_dep_number" => $stud_dep_number	
		]);
		header("Location: ../index.html");
	}
	catch(PDOException $e)
	{
		header("Location: ../error/error.html");
	}
?>



















