<?php
session_start();
session_destroy();
echo "Session destroyed. Redirecting...";
header('Location: index.php?page=home');
exit();
?> 