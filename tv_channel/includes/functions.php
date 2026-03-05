<?php
// Common functions

// Clean user input
function clean($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = mysqli_real_escape_string($conn, $data);
    return $data;
}

// Get all shows
function getAllShows() {
    global $conn;
    $query = "SELECT * FROM shows ORDER BY title ASC";
    $result = mysqli_query($conn, $query);
    $shows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    return $shows;
}

// Get single show
function getShow($id) {
    global $conn;
    $id = (int)$id;
    $query = "SELECT * FROM shows WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $show = mysqli_fetch_assoc($result);
    return $show;
}

// Get today's schedule
function getTodaySchedule() {
    global $conn;
    $today = date('Y-m-d');
    $query = "SELECT s.*, sh.title, sh.image 
              FROM schedule s 
              JOIN shows sh ON s.show_id = sh.id 
              WHERE s.date = '$today' 
              ORDER BY s.time ASC";
    $result = mysqli_query($conn, $query);
    $schedule = mysqli_fetch_all($result, MYSQLI_ASSOC);
    return $schedule;
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin';
}
?>