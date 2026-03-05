<h2 style="font-family: 'Times New Roman', Times, serif; color: rgb(14, 30, 179);">Manage Users</h2>

<div class="admin-actions">
    <button class="btn btn-primary" style="margin: 15px 15px 5px 0;"><a href="index.php?page=admin&admin_page=add_user">Add New User</a></button>
</div>

<table class="admin-table">
    <thead>
        <tr style="font-family: 'Times New Roman', Times, serif; color:  #9169c8; font-size: 17px;">
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Created</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = "SELECT * FROM users ORDER BY id DESC";
        $result = mysqli_query($conn, $query);
        while ($user = mysqli_fetch_assoc($result)) {
        ?>
            <tr style="font-family: 'Times New Roman', Times, serif; font-size: 15px;">
                <td><?php echo $user['id']; ?></td>
                <td><?php echo $user['username']; ?></td>
                <td><?php echo $user['email']; ?></td>
                <td><?php echo ucfirst($user['role']); ?></td>
                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                <td>
                    <button class="btn" style="margin: 0;"><a href="index.php?page=admin&admin_page=edit_user&id=<?php echo $user['id']; ?>" >Edit</a></button>
                    <?php if ($user['id'] != $_SESSION['user_id']): // Prevent deleting yourself ?>
                        <button class="btn btn-sm btn-danger" ><a style="color: #e50914;" href="index.php?page=admin&admin_page=users&action=delete&id=<?php echo $user['id']; ?>" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a></button>
                    <?php endif; ?>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>