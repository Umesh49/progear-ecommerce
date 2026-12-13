<?php

session_start();

// Destroy all session data
session_destroy();

// Redirect to home page or return URL
$return_url = isset($_GET['return']) ? $_GET['return'] : 'index.php';

// Sanitize return URL
if (filter_var($return_url, FILTER_VALIDATE_URL) === false && strpos($return_url, '/') === 0) {
    header('Location: ' . $return_url);
} else {
    header('Location: index.php');
}

exit;

?>