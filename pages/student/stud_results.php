
<?php
    require_once "../../database/database.php";

    try
    {
        // ===================================
        // RETRIEVE POST PARAMETERS
        // ===================================

        $cour_number = $_POST["cour_number"] ?? "";
        $stud_cwid = $_POST["stud_cwid"] ?? "";


        // ===================================
        // A. COURSE NUMBER SEARCH
        // ===================================

        if(!empty($cour_number))
        {
            $sql = "SELECT
                        Sections.sec_number,
                        Sections.sec_class_room,
                        Sections.sec_meet_days,
                        Sections.sec_start_time,
                        Sections.sec_end_time,
                        COUNT(Enrollments.enr_stud_cwid) AS Student_Count

                    FROM Sections

                    LEFT JOIN Enrollment AS Enrollments
                        ON Sections.sec_cour_number = Enrollments.enr_cour_number
                        AND Sections.sec_number = Enrollments.enr_sec_number

                    WHERE Sections.sec_cour_number = :cour_number

                    GROUP BY
                        Sections.sec_number,
                        Sections.sec_class_room,
                        Sections.sec_meet_days,
                        Sections.sec_start_time,
                        Sections.sec_end_time";

            $statement = $connection->prepare($sql);

            $statement->execute([
                "cour_number" => $cour_number
            ]);

            $sections = $statement->fetchAll(PDO::FETCH_ASSOC);
        }


        // ===================================
        // B. STUDENT CWID SEARCH
        // ===================================

        else if(!empty($stud_cwid))
        {
            $sql = "SELECT
                        Students.stud_cwid,
                        Courses.cour_number,
                        Courses.cour_title,
                        Enrollments.enr_sec_number,
                        Enrollments.enr_grade

                    FROM Students

                    INNER JOIN Enrollment AS Enrollments
                        ON Students.stud_cwid = Enrollments.enr_stud_cwid

                    INNER JOIN Courses
                        ON Enrollments.enr_cour_number = Courses.cour_number

                    WHERE Students.stud_cwid = :stud_cwid";

            $statement = $connection->prepare($sql);

            $statement->execute([
                "stud_cwid" => $stud_cwid
            ]);

            $student_courses = $statement->fetchAll(PDO::FETCH_ASSOC);
        }
        else
        {
        	die($e->getMessage());
          //  header("Location: ../error/error.html");
            exit;
        }
    }
    catch(PDOException $e)
    {
    	die($e->getMessage());
       // header("Location: ../error/error.html");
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


    <?php if(isset($sections)): ?>

        <div class="component-container results-container">

            <h2>COURSE SECTIONS</h2>

            <table>

                <thead>
                    <tr>
                        <th>SECTION NUMBER</th>
                        <th>CLASSROOM</th>
                        <th>MEETING DAYS</th>
                        <th>START TIME</th>
                        <th>END TIME</th>
                        <th>STUDENTS ENROLLED</th>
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
                                <td><?= htmlspecialchars($section["sec_number"]) ?></td>

                                <td><?= htmlspecialchars($section["sec_class_room"]) ?></td>

                                <td><?= htmlspecialchars($section["sec_meet_days"]) ?></td>

                                <td><?= htmlspecialchars($section["sec_start_time"]) ?></td>

                                <td><?= htmlspecialchars($section["sec_end_time"]) ?></td>

                                <td><?= htmlspecialchars($section["Student_Count"]) ?></td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

    <?php if(isset($student_courses)): ?>

        <div class="component-container results-container">

            <h2>STUDENT COURSE HISTORY</h2>

            <table>

                <thead>
                    <tr>
                        <th>STUDENT CWID</th>
                        <th>COURSE NUMBER</th>
                        <th>COURSE TITLE</th>
                        <th>SECTION NUMBER</th>
                        <th>GRADE</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if(empty($student_courses)): ?>

                        <tr>
                            <td colspan="5">No courses found.</td>
                        </tr>

                    <?php else: ?>

                        <?php foreach($student_courses as $course): ?>

                            <tr>
                                <td><?= htmlspecialchars($course["stud_cwid"]) ?></td>

                                <td><?= htmlspecialchars($course["cour_number"]) ?></td>

                                <td><?= htmlspecialchars($course["cour_title"]) ?></td>

                                <td><?= htmlspecialchars($course["enr_sec_number"]) ?></td>

                                <td><?= htmlspecialchars($course["enr_grade"] ?? "Ungraded") ?></td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</body>
</html>
