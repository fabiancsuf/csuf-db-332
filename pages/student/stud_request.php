
<?php
    require_once "../../database/database.php";

    try
    {
        // ===================================
        // RETRIEVE COURSES
        // ===================================

        $sql = "SELECT cour_number FROM Courses";

        $statement = $connection->prepare($sql);
        $statement->execute();

        $courses = $statement->fetchAll(PDO::FETCH_ASSOC);


        // ===================================
        // RETRIEVE STUDENTS
        // ===================================

        $sql = "SELECT stud_cwid FROM Students";

        $statement = $connection->prepare($sql);
        $statement->execute();

        $students = $statement->fetchAll(PDO::FETCH_ASSOC);
        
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
    <title>UniDB Course & Student Search</title>

    <link rel="stylesheet" href="../css/btn.css">
    <link rel="stylesheet" href="../css/index.css">
</head>

<body class="container">

    <!-- =================================== -->
    <!-- HOMEPAGE LOGO                       -->
    <!-- =================================== -->

    <a href="../index.html">
        <img class="logo" src="../images/logo.png" alt="UniDB-Logo">
    </a>


    <!-- =================================== -->
    <!-- A. COURSE SECTION SEARCH            -->
    <!-- =================================== -->

    <div class="component-container">

        <h2>COURSE SECTION SEARCH</h2>

        <form action="stud_results.php" method="POST">

            <div>
                <label>COURSE NUMBER</label>

                <select name="cour_number" required>

                    <?php foreach($courses as $course): ?>

                        <option value="<?= htmlspecialchars($course["cour_number"]) ?>">
                            <?= htmlspecialchars($course["cour_number"]) ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <button class="btn" type="submit">
                SEARCH COURSE
            </button>

        </form>

    </div>


    <!-- =================================== -->
    <!-- B. STUDENT COURSE SEARCH            -->
    <!-- =================================== -->

    <div class="component-container">

        <h2>STUDENT COURSE SEARCH</h2>

        <form action="stud_results.php" method="POST">

            <div>
                <label>STUDENT CWID</label>

                <select name="stud_cwid" required>

                    <?php foreach($students as $student): ?>

                        <option value="<?= htmlspecialchars($student["stud_cwid"]) ?>">
                            <?= htmlspecialchars($student["stud_cwid"]) ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <button class="btn" type="submit">
                SEARCH STUDENT
            </button>

        </form>

    </div>
</body>
</html>
