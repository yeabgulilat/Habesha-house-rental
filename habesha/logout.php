<?php
/**
 * Logout Page
 * Handles user logout
 */
require_once __DIR__ . '/includes/auth.php';

logoutUser();
header('Location: /habesha/index.php');
exit();

