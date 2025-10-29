<?php
session_start();
$_SESSION = [];
session_destroy();
header("Location: views/welcome.php");
exit();
