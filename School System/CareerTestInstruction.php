<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Instructions - Calamba College Finder</title>
    <link rel="stylesheet" href="CSS/style4.css">
</head>

<body>
    <?php
    $nav_links = [
        'Home' => 'index.php',
        'Course Test' => 'CareerTestInstructions.php',
        'School List' => 'SchoolModule.php'
    ];
    $footer_logo = "Images/Logo2.png";
    ?>

    <header class="header" id="mainHeader">
        <a href="index.php" class="logo"><img src="Images/Lgoo2.png" alt="Logo"></a>
        <nav class="navbar">
            <?php
            foreach ($nav_links as $title => $url) {
                $active = ($title == 'Course Test') ? 'active' : '';
                echo "<a href='$url' class='$active'>$title</a>";
            }
            ?>
        </nav>
    </header>

    <section class="instructions-container">
        <h1>Instructions for the Career Test</h1>
        <p>Welcome to the Calamba College Finder Career Test! This test is designed to help you determine your ideal course based on your interests and preferences. Here are some important guidelines before you begin:</p>
        <ul>
            <li>Read each question carefully and select the answer that best reflects your opinion.</li>
            <li>There are five response options ranging from "Strongly Disagree" to "Strongly Agree."</li>
            <li>Once you submit an answer, it will be saved. You may navigate back to review the result.</li>
            <li>You can monitor your progress via the progress bar displayed at the top of the test page.</li>
            <li>Upon completion, you will be directed to the results page to view your course recommendations.</li>
        </ul>
        <p>Good luck!</p>

        <div class="button-container">
            <a href="CareerTest.php"><button type="button" class="submit-btn">Start Test</button></a>
            <a href="result.php"><button type="button" class="submit-btn">See Latest Test Result</button></a>
        </div>
    </section>
</body>

</html>
