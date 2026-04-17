<?php
require_once '../includes/db.php';
session_destroy();
header('Location: /jerseystore/login.php');
exit;