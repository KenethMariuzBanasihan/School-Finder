<?php
require_once('Config/db.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calamba College Finder</title>
    <link rel="stylesheet" href="CSS/style2.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
</head>

<body>
    <?php
    $logo = "Images/Lgoo2.png";
    $nav_links = [
        'Home' => 'index.php',
        'Course Test' => 'restart.php',
        'School List' => 'SchoolModule.php'
    ];
    $footer_logo = "Images/Logo2.png";

    $search = isset($_POST['search']) ? mysqli_real_escape_string($con, $_POST['search']) : '';
    $order = isset($_POST['order']) ? $_POST['order'] : '';
    $courses_filter = isset($_POST['courses']) ? $_POST['courses'] : [];

    $min_price = isset($_POST['min_price']) ? (float) $_POST['min_price'] : '';
    $max_price = isset($_POST['max_price']) ? (float) $_POST['max_price'] : '';

    if (isset($_POST['reset'])) {
        $search = '';
        $order = '';
        $courses_filter = [];
        $min_price = '';
        $max_price = '';
    }
    ?>

    <header class="header" id="mainHeader">
        <a href="index.php" class="logo"><img src="<?php echo $logo; ?>" alt="Logo"></a>
        <nav class="navbar">
            <?php
            foreach ($nav_links as $title => $url) {
                $active = ($title == 'School List') ? 'active' : '';
                echo "<a href='$url' class='$active'>$title</a>";
            }
            ?>
        </nav>
    </header>

    <div class="container">
        <section class="leftsidebar">
            <h1>Filter Option</h1>
            <div>
                <form method="post" id="filterForm">
                    <div>
                        <input type="text" novalidate placeholder="Search School Name" name="search"
                            class="input-filter" value="<?php echo htmlspecialchars($search); ?>"
                            onkeyup="this.form.submit()">

                        <div class="dropdown-multi-select">
                            <select id="courses" name="courses[]" multiple class="dropdown">
                                <?php
                                $courses_query = "SELECT * FROM courses";
                                $courses_result = mysqli_query($con, $courses_query);

                                if ($courses_result) {
                                    while ($course = mysqli_fetch_assoc($courses_result)) {
                                        $cut_course_name = preg_replace('/^(Bachelor of Science in|Bachelor of Arts in|Bachelor of )\s*/i', '', $course['name']);
                                        echo '<option value="' . $course['id'] . '" ' . (in_array($course['id'], $courses_filter) ? 'selected' : '') . '>' . htmlspecialchars($cut_course_name) . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <h1>Sort By </h1>

                        <select name="order" class="input-filter" onchange="this.form.submit()">
                            <option value="" <?php echo ($order === '' ? 'selected' : ''); ?>>Select Order</option>
                            <option value="ASC" <?php echo ($order === 'ASC' ? 'selected' : ''); ?>>Name (A-Z)</option>
                            <option value="DESC" <?php echo ($order === 'DESC' ? 'selected' : ''); ?>>Name (Z-A)</option>
                            <option value="PRICE_ASC" <?php echo ($order === 'PRICE_ASC' ? 'selected' : ''); ?>>Price (Low
                                to High)</option>
                            <option value="PRICE_DESC" <?php echo ($order === 'PRICE_DESC' ? 'selected' : ''); ?>>Price
                                (High to Low)</option>
                            <option value="PASSING_RATE_DESC" <?php echo ($order === 'PASSING_RATE_DESC' ? 'selected' : ''); ?>>Ranking/Passing Rate</option>
                        </select>
                        <div id="passingRateNotice" style="display: none;" class="notice">
                            <p style=" color: gray;font-size: 10px;">Notice: The passing rate is based on the results
                                from the last 2-3 board exams.</p>
                        </div>
                        <h1>Tuition Fee range</h1>
                        <div class="price-range">
                            <input type="number" name="min_price" id="min_price" min="0" class="input-filter2"
                                value="<?php echo htmlspecialchars($min_price); ?>" placeholder="Min Price">
                            <h1>-</h1>
                            <input type="number" name="max_price" id="max_price" min="0" class="input-filter2"
                                value="<?php echo htmlspecialchars($max_price); ?>" placeholder="Max Price">
                        </div>

                        <div class="btn-container">
                            <button name="submit" class="btn-filter" id="applyFilterBtn" disabled>Apply Filter</button>
                            <button name="reset" class="btn-filter">Reset</button>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        <section class="main-content">
            <div class="school-container">
                <?php
                $filters_applied = isset($_POST['submit']);
                $whereClauses = [];
                if (!empty($search)) {
                    $whereClauses[] = "(s.name LIKE '%$search%' OR s.schoolcode LIKE '%$search%')";
                }
                $filters_applied2 = !empty($courses_filter) || ($min_price !== '' && $min_price > 0) || ($max_price !== '' && $max_price > 0);
                if ($filters_applied && $filters_applied2) {
                    if (!empty($courses_filter)) {
                        $course_ids = implode(',', array_map('intval', $courses_filter));
                        $whereClauses[] = "sc.course_id IN ($course_ids)";
                    }
                    if ($min_price !== '' && $min_price > 0) {
                        $whereClauses[] = "sc.tuition_fee >= $min_price";
                    }
                    if ($max_price !== '' && $max_price > 0) {
                        $whereClauses[] = "sc.tuition_fee <= $max_price";
                    }
                    $whereQuery = implode(' AND ', $whereClauses);
                    $sql = "SELECT s.*, 
                        sc.tuition_fee, 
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
                    WHERE $whereQuery";
                } elseif (!empty($search)) {
                    $whereQuery = implode(' AND ', $whereClauses);
                    if ($order === 'PASSING_RATE_DESC') {
                        $sql = "SELECT DISTINCT s.*, 
                        sc.tuition_fee, 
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
                    WHERE $whereQuery";
                    } else {
                        $sql = "SELECT DISTINCT s.* FROM schools s WHERE $whereQuery";
                    }
                } elseif (!empty($order) && $order === 'PASSING_RATE_DESC') {
                    $sql = "SELECT s.*, 
                sc.tuition_fee, 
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
                board_exam_overall beo ON s.id = beo.school_id AND sc.course_id = beo.course_id";
                } else {
                    $sql = "SELECT DISTINCT s.* FROM schools s";
                }
                if ($order === 'ASC') {
                    $sql .= " ORDER BY s.name ASC";
                } elseif ($order === 'DESC') {
                    $sql .= " ORDER BY s.name DESC";
                } elseif ($order === 'PRICE_ASC') {
                    $sql .= " ORDER BY sc.tuition_fee ASC";
                } elseif ($order === 'PRICE_DESC') {
                    $sql .= " ORDER BY sc.tuition_fee DESC";
                } elseif ($order === 'PASSING_RATE_DESC') {
                    $sql .= " ORDER BY beo.overall_passing_rate DESC";
                }

                $result = mysqli_query($con, $sql);

                if ($result) {
                    $headingParts = [];
                    if (!empty($search)) {
                        $headingParts[] = "Search Results for '$search'";
                    }
                    if (!empty($courses_filter)) {
                        $courses_names = [];
                        foreach ($courses_filter as $course_id) {
                            $course_query = "SELECT name FROM courses WHERE id = " . intval($course_id);
                            $course_result = mysqli_query($con, $course_query);
                            if ($course_result) {
                                while ($course_row = mysqli_fetch_assoc($course_result)) {
                                    $courses_names[] = htmlspecialchars($course_row['name']);
                                }
                            }
                        }
                        if (!empty($courses_names)) {
                            $headingParts[] = "Courses: " . implode(', ', $courses_names);
                        }
                    }
                    if ($min_price > 0 || $max_price > 0) {
                        $headingParts[] = "Tuition Fee Range: " .
                            ($min_price > 0 ? "Php " . number_format($min_price, 2) : "0") .
                            " - " .
                            ($max_price > 0 ? "Php " . number_format($max_price, 2) : " ");
                    }
                    $results_heading = empty($headingParts) ? 'All Schools' : implode(' | ', $headingParts);

                    echo '<div class="upperbar">
                    
                        <h1 class="results-heading">' . $results_heading . '</h1>
                        
                    </div>';

                    echo '
                        <div class="cards-wrapper">
                    ';

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<div class="school-card block">
                                <div class="card">
                                    <img src="data:image/jpeg;base64,' . base64_encode($row['Logo']) . '" alt="' . htmlspecialchars($row['name']) . '" class="school-img">
                                    <div class="card-content">
                                        <h3>' . htmlspecialchars($row['name']) . '</h3>';
                            $onlySorting = ($order !== '' && $order !== 'PASSING_RATE_DESC' && empty($search) && empty($courses_filter) && $min_price <= 0 && $max_price <= 0);
                            if ($onlySorting) {
                                if (!empty($row['email'])) {
                                    echo '<div class="info"><img src="Images/mail.png" class="card-icon"><p>: ' . htmlspecialchars($row['email']) . '</p></div>';
                                }
                                if (!empty($row['contact'])) {
                                    echo '<div class="info"><img src="Images/telephone.png" class="card-icon"><p>: ' . htmlspecialchars($row['contact']) . '</p></div>';
                                }
                                if (!empty($row['Address'])) {
                                    echo '<div class="info"><img src="Images/LocationIcon.png" class="card-icon"><p>: ' . htmlspecialchars($row['Address']) . '</p></div>';
                                }
                            } elseif ($order === 'PASSING_RATE_DESC') {
                                if (!empty($row['course_name'])) {
                                    echo '<div class="info"><h4>' . htmlspecialchars($row['course_name']) . '</h4></div>';
                                }
                                if ($filters_applied && $row['tuition_fee'] > 0) {
                                    echo '<div class="info"><h4>Tuition Fee: Php ' . number_format($row['tuition_fee'], 2) . '</h4></div>';
                                }
                                if (!empty($row['overall_passing_rate']) && $row['overall_passing_rate'] != 0) {
                                    echo '<div class="info"><h4>Board Examination Passing Rate: ' . number_format($row['overall_passing_rate']) . '%</h4></div>';
                                }
                                if (!empty($row['email'])) {
                                    echo '<div class="info"><img src="Images/mail.png" class="card-icon"><p>: ' . htmlspecialchars($row['email']) . '</p></div>';
                                }
                                if (!empty($row['contact'])) {
                                    echo '<div class="info"><img src="Images/telephone.png" class="card-icon"><p>: ' . htmlspecialchars($row['contact']) . '</p></div>';
                                }
                                if (!empty($row['Address'])) {
                                    echo '<div class="info"><img src="Images/LocationIcon.png" class="card-icon"><p>: ' . htmlspecialchars($row['Address']) . '</p></div>';
                                }

                            } elseif (!empty($search) && empty($courses_filter) && $min_price == 0 && $max_price == 0) {
                                if (!empty($row['email'])) {
                                    echo '<div class="info"><img src="Images/mail.png" class="card-icon"><p>: ' . htmlspecialchars($row['email']) . '</p></div>';
                                }
                                if (!empty($row['contact'])) {
                                    echo '<div class="info"><img src="Images/telephone.png" class="card-icon"><p>: ' . htmlspecialchars($row['contact']) . '</p></div>';
                                }
                                if (!empty($row['Address'])) {
                                    echo '<div class="info"><img src="Images/LocationIcon.png" class="card-icon"><p>: ' . htmlspecialchars($row['Address']) . '</p></div>';
                                }
                            } else {
                                if (!empty($row['course_name'])) {
                                    echo '<div class="info"><h4>' . htmlspecialchars($row['course_name']) . '</h4></div>';
                                }
                                if ($filters_applied && $row['tuition_fee'] > 0) {
                                    echo '<div class="info"><h4>Tuition Fee: Php ' . number_format($row['tuition_fee'], 2) . '</h4></div>';
                                }
                                if (!empty($row['overall_passing_rate']) && $row['overall_passing_rate'] != 0) {
                                    echo '<div class="info"><h4>Board Examination Passing Rate: ' . number_format($row['overall_passing_rate']) . '%</h4></div>';
                                }
                                if (!empty($row['email'])) {
                                    echo '<div class="info"><img src="Images/mail.png" class="card-icon"><p>: ' . htmlspecialchars($row['email']) . '</p></div>';
                                }
                                if (!empty($row['contact'])) {
                                    echo '<div class="info"><img src="Images/telephone.png" class="card-icon"><p>: ' . htmlspecialchars($row['contact']) . '</p></div>';
                                }
                                if (!empty($row['Address'])) {
                                    echo '<div class="info"><img src="Images/LocationIcon.png" class="card-icon"><p>: ' . htmlspecialchars($row['Address']) . '</p></div>';
                                }
                            }

                            echo '<div class="bottombar"><a href="School.php?id=' . htmlspecialchars($row['id']) . '" class="btn">Read More</a></div>
                                </div>
                            </div>
                        </div>';
                        }
                    } else {
                        echo '<p>No schools found matching your criteria.</p>';
                    }
                }
                ?>

            </div>
        </section>
    </div>

    <script src="JS/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.js"></script>
    <script>
        let lastScrollTop = 0;

        window.addEventListener('scroll', function () {
            let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            const header = document.getElementById('mainHeader');
            if (scrollTop > lastScrollTop) {
                header.style.top = "-250px";
            } else {
                header.style.top = "0";
            }
            lastScrollTop = scrollTop;
        });
        const choices = new Choices('#courses', {
            removeItemButton: true,
            searchEnabled: true,
            placeholder: true,
            placeholderValue: 'Choose course(s)'
        });
        const searchInput = document.querySelector('input[name="search"]');
        const minPriceInput = document.querySelector('input[name="min_price"]');
        const maxPriceInput = document.querySelector('input[name="max_price"]');
        const coursesSelect = document.getElementById('courses');
        const orderSelect = document.querySelector('select[name="order"]');
        const applyFilterBtn = document.getElementById('applyFilterBtn');

        function checkFilters() {
            const searchValue = searchInput.value.trim();
            const minPriceValue = parseFloat(minPriceInput.value);
            const maxPriceValue = parseFloat(maxPriceInput.value);
            const selectedCourses = choices.getValue(true);
            const selectedOrder = orderSelect.value;
            if (selectedOrder === 'PASSING_RATE_DESC') {
                passingRateNotice.style.display = 'block';
            } else {
                passingRateNotice.style.display = 'none';
            }
            if ((selectedOrder === 'PRICE_ASC' || selectedOrder === 'PRICE_DESC') && selectedCourses.length === 0) {
                applyFilterBtn.disabled = true;
            }
            else if (searchValue ||
                (minPriceValue > 0) ||
                (maxPriceValue > 0) ||
                selectedCourses.length > 0 ||
                (selectedOrder !== '' &&
                    !(searchValue || selectedCourses.length))) {
                applyFilterBtn.disabled = false;
            } else {
                applyFilterBtn.disabled = true;
            }
        }
        searchInput.addEventListener('input', checkFilters);
        minPriceInput.addEventListener('input', checkFilters);
        maxPriceInput.addEventListener('input', checkFilters);
        coursesSelect.addEventListener('change', checkFilters);
        orderSelect.addEventListener('change', checkFilters);
        checkFilters();
    </script>
    <footer>
        <footer class="section-background2 main-footer">
            <img src="<?php echo $footer_logo; ?>" alt="Footer Logo">
        </footer>
    </footer>
</body>

</html>