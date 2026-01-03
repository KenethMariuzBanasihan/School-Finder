<?php
session_start();
require_once('Config/db.php');

$userId = $_SESSION['user_id'] ?? 1;

$savedResultSql = "SELECT category, highest_points FROM saved_results WHERE user_id = ? ORDER BY created_at DESC LIMIT 1";
$savedStmt = $con->prepare($savedResultSql);
$savedStmt->bind_param("i", $userId);
$savedStmt->execute();
$savedResult = $savedStmt->get_result()->fetch_assoc();
$savedStmt->close();

if ($savedResult && !isset($_SESSION['answers'])) {
    $highestCategory = $savedResult['category'];
    $highestPoints = $savedResult['highest_points'];
} else {
    $categoryPoints = [];
    $sql = "SELECT Question_ID, category FROM questions";
    $result = $con->query($sql);
    $questionCategories = [];
    while ($row = $result->fetch_assoc()) {
        $questionCategories[$row['Question_ID']] = $row['category'];
    }

    foreach ($_SESSION['answers'] as $questionKey => $answer) {
        if (preg_match('/question_(\d+)/', $questionKey, $matches)) {
            $questionId = (int) $matches[1];
            $category = $questionCategories[$questionId] ?? null;
            if ($category) {
                $points = (int) $answer - 1;
                if (!isset($categoryPoints[$category])) {
                    $categoryPoints[$category] = 0;
                }
                $categoryPoints[$category] += $points;
            }
        }
    }

    $highestCategory = null;
    $highestPoints = -1;
    foreach ($categoryPoints as $category => $points) {
        if ($points > $highestPoints) {
            $highestPoints = $points;
            $highestCategory = $category;
        }
    }

    if ($highestCategory !== null) {
        $saveSql = "
            INSERT INTO saved_results (user_id, category, highest_points)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE
            category = VALUES(category),
            highest_points = VALUES(highest_points)";

        $saveStmt = $con->prepare($saveSql);
        $saveStmt->bind_param("isi", $userId, $highestCategory, $highestPoints);
        $saveStmt->execute();
        $saveStmt->close();
    }
}

$courses = [];
if ($highestCategory !== null) {
    $courseSql = "SELECT name FROM courses WHERE category = ?";
    $stmt = $con->prepare($courseSql);
    $stmt->bind_param("s", $highestCategory);
    $stmt->execute();
    $courseResult = $stmt->get_result();
    while ($row = $courseResult->fetch_assoc()) {
        $courses[] = $row['name'];
    }
    $stmt->close();
}

$schools = [];
if (!empty($courses)) {
    $placeholders = implode(',', array_fill(0, count($courses), '?'));
    $schoolSql = "
        SELECT s.id as school_ID, s.name AS school_name, c.name AS course_name, c.description AS description
        FROM schools s
        JOIN school_courses sc ON s.id = sc.school_id
        JOIN courses c ON sc.course_id = c.id
        WHERE c.name IN ($placeholders)";

    $stmt = $con->prepare($schoolSql);
    $stmt->bind_param(str_repeat('s', count($courses)), ...$courses);
    $stmt->execute();
    $schoolResult = $stmt->get_result();

    while ($row = $schoolResult->fetch_assoc()) {
        $schools[$row['course_name']][] = [
            'school_ID' => $row['school_ID'],
            'school_name' => $row['school_name'],
            'description' => $row['description']
        ];
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Results - Calamba College Finder</title>
    <link rel="stylesheet" href="CSS/style5.css">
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
    ?>

    <header class="header" id="mainHeader">
        <a href="index.php" class="logo"><img src="<?php echo $logo; ?>" alt="Logo"></a>
        <nav class="navbar">
            <?php foreach ($nav_links as $name => $link): ?>
                <a href="<?php echo $link; ?>"><?php echo $name; ?></a>
            <?php endforeach; ?>
        </nav>
    </header>

    <section class="main-content">
        <h1>Your Results</h1>

        <?php if ($highestCategory !== null): ?>
            <p>Based on the results of your career test, Your interests are within the field of
                <?php echo htmlspecialchars($highestCategory); ?> here are the recommended courses for you. These courses
                are
                designed to align with your strengths and interests, helping you develop the skills needed for a successful
                career in your chosen field. There are also lists of the schools that offer these courses, making it easier
                for you to explore your options and find the best fit for your educational journey. Take the next step
                towards your future!</p>

            <h2>Recommended Programs and Schools:</h2>
            <table class="courses-table">
                <thead>
                    <tr>
                        <th>Programs</th>
                        <th>Description</th>
                        <th>Schools Offering This Program</th>

                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($schools)): ?>
                        <?php foreach ($schools as $course_name => $school_list): ?>
                            <tr>
                                <td rowspan="<?php echo count($school_list); ?>" style = " text-align: center"><?php echo htmlspecialchars($course_name); ?></td>
                                <td rowspan="<?php echo count($school_list); ?>" style = " padding: 10px"><?php echo htmlspecialchars($school_list[0]['description']); ?></td>
                                <td>
                                    <a href="School.php?id=<?php echo htmlspecialchars($school_list[0]['school_ID']); ?>"
                                        class="clickable">
                                        <?php echo htmlspecialchars($school_list[0]['school_name']); ?>
                                    </a>
                                </td>
                            </tr>
                            <?php for ($i = 1; $i < count($school_list); $i++): ?>
                                <tr>
                                    <td>
                                        <a href="School.php?id=<?php echo htmlspecialchars($school_list[$i]['school_ID']); ?>"
                                            class="clickable">
                                            <?php echo htmlspecialchars($school_list[$i]['school_name']); ?>
                                        </a>
                                    </td>
                                </tr>
                            <?php endfor; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3">No schools found for the recommended courses.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        <?php else: ?>
            <p>No results available.</p>
        <?php endif; ?>

        <div class="button-container">
            <a href="restart.php" class="reset-btn">Restart Quiz</a>
        </div>
    </section>

    <footer class="section-background2 main-footer">
        <img src="<?php echo $footer_logo; ?>" alt="Footer Logo">
    </footer>
</body>

</html>