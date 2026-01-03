<?php
session_start();
require_once('Config/db.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT * FROM courses";
$result = mysqli_query($con, $query);

if (!$result) {
    die("Database query failed: " . mysqli_error($con));
}

$category_query = "SELECT DISTINCT category FROM courses";
$category_result = mysqli_query($con, $category_query);
$categories = [];
if ($category_result) {
    while ($row = mysqli_fetch_assoc($category_result)) {
        $categories[] = $row['category'];
    }
}

$max_id_query = "SELECT COALESCE(MAX(id), 0) AS max_id FROM courses";
$max_id_result = mysqli_query($con, $max_id_query);
$max_id_row = mysqli_fetch_assoc($max_id_result);
$next_id = $max_id_row['max_id'] + 1;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses List</title>
    <link rel="stylesheet" href="CSS/style7.css">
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


        <div id="addCourseModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeAddModal()">&times;</span>
                <h2>Add New Course</h2>
                <form action="add_course.php" method="POST">
                    <label for="id">Course ID:</label>
                    <input type="text" id="id" name="id" value="<?php echo htmlspecialchars($next_id); ?>" readonly><br>

                    <label for="name">Course Name:</label>
                    <input type="text" id="name" name="name" required><br>

                    <label for="category">Category:</label>
                    <select id="category" name="category" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo htmlspecialchars($category); ?>">
                                <?php echo htmlspecialchars($category); ?>
                            </option>
                        <?php endforeach; ?>
                    </select><br>

                    <label for="description">Description:</label>
                    <textarea id="description" name="description" class="adddescription"></textarea><br>

                    <input type="submit" value="Add Course">
                </form>
            </div>
        </div>

        <div id="updateCourseModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeUpdateModal()">&times;</span>
                <h2>Update Course</h2>
                <form id="updateCourseForm" action="update_course.php?id=" method="POST">
                    <label for="update_id">Course ID:</label>
                    <input type="text" id="update_id" name="id" readonly><br>

                    <label for="update_name">Course Name:</label>
                    <input type="text" id="update_name" name="name"><br>

                    <label for="update_category">Category:</label>
                    <select id="update_category" name="category" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo htmlspecialchars($category); ?>">
                                <?php echo htmlspecialchars($category); ?>
                            </option>
                        <?php endforeach; ?>
                    </select><br>

                    <label for="update_description">Description:</label>
                    <textarea id="update_description" name="description" class="adddescription"></textarea><br>

                    <input type="submit" value="Update Course">
                </form>
            </div>
        </div>

            <table class="courses-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['category']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Description']) . "</td>";
                        echo "<td>
                        <div style='display: flex; gap: 10px;'> 
                            <button onclick=\"openUpdateModal(" . htmlspecialchars($row['id']) . ", '" . addslashes(htmlspecialchars($row['name'])) . "', '" . addslashes(htmlspecialchars($row['category'])) . "', '" . addslashes(htmlspecialchars($row['Description'])) . "')\">Update</button>
                            <a href='delete_course.php?id=" . htmlspecialchars($row['id']) . "' onclick='return confirmDelete();'>
                                <button>Delete</button>
                            </a>
                        </div>
                        </td>";
                        echo "</tr>";
                    }
                    ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">
                            <button onclick="openAddModal()">Add New Course</button>
                        </td>
                    </tr>
                </tbody>
            </table>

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
    function toggleNav() {
        const sidenav = document.getElementById("mySidenav");
        const header = document.getElementById("mainHeader");

        if (sidenav.style.left === "0px") {
            sidenav.style.left = "-250px";
            document.querySelector('.main').style.marginLeft = "50px";
            header.style.marginLeft = "0";
        } else {
            sidenav.style.left = "0px";
            document.querySelector('.main').style.marginLeft = "250px";
            header.style.marginLeft = "250px";
        }
    }
    function openAddModal() {
        document.getElementById('addCourseModal').style.display = "block";
    }

    function closeAddModal() {
        document.getElementById('addCourseModal').style.display = "none";
    }

    function openUpdateModal(id, name, category, description) {
        document.getElementById('update_id').value = id;
        document.getElementById('updateCourseForm').action = `update_course.php?id=${id}`;
        document.getElementById('update_name').value = name;
        document.getElementById('update_category').value = category;
        document.getElementById('update_description').value = description;
        document.getElementById('updateCourseModal').style.display = "block";
    }


    function closeUpdateModal() {
        document.getElementById('updateCourseModal').style.display = "none";
    }

    function confirmDelete() {
        return confirm('Are you sure you want to delete this course?');
    }

    window.onclick = function (event) {
        if (event.target == document.getElementById('addCourseModal')) {
            closeAddModal();
        }
        if (event.target == document.getElementById('updateCourseModal')) {
            closeUpdateModal();
        }
    }
</script>

</html>