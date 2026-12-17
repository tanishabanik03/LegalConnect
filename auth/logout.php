<?php require_once '../db.php';
session_unset();
session_destroy();
session_start();
flash('You have been logged out.');
header('Location: ' . BASE_URL . '/index.php');
exit;
