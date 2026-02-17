<?php
declare(strict_types=1);
require __DIR__.'/includes/auth.php';
session_destroy();
header("Location: /login.php");
exit;
