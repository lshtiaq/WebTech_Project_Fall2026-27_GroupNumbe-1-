<?php

require_once __DIR__ . "/../Model/session.php";

$_SESSION = [];
session_destroy();

header("Location: login.php?logged_out=1");
exit();
