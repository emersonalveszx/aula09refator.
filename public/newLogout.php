<?php
session_start();
session_destroy();
header("Location: newformLogin.php");
exit;