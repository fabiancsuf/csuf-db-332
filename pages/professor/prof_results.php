
<?php
    require_once "../../database/database.php";

    try
    {
        // Retrieve POST parameters
        $prof_ssn = $_POST["prof_ssn"] ?? "";
        $sec_number = $_POST["sec_number"] ?? "";
        $cour_number = $_POST["cour_number"] ?? "";

        if(!empty($prof_ssn)) // Professor Search
        {
            $sql = "SELECT
                        Professors.prof_ssn,
                        Professors.prof_title,
                        Sections.sec_class_room,
                        Sections.sec_meet_days,
                        Sections.sec_start_time,
                        Sections.sec_end_time
                    FROM Professors
                    INNER JOIN Sections
                        ON Professors.prof_ssn = Sections.sec_prof_ssn
                    WHERE Professors.prof_ssn = :prof_ssn";

            $statement = $connection->prepare($sql);

            $statement->execute([
                "prof_ssn" => $prof_ssn
            ]);

            $sections = $statement->fetchAll(PDO::FETCH_ASSOC);
        }
        else if(!empty($sec_number) && !empty($cour_number)) // Grade Search
        {
            $sql = "SELECT
                        Enrollments.enr_grade,
                        COUNT(Enrollments.enr_grade) AS Grade_Count
                    FROM Enrollment AS Enrollments
                    INNER JOIN Courses
                        ON Courses.cour_number = Enrollments.enr_cour_number
                    WHERE Courses.cour_number = :cour_number
                    AND Enrollments.enr_sec_number = :sec_number
                    GROUP BY Enrollments.enr_grade";

            $statement = $connection->prepare($sql);

            $statement->execute([
                "cour_number" => $cour_number,
                "sec_number" => $sec_number
            ]);

            $grades = $statement->fetchAll(PDO::FETCH_ASSOC);
        }
        else	// ERROR
        {
      
            header("Location: ../error/error.html");
            exit;
        }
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
    <title>UniDB Results</title>
    <link rel="stylesheet" href="../css/index.css">
</head>

<body class="container">

    <!-- HOMEPAGE LOGO -->

    <a href="../index.html">
        <img class="logo" src="../images/logo.png" alt="UniDB-Logo">
    </a>


    <!-- =================================== -->
    <!-- PROFESSOR RESULTS TABLE             -->
    <!-- =================================== -->

    <?php if(isset($sections)): ?>

        <div class="component-container results-container">

            <h2>PROFESSOR SECTIONS</h2>

            <table>
                <thead>
                    <tr>
                        <th>PROFESSOR SSN</th>
                        <th>TITLE</th>
                        <th>CLASSROOM</th>
                        <th>MEETING DAYS</th>
                        <th>START TIME</th>
                        <th>END TIME</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if(empty($sections)): ?>

                        <tr>
                            <td colspan="6">No sections found.</td>
                        </tr>

                    <?php else: ?>

                        <?php foreach($sections as $section): ?>

                            <tr>
                                <td><?= htmlspecialchars($section["prof_ssn"]) ?></td>
                                <td><?= htmlspecialchars($section["prof_title"]) ?></td>
                                <td><?= htmlspecialchars($section["sec_class_room"]) ?></td>
                                <td><?= htmlspecialchars($section["sec_meet_days"]) ?></td>
                                <td><?= htmlspecialchars($section["sec_start_time"]) ?></td>
                                <td><?= htmlspecialchars($section["sec_end_time"]) ?></td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>

    <?php endif; ?>


    <!-- =================================== -->
    <!-- SECTION GRADE RESULTS TABLE         -->
    <!-- =================================== -->

    <?php if(isset($grades)): ?>

        <div class="component-container results-container">

            <h2>SECTION GRADE DISTRIBUTION</h2>

            <table>
                <thead>
                    <tr>
                        <th>GRADE</th>
                        <th>GRADE COUNT</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if(empty($grades)): ?>

                        <tr>
                            <td colspan="2">No grades found.</td>
                        </tr>

                    <?php else: ?>

                        <?php foreach($grades as $grade): ?>

                            <tr>
                                <td><?= htmlspecialchars($grade["enr_grade"] ?? "Ungraded") ?></td>
                                <td><?= htmlspecialchars($grade["Grade_Count"]) ?></td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>

    <?php endif; ?>

</body>
</html>
