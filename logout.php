<?php
require_once(dirname(__FILE__) . '/config.php');
// Session is started in config.php

session_unset();
session_destroy();

header('Location: ' . ADMIN_URL); 
exit();
?>
