<?php
session_start();
require_once('Config/db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT s.*, 
                sc.id AS school_course_id,
                sc.tuition_fee,
                sc.max_tuition_fee,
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
          ORDER BY s.name";

$result = mysqli_query($con, $query);
$coursesQuery = "SELECT id, name FROM courses";
$coursesResult = mysqli_query($con, $coursesQuery);
$courses = [];
while ($row = mysqli_fetch_assoc($coursesResult)) {
    $courses[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schools List</title>
    <link rel="stylesheet" href="CSS/style7.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
</head>

<body>
    <header class="header" id="mainHeader">
        <button class="openbtn" onclick="toggleNav()">☰</button>
        <img src="Images/Lgoo2.png" class="logo" alt="Logo">
    </header>
    <div id="mySidenav" class="sidenav">
    <a href="AdminSchoolList.php" class="nav-link" onclick="setActiveLink(this)">Schools</a>
    <a href="AdminCourseList.php" class="nav-link" onclick="setActiveLink(this)">Courses</a>
    <a href="AdminQuestionList.php" class="nav-link" onclick="setActiveLink(this)">Questions in Career Test</a>
    <a href="AdminCourseBySchool.php" class="nav-link" onclick="setActiveLink(this)">School's Courses</a>
    <a href="logout.php" class="nav-link" onclick="setActiveLink(this)">Logout</a>
</div>

            <table class="courses-table">
                <thead>
                    <tr>
                        <th>School</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $schools = [];
                    while ($row = mysqli_fetch_assoc($result)) {
                        $school_id = htmlspecialchars($row['id']);
                        $school_name = htmlspecialchars($row['name']);
                        $logo = $row['Logo'] ? '<img src="data:image/jpeg;base64,' . base64_encode($row['Logo']) . '" alt="Logo" class="school-logo">' : '<span>No Logo</span>';

                        if (!isset($schools[$school_id])) {
                            $schools[$school_id] = [
                                'name' => $school_name,
                                'logo' => $logo,
                                'courses' => []
                            ];
                        }
                        if (!empty($row['course_name'])) {
                            $schools[$school_id]['courses'][] = [
                                'id' => $row['school_course_id'],
                                'name' => htmlspecialchars($row['course_name']),
                                'tuition_fee' => htmlspecialchars($row['tuition_fee'], 2),
                                'max_tuition_fee' => htmlspecialchars($row['max_tuition_fee'], 2)
                            ];
                        }
                    }

                    foreach ($schools as $id => $school) {
                        echo "<tr>";
                        echo "<td class='school-info'>" . $school['logo'] . $school['name'] . "</td>";
                        echo "<td><button class='more-btn' onclick='toggleDetails(this)'>See More</button></td>";
                        echo "</tr>";
                        echo '<tr class="details-row" style="display: none;">
                                <td colspan="2">
                                    <div class="courses-table">
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th>Program</th>
                                                    <th>Tuition Fee</th>
                                                    <th>Max Tuition Fee</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>';

                        foreach ($school['courses'] as $course) {
                            echo "<tr>
                                    <td>" . $course['name'] . "</td>
                                    <td>" . ($course['tuition_fee'] == '0.00' ? '' : $course['tuition_fee']) . "</td>
                                    <td>" . ($course['max_tuition_fee'] == '0.00' ? '' : $course['max_tuition_fee']) . "</td>  
                                    <td>
                                        <div style='display: flex; gap: 10px;'> 
                                            <button onclick='openUpdateCourseModal({$id}, {$course['id']}, \"" . addslashes($course['name']) . "\", {$course['tuition_fee']}, {$course['max_tuition_fee']})'>Update</button>
                                            <button onclick='deleteCourse({$id}, {$course['id']})'>Delete</button>
                                        </div>
                                    </td>
                                  </tr>";
                        }

                        echo "<tr>
                                <td colspan='4' style='text-align: center;'>
                                    <button onclick='openAddCourseModal($id)'>Add New Course</button>
                                </td>
                              </tr>";

                        echo '          </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>';
                    }
                    ?>
                </tbody>
            </table>

    <div id="addCourseModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeAddCourseModal()">&times;</span>
            <h2>Add New Course</h2>
            <form id="addCourseForm" method="POST" action="add_course_per_school.php">
                <input type="hidden" id="schoolId" name="school_id" value="">
                <label for="courseSelect">Select Course:</label>
                <select id="courseSelect" name="course_id" required>
                    <option value="">--Select a Course--</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?= htmlspecialchars($course['id']) ?>"><?= htmlspecialchars($course['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label for="tuitionFee">Tuition Fee:</label>
                <input type="number" id="tuitionFee" name="tuition_fee" required placeholder="Enter tuition fee">
                <label for="maxTuitionFee">Max Tuition Fee:</label>
                <input type="number" id="maxTuitionFee" name="max_tuition_fee" required
                    placeholder="Enter max tuition fee">
                <input type="submit" value="Add Course">
            </form>
        </div>
    </div>

    <div id="updateCourseModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeUpdateCourseModal()">&times;</span>
            <h2>Update Course</h2>
            <form id="updateCourseForm" method="POST" action="update_course_per_school.php">
                <input type="hidden" id="updateCourseSchoolId" name="school_id" value="">
                <input type="hidden" id="updateCourseId" name="course_id" value="">
                <label for="updateTuitionFee">Tuition Fee:</label>
                <input type="number" id="updateTuitionFee" name="tuition_fee" required placeholder="Update tuition fee">
                <label for="updateMaxTuitionFee">Max Tuition Fee:</label>
                <input type="number" id="updateMaxTuitionFee" name="max_tuition_fee" required
                    placeholder="Update max tuition fee">
                <input type="submit" value="Update Course">
            </form>
        </div>
    </div>

</body>
<script>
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

    function toggleNav() {
        const sidenav = document.getElementById("mySidenav");
        const header = document.getElementById("mainHeader");

        if (sidenav.style.left === "0px") {
            sidenav.style.left = "-250px";
            header.style.marginLeft = "0";
        } else {
            sidenav.style.left = "0px";
            header.style.marginLeft = "250px";
        }
    }

    function openAddCourseModal(schoolId) {
        document.getElementById("schoolId").value = schoolId;
        document.getElementById("addCourseModal").style.display = "block";
    }

    function closeAddCourseModal() {
        document.getElementById("addCourseModal").style.display = "none";
    }

    function openUpdateCourseModal(schoolId, courseId, courseName, tuitionFee, maxTuitionFee) {
        document.getElementById("updateCourseSchoolId").value = schoolId;
        document.getElementById("updateCourseId").value = courseId;
        document.getElementById("updateTuitionFee").value = tuitionFee;
        document.getElementById("updateMaxTuitionFee").value = maxTuitionFee;
        document.getElementById("updateCourseModal").style.display = "block";
    }

    function closeUpdateCourseModal() {
        document.getElementById("updateCourseModal").style.display = "none";
    }

    function deleteCourse(schoolId, courseId) {
        if (confirm("Are you sure you want to delete this course?")) {
            window.location.href = "delete_course_per_school.php?school_id=" + schoolId + "&course_id=" + courseId;
        }
    }

    $(document).ready(function () {
        $('#courseSelect').select2();
    });
</script>

</html>