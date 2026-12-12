
<?php
    require_once "../../database/database.php";

    try
    {
        $sql = "SELECT prof_ssn FROM Professors";

        $statement = $connection->prepare($sql);
        $statement->execute();

        $professors = $statement->fetchAll(PDO::FETCH_ASSOC);

        if(!$professors)
        {
            header("Location: ../error/error.html");
            exit;
        }

		$sql = "SELECT cour_number FROM Courses";
		$statement = $connection->prepare($sql);
		$statement->execute();

        $courses = $statement->fetchAll(PDO::FETCH_ASSOC);
		


		$sql = "SELECT sec_number FROM Sections";
		$statement = $connection->prepare($sql);
		$statement->execute();

        $sections = $statement->fetchAll(PDO::FETCH_ASSOC);
		

		
    }
    catch(PDOException $e)
    {
        header("Location: ../error/error.html");
        exit;
    }
?>

<!DOCTYPE html>
<html>

<head>
    <title>Professor Results</title>

    <link rel="stylesheet" href="../css/btn.css">
    <link rel="stylesheet" href="../css/index.css">
</head>

<body class="container">

    <a href="../index.html">
        <img class="logo" src="../images/logo.png" alt="UniDB-Logo">
    </a>

    <!-- PROFESSOR SEARCH -->
    <div class="component-container">

        <h2>PROFESSOR SEARCH</h2>

        <form action="prof_results.php" method="POST">

            <div>
                <label>PROFESSOR SSN</label>

                <select name="prof_ssn" required>

                    <?php foreach ($professors as $professor): ?>

                        <option value="<?= htmlspecialchars($professor["prof_ssn"]) ?>">
                            <?= htmlspecialchars($professor["prof_ssn"]) ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <button class="btn" type="submit">
                SEARCH PROFESSOR
            </button>

        </form>

    </div>


    <!-- SECTION SEARCH -->
    <div class="component-container">

        <h2>SECTION SEARCH</h2>

        <form action="prof_results.php" method="POST">

            <div>
               <label>COURSE NUMBER</label>
               
                   <select name="cour_number" required>
   
                       <?php foreach ($courses as $course): ?>
   
                           <option value="<?= htmlspecialchars($course["cour_number"]) ?>">
                               <?= htmlspecialchars($course["cour_number"]) ?>
                           </option>
   
                       <?php endforeach; ?>
   
                   </select>
            </div>

            <div>
               <label>SECTION NUMBER</label>
               
                    <select name="sec_number" required>
    
                        <?php foreach ($sections as $section): ?>
    
                            <option value="<?= htmlspecialchars($section["sec_number"]) ?>">
                                <?= htmlspecialchars($section["sec_number"]) ?>
                            </option>
    
                        <?php endforeach; ?>
    
                    </select>
            </div>

            <button class="btn" type="submit">
                SEARCH COURSE & SECTION
            </button>

        </form>

    </div>

</body>
</html>
