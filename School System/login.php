<?php
session_start();
require_once('Config/db.php');
$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) && empty($password)) {
        $error = "Please fill in both fields.";
    } elseif (empty($password)) {
        $error = "Please fill in the password.";
    } elseif (empty($username)) {
        $error = "Please fill in the username.";
    } else {
        $stmt = $con->prepare("SELECT id, password FROM CCF_users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $hashedPassword);
            $stmt->fetch();
            if (hash('sha256', $password) === $hashedPassword) {
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $username;
                header("Location: AdminSchoolList.php");
                exit();
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "Username not found.";
        }
        $stmt->close();
    }
}
$con->close();
$logo = "Images/Lgoo2.png";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Calamba College Finder</title>
    <link rel="stylesheet" href="CSS/style6.css">
    <style>
        .error {
            color: red;
            margin-top: 10px;
        }

        .input-error {
            border: 2px solid red;
        }
    </style>
</head>

<body>
    <header class="header">
        <a href="index.php" class="logo"><img src="<?php echo htmlspecialchars($logo); ?>" alt="Logo"></a>
    </header>
    <div class="login-container">
        <form class="login-form" action="login.php" method="post">
            <h1>Login</h1>
            <div id="error-message" class="error"><?php echo htmlspecialchars($error); ?></div>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>"
                    class="<?php echo (empty($username) && !empty($error)) ? 'input-error' : ''; ?>">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    class="<?php echo (empty($password) && !empty($error)) ? 'input-error' : ''; ?>">
            </div>
            <button type="submit" class="login-btn">Login</button>
        </form>
    </div>
    <div class="loading-container" id="loading-container">
        <div class="ring" id="loading-container">
            <span></span>
            Loading
        </div>
    </div>
    <script>
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const errorMessage = document.getElementById('error-message');
        const loginForm = document.querySelector('.login-form');

        function clearError() {
            errorMessage.textContent = '';
            usernameInput.classList.remove('input-error');
            passwordInput.classList.remove('input-error');
        }

        usernameInput.addEventListener('input', clearError);
        passwordInput.addEventListener('input', clearError);

        loginForm.addEventListener('submit', function (event) {
            document.getElementById('loading-container').style.display = 'flex';
            event.preventDefault();
            setTimeout(function () {
                loginForm.submit(); 
            }, 750); 
        });
    </script>
</body>

</html>