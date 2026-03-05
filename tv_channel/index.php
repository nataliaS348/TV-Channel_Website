<?php
// Main entry point for the website
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Simple routing
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Header
include 'includes/header.php';

// Content
switch ($page) {
    case 'home':
        include 'pages/home.php';
        break;
    case 'shows':
        include 'pages/shows.php';
        break;
    case 'show':
        include 'pages/show-details.php';
        break;
    case 'schedule':
        include 'pages/schedule.php';
        break;
    case 'admin':
        include 'admin/index.php';
        break;
    default:
        include 'pages/404.php';
}

// Footer
include 'includes/footer.php';
?>