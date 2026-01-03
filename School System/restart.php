<?php
session_start();
session_destroy(); 
header('Location: CareerTest.php'); 
exit();
