<section class="shows-page">
<h2>All Shows</h2>
    
    <div class="shows-grid">
        <?php
        $shows = getAllShows();
        foreach ($shows as $show) {
        ?>
            <div class="show-card">
                <img src="<?php echo $show['image']; ?>" alt="<?php echo $show['title']; ?>">
                <h3><?php echo $show['title']; ?></h3>
                <p><?php echo substr($show['description'], 0, 100) . '...'; ?></p>
                <a href="index.php?page=show&id=<?php echo $show['id']; ?>"><button class="btn">View Details</button></a>
            </div>
        <?php } ?>
    </div>
</section>