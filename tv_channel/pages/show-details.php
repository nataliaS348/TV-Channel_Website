<?php
if (!isset($_GET['id'])) {
    header('Location: index.php?page=shows');
    exit();
}

$show = getShow($_GET['id']);
if (!$show) {
    header('Location: index.php?page=shows');
    exit();
}

?>

<section class="show-details">
    <div class="show-header">
        <img src="<?php echo $show['image']; ?>" alt="<?php echo $show['title']; ?>">
        <div class="show-info">
            <h2><?php echo $show['title']; ?></h2>
            <p class="genre"><?php echo $show['genre']; ?></p>
            <p class="rating">Rating: <?php echo $show['rating']; ?>/10</p>
        </div>
    </div>
    
    <div class="show-description">
        <h3>Description</h3>
        <p><?php echo $show['description']; ?></p>
    </div>
    
    <div class="show-schedule">
        <h3>Upcoming Episodes</h3>
        <div class="schedule-list">
            <?php
            $show_id = $show['id'];
            $query = "SELECT * FROM schedule WHERE show_id = $show_id AND date >= CURDATE() ORDER BY date ASC, time ASC LIMIT 5";
            $result = mysqli_query($conn, $query);
            while ($episode = mysqli_fetch_assoc($result)) {
            ?>
                <div class="schedule-item">
                    <div class="date"><?php echo date('M d, Y', strtotime($episode['date'])); ?></div>
                    <div class="time"><?php echo date('h:i A', strtotime($episode['time'])); ?></div>
                    <div class="episode-title"><?php echo $episode['episode_title']; ?></div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>