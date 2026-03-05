<h2 style="font-family: 'Times New Roman', Times, serif; color: rgb(14, 30, 179);">Manage Schedule</h2>

<div class="admin-actions">
    <button class="btn btn-primary" style="margin: 15px 15px 5px 0;"><a href="index.php?page=admin&admin_page=add_schedule">Add New Schedule</a></button>
</div>

<div class="date-selector" style="font-family: 'Times New Roman', Times, serif; font-size:15px; flex-direction:row; margin-bottom: 20px;">
    <?php
    // Show 7 days
    for ($i = 0; $i < 7; $i++) {
        $date = date('Y-m-d', strtotime("+$i days"));
        $display_date = date('D, M d', strtotime("+$i days"));
        $active = ($i == 0 && !isset($_GET['date'])) || (isset($_GET['date']) && $_GET['date'] == $date) ? 'active' : '';
        echo "<a href='index.php?page=admin&admin_page=schedule&date=$date' class='date-btn $active'>$display_date</a>";
    }
    ?>
</div>

<table class="admin-table">
    <thead>
        <tr style="font-family: 'Times New Roman', Times, serif; color:  #9169c8; font-size: 17px;">
            <th>Time</th>
            <th>Show</th>
            <th>Episode Title</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
        $query = "SELECT s.*, sh.title as show_title 
                  FROM schedule s 
                  JOIN shows sh ON s.show_id = sh.id 
                  WHERE s.date = '$date' 
                  ORDER BY s.time ASC";
        $result = mysqli_query($conn, $query);
        while ($schedule = mysqli_fetch_assoc($result)) {
        ?>
            <tr style="font-family: 'Times New Roman', Times, serif; font-size: 15px;">
                <td><?php echo date('h:i A', strtotime($schedule['time'])); ?></td>
                <td><?php echo $schedule['show_title']; ?></td>
                <td><?php echo $schedule['episode_title']; ?></td>
                <td>
                    <a href="index.php?page=admin&admin_page=edit_schedule&id=<?php echo $schedule['id']; ?>"><button class="btn" style="margin: 0;">Edit</button></a>
                    <a style="color: #e50914;" href="index.php?page=admin&admin_page=schedule&action=delete&id=<?php echo $schedule['id']; ?>" onclick="return confirm('Are you sure you want to delete this schedule?')"><button class="btn-sm btn-danger">Delete</button></a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>