<?php
session_start();
require_once('Config/db.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$query = "SELECT * FROM schools";
$result = mysqli_query($con, $query);

if (!$result) {
    die("Database query failed: " . mysqli_error($con));
}

$max_id_query = "SELECT COALESCE(MAX(id), 0) AS max_id FROM schools";
$max_id_result = mysqli_query($con, $max_id_query);
$max_id_row = mysqli_fetch_assoc($max_id_result);
$next_id = $max_id_row['max_id'] + 1;

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schools List</title>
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



    <div id="addSchoolModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeAddModal()">&times;</span>
            <h2>Add New School</h2>
            <form action="add_school.php" method="POST" enctype="multipart/form-data">
                <label for="id">School ID:</label>
                <input type="text" id="id" name="id" value="<?php echo htmlspecialchars($next_id); ?>" readonly><br>

                <label for="name">School Name:</label>
                <input type="text" id="name" name="name" required><br>

                <label for="schoolcode">School Code:</label>
                <input type="text" id="schoolcode" name="schoolcode"><br>

                <label for="address">Address:</label>
                <input type="text" id="address" name="address"><br>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email"><br>

                <label for="contact">Contact:</label>
                <input type="text" id="contact" name="contact"><br>

                <label for="logo">Logo:</label>
                <input type="file" id="logo" name="logo" accept="image/*"><br>

                <label for="background">Background:</label>
                <input type="file" id="background" name="background" accept="image/*"><br>

                <input type="submit" value="Add School">
            </form>
        </div>
    </div>

    <div id="updateSchoolModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeUpdateModal()">&times;</span>
            <h2>Update School</h2>
            <form id="updateSchoolForm" action="update_school.php?id=" method="POST" enctype="multipart/form-data">
                <label for="update_id">School ID:</label>
                <input type="text" id="update_id" name="id" readonly><br>

                <label for="update_name">School Name:</label>
                <input type="text" id="update_name" name="name"><br>

                <label for="update_schoolcode">School Code:</label>
                <input type="text" id="update_schoolcode" name="schoolcode"><br>

                <label for="update_address">Address:</label>
                <input type="text" id="update_address" name="address"><br>

                <label for="update_email">Email:</label>
                <input type="email" id="update_email" name="email"><br>

                <label for="update_contact">Contact:</label>
                <input type="text" id="update_contact" name="contact"><br>

                <label for="update_logo">Current Logo:</label>
                <div id="update_logo_display"></div>
                <label for="update_logo">New Logo:</label>
                <input type="file" id="update_logo" name="logo" accept="image/*"><br>

                <label for="update_background">Current Background:</label>
                <div id="update_background_display"></div>
                <label for="update_background">New Background:</label>
                <input type="file" id="update_background" name="background" accept="dimage/*"><br>

                <input type="submit" value="Update School">
            </form>
        </div>
    </div>

    <table class="courses-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>School Code</th>
                <th>Address</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Logo</th>
                <th>Background</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['schoolcode']) . "</td>";
                echo "<td>" . htmlspecialchars($row['Address']) . "</td>";
                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                echo "<td>" . htmlspecialchars($row['contact']) . "</td>";
                echo "<td>";
                if ($row['Logo']) {
                    echo '<img src="data:image/jpeg;base64,' . base64_encode($row['Logo']) . '" alt="Logo" style="width:50px;height:50px;">';
                }
                echo "</td>";
                echo "<td>";
                if ($row['background']) {
                    echo '<img src="data:image/jpeg;base64,' . base64_encode($row['background']) . '" alt="Background" style="width:50px;height:50px;">';
                }
                echo "</td>";
                echo "<td>
                        <div style='display: flex; gap: 10px;'>
                            <button onclick=\"openUpdateModal(" . htmlspecialchars($row['id']) . ", '" . htmlspecialchars($row['name']) . "', '" . htmlspecialchars($row['schoolcode']) . "', '" . htmlspecialchars($row['Address']) . "', '" . htmlspecialchars($row['email']) . "', '" . htmlspecialchars($row['contact']) . "', '" . base64_encode($row['Logo']) . "', '" . base64_encode($row['background']) . "')\">Update</button>
                            <a href='delete_school.php?id=" . htmlspecialchars($row['id']) . "' onclick='return confirmDelete();'>
                                <button>Delete</button>
                            </a>
                        </div>
                        </td>";
                echo "</tr>";
            }
            ?>
            <tr>
                <td colspan="9" style="text-align: center;">
                    <button onclick="openAddModal()">Add New School</button>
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
        document.getElementById('addSchoolModal').style.display = "block";
    }

    function closeAddModal() {
        document.getElementById('addSchoolModal').style.display = "none";
    }

    function openUpdateModal(id, name, schoolcode, address, email, contact, logo, background) {
        document.getElementById('update_id').value = id;
        document.getElementById('updateSchoolForm').action = `update_school.php?id=${id}`;
        document.getElementById('update_name').value = name;
        document.getElementById('update_schoolcode').value = schoolcode;
        document.getElementById('update_address').value = address;
        document.getElementById('update_email').value = email;
        document.getElementById('update_contact').value = contact;
        document.getElementById('update_logo_display').innerHTML = `<img src="data:image/jpeg;base64,${logo}" style="width:50px;height:50px; " alt="No Logo">`;
        document.getElementById('update_background_display').innerHTML = `<img src="data:image/jpeg;base64,${background}" style="width:50px;height:50px; " alt="No Background">`;
        document.getElementById('updateSchoolModal').style.display = "block";
    }

    function closeUpdateModal() {
        document.getElementById('updateSchoolModal').style.display = "none";
    }

    function confirmDelete() {
        return confirm('Are you sure you want to delete this school?');
    }

    window.onclick = function (event) {
        if (event.target == document.getElementById('addSchoolModal')) {
            closeAddModal();
        }
        if (event.target == document.getElementById('updateSchoolModal')) {
            closeUpdateModal();
        }
    }
</script>

</html>