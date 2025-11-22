<?php
require __DIR__ . '/includes/utils.php';
session_destroy();
header('Location: signin.php');
exit;

