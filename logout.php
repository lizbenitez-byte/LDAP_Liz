<?php
// Destruïm la sessió i tornem al login
session_start();
session_destroy();
header('Location: index.php');
exit;
?>
