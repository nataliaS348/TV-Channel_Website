<?php
// Check if user is logged in
if (!isLoggedIn()) {
    include 'includes/admin-login.php';
    exit();
}

// Check if user is admin
if (!isAdmin()) {
    echo "<div class='error'>You do not have permission to access this page.</div>";
    exit();
}

// Admin panel routing
$admin_page = isset($_GET['admin_page']) ? $_GET['admin_page'] : 'dashboard';

// Admin header
include 'includes/admin-header.php';

// Admin content
switch ($admin_page) {
    case 'dashboard':
        include 'dashboard.php';
        break;
    case 'shows':
        include 'shows.php';
        break;
    case 'add_show':
        include 'add_show.php';
        break;
    case 'edit_show':
        include 'edit_show.php';
        break;
    case 'schedule':
        include 'schedule.php';
        break;
    case 'add_schedule':
        include 'add_schedule.php';
        break;
    case 'users':
        include 'users.php';
        break;
    case 'add_user':
        include 'add_user.php';
        break;
    case 'logout':
        include 'logout.php';
        break;
    default:
        include 'dashboard.php';
}

// Admin footer
include 'includes/admin-footer.php';
?>