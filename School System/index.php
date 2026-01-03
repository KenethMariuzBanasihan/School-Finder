<?php
require_once('Config/db.php');
$query = "SELECT background, name FROM schools";
$result = $con->query($query);
$images = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Calamba College Finder</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>

<body>
    <div class="loading-container">
        <div class="loading" data-loading-text="CalambaCollegeFinder"></div>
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
                $active = ($title == 'Home') ? 'active' : '';
                echo "<a href='$url' class='$active'>$title</a>";
            }
            ?>
        </nav>
    </header>

    <section class="home section-background">
        <div class="home-content block">
            <h1>Your Journey to the Right Campus Starts Here</h1>
            <p>Click the Button to Find schools that match your Preferences</p>
            <div class="btn-box">
                <a href="SchoolModule.php">Click Here</a>
            </div>
            </div>
            <div class="slideshow-container home-content block" style ="margin-top: 50px;">
                <?php foreach ($images as $index => $image): ?>
                    <div class="mySlides <?php echo $index === 0 ? 'active' : ''; ?>">
                        <img src="data:image/jpeg;base64,<?php echo base64_encode($image['background']); ?>"
                            alt="<?php echo $image['name']; ?>">
                    </div>
                <?php endforeach; ?>

                <button class="prev" onclick="changeSlide(-1)">&#10094;</button>
                <button class="next" onclick="changeSlide(1)">&#10095;</button>
            </div>
    </section>


    <section class="home2">
        <div class="home-content2 block">
            <img src="Images/tempimage1.jpg" alt="img1">
        </div>
        <div class="home-content2 block">
            <h1>Take the course test to know the possible course for you</h1>
            <p>Click the Button to take the Test</p>
            <div class="btn-box">
                <a href="Restart.php">Click Here</a>
            </div>
        </div>
    </section>

    <section class="home3 section-background">
        <div class="home-content block">
            <h1>How It Works</h1>
        </div>
        <div class="home-content block">
            <img src="Images/tempimage1.jpg" alt="img1">
        </div>
    </section>

    <section class="home2">
        <div class="home-content2 block">
            <img src="Images/tempimage1.jpg" alt="img1">
        </div>
        <div class="home-content2 block">
            <h1>About Us</h1>
        </div>
    </section>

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
        document.addEventListener("DOMContentLoaded", function () {
            const loadingContainer = document.querySelector('.loading-container');
            if (!sessionStorage.getItem('loadingShown')) {
                setTimeout(() => {
                    loadingContainer.style.display = 'none';
                    sessionStorage.setItem('loadingShown', 'true');
                }, 3000);
            } else {
                loadingContainer.style.display = 'none';
            }
        });
        let currentIndex = 0;

        function showSlide(index) {
            const slides = document.querySelectorAll('.mySlides');
            slides.forEach((slide, i) => {
                slide.style.opacity = 0;
                slide.style.display = 'none';
            });
            slides[index].style.display = 'block';
            setTimeout(() => {
                slides[index].style.opacity = 1; 
            }, 50);
        }

        function changeSlide(direction) {
            const slides = document.querySelectorAll('.mySlides');
            currentIndex = (currentIndex + direction + slides.length) % slides.length; 
            showSlide(currentIndex);
        }
        setInterval(() => {
            changeSlide(1);
        }, 5000);
        showSlide(currentIndex);
    </script>

    <footer class="section-background2 main-footer">
        <img src="<?php echo $footer_logo; ?>" alt="Footer Logo">
    </footer>
</body>

</html>