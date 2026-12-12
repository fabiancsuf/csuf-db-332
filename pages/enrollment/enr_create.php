<?php
	require_once "../../database/database.php"; // Loads and executes this file once, Note: this establishes MySQL server to boot
	
	$enr_stud_cwid = $_POST["enr_stud_cwid"] ?? ""; // if left evaluation is error return ""
	$enr_cour_number = $_POST["enr_cour_number"] ?? "";
	$enr_sec_number = $_POST["enr_sec_number"] ?? "";
	$enr_grade = $_POST["enr_grade"] ?? "";
	
	try
	{
		$sql = "INSERT INTO Enrollment(
			enr_stud_cwid,
			enr_cour_number,
			enr_sec_number,
			enr_grade
			
		) VALUES (
			:enr_stud_cwid,
			:enr_cour_number,
			:enr_sec_number,
			:enr_grade
		)";

		$statement = $connection->prepare($sql);

		$statement->execute([
			"enr_stud_cwid" => $enr_stud_cwid,
			"enr_cour_number" => $enr_cour_number,
			"enr_sec_number" => $enr_sec_number,
			"enr_grade" => $enr_grade
		]);
		
		header("Location: ../index.html");
	}
	catch(PDOException $e)
	{
		die($e->getMessage());
		//header("Location: ../error/error.html");
	}
?>



















