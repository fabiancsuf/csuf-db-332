<?php


	require_once "../../database/database.php"; // Loads and executes this file once, Note: this establishes MySQL server to boot



	$stud_cwid = $_GET["stud_cwid"]; // Get post parameter:
										//	 *name: student_id(a parameter)

/*
	// Create SQL Query string
	$sql = "SELECT * FROM Students 				
				   WHERE stud_cwid = :stud_cwid";

	// Prep Statement(what is to be executed) with placeholders
	$statement = $pdo->prepare($sql);

	// Bind param and execute
	// Name of placehodler, what to insert in placeholder
	$statement->execute(["stud_cwid" => $stud_cwid]);

	// Retrieve row as associate array[map essentially
	$student = $statement->fetch(PDO::FETCH_ASSOC);	//if fails, return false or null
*/
	
?>


// Run this when php has already executed

<!DOCTYPE html>
<html>
<head>
	Search Results
</head>	
<body>
	<?php if ($student): ?>
		<h2>
			<?= htmlspecialchars($student["first_name"]) ?>
		</h2>
	<?php else: ?>
		<h2> Student Not Found </h2>
	<?php endif; ?>
</body>
</html>

















