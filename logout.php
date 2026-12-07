<?php
session_start();
session_destroy();
header("Location: /japan_surplus/index.php");
exit();
?>
