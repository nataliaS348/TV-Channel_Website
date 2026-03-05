
<h2 style="text-align: center; font-family:'Times New Roman', Times, serif; font-size: 32px; color: #004f7c; margin: 40px 0 20px;">TV Schedule</h2>
<section class="schedule-page">
    
    <div class="date-selector">
        <?php
        $selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
        // Show 7 days
        for ($i = 0; $i < 7; $i++) {
            $date = date('Y-m-d', strtotime("+$i days"));
            $display_date = date('D, M d', strtotime("+$i days"));
            $active = ($date == $selected_date) ? 'active' : '';
            echo "<a href='index.php?page=schedule&date=$date' class='date-btn $active'>$display_date</a>";
        }
        ?>
    </div>
    
    <div class="schedule-list">
        <?php
        $date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
        $query = "SELECT s.*, sh.title, sh.image 
                  FROM schedule s 
                  JOIN shows sh ON s.show_id = sh.id 
                  WHERE s.date = '$date' 
                  ORDER BY s.time ASC";
        $result = mysqli_query($conn, $query);
        while ($item = mysqli_fetch_assoc($result)) {
        ?>
            <div class="schedule-item">
                <div class="time"><?php echo date('h:i A', strtotime($item['time'])); ?></div>
                <div class="show-info">
                    <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['title']; ?>">
                    <div>
                        <h3><?php echo $item['title']; ?></h3>
                        <p><?php echo $item['episode_title']; ?></p>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</section>