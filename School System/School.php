<?php
require_once('Config/db.php');

function getCourseIdByName($con, $courseName)
{
    $courseName = mysqli_real_escape_string($con, $courseName);
    $query = "SELECT id FROM courses WHERE name = '$courseName'";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row['id'];
    }
    return null;
}

if (isset($_GET['id'])) {
    $school_id = mysqli_real_escape_string($con, $_GET['id']);
    $query = "SELECT * FROM Schools WHERE id='$school_id'";
    $result = mysqli_query($con, $query);
    $courseQuery = "SELECT s.*, 
            sc.tuition_fee, 
            sc.Max_tuition_fee,
            c.name AS course_name, 
            beo.total_passers, 
            beo.total_examinees, 
            beo.overall_passing_rate
        FROM 
            schools s
        JOIN 
            school_courses sc ON s.id = sc.school_id 
        JOIN 
            courses c ON sc.course_id = c.id
        LEFT JOIN 
            board_exam_overall beo ON s.id = beo.school_id AND sc.course_id = beo.course_id 
        WHERE sc.school_id = '$school_id'";
    $courseResult = mysqli_query($con, $courseQuery);

    $examQuery = "
    SELECT beo.*, c.name AS course_name, beo.course_id 
    FROM board_exam_overall beo 
    JOIN courses c ON beo.course_id = c.id 
    WHERE beo.school_id = '$school_id'";
    $examResult = mysqli_query($con, $examQuery);

    $hasTuitionFee = false;
    if ($courseResult) {
        while ($courseRow = mysqli_fetch_assoc($courseResult)) {
            if ($courseRow['tuition_fee'] > 0) {
                $hasTuitionFee = true;
                break;
            }
        }
        mysqli_data_seek($courseResult, 0);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Calamba College Finder</title>
    <link rel="stylesheet" href="CSS/style3.css">
</head>

<body>
    <div class="loading-container">
        <div class="ring">
            <span></span>
            Loading
        </div>
    </div>
    <?php
    $logo = "Images/Lgoo2.png";
    $nav_links = [
        'Home' => 'index.php',
        'Course Test' => 'restart.php',
        'School List' => 'SchoolModule.php'
    ];

    $footer_logo = "Images/Logo2.png";
    ?>

    <header class="header" id="mainHeader">
        <a href="index.php" class="logo"><img src="<?php echo $logo; ?>" alt="Logo"></a>
        <nav class="navbar">
            <?php
            foreach ($nav_links as $title => $url) {
                $active = ($title == ' ') ? 'active' : '';
                echo "<a href='$url' class='$active'>$title</a>";
            }
            ?>
        </nav>
    </header>

    <?php
    while ($row = mysqli_fetch_assoc($result)) {
        echo '
        <img src="data:image/jpeg;base64,' . base64_encode($row['background']) . '" alt="' . htmlspecialchars($row['name']) . '" class="SchoolImage">
        <div class="schoolname-box">
            <img src="data:image/jpeg;base64,' . base64_encode($row['Logo']) . '" alt="' . htmlspecialchars($row['name']) . '">
            <h1>' . htmlspecialchars($row['name']) . '</h1>
        </div>
        <table class="school-table">
        <tr>
        <td class="schoolabout">
        <h1>About School/Overview</h1>
        <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Donec odio. Quisque volutpat mattis eros. Nullam
            malesuada erat ut turpis. Suspendisse urna nibh viverra non semper suscipit posuere a pede. <br>Donec nec
            justo eget felis facilisis fermentum. Aliquam porttitor mauris sit amet orci. Aenean dignissim pellentesque
            felis. Morbi in sem quis dui placerat ornare. Pellentesque odio nisi euismod in pharetra a ultricies in
            diam.Sed arcu. Cras consequat.Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Donec odio. Quisque volutpat mattis eros. Nullam
            malesuada erat ut turpis. Suspendisse urna nibh viverra non semper suscipit posuere a pede. <br>Donec nec
            justo eget felis facilisis fermentum. Aliquam porttitor mauris sit amet orci. Aenean dignissim pellentesque
            felis. Morbi in sem quis dui placerat ornare. Pellentesque odio nisi euismod in pharetra a ultricies in
            diam.Sed arcu. Cras consequat.</p>
    </td><td class="schoolinfo">
            <h1> Contact School</h1>';
        if (!empty($row['email'])) {
            echo '<div class="info"><img src="Images/mail.png" class="card-icon"><p>: ' . htmlspecialchars($row['email']) . '</p></div>';
        }
        if (!empty($row['contact'])) {
            echo '<div class="info"><img src="Images/telephone.png" class="card-icon"><p>: ' . htmlspecialchars($row['contact']) . '</p></div>';
        }
        if (!empty($row['Address'])) {
            echo '<div class="info"><img src="Images/LocationIcon.png" class="card-icon"><p>: ' . htmlspecialchars($row['Address']) . '</p></div>';
        }
        echo '</td></tr></table>';
    
    } ?>

    

    <div class="courses-table">
        <h1>Available Program</h1>
        <p style=" color: gray;font-size: 10px;">*This is based from Academic Year 2023-2024*</p>
        <table>
            <thead>
                <tr>
                    <th>Program</th>
                    <?php if ($hasTuitionFee) { ?>
                        <th>Tuition Range/Semester</th>
                    <?php } ?>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($courseResult) {
                    while ($courseRow = mysqli_fetch_assoc($courseResult)) {
                        $courseId = getCourseIdByName($con, $courseRow['course_name']);

                        echo '<tr>
                            <td>' . htmlspecialchars($courseRow['course_name']) . '</td>';
                        if ($hasTuitionFee) {
                            echo '<td>' . htmlspecialchars($courseRow['tuition_fee']) . '-'. htmlspecialchars($courseRow['Max_tuition_fee']) . '</td>';
                        }
                        echo '</tr>';
                    }
                }
                ?>
            </tbody>
        </table>
    </div>

    <?php


    if ($examResult && mysqli_num_rows($examResult) > 0) {
        echo '
            <div class="courses-table">
        <h1>Board Exam Overall Results</h1><table>
                <thead>
                    <tr>
                        <th>Program</th>
                        <th>Total Passers</th>
                        <th>Total Examinees</th>
                        <th>Overall Passing Rate (%)</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>';

                while ($examRow = mysqli_fetch_assoc($examResult)) {
                    $board = "SELECT * FROM Board_exam WHERE school_id='$school_id' AND course_id = '" . $examRow['course_id'] . "'";
                    $boardResult = mysqli_query($con, $board);
                    echo '<tr>
                        <td>' . htmlspecialchars($examRow['course_name']) . '</td>
                        <td>' . htmlspecialchars($examRow['total_passers']) . '</td>
                        <td>' . htmlspecialchars($examRow['total_examinees']) . '</td>
                        <td>' . number_format($examRow['overall_passing_rate'], 2) . '%</td>
                       <td><button class="more-btn" onclick="toggleDetails(this)" >See More</button></td>
                    </tr>';
                    echo '<tr class="details-row" style="display: none;">
                        <td colspan="5">
                            <div class="courses-table">
                                <table>';
                    if (mysqli_num_rows($boardResult) > 0) {
                        $BoardRow = mysqli_fetch_assoc($boardResult);
                        echo '<thead>
                            <tr>
                                <th>Exam Date</th>
                                <th>Total Passers</th>';
                        if ($BoardRow['conditional'] !== null) {
                            echo '<th>Conditional</th>';
                        }
                
                        echo '<th>Total Examinees</th>
                              <th>Passing Rate (%)</th>
                            </tr>
                        </thead>
                        <tbody>';
                        echo '<tr>
                            <td>' . htmlspecialchars($BoardRow['ExamDate']) . '</td>
                            <td>' . htmlspecialchars($BoardRow['passer']) . '</td>';
                
                        if ($BoardRow['conditional'] !== null) {
                            echo '<td>' . htmlspecialchars($BoardRow['conditional']) . '</td>';
                        }
                
                        echo '<td>' . htmlspecialchars($BoardRow['Examinees']) . '</td>
                            <td>' . number_format($BoardRow['passing_rate'], 2) . '%</td>
                        </tr>';
                
                        while ($BoardRow = mysqli_fetch_assoc($boardResult)) {
                            echo '<tr>
                                <td>' . htmlspecialchars($BoardRow['ExamDate']) . '</td>
                                <td>' . htmlspecialchars($BoardRow['passer']) . '</td>';
                
                            if ($BoardRow['conditional'] !== null) {
                                echo '<td>' . htmlspecialchars($BoardRow['conditional']) . '</td>';
                            }
                
                            echo '<td>' . htmlspecialchars($BoardRow['Examinees']) . '</td>
                                <td>' . number_format($BoardRow['passing_rate'], 2) . '%</td>
                            </tr>';
                        }
                
                        echo '</tbody></table>';
                    } else {
                        echo '<p>No board data available for this course.</p>';
                    }
                
                    echo '</div>
                        </td>
                    </tr>';
                }
                
                echo '</tbody>
                    </table>
                </div>';
            }                
    ?>
    </div>
    <script>
        function toggleDetails(button) {
            var detailsRow = button.closest('tr').nextElementSibling;
            if (detailsRow.style.display === "none") {
                detailsRow.style.display = "table-row";
                button.innerText = "Hide";
            } else {
                detailsRow.style.display = "none";
                button.innerText = "See More";
            }
        }
        document.addEventListener("DOMContentLoaded", function () {
            const loadingContainer = document.querySelector('.loading-container');
            setTimeout(() => {
                loadingContainer.style.display = 'none';
            }, 750);
        });
        let lastScrollTop = 0;
        window.addEventListener("scroll", function () {
            const header = document.getElementById("mainHeader");
            let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

            if (scrollTop > lastScrollTop) {
                header.style.top = "-250px";
            } else {
                header.style.top = "0";
            }
            lastScrollTop = scrollTop;
        });
    </script>

</body>
<footer class="section-background2 main-footer">
    <img src="<?php echo $footer_logo; ?>" alt="Footer Logo">
</footer>

</html>