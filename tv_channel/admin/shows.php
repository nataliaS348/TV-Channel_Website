<h2 style="font-family: 'Times New Roman', Times, serif; color: rgb(14, 30, 179);">Manage Shows</h2>

<div class="admin-actions">
<button class="btn btn-primary" style="margin: 15px 15px 5px 0;"><a href="index.php?page=admin&admin_page=add_show">Add New Show</a></button>
</div>

<table class="admin-table">
    <thead>
        <tr style="font-family: 'Times New Roman', Times, serif; color:  #9169c8; font-size: 17px;">
            <th>ID</th>
            <th>Image</th>
            <th>Title</th>
            <th>Genre</th>
            <th>Featured</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = "SELECT * FROM shows ORDER BY id DESC";
        $result = mysqli_query($conn, $query);
        while ($show = mysqli_fetch_assoc($result)) {
        ?>
            <tr style="font-family: 'Times New Roman', Times, serif; font-size: 15px;">
                <td><?php echo $show['id']; ?></td>
                <td><img src="<?php echo $show['image']; ?>" alt="<?php echo $show['title']; ?>" width="50"></td>
                <td><?php echo $show['title']; ?></td>
                <td><?php echo $show['genre']; ?></td>
                <td><?php echo $show['featured'] ? 'Yes' : 'No'; ?></td>
                <td>
                    <button class="btn" style="margin: 0;"><a href="index.php?page=admin&admin_page=edit_show&id=<?php echo $show['id']; ?>">Edit</a></button>
                    <button class="btn-sm btn-danger"><a style="color: #e50914;" href="index.php?page=admin&admin_page=shows&action=delete&id=<?php echo $show['id']; ?>" onclick="return confirm('Are you sure you want to delete this show?')">Delete</a></button>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>