<?php
session_start();
session_destroy();

header("Location: back-end.php");
exit;
?>