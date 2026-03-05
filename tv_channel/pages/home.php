<style>
    .home-h2{
    justify-self: center;
    font-family:'Times New Roman', Times, serif;
    font-size: 30px;
    }

</style>

<section class="hero" style="background-image: url('uploads/shows/download.jpeg');">
    <h2>Welcome to Epoka-TV</h2>
    <p>Your source for the best entertainment</p>

    <a href="index.php?page=shows"><button class="btn2">View All Shows</button></a>
</section>

<section class="featured-shows">
    <h2 class="home-h2">Featured Shows</h2>
    <div class="shows-grid">
        <?php
        $query = "SELECT * FROM shows WHERE featured = 1 LIMIT 4";
        $result = mysqli_query($conn, $query);
        while ($show = mysqli_fetch_assoc($result)) {
        ?>
            <div class="show-card">
                <img src="<?php echo $show['image']; ?>" alt="<?php echo $show['title']; ?>">
                <h3><?php echo $show['title']; ?></h3>
                <p><?php echo substr($show['description'], 0, 100) . '...'; ?></p>
                <a href="index.php?page=show&id=<?php echo $show['id']; ?>" ><button class="btn">View Details</button></a>
            </div>
        <?php } ?>
    </div>
</section>

<section class="today-schedule">
    <h2 class="home-h2">Today's Schedule</h2>
    <div class="schedule-list" style="width: auto;">
        <?php
        $schedule = getTodaySchedule();
        foreach ($schedule as $item) {
        ?>
            <div class="schedule-item">
                <div class="time" style="font-family: 'Times New Roman', Times, serif;"><?php echo date('h:i A', strtotime($item['time'])); ?></div>
                <div class="show-info">
                    <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['title']; ?>">
                    <h3 style="font-family: 'Times New Roman', Times, serif;"><?php echo $item['title']; ?></h3>
                </div>
            </div>
        <?php } ?>
    </div>
</section>