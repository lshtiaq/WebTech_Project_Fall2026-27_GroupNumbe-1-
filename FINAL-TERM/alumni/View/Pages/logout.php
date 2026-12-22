<?php
session_start();
$_SESSION = [];
session_destroy();
header("Location: alumni-login.php?logout=1");
exit();
