<?php
// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $show_id = (int)$_POST['show_id'];
    $date = clean($_POST['date']);
    $time = clean($_POST['time']);
    $episode_title = clean($_POST['episode_title']);
    
    // Insert into database
    $query = "INSERT INTO schedule (show_id, date, time, episode_title) 
              VALUES ($show_id, '$date', '$time', '$episode_title')";
    
    if (mysqli_query($conn, $query)) {
        // Log activity
        $user_id = $_SESSION['user_id'];
        $action = "Added new schedule for date: $date";
        mysqli_query($conn, "INSERT INTO activity_log (user_id, action) VALUES ($user_id, '$action')");
        
        // Redirect to schedule page
        header('Location: index.php?page=admin&admin_page=schedule&date=' . $date . '&message=Schedule added successfully');
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<h2 style="font-family: 'Times New Roman', Times, serif; color: rgb(14, 30, 179);">Add New Schedule</h2>

<?php if (isset($error)): ?>
    <div class="error"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST" action="" class="admin-form">
    <div class="form-group">
        <label for="show_id" style="font-family: 'Times New Roman', Times, serif; color:  #9169c8; font-size: 17px;">Show</label>
        <select id="show_id" name="show_id" required>
            <option value="">Select Show</option>
            <?php
            $query = "SELECT id, title FROM shows ORDER BY title ASC";
            $result = mysqli_query($conn, $query);
            while ($show = mysqli_fetch_assoc($result)) {
                echo "<option value='{$show['id']}'>{$show['title']}</option>";
            }
            ?>
        </select>
    </div>
    
    <div class="form-group">
        <label for="date" style="font-family: 'Times New Roman', Times, serif; color:  #9169c8; font-size: 17px;">Date</label>
        <input type="date" id="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
    </div>
    
    <div class="form-group">
        <label for="time" style="font-family: 'Times New Roman', Times, serif; color:  #9169c8; font-size: 17px;">Time</label>
        <input type="time" id="time" name="time" required>
    </div>
    
    <div class="form-group">
        <label for="episode_title" style="font-family: 'Times New Roman', Times, serif; color:  #9169c8; font-size: 17px;">Episode Title</label>
        <input type="text" id="episode_title" name="episode_title" required>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Add Schedule</button>
        <button class="btn"><a href="index.php?page=admin&admin_page=schedule">Cancel</a></button>
    </div>
</form>